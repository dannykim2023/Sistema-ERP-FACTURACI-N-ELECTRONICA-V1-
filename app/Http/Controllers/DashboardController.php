<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Contact;
use App\Models\Product;
use App\Models\BankAccount;
use App\Models\CashBox;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Ventas del mes
        $salesMonth = Invoice::whereBetween('issue_date', [$startOfMonth, $endOfMonth])
            ->whereIn('status', ['pagada', 'emitida'])
            ->sum('total_amount');

        // Facturas pendientes
        $pendingInvoices = Invoice::where('status', 'pendiente')->count();

        // Ingresos del día
        $incomeToday = Payment::whereDate('payment_date', $today)
            ->where('amount', '>', 0)
            ->sum('amount');

        // Gastos del día
        $expensesToday = Payment::whereDate('payment_date', $today)
            ->where('amount', '<', 0)
            ->sum('amount');

        // Saldo en caja
        $cashBalance = CashBox::sum('current_balance') ?? 0;

        // Saldo en bancos
        $bankBalance = BankAccount::sum('current_balance') ?? 0;

        // Bajo stock
        $lowStock = Product::whereColumn('stock', '<=', 'min_stock')->count();

        // Total clientes
        $totalClients = Contact::where('type', 'cliente')->count();

        // Actividad reciente
        $recentActivity = $this->getRecentActivity();

        // Productos con bajo stock
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'salesMonth',
            'pendingInvoices',
            'incomeToday',
            'expensesToday',
            'cashBalance',
            'bankBalance',
            'lowStock',
            'totalClients',
            'recentActivity',
            'lowStockProducts'
        ));
    }

    private function getRecentActivity()
    {
        $recentInvoices = Invoice::with('contact')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($invoice) {
                return [
                    'type' => 'Venta',
                    'type_color' => 'success',
                    'reference' => $invoice->series . '-' . str_pad($invoice->number, 6, '0', STR_PAD_LEFT),
                    'contact' => $invoice->contact->name ?? 'N/A',
                    'amount' => $invoice->total_amount,
                    'date' => $invoice->issue_date->format('d/m/Y'),
                    'created_at' => $invoice->created_at,
                ];
            });

        $recentPayments = Payment::with('contact')
            ->where('amount', '<', 0)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($payment) {
                return [
                    'type' => 'Compra',
                    'type_color' => 'info',
                    'reference' => $payment->number ?? 'Pago',
                    'contact' => $payment->contact->name ?? 'N/A',
                    'amount' => abs($payment->amount),
                    'date' => $payment->payment_date->format('d/m/Y'),
                    'created_at' => $payment->created_at,
                ];
            });

        $recentCreditNotes = \App\Models\CreditNote::with('invoice.contact')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($note) {
                return [
                    'type' => 'Nota Crédito',
                    'type_color' => 'danger',
                    'reference' => $note->series . '-' . str_pad($note->number, 6, '0', STR_PAD_LEFT),
                    'contact' => $note->invoice->contact->name ?? 'N/A',
                    'amount' => $note->total_amount,
                    'date' => $note->issue_date->format('d/m/Y'),
                    'created_at' => $note->created_at,
                ];
            });

        $recentIncome = Payment::with('contact')
            ->where('amount', '>', 0)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($payment) {
                return [
                    'type' => 'Ingreso',
                    'type_color' => 'success',
                    'reference' => $payment->number ?? 'Pago',
                    'contact' => $payment->contact->name ?? 'Pago Recibido',
                    'amount' => $payment->amount,
                    'date' => $payment->payment_date->format('d/m/Y'),
                    'created_at' => $payment->created_at,
                ];
            });

        return $recentInvoices
            ->concat($recentPayments)
            ->concat($recentCreditNotes)
            ->concat($recentIncome)
            ->sortByDesc('created_at')
            ->take(10)
            ->values();
    }
}

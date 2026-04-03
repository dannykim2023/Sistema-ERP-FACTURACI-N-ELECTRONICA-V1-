<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Contact;
use App\Models\BankAccount;
use App\Models\CashBox;
use App\Models\Invoice;
use Illuminate\Http\Request;

class ReceivedPaymentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $query = Payment::with('contact', 'payable');

        if ($search) {
            $query->whereHas('contact', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('transaction_number', 'like', "%{$search}%");
        }

        $payments = $query->orderBy('payment_date', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $payments->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'number' => $item->transaction_number ?? ('PAG-' . str_pad($item->id, 5, '0', STR_PAD_LEFT)),
                        'date' => $item->payment_date?->format('d/m/Y') ?? '-',
                        'client' => $item->contact?->name ?? '-',
                        'total' => 'S/ ' . number_format($item->amount ?? 0, 2),
                        'status_badge' => ['text' => ucfirst($item->status ?? 'completado'), 'color' => 'success'],
                        'view_url' => route('sales.received-payments.show', $item),
                        'edit_url' => route('sales.received-payments.edit', $item),
                        'delete_url' => route('sales.received-payments.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-semibold text-primary-600'],
                    ['key' => 'date', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'client', 'label' => 'Cliente', 'type' => 'text'],
                    ['key' => 'total', 'label' => 'Monto', 'type' => 'text', 'class' => 'text-right font-semibold'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $payments->currentPage(),
                    'last_page' => $payments->lastPage(),
                    'per_page' => $payments->perPage(),
                    'total' => $payments->total(),
                    'from' => $payments->firstItem(),
                    'to' => $payments->lastItem(),
                ],
            ]);
        }

        return view('modulos.sales.payments.index', compact('payments', 'search'));
    }

    public function create()
    {
        $contacts = Contact::where('type', 'cliente')->where('status', true)->get();
        $bankAccounts = BankAccount::all();
        $cashBoxes = CashBox::all();
        
        return view('modulos.sales.payments.create', compact('contacts', 'bankAccounts', 'cashBoxes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'transaction_number' => 'nullable|string',
            'notes' => 'nullable|string',
            'source_id' => 'nullable|integer',
            'source_type' => 'nullable|string',
            'payable_id' => 'nullable|integer',
            'payable_type' => 'nullable|string',
        ]);

        $payment = Payment::create($validated);

        if ($request->expectsJson()) {
            session()->flash('success', 'Pago registrado correctamente');
            return response()->json(['success' => true, 'redirect' => route('sales.received-payments.index')]);
        }

        return redirect()->route('sales.received-payments.index')->with('success', 'Pago registrado correctamente');
    }

    public function show(Payment $payment)
    {
        $payment->load('contact', 'payable', 'source');
        return view('modulos.sales.payments.show', compact('payment'));
    }

    public function edit(Payment $payment)
    {
        $contacts = Contact::where('type', 'cliente')->where('status', true)->get();
        $bankAccounts = BankAccount::all();
        $cashBoxes = CashBox::all();
        $payment->load('contact', 'payable');
        
        return view('modulos.sales.payments.edit', compact('payment', 'contacts', 'bankAccounts', 'cashBoxes'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'transaction_number' => 'nullable|string',
            'notes' => 'nullable|string',
            'source_id' => 'nullable|integer',
            'source_type' => 'nullable|string',
            'payable_id' => 'nullable|integer',
            'payable_type' => 'nullable|string',
        ]);

        $payment->update($validated);

        if ($request->expectsJson()) {
            session()->flash('success', 'Pago actualizado correctamente');
            return response()->json(['success' => true, 'redirect' => route('sales.received-payments.index')]);
        }

        return redirect()->route('sales.received-payments.index')->with('success', 'Pago actualizado correctamente');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('sales.received-payments.index')->with('success', 'Pago eliminado correctamente');
    }

    public function getPendingInvoices(Contact $contact)
    {
        $invoices = Invoice::where('contact_id', $contact->id)
            ->where('status', 'pendiente')
            ->get();
            
        return response()->json($invoices);
    }
}

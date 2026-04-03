<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\CashBox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankAccountController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');

        $query = BankAccount::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('bank_name', 'like', "%{$search}%")
                  ->orWhere('account_number', 'like', "%{$search}%");
            });
        }

        $accounts = $query->orderBy('bank_name')->paginate($perPage)->appends($request->query());

        $counts = [
            'total' => BankAccount::count(),
            'total_balance' => BankAccount::whereIn('account_type', ['bank', 'cash', 'debit_card'])->sum('current_balance'),
            'credit_debt' => BankAccount::where('account_type', 'credit_card')->sum('current_balance'),
            'pen' => BankAccount::where('currency', 'PEN')->sum('current_balance'),
            'usd' => BankAccount::where('currency', 'USD')->sum('current_balance'),
            'last_update' => BankAccount::max('updated_at'),
        ];

        // Chart Data (Last 6 Months)
        $chartData = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->translatedFormat('F');
            
            // Income: Received Payments (usually for sales)
            $income = \App\Models\Payment::whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->where(function($q) {
                    $q->where('payment_type', '!=', 'supplier')
                      ->orWhereNull('payment_type');
                })
                ->sum('amount');

            // Expenses: Supplier Payments (purchases)
            $expense = \App\Models\Payment::whereMonth('payment_date', $date->month)
                ->whereYear('payment_date', $date->year)
                ->where('payment_type', 'supplier')
                ->sum('amount');

            $chartData[] = [
                'month' => ucfirst($monthName),
                'income' => (float)$income,
                'expense' => (float)$expense,
            ];
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $accounts->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'number' => $item->bank_name ?? '-',
                        'name' => $item->account_number ?? '-',
                        'description' => $item->account_type ?? '-',
                        'stock' => $item->currency ?? '-',
                        'price' => ($item->currency === 'USD' ? '$ ' : 'S/ ') . number_format($item->current_balance, 2),
                        'status_badge' => ['text' => 'No sincronizado', 'color' => 'surface-400'],
                        'edit_url' => route('finance.bank.edit', $item),
                        'delete_url' => route('finance.bank.destroy', $item),
                        'raw_data' => $item // Added for frontend modal
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Nombre', 'type' => 'text', 'class' => 'font-medium'],
                    ['key' => 'description', 'label' => 'Tipo de cuenta', 'type' => 'text'],
                    ['key' => 'name', 'label' => 'Número de cuenta', 'type' => 'text', 'class' => 'font-mono text-surface-600'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                    ['key' => 'price', 'label' => 'Saldo', 'type' => 'text', 'class' => 'text-right font-bold'],
                ],
                'meta' => [
                    'current_page' => $accounts->currentPage(),
                    'last_page' => $accounts->lastPage(),
                    'per_page' => $accounts->perPage(),
                    'total' => $accounts->total(),
                    'from' => $accounts->firstItem(),
                    'to' => $accounts->lastItem(),
                ],
            ]);
        }

        $allAccounts = BankAccount::orderBy('bank_name')->get();
        $cashBoxes = CashBox::orderBy('name')->get();

        return view('modulos.finance.bank.index', compact('accounts', 'counts', 'search', 'chartData', 'allAccounts', 'cashBoxes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'currency' => 'required|in:PEN,USD',
            'current_balance' => 'nullable|numeric',
            'initial_balance' => 'nullable|numeric',
            'initial_balance_date' => 'nullable|date',
            'account_type' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        try {
            if (!isset($validated['current_balance']) && isset($validated['initial_balance'])) {
                $validated['current_balance'] = $validated['initial_balance'];
            }

            BankAccount::create($validated);

            return redirect()->route('finance.bank.index')
                ->with('success', 'Cuenta bancaria creada correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear la cuenta: ' . $e->getMessage());
        }
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $validated = $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'currency' => 'required|in:PEN,USD',
            'current_balance' => 'nullable|numeric',
            'initial_balance' => 'nullable|numeric',
            'initial_balance_date' => 'nullable|date',
            'account_type' => 'required|string|max:50',
            'description' => 'nullable|string',
        ]);

        try {
            $bankAccount->update($validated);

            return redirect()->route('finance.bank.index')
                ->with('success', 'Cuenta bancaria actualizada correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function destroy(BankAccount $bankAccount)
    {
        try {
            $bankAccount->delete();

            return redirect()->route('finance.bank.index')
                ->with('success', 'Cuenta bancaria eliminada correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }

    public function show(BankAccount $bankAccount)
    {
        $movements = collect();

        // Get Payments where this is the source
        $payments = \App\Models\Payment::with(['contact', 'payable'])
            ->where('source_id', $bankAccount->id)
            ->where('source_type', BankAccount::class)
            ->get()
            ->map(function($p) {
                return [
                    'date' => $p->payment_date,
                    'type' => $p->payment_type === 'supplier' ? 'Gasto' : 'Ingreso',
                    'concept' => ($p->contact?->name ?? 'Contacto') . ' - ' . ($p->concept_type ?? 'Pago'),
                    'amount' => $p->payment_type === 'supplier' ? -$p->amount : $p->amount,
                    'ref' => $p->number ?? $p->transaction_number ?? ('PAG-' . $p->id),
                ];
            });
        
        $movements = $movements->concat($payments);

        // Get Transfers
        $transfersFrom = \App\Models\Transfer::where('from_account_id', $bankAccount->id)
            ->where('from_account_type', 'bank')
            ->get()
            ->map(function($t) {
                return [
                    'date' => $t->transfer_date,
                    'type' => 'Transferencia (Salida)',
                    'concept' => 'Hacia: ' . ($t->toAccount?->bank_name ?? $t->toAccount?->name ?? 'Cuenta destino'),
                    'amount' => -$t->amount,
                    'ref' => $t->reference ?? ('TRF-' . $t->id),
                ];
            });
        
        $transfersTo = \App\Models\Transfer::where('to_account_id', $bankAccount->id)
            ->where('to_account_type', 'bank')
            ->get()
            ->map(function($t) {
                return [
                    'date' => $t->transfer_date,
                    'type' => 'Transferencia (Entrada)',
                    'concept' => 'Desde: ' . ($t->fromAccount?->bank_name ?? $t->fromAccount?->name ?? 'Cuenta origen'),
                    'amount' => $t->amount,
                    'ref' => $t->reference ?? ('TRF-' . $t->id),
                ];
            });

        $movements = $movements->concat($transfersFrom)->concat($transfersTo)->sortByDesc('date');

        return view('modulos.finance.bank.show', compact('bankAccount', 'movements'));
    }
}

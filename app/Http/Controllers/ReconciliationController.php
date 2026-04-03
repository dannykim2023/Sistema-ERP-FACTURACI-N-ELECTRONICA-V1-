<?php

namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\BankStatement;
use App\Models\Payment;
use App\Models\Reconciliation;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReconciliationController extends Controller
{
    public function index(Request $request)
    {
        $reconciliations = Reconciliation::with('bankAccount')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $counts = [
            'total'      => Reconciliation::count(),
            'this_month' => Reconciliation::whereMonth('created_at', now()->month)->count(),
        ];

        return view('modulos.finance.reconciliation.index', compact('reconciliations', 'counts'));
    }

    public function create(Request $request)
    {
        $bankAccountId = $request->get('bank_account_id');
        $dateFrom      = $request->get('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo        = $request->get('date_to', now()->format('Y-m-d'));

        $bankAccounts   = BankAccount::orderBy('bank_name')->get();
        $bankStatements = collect();
        $stats          = [
            'initial_balance' => 0,
            'entries'         => 0,
            'exits'           => 0,
            'total_balance'   => 0,
        ];

        if ($bankAccountId) {
            $bankAccount = BankAccount::findOrFail($bankAccountId);

            $initialMovements = BankStatement::where('bank_account_id', $bankAccountId)
                ->where('is_reconciled', true)
                ->whereDate('date', '<', $dateFrom)
                ->sum('amount');

            $stats['initial_balance'] = ($bankAccount->initial_balance ?? 0) + $initialMovements;

            $bankStatements = BankStatement::with('reconciledTo')
                ->where('bank_account_id', $bankAccountId)
                ->whereBetween('date', [$dateFrom, $dateTo])
                ->orderBy('date', 'desc')
                ->get();

            $stats['entries']       = $bankStatements->where('amount', '>', 0)->sum('amount');
            $stats['exits']         = abs($bankStatements->where('amount', '<', 0)->sum('amount'));
            $stats['total_balance'] = $stats['initial_balance'] + $stats['entries'] - $stats['exits'];
        }

        return view('modulos.finance.reconciliation.create', compact(
            'bankStatements', 'bankAccounts', 'bankAccountId', 'dateFrom', 'dateTo', 'stats'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bank_account_id'    => 'required|exists:bank_accounts,id',
            'start_date'         => 'required|date',
            'end_date'           => 'required|date',
            'initial_balance'    => 'required|numeric',
            'final_balance'      => 'required|numeric',
            'bank_balance'       => 'required|numeric',
            'difference'         => 'required|numeric',
            'notes'              => 'nullable|string',
            'bank_statement_ids' => 'nullable|array',
            'bank_statement_ids.*'=> 'exists:bank_statements,id',
        ]);

        $statementIds = $validated['bank_statement_ids'] ?? [];
        unset($validated['bank_statement_ids']);

        $reconciliation = Reconciliation::create($validated);

        // Link bank statements to this reconciliation via pivot
        if (!empty($statementIds)) {
            $reconciliation->bankStatements()->attach($statementIds);
        }

        return redirect()
            ->route('finance.reconciliation.show', $reconciliation)
            ->with('success', 'Conciliación finalizada y guardada correctamente.');
    }

    public function show(Reconciliation $reconciliation)
    {
        $reconciliation->load(['bankAccount', 'bankStatements' => function ($q) {
            $q->orderBy('date', 'asc');
        }]);

        $statements = $reconciliation->bankStatements;

        $summary = [
            'entries' => $statements->where('amount', '>', 0)->sum('amount'),
            'exits'   => abs($statements->where('amount', '<', 0)->sum('amount')),
            'count'   => $statements->count(),
        ];

        return view('modulos.finance.reconciliation.show', compact('reconciliation', 'summary'));
    }

    public function destroy(Reconciliation $reconciliation)
    {
        // Detach pivot before delete (cascade handles it, but explicit for clarity)
        $reconciliation->bankStatements()->detach();
        $reconciliation->delete();

        return redirect()
            ->route('finance.reconciliation.index')
            ->with('success', 'Conciliación eliminada correctamente.');
    }

    /**
     * Store a new bank statement (manual entry)
     */
    public function storeStatement(Request $request)
    {
        $validated = $request->validate([
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'date'            => 'required|date',
            'description'     => 'required|string|max:255',
            'amount'          => 'required|numeric',
            'reference'       => 'nullable|string|max:100',
        ]);

        BankStatement::create($validated);

        return back()->with('success', 'Movimiento bancario registrado correctamente');
    }

    /**
     * Search for potential matches in the system
     */
    public function searchMatches(Request $request)
    {
        $statement     = BankStatement::findOrFail($request->get('id'));
        $bankAccountId = $statement->bank_account_id;
        $amount        = abs($statement->amount);
        $date          = $statement->date;

        $payments = Payment::with(['contact'])
            ->where('source_id', $bankAccountId)
            ->where('source_type', BankAccount::class)
            ->where('is_reconciled', false)
            ->whereBetween('payment_date', [$date->copy()->subDays(5), $date->copy()->addDays(5)])
            ->where('amount', $amount)
            ->get()
            ->map(fn($p) => [
                'id'          => $p->id,
                'type'        => 'payment',
                'date'        => $p->payment_date->format('d/m/Y'),
                'description' => ($p->contact?->name ?? 'Pago') . ' - ' . ($p->number ?? 'S/N'),
                'amount'      => $p->amount,
            ]);

        $transfers = Transfer::where('is_reconciled', false)
            ->where(function ($q) use ($bankAccountId) {
                $q->where(function ($sq) use ($bankAccountId) {
                    $sq->where('from_account_id', $bankAccountId)->where('from_account_type', 'bank');
                })->orWhere(function ($sq) use ($bankAccountId) {
                    $sq->where('to_account_id', $bankAccountId)->where('to_account_type', 'bank');
                });
            })
            ->whereBetween('transfer_date', [$date->copy()->subDays(5), $date->copy()->addDays(5)])
            ->where('amount', $amount)
            ->get()
            ->map(fn($t) => [
                'id'          => $t->id,
                'type'        => 'transfer',
                'date'        => $t->transfer_date->format('d/m/Y'),
                'description' => 'Transferencia - ' . ($t->reference ?? 'S/N'),
                'amount'      => $t->amount,
            ]);

        return response()->json([
            'success' => true,
            'matches' => $payments->concat($transfers),
        ]);
    }

    /**
     * Reconcile a bank statement with a system movement
     */
    public function reconcile(Request $request)
    {
        $statement  = BankStatement::findOrFail($request->get('statement_id'));
        $matchId    = $request->get('match_id');
        $matchType  = $request->get('match_type');

        $matchModel = $matchType === 'payment'
            ? Payment::findOrFail($matchId)
            : Transfer::findOrFail($matchId);

        DB::transaction(function () use ($statement, $matchModel) {
            $statement->update([
                'is_reconciled'       => true,
                'reconciled_to_id'    => $matchModel->id,
                'reconciled_to_type'  => get_class($matchModel),
            ]);

            $matchModel->update(['is_reconciled' => true]);
        });

        return response()->json(['success' => true]);
    }

    /**
     * Unreconcile
     */
    public function unreconcile(Request $request)
    {
        $statement = BankStatement::findOrFail($request->get('id'));

        DB::transaction(function () use ($statement) {
            if ($statement->reconciledTo) {
                $statement->reconciledTo->update(['is_reconciled' => false]);
            }

            $statement->update([
                'is_reconciled'      => false,
                'reconciled_to_id'   => null,
                'reconciled_to_type' => null,
            ]);
        });

        return response()->json(['success' => true]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Transfer;
use App\Models\BankAccount;
use App\Models\CashBox;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransferController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = Transfer::with(['fromAccount', 'toAccount']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        if ($dateFrom) {
            $query->whereDate('transfer_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('transfer_date', '<=', $dateTo);
        }

        $transfers = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        $counts = [
            'total' => Transfer::count(),
            'total_amount' => Transfer::sum('amount'),
            'today' => Transfer::whereDate('transfer_date', today())->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $transfers->map(function ($item) {
                    $fromName = $item->fromAccount ? ($item->fromAccount->bank_name ?? $item->fromAccount->name ?? 'Caja') : '-';
                    $toName = $item->toAccount ? ($item->toAccount->bank_name ?? $item->toAccount->name ?? 'Caja') : '-';
                    return [
                        'id' => $item->id,
                        'number' => $fromName,
                        'name' => $toName,
                        'description' => $item->currency ?? '-',
                        'stock' => $item->transfer_date ? $item->transfer_date->format('d/m/Y') : '-',
                        'price' => 'S/ ' . number_format($item->amount, 2),
                        'status_badge' => ['text' => 'Completado', 'color' => 'success'],
                        'edit_url' => route('finance.transfers.edit', $item),
                        'delete_url' => route('finance.transfers.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Desde', 'type' => 'text', 'class' => 'font-medium'],
                    ['key' => 'name', 'label' => 'Hacia', 'type' => 'text', 'class' => 'font-medium'],
                    ['key' => 'description', 'label' => 'Moneda', 'type' => 'text'],
                    ['key' => 'stock', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'price', 'label' => 'Monto', 'type' => 'text', 'class' => 'text-right'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $transfers->currentPage(),
                    'last_page' => $transfers->lastPage(),
                    'per_page' => $transfers->perPage(),
                    'total' => $transfers->total(),
                    'from' => $transfers->firstItem(),
                    'to' => $transfers->lastItem(),
                ],
            ]);
        }

        $accounts = BankAccount::all();
        $cashBoxes = CashBox::all();

        return view('modulos.finance.transfers.index', compact('transfers', 'counts', 'search', 'dateFrom', 'dateTo', 'accounts', 'cashBoxes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'from_account_type' => 'required|in:bank,cash',
            'from_account_id' => 'required|integer',
            'to_account_type' => 'required|in:bank,cash',
            'to_account_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|in:PEN,USD',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'transfer_date' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $transfer = Transfer::create([
                'from_account_type' => $validated['from_account_type'],
                'from_account_id' => $validated['from_account_id'],
                'to_account_type' => $validated['to_account_type'],
                'to_account_id' => $validated['to_account_id'],
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'transfer_date' => $validated['transfer_date'],
            ]);

            // Actualizar saldos
            $this->updateBalances($validated, 'subtract');

            DB::commit();

            return back()->with('success', 'Transferencia registrada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar: ' . $e->getMessage());
        }
    }

    public function edit(Transfer $transfer)
    {
        $accounts = BankAccount::all();
        $cashBoxes = CashBox::all();

        return view('modulos.finance.transfers.index', [
            'transfers' => Transfer::with(['fromAccount', 'toAccount'])->orderBy('created_at', 'desc')->paginate(10),
            'counts' => [
                'total' => Transfer::count(),
                'total_amount' => Transfer::sum('amount'),
                'today' => Transfer::whereDate('transfer_date', today())->count(),
            ],
            'search' => '',
            'dateFrom' => '',
            'dateTo' => '',
            'editTransfer' => $transfer,
            'accounts' => $accounts,
            'cashBoxes' => $cashBoxes,
        ]);
    }

    public function update(Request $request, Transfer $transfer)
    {
        $validated = $request->validate([
            'from_account_type' => 'required|in:bank,cash',
            'from_account_id' => 'required|integer',
            'to_account_type' => 'required|in:bank,cash',
            'to_account_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|in:PEN,USD',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'transfer_date' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            $oldAmount = $transfer->amount;
            $newAmount = $validated['amount'];

            $revertData = [
                'from_account_type' => $transfer->to_account_type,
                'from_account_id' => $transfer->to_account_id,
                'to_account_type' => $transfer->from_account_type,
                'to_account_id' => $transfer->from_account_id,
                'amount' => $oldAmount,
            ];
            $this->updateBalances($revertData, 'add');

            $transfer->update($validated);

            $newData = [
                'from_account_type' => $validated['from_account_type'],
                'from_account_id' => $validated['from_account_id'],
                'to_account_type' => $validated['to_account_type'],
                'to_account_id' => $validated['to_account_id'],
                'amount' => $newAmount,
            ];
            $this->updateBalances($newData, 'subtract');

            DB::commit();

            return redirect()->route('finance.transfers.index')
                ->with('success', 'Transferencia actualizada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    public function destroy(Transfer $transfer)
    {
        try {
            DB::beginTransaction();

            // Revertir saldos
            $data = [
                'from_account_type' => $transfer->to_account_type,
                'from_account_id' => $transfer->to_account_id,
                'to_account_type' => $transfer->from_account_type,
                'to_account_id' => $transfer->from_account_id,
                'amount' => $transfer->amount,
            ];
            $this->updateBalances($data, 'add');

            $transfer->delete();

            DB::commit();

            return redirect()->route('finance.transfers.index')
                ->with('success', 'Transferencia eliminada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }

    private function updateBalances(array $data, string $operation)
    {
        $amount = $data['amount'];
        $modifier = $operation === 'subtract' ? -$amount : $amount;

        if ($data['from_account_type'] === 'bank') {
            BankAccount::where('id', $data['from_account_id'])
                ->update(['current_balance' => DB::raw("current_balance + ({$modifier})")]);
        } elseif ($data['from_account_type'] === 'cash') {
            CashBox::where('id', $data['from_account_id'])
                ->update(['current_balance' => DB::raw("current_balance + ({$modifier})")]);
        }

        if ($data['to_account_type'] === 'bank') {
            BankAccount::where('id', $data['to_account_id'])
                ->update(['current_balance' => DB::raw("current_balance + ({$amount})")]);
        } elseif ($data['to_account_type'] === 'cash') {
            CashBox::where('id', $data['to_account_id'])
                ->update(['current_balance' => DB::raw("current_balance + ({$amount})")]);
        }
    }
}

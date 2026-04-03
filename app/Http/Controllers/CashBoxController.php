<?php

namespace App\Http\Controllers;

use App\Models\CashBox;
use App\Models\Invoice;
use Illuminate\Http\Request;

class CashBoxController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $type = $request->get('type', '');

        $query = Invoice::with('client');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('series', 'like', "%{$search}%")
                  ->orWhere('correlative', 'like', "%{$search}%");
            });
        }

        if ($type === 'income') {
            $query->where('type', 'sale');
        } elseif ($type === 'expense') {
            $query->where('type', 'purchase');
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        $counts = [
            'balance' => CashBox::first()?->current_balance ?? 0,
            'month_income' => Invoice::where('type', 'sale')
                ->whereMonth('created_at', now()->month)
                ->sum('total'),
            'month_expense' => Invoice::where('type', 'purchase')
                ->whereMonth('created_at', now()->month)
                ->sum('total'),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $invoices->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'number' => $item->series . '-' . $item->correlative,
                        'name' => $item->client?->name ?? '-',
                        'description' => $item->description ?? '-',
                        'stock' => $item->created_at->format('d/m/Y'),
                        'price' => 'S/ ' . number_format($item->total, 2),
                        'status_badge' => ['text' => ucfirst($item->status), 'color' => $item->status === 'completed' ? 'success' : 'warning'],
                        'edit_url' => null,
                        'delete_url' => null,
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-mono text-surface-600'],
                    ['key' => 'name', 'label' => 'Cliente', 'type' => 'text', 'class' => 'font-medium'],
                    ['key' => 'description', 'label' => 'Descripción', 'type' => 'text'],
                    ['key' => 'stock', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'price', 'label' => 'Total', 'type' => 'text', 'class' => 'text-right'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $invoices->currentPage(),
                    'last_page' => $invoices->lastPage(),
                    'per_page' => $invoices->perPage(),
                    'total' => $invoices->total(),
                    'from' => $invoices->firstItem(),
                    'to' => $invoices->lastItem(),
                ],
            ]);
        }

        return view('modulos.finance.cash.index', compact('invoices', 'counts', 'search', 'type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0.01',
            'reference' => 'nullable|string|max:255',
        ]);

        try {
            $lastCorrelative = Invoice::where('type', $validated['type'])->max('correlative') ?? 0;
            
            Invoice::create([
                'series' => $validated['type'] === 'income' ? 'ING' : 'EGR',
                'correlative' => str_pad($lastCorrelative + 1, 8, '0', STR_PAD_LEFT),
                'type' => $validated['type'] === 'income' ? 'sale' : 'purchase',
                'total' => $validated['amount'],
                'description' => $validated['description'],
                'reference' => $validated['reference'],
                'status' => 'completed',
            ]);

            $cashBox = CashBox::first();
            if ($cashBox) {
                if ($validated['type'] === 'income') {
                    $cashBox->increment('current_balance', $validated['amount']);
                } else {
                    $cashBox->decrement('current_balance', $validated['amount']);
                }
            }

            return redirect()->route('finance.cash.index')
                ->with('success', 'Movimiento registrado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al registrar: ' . $e->getMessage());
        }
    }
}

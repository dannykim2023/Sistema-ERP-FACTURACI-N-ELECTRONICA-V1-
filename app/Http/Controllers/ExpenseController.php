<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $category = $request->get('category', '');
        $period = $request->get('period', 'month');
        $status = $request->get('status', '');

        $query = Invoice::with('supplier')->where('type', 'purchase');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('series', 'like', "%{$search}%")
                  ->orWhere('correlative', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('supplier', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($status) {
            $query->where('status', $status);
        }

        switch ($period) {
            case 'today':
                $query->whereDate('created_at', today());
                break;
            case 'week':
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', now()->month);
                break;
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        $counts = [
            'today' => Invoice::where('type', 'purchase')->whereDate('created_at', today())->sum('total'),
            'week' => Invoice::where('type', 'purchase')->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('total'),
            'month' => Invoice::where('type', 'purchase')->whereMonth('created_at', now()->month)->sum('total'),
            'pending' => Invoice::where('type', 'purchase')->where('status', 'pending')->sum('total'),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $invoices->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'number' => $item->series . '-' . $item->correlative,
                        'name' => $item->supplier?->name ?? '-',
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
                    ['key' => 'name', 'label' => 'Proveedor', 'type' => 'text', 'class' => 'font-medium'],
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

        return view('modulos.finance.expenses.index', compact('invoices', 'counts', 'search', 'category', 'period', 'status'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|integer',
            'total' => 'required|numeric|min:0.01',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        try {
            $lastCorrelative = Invoice::where('type', 'purchase')->max('correlative') ?? 0;
            
            Invoice::create([
                'supplier_id' => $validated['supplier_id'],
                'series' => 'C001',
                'correlative' => str_pad($lastCorrelative + 1, 8, '0', STR_PAD_LEFT),
                'type' => 'purchase',
                'document_type' => 'purchase_invoice',
                'total' => $validated['total'],
                'category' => $validated['category'] ?? null,
                'description' => $validated['description'] ?? null,
                'status' => 'completed',
            ]);

            return redirect()->route('finance.expenses.index')
                ->with('success', 'Gasto registrado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al registrar: ' . $e->getMessage());
        }
    }
}

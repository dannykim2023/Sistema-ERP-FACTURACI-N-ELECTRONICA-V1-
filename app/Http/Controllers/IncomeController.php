<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Client;
use Illuminate\Http\Request;

class IncomeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $type = $request->get('type', '');
        $period = $request->get('period', 'month');
        $status = $request->get('status', '');

        $query = Invoice::with('client')->where('type', 'sale');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('series', 'like', "%{$search}%")
                  ->orWhere('correlative', 'like', "%{$search}%")
                  ->orWhereHas('client', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($type) {
            $query->where('document_type', $type);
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
            'today' => Invoice::where('type', 'sale')->whereDate('created_at', today())->sum('total'),
            'week' => Invoice::where('type', 'sale')->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('total'),
            'month' => Invoice::where('type', 'sale')->whereMonth('created_at', now()->month)->sum('total'),
            'pending' => Invoice::where('type', 'sale')->where('status', 'pending')->sum('total'),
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

        return view('modulos.finance.income.index', compact('invoices', 'counts', 'search', 'type', 'period', 'status'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|integer',
            'total' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
        ]);

        try {
            $lastCorrelative = Invoice::where('type', 'sale')->max('correlative') ?? 0;
            
            Invoice::create([
                'client_id' => $validated['client_id'],
                'series' => 'F001',
                'correlative' => str_pad($lastCorrelative + 1, 8, '0', STR_PAD_LEFT),
                'type' => 'sale',
                'document_type' => 'invoice',
                'total' => $validated['total'],
                'description' => $validated['description'] ?? null,
                'status' => 'completed',
            ]);

            return redirect()->route('finance.income.index')
                ->with('success', 'Ingreso registrado correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al registrar: ' . $e->getMessage());
        }
    }
}

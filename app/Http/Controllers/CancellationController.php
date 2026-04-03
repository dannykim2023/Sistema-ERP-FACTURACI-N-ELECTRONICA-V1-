<?php

namespace App\Http\Controllers;

use App\Models\Cancellation;
use Illuminate\Http\Request;

class CancellationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = Cancellation::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($dateFrom) {
            $query->whereDate('cancellation_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('cancellation_date', '<=', $dateTo);
        }

        $cancellations = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        $counts = [
            'total' => Cancellation::count(),
            'accepted' => Cancellation::where('status', 'accepted')->count(),
            'processing' => Cancellation::where('status', 'processing')->count(),
            'rejected' => Cancellation::where('status', 'rejected')->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $cancellations->map(function ($item) {
                    $docLabels = ['invoice' => 'Factura', 'boleta' => 'Boleta', 'note' => 'Nota'];
                    $statusColors = ['accepted' => 'success', 'processing' => 'warning', 'rejected' => 'danger'];
                    return [
                        'id' => $item->id,
                        'number' => $item->number ?? '-',
                        'name' => $docLabels[$item->document_type] ?? $item->document_type ?? '-',
                        'description' => $item->series ?? '-',
                        'stock' => $item->correlative_from ?? '-',
                        'price' => $item->cancellation_date ?? '-',
                        'status_badge' => ['text' => ucfirst($item->status), 'color' => $statusColors[$item->status] ?? 'secondary'],
                        'edit_url' => null,
                        'delete_url' => route('sales.cancellations.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-mono text-surface-600'],
                    ['key' => 'name', 'label' => 'Tipo Doc', 'type' => 'text', 'class' => 'font-medium'],
                    ['key' => 'description', 'label' => 'Serie', 'type' => 'text'],
                    ['key' => 'stock', 'label' => 'Desde', 'type' => 'text'],
                    ['key' => 'price', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $cancellations->currentPage(),
                    'last_page' => $cancellations->lastPage(),
                    'per_page' => $cancellations->perPage(),
                    'total' => $cancellations->total(),
                    'from' => $cancellations->firstItem(),
                    'to' => $cancellations->lastItem(),
                ],
            ]);
        }

        return view('modulos.sales.cancellations.index', compact('cancellations', 'counts', 'search', 'status', 'dateFrom', 'dateTo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_type' => 'required|string|max:10',
            'series' => 'required|string|max:10',
            'correlative_from' => 'required|string|max:20',
            'correlative_to' => 'required|string|max:20',
            'cancellation_date' => 'required|date',
            'reason' => 'required|string',
        ]);

        try {
            $lastNumber = Cancellation::where('status', '!=', 'rejected')->count() + 1;
            
            Cancellation::create([
                'number' => 'RA-' . str_pad($lastNumber, 5, '0', STR_PAD_LEFT),
                'document_type' => $validated['document_type'],
                'series' => $validated['series'],
                'correlative_from' => $validated['correlative_from'],
                'correlative_to' => $validated['correlative_to'],
                'cancellation_date' => $validated['cancellation_date'],
                'reason' => $validated['reason'],
                'status' => 'processing',
            ]);

            return redirect()->route('sales.cancellations.index')
                ->with('success', 'Comunicación de baja creada correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear: ' . $e->getMessage());
        }
    }

    public function destroy(Cancellation $cancellation)
    {
        try {
            $cancellation->delete();

            return redirect()->route('sales.cancellations.index')
                ->with('success', 'Comunicación de baja eliminada correctamente');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}

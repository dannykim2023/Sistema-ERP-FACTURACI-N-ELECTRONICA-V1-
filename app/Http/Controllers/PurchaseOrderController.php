<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\PurchaseOrder;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = PurchaseOrder::with('contact');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhereHas('contact', function ($c) use ($search) {
                      $c->where('name', 'like', "%{$search}%")
                        ->orWhere('document_number', 'like', "%{$search}%");
                  });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($dateFrom) {
            $query->whereDate('issue_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('issue_date', '<=', $dateTo);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $orders->map(function ($item) {
                    $statusColor = match($item->status) {
                        'aprobada', 'recibida' => 'success',
                        'cancelada' => 'danger',
                        default => 'warning'
                    };
                    return [
                        'id' => $item->id,
                        'number' => $item->number ?? '-',
                        'date' => $item->issue_date?->format('d/m/Y') ?? '-',
                        'client' => $item->contact?->name ?? '-',
                        'total' => 'S/ ' . number_format($item->total_amount ?? 0, 2),
                        'status_badge' => ['text' => ucfirst($item->status ?? 'pendiente'), 'color' => $statusColor],
                        'view_url' => null,
                        'edit_url' => null,
                        'delete_url' => null,
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-semibold text-primary-600'],
                    ['key' => 'date', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'client', 'label' => 'Proveedor', 'type' => 'text'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'text', 'class' => 'text-right font-semibold'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                    'from' => $orders->firstItem(),
                    'to' => $orders->lastItem(),
                ],
            ]);
        }

        $counts = [
            'pendiente' => PurchaseOrder::where('status', 'pendiente')->count(),
            'aprobada' => PurchaseOrder::where('status', 'aprobada')->count(),
            'recibida' => PurchaseOrder::where('status', 'recibida')->count(),
            'totalMonth' => PurchaseOrder::whereMonth('issue_date', now()->month)->sum('total_amount'),
        ];

        return view('modulos.purchases.orders.index', compact('orders', 'counts', 'search', 'status', 'dateFrom', 'dateTo'));
    }
}

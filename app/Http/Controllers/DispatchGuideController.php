<?php

namespace App\Http\Controllers;

use App\Models\DispatchGuide;
use App\Models\Invoice;
use App\Models\Contact;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DispatchGuideController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = DispatchGuide::with('contact');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('series', 'like', "%{$search}%")
                  ->orWhere('number', 'like', "%{$search}%")
                  ->orWhereHas('contact', function ($c) use ($search) {
                      $c->where('name', 'like', "%{$search}%");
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

        $guides = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $guides->map(function ($item) {
                    $statusColor = match($item->status) {
                        'accepted' => 'success',
                        'anulada' => 'danger',
                        default => 'warning'
                    };
                    return [
                        'id' => $item->id,
                        'number' => ($item->series ?? 'T001') . '-' . str_pad($item->number ?? $item->id, 5, '0', STR_PAD_LEFT),
                        'date' => $item->issue_date?->format('d/m/Y') ?? '-',
                        'client' => $item->contact?->name ?? '-',
                        'total' => '-',
                        'status_badge' => ['text' => ucfirst($item->status ?? 'pending'), 'color' => $statusColor],
                        'view_url' => route('sales.dispatch-guides.show', $item),
                        'edit_url' => null,
                        'delete_url' => route('sales.dispatch-guides.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-semibold text-primary-600'],
                    ['key' => 'date', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'client', 'label' => 'Cliente', 'type' => 'text'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'text', 'class' => 'text-right'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $guides->currentPage(),
                    'last_page' => $guides->lastPage(),
                    'per_page' => $guides->perPage(),
                    'total' => $guides->total(),
                    'from' => $guides->firstItem(),
                    'to' => $guides->lastItem(),
                ],
            ]);
        }

        $counts = [
            'total' => DispatchGuide::count(),
            'accepted' => DispatchGuide::where('status', 'accepted')->count(),
            'pending' => DispatchGuide::where('status', 'pending')->count(),
            'anulada' => DispatchGuide::where('status', 'anulada')->count(),
        ];

        return view('modulos.sales.dispatch-guides.index', compact('guides', 'counts', 'search', 'status', 'dateFrom', 'dateTo'));
    }

    public function create(Request $request)
    {
        $invoiceId = $request->query('invoice_id');
        $selectedInvoice = null;
        if ($invoiceId) {
            $selectedInvoice = Invoice::with(['contact', 'items.product'])->find($invoiceId);
        }

        $invoices = Invoice::with('contact')->orderBy('created_at', 'desc')->get();
        $contacts = Contact::where('type', 'cliente')->get();
        $products = Product::all();

        // Calcular siguiente número
        $count = DispatchGuide::count();
        $nextNumber = str_pad($count + 1, 5, '0', STR_PAD_LEFT);

        return view('modulos.sales.dispatch-guides.create', compact(
            'invoices', 
            'contacts', 
            'products', 
            'selectedInvoice', 
            'nextNumber'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'issue_date' => 'required|date',
            'transfer_start_date' => 'required|date',
            'reason_code' => 'required|string',
            'transport_mode' => 'required|string',
            'origin_address' => 'required|string',
            'destination_address' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.1',
        ]);

        try {
            DB::beginTransaction();

            $nextNumber = (DispatchGuide::max('id') ?? 0) + 1;

            $guide = DispatchGuide::create([
                'invoice_id' => $request->invoice_id,
                'contact_id' => $request->contact_id,
                'series' => 'T001',
                'number' => (int) $nextNumber,
                'issue_date' => $request->issue_date,
                'transfer_start_date' => $request->transfer_start_date,
                'reason_code' => $request->reason_code,
                'transport_mode' => $request->transport_mode,
                'transfer_modality' => $request->transfer_modality,
                'weight' => $request->weight ?? 0,
                'unit_of_measure' => $request->unit_of_measure ?? 'KGM',
                'packages_count' => $request->packages_count ?? 1,
                'origin_ubigeo' => $request->origin_ubigeo,
                'origin_address' => $request->origin_address,
                'destination_ubigeo' => $request->destination_ubigeo,
                'destination_address' => $request->destination_address,
                'carrier_document_type' => $request->carrier_document_type,
                'carrier_document_number' => $request->carrier_document_number,
                'carrier_name' => $request->carrier_name,
                'vehicle_plate' => $request->vehicle_plate,
                'driver_document_type' => $request->driver_document_type,
                'driver_document_number' => $request->driver_document_number,
                'driver_name' => $request->driver_name,
                'driver_license' => $request->driver_license,
                'status' => 'accepted',
                'notes' => $request->notes,
            ]);

            foreach ($request->items as $item) {
                $guide->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'name' => $item['name'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_of_measure' => $item['unit_of_measure'] ?? 'NIU',
                ]);
            }

            DB::commit();
            session()->flash('success', 'Guía de remisión creada correctamente');
            return response()->json(['success' => true, 'id' => $guide->id]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show(DispatchGuide $dispatchGuide)
    {
        $dispatchGuide->load(['contact', 'items', 'invoice']);
        return view('modulos.sales.dispatch-guides.show', compact('dispatchGuide'));
    }

    public function destroy(DispatchGuide $dispatchGuide)
    {
        $dispatchGuide->delete();
        return redirect()->route('sales.dispatch-guides.index')->with('success', 'Guía de remisión eliminada correctamente');
    }
}

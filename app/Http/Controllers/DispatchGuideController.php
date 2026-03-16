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
    public function index()
    {
        $guides = DispatchGuide::with('contact')->orderBy('created_at', 'desc')->get();
        return view('modulos.sales.dispatch-guides.index', compact('guides'));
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
        $lastGuide = DispatchGuide::where('series', 'T001')->orderBy('number', 'desc')->first();
        $nextNumber = $lastGuide ? $lastGuide->number + 1 : 1;
        $nextNumberFormatted = str_pad($nextNumber, 8, '0', STR_PAD_LEFT);

        return view('modulos.sales.dispatch-guides.create', compact(
            'invoices', 
            'contacts', 
            'products', 
            'selectedInvoice', 
            'nextNumberFormatted'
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

            $lastGuide = DispatchGuide::where('series', 'T001')->orderBy('number', 'desc')->first();
            $nextNumber = $lastGuide ? $lastGuide->number + 1 : 1;

            $guide = DispatchGuide::create([
                'invoice_id' => $request->invoice_id,
                'contact_id' => $request->contact_id,
                'series' => 'T001',
                'number' => $nextNumber,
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

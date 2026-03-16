<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;
use App\Models\Contact;
use App\Models\Product;
use App\Models\QuotationItem;

class QuotationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'todos');
        $search = $request->get('search', '');

        $query = Quotation::with('contact');

        if ($status !== 'todos') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhereHas('contact', function ($c) use ($search) {
                      $c->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $quotations = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('modulos.sales.quotes.index', compact('quotations', 'status', 'search'));
    }

    public function create()
    {
        $contacts = Contact::where('type', 'cliente')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        
        $lastQuotation = Quotation::orderBy('id', 'desc')->first();
        $nextNumber = $lastQuotation ? str_pad($lastQuotation->id + 1, 6, '0', STR_PAD_LEFT) : '000001';
        $number = 'COT-' . date('Ymd') . '-' . $nextNumber;

        return view('modulos.sales.quotes.create', compact('contacts', 'products', 'number'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'number' => 'required|string|unique:quotations,number',
            'contact_id' => 'required|exists:contacts,id',
            'date' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $item['subtotal'] = $item['quantity'] * $item['unit_price'];
            $subtotal += $item['subtotal'];
        }

        $tax = $subtotal * 0.18;
        $total = $subtotal + $tax;

        $quotation = Quotation::create([
            'number' => $validated['number'] ?? 'COT-' . date('Ymd') . '-' . str_pad(Quotation::count() + 1, 6, '0', STR_PAD_LEFT),
            'contact_id' => $validated['contact_id'],
            'date' => $validated['date'],
            'valid_until' => $validated['valid_until'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'status' => 'pendiente',
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($request->items as $item) {
            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'product_id' => $item['product_id'] ?? null,
                'name' => $item['name'] ?? null,
                'description' => $item['description'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        if ($request->expectsJson()) {
            session()->flash('success', 'Cotización #' . ($quotation->number) . ' creada correctamente');
            return response()->json([
                'message' => 'Cotización creada correctamente',
                'quotation' => $quotation
            ]);
        }

        return redirect()->route('sales.quotations.index')->with('success', 'Cotización creada correctamente');
    }

    public function show(Quotation $quotation)
    {
        $quotation->load('contact', 'items.product');
        return view('modulos.sales.quotes.show', compact('quotation'));
    }

    public function edit(Quotation $quotation)
    {
        $quotation->load('contact', 'items.product');
        
        $contacts = Contact::where('type', 'cliente')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        
        return view('modulos.sales.quotes.edit', compact('quotation', 'contacts', 'products'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'number' => 'required|string|unique:quotations,number,' . $quotation->id,
            'contact_id' => 'required|exists:contacts,id',
            'date' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:date',
            'notes' => 'nullable|string',
            'status' => 'nullable|in:pendiente,enviada,aceptada,rechazada,vencida',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        $tax = $subtotal * 0.18;
        $total = $subtotal + $tax;

        $quotation->update([
            'contact_id' => $validated['contact_id'],
            'date' => $validated['date'],
            'valid_until' => $validated['valid_until'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'status' => $validated['status'] ?? $quotation->status,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Reemplazar items
        $quotation->items()->delete();
        foreach ($request->items as $item) {
            QuotationItem::create([
                'quotation_id' => $quotation->id,
                'product_id' => $item['product_id'] ?? null,
                'name' => $item['name'] ?? null,
                'description' => $item['description'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        if ($request->expectsJson()) {
            session()->flash('success', 'Cotización #' . $quotation->number . ' actualizada correctamente');
            return response()->json(['message' => 'Cotización actualizada correctamente']);
        }

        return redirect()->route('sales.quotations.index')->with('success', 'Cotización actualizada correctamente');
    }

    public function destroy(Quotation $quotation)
    {
        $quotation->delete();
        
        if (request()->expectsJson()) {
            return response()->json(['message' => 'Cotización eliminada correctamente']);
        }

        return redirect()->route('sales.quotations.index')->with('success', 'Cotización eliminada correctamente');
    }

    public function convertToInvoice(Quotation $quotation)
    {
        // Solo permitir si esta aceptada o pendiente
        if (in_array($quotation->status, ['pendiente', 'enviada', 'aceptada'])) {
            $invoice = \App\Models\Invoice::create([
                'contact_id' => $quotation->contact_id,
                'type' => 'factura',
                'series' => 'F001',
                'number' => str_pad(\App\Models\Invoice::count() + 1, 8, '0', STR_PAD_LEFT),
                'issue_date' => now(),
                'status' => 'pendiente',
                'total_igv' => $quotation->tax,
                'total_amount' => $quotation->total,
            ]);

            foreach ($quotation->items as $item) {
                \App\Models\InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $item->product_id,
                    'name' => $item->name,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal' => $item->subtotal,
                ]);
            }

            $quotation->update(['status' => 'aceptada']);

            return redirect()->route('sales.quotations.index')->with('success', 'Factura generada correctamente desde la cotización');
        }

        return back()->with('error', 'No se puede facturar esta cotización en su estado actual');
    }
}
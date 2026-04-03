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
        $perPage = (int) $request->get('per_page', 10);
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

        $quotations = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $quotations->map(function ($item) {
                    $statusColor = match($item->status) {
                        'aceptada' => 'success',
                        'rechazada', 'vencida' => 'danger',
                        'enviada' => 'info',
                        default => 'warning'
                    };
                    return [
                        'id' => $item->id,
                        'number' => $item->number ?? '-',
                        'date' => $item->date?->format('d/m/Y') ?? '-',
                        'client' => $item->contact?->name ?? '-',
                        'total' => 'S/ ' . number_format($item->total ?? 0, 2),
                        'status_badge' => ['text' => ucfirst($item->status ?? 'pendiente'), 'color' => $statusColor],
                        'view_url' => route('sales.quotations.show', $item),
                        'edit_url' => route('sales.quotations.edit', $item),
                        'delete_url' => route('sales.quotations.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-semibold text-primary-600'],
                    ['key' => 'date', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'client', 'label' => 'Cliente', 'type' => 'text'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'text', 'class' => 'text-right font-semibold'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $quotations->currentPage(),
                    'last_page' => $quotations->lastPage(),
                    'per_page' => $quotations->perPage(),
                    'total' => $quotations->total(),
                    'from' => $quotations->firstItem(),
                    'to' => $quotations->lastItem(),
                ],
            ]);
        }

        return view('modulos.sales.quotes.index', compact('quotations', 'status', 'search'));
    }

    public function create()
    {
        $contacts = Contact::where('type', 'cliente')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        
        $nextNumber = str_pad((Quotation::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT);
        $number = $nextNumber;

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
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'nullable|string',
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
            'number' => $validated['number'] ?? 'COT-' . str_pad((Quotation::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT),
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

        $msg = 'Cotización #' . ($quotation->number) . ' creada correctamente';
        
        if ($request->expectsJson()) {
            $redirect = route('sales.quotations.index');
            if ($request->action === 'save_and_create') {
                $redirect = route('sales.quotations.create');
            }
            return response()->json([
                'success' => true,
                'message' => $msg,
                'redirect' => $redirect,
                'quotation' => $quotation
            ]);
        }

        if ($request->action === 'save_and_create') {
            return redirect()->route('sales.quotations.create')->with('success', $msg);
        }

        return redirect()->route('sales.quotations.index')->with('success', $msg);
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
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'nullable|string',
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
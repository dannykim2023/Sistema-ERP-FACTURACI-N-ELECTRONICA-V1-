<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Contact;
use App\Models\Product;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $status = $request->get('status', '');
        $type = $request->get('type', '');
        $search = $request->get('search', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = Invoice::with('contact');

        if ($status) {
            $query->where('status', $status);
        }

        if ($type) {
            $query->where('type', $type);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhere('series', 'like', "%{$search}%")
                  ->orWhereHas('contact', function ($c) use ($search) {
                      $c->where('name', 'like', "%{$search}%")
                        ->orWhere('document_number', 'like', "%{$search}%");
                  });
            });
        }

        if ($dateFrom) {
            $query->whereDate('issue_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('issue_date', '<=', $dateTo);
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $invoices->map(function ($inv) {
                    $statusColors = [
                        'pendiente' => ['text' => 'Pendiente', 'color' => 'warning'],
                        'pagado' => ['text' => 'Pagado', 'color' => 'success'],
                        'anulado' => ['text' => 'Anulado', 'color' => 'danger'],
                    ];
                    $statusInfo = $statusColors[$inv->status] ?? ['text' => ucfirst($inv->status), 'color' => 'default'];
                    return [
                        'id' => $inv->id,
                        'number' => $inv->series . '-' . str_pad($inv->number, 8, '0', STR_PAD_LEFT),
                        'type' => $inv->type === 'factura' ? 'Factura' : 'Boleta',
                        'date' => $inv->issue_date ? \Carbon\Carbon::parse($inv->issue_date)->format('d/m/Y') : '-',
                        'client' => $inv->contact?->name ?? '-',
                        'total' => 'S/ ' . number_format($inv->total_amount, 2),
                        'status_badge' => $statusInfo,
                        'view_url' => route('sales.invoices.show', $inv),
                        'edit_url' => route('sales.invoices.edit', $inv),
                        'delete_url' => route('sales.invoices.destroy', $inv),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-semibold text-primary-600'],
                    ['key' => 'type', 'label' => 'Tipo', 'type' => 'text'],
                    ['key' => 'date', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'client', 'label' => 'Cliente', 'type' => 'text'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'text', 'class' => 'text-right font-semibold'],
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

        return view('modulos.sales.invoices.index', compact('invoices', 'status', 'type', 'search', 'dateFrom', 'dateTo'));
    }

    public function create(Request $request)
    {
        $type = $request->query('type', 'factura');
        $prefix = $type === 'boleta' ? 'B001' : 'F001';
        $count = Invoice::where('type', $type)->max('id') ?? 0;
        $nextNumber = str_pad($count + 1, 5, '0', STR_PAD_LEFT);
        
        $contacts = Contact::where('type', 'cliente')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        
        $salesNoteId = $request->query('sales_note_id');
        $linkedSalesNote = null;
        if ($salesNoteId) {
            $linkedSalesNote = \App\Models\SalesNote::with(['contact', 'items.product'])->find($salesNoteId);
        }

        return view('modulos.sales.invoices.create', compact('nextNumber', 'contacts', 'products', 'linkedSalesNote', 'type', 'prefix'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sales_note_id' => 'nullable|exists:sales_notes,id',
            'contact_id' => 'required|exists:contacts,id',
            'type' => 'required|in:factura,boleta',
            'number' => 'required|string', // Aquí viene Serie-Número ej: F001-00000001
            'issue_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Separar serie y número
        $fullNumber = $validated['number'];
        $parts = explode('-', $fullNumber);
        $series = $parts[0] ?? ($validated['type'] == 'factura' ? 'F001' : 'B001');
        $number = !empty($parts[1]) ? $parts[1] : str_pad((Invoice::max('id') ?? 0) + 1, 5, '0', STR_PAD_LEFT);

        $total_igv = 0;
        $total_amount = 0;

        foreach ($validated['items'] as $item) {
            $subtotal = $item['quantity'] * $item['unit_price'];
            $total_amount += $subtotal;
            $total_igv += $subtotal * 0.18;
        }

        $invoice = Invoice::create([
            'contact_id' => $validated['contact_id'],
            'type' => $validated['type'],
            'series' => $series,
            'number' => $number,
            'issue_date' => $validated['issue_date'],
            'status' => 'pendiente',
            'total_igv' => $total_igv,
            'total_amount' => $total_amount,
        ]);

        if (isset($validated['sales_note_id'])) {
            $salesNote = \App\Models\SalesNote::find($validated['sales_note_id']);
            if ($salesNote) {
                $salesNote->update([
                    'status' => 'convertida',
                    'invoice_id' => $invoice->id,
                ]);
            }
        }

        foreach ($request->items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $item['product_id'] ?? null,
                'name' => $item['name'] ?? null,
                'description' => $item['description'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);

            // Reducir stock sólo si no viene de una nota de venta (porque la nota de venta ya lo descontó)
            if (!isset($validated['sales_note_id']) && isset($item['product_id'])) {
                $product = Product::find($item['product_id']);
                if ($product && $product->type === 'producto') {
                    $product->decrement('stock', $item['quantity']);
                }
            }
        }

        if ($request->has('payments') && is_array($request->payments)) {
            foreach ($request->payments as $payment) {
                if (isset($payment['amount']) && $payment['amount'] > 0) {
                    $invoice->payments()->create([
                        'contact_id' => $validated['contact_id'],
                        'amount' => $payment['amount'],
                        'payment_date' => $validated['issue_date'],
                        'payment_method' => $payment['method'] ?? 'efectivo',
                        'reference' => $payment['reference'] ?? null,
                    ]);
                }
            }
        }

        $msg = ucfirst($invoice->type) . ' ' . $invoice->series . '-' . $invoice->number . ' registrada correctamente';
        
        if ($request->expectsJson()) {
            $redirect = route('sales.invoices.index');
            if ($request->action === 'save_and_create') {
                $redirect = route('sales.invoices.create');
            }
            return response()->json([
                'success' => true, 
                'message' => $msg,
                'redirect' => $redirect
            ]);
        }

        if ($request->action === 'save_and_create') {
            return redirect()->route('sales.invoices.create')->with('success', $msg);
        }

        return redirect()->route('sales.invoices.index')->with('success', $msg);
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('contact', 'items.product', 'payments');
        return view('modulos.sales.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load('contact', 'items.product');
        
        $contacts = Contact::where('type', 'cliente')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('modulos.sales.invoices.edit', compact('invoice', 'contacts', 'products'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'type' => 'required|in:factura,boleta',
            'issue_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $total_igv = 0;
        $total_amount = 0;

        foreach ($validated['items'] as $item) {
            $subtotal = $item['quantity'] * $item['unit_price'];
            $total_amount += $subtotal;
            $total_igv += $subtotal * 0.18;
        }

        // Restaurar stock de los items antiguos antes de borrarlos
        foreach ($invoice->items as $oldItem) {
            if ($oldItem->product_id && $oldItem->product->type === 'producto') {
                $oldItem->product->increment('stock', $oldItem->quantity);
            }
        }

        $invoice->update([
            'contact_id' => $validated['contact_id'],
            'type' => $validated['type'],
            'issue_date' => $validated['issue_date'],
            'total_igv' => $total_igv,
            'total_amount' => $total_amount,
            'status' => $request->status ?? $invoice->status,
        ]);

        // Reemplazar items y quitar stock nuevo
        $invoice->items()->delete();
        foreach ($request->items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $item['product_id'] ?? null,
                'name' => $item['name'] ?? null,
                'description' => $item['description'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);

            if (isset($item['product_id'])) {
                $product = Product::find($item['product_id']);
                if ($product && $product->type === 'producto') {
                    $product->decrement('stock', $item['quantity']);
                }
            }
        }

        if ($request->expectsJson()) {
            session()->flash('success', 'Comprobante actualizado correctamente');
            return response()->json(['success' => true]);
        }

        return redirect()->route('sales.invoices.index')->with('success', 'Comprobante actualizado correctamente');
    }

    public function destroy(Invoice $invoice)
    {
        // Restaurar stock al eliminar
        foreach ($invoice->items as $item) {
            if ($item->product_id && $item->product && $item->product->type === 'producto') {
                $item->product->increment('stock', $item->quantity);
            }
        }

        $invoice->delete();
        
        if (request()->expectsJson()) {
            return response()->json(['message' => 'Comprobante eliminado correctamente']);
        }

        return redirect()->route('sales.invoices.index')->with('success', 'Comprobante eliminado correctamente');
    }
}

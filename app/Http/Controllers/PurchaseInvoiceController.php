<?php

namespace App\Http\Controllers;

use App\Models\PurchaseInvoice;
use App\Models\Contact;
use App\Models\Product;
use Illuminate\Http\Request;

class PurchaseInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = PurchaseInvoice::with(['contact', 'payments']);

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

        $invoices = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $invoices->map(function ($item) {
                    $statusColor = match($item->status) {
                        'pagada' => 'success',
                        'anulada' => 'danger',
                        default => 'warning'
                    };
                    $totalPaid = $item->payments->sum('amount') ?? 0;
                    return [
                        'id' => $item->id,
                        'number' => $item->number ?? '-',
                        'date' => $item->issue_date?->format('d/m/Y') ?? '-',
                        'due_date' => $item->due_date?->format('d/m/Y') ?? '-',
                        'client' => $item->contact?->name ?? '-',
                        'total' => 'S/ ' . number_format($item->total_amount ?? 0, 2),
                        'total_paid' => 'S/ ' . number_format($totalPaid, 2),
                        'balance' => 'S/ ' . number_format(($item->total_amount ?? 0) - $totalPaid, 2),
                        'status_badge' => ['text' => ucfirst($item->status ?? 'pendiente'), 'color' => $statusColor],
                        'view_url' => route('purchases.purchase-invoices.show', $item),
                        'edit_url' => route('purchases.purchase-invoices.edit', $item),
                        'delete_url' => route('purchases.purchase-invoices.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-semibold text-primary-600'],
                    ['key' => 'date', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'client', 'label' => 'Proveedor', 'type' => 'text'],
                    ['key' => 'due_date', 'label' => 'Vencimiento', 'type' => 'text'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'text', 'class' => 'text-right font-semibold'],
                    ['key' => 'total_paid', 'label' => 'Pagado', 'type' => 'text', 'class' => 'text-right'],
                    ['key' => 'balance', 'label' => 'Por Pagar', 'type' => 'text', 'class' => 'text-right font-semibold'],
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

        $counts = [
            'total' => PurchaseInvoice::count(),
            'pagadas' => PurchaseInvoice::where('status', 'pagada')->count(),
            'pendientes' => PurchaseInvoice::where('status', 'pendiente')->count(),
            'anuladas' => PurchaseInvoice::where('status', 'anulada')->count(),
        ];

        return view('modulos.purchases.bills.index', compact('invoices', 'counts', 'search', 'status', 'dateFrom', 'dateTo'));
    }

    public function create()
    {
        $contacts = Contact::where('type', 'proveedor')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('modulos.purchases.bills.create', compact('contacts', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'serie' => 'required|string|max:10',
            'number' => 'required|string|max:10',
            'issue_date' => 'required|date|before_or_equal:today',
            'due_date' => 'sometimes|nullable|date|after_or_equal:issue_date',
            'subtotal' => 'required|numeric|min:0',
            'total_igv' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0.01',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payments' => 'nullable|array',
        ]);

        $fullNumber = $validated['serie'] . '-' . $validated['number'];

        if (PurchaseInvoice::where('number', $fullNumber)->exists()) {
            return response()->json([
                'message' => 'El número de comprobante ya existe: ' . $fullNumber
            ], 422);
        }

        $invoice = PurchaseInvoice::create([
            'contact_id' => $validated['contact_id'],
            'serie' => $validated['serie'],
            'number' => $fullNumber,
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'] ?: null,
            'total_amount' => $validated['total_amount'],
        ]);

        foreach ($request->items as $item) {
            $invoice->items()->create([
                'product_id' => $item['product_id'] ?? null,
                'name' => $item['name'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        if ($request->has('payments') && is_array($request->payments)) {
            $paymentCount = 1;
            foreach ($request->payments as $paymentData) {
                if (!empty($paymentData['amount'])) {
                    $paymentNumber = 'PP-' . str_pad($paymentCount, 5, '0', STR_PAD_LEFT);
                    $invoice->payments()->create([
                        'contact_id' => $validated['contact_id'],
                        'number' => $paymentNumber,
                        'payment_date' => $paymentData['date'] ?? $validated['issue_date'],
                        'amount' => $paymentData['amount'],
                        'payment_method' => $paymentData['method'] ?? 'efectivo',
                        'transaction_number' => $paymentData['reference'] ?? null,
                        'payment_type' => 'supplier',
                        'concept_type' => 'factura',
                    ]);
                    $paymentCount++;
                }
            }
        }

        $invoice->refresh();
        $totalPaid = $invoice->payments()->sum('amount');
        $invoice->update(['status' => $totalPaid >= $invoice->total_amount ? 'pagada' : 'pendiente']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Factura de compra creada correctamente',
                'invoice' => $invoice
            ]);
        }

        return redirect()->route('purchases.purchase-invoices.index')->with('success', 'Factura creada correctamente');
    }

    public function show(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->load('contact', 'items');
        return view('modulos.purchases.bills.show', compact('purchaseInvoice'));
    }

    public function edit(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->load('contact', 'items.product');
        $contacts = Contact::where('type', 'proveedor')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        
        return view('modulos.purchases.bills.edit', compact('purchaseInvoice', 'contacts', 'products'));
    }

    public function update(Request $request, PurchaseInvoice $purchaseInvoice)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'serie' => 'required|string|max:10',
            'number' => 'required|string|max:10',
            'issue_date' => 'required|date|before_or_equal:today',
            'due_date' => 'nullable|date|after_or_equal:issue_date',
            'subtotal' => 'required|numeric|min:0',
            'total_igv' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0.01',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'payments' => 'nullable|array',
        ]);

        $serie = $validated['serie'];
        $numero = $validated['number'];

        if (str_starts_with($numero, $serie . '-')) {
            $numero = substr($numero, strlen($serie) + 1);
        }

        $fullNumber = $serie . '-' . $numero;

        if ($fullNumber !== $purchaseInvoice->number && PurchaseInvoice::where('number', $fullNumber)->exists()) {
            return response()->json([
                'message' => 'El número de comprobante ya existe: ' . $fullNumber
            ], 422);
        }

        $purchaseInvoice->update([
            'contact_id' => $validated['contact_id'],
            'serie' => $validated['serie'],
            'number' => $fullNumber,
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'] ?: null,
            'total_amount' => $validated['total_amount'],
        ]);

        $purchaseInvoice->items()->delete();
        foreach ($request->items as $item) {
            $purchaseInvoice->items()->create([
                'product_id' => $item['product_id'] ?? null,
                'name' => $item['name'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        $purchaseInvoice->payments()->delete();
        if ($request->has('payments') && is_array($request->payments)) {
            $paymentCount = 1;
            foreach ($request->payments as $paymentData) {
                if (!empty($paymentData['amount'])) {
                    $paymentNumber = 'PP-' . str_pad($paymentCount, 5, '0', STR_PAD_LEFT);
                    $purchaseInvoice->payments()->create([
                        'contact_id' => $validated['contact_id'],
                        'number' => $paymentNumber,
                        'payment_date' => $paymentData['date'] ?? $validated['issue_date'],
                        'amount' => $paymentData['amount'],
                        'payment_method' => $paymentData['method'] ?? 'efectivo',
                        'transaction_number' => $paymentData['reference'] ?? null,
                        'payment_type' => 'supplier',
                        'concept_type' => 'factura',
                    ]);
                    $paymentCount++;
                }
            }
        }

        $purchaseInvoice->refresh();
        $totalPaid = $purchaseInvoice->payments()->sum('amount');
        $purchaseInvoice->update(['status' => $totalPaid >= $purchaseInvoice->total_amount ? 'pagada' : 'pendiente']);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Factura actualizada correctamente']);
        }

        return redirect()->route('purchases.purchase-invoices.index')->with('success', 'Factura actualizada correctamente');
    }

    public function destroy(PurchaseInvoice $purchaseInvoice)
    {
        $purchaseInvoice->delete();
        
        if (request()->expectsJson()) {
            return response()->json(['message' => 'Factura eliminada correctamente']);
        }

        return redirect()->route('purchases.purchase-invoices.index')->with('success', 'Factura eliminada correctamente');
    }

    public function pending()
    {
        $invoices = PurchaseInvoice::with(['contact', 'items'])
            ->where('status', 'pendiente')
            ->where('total_amount', '>', 0)
            ->get()
            ->map(function ($invoice) {
                return [
                    'id' => $invoice->id,
                    'contact_id' => $invoice->contact_id,
                    'number' => $invoice->number,
                    'contact_name' => $invoice->contact->name,
                    'issue_date' => $invoice->issue_date->format('Y-m-d'),
                    'due_date' => $invoice->due_date?->format('Y-m-d'),
                    'subtotal' => number_format($invoice->total_amount / 1.18, 2, '.', ''),
                    'igv' => number_format($invoice->total_amount - ($invoice->total_amount / 1.18), 2, '.', ''),
                    'total_amount' => number_format($invoice->total_amount, 2, '.', ''),
                    'currency' => 'PEN',
                    'items_count' => $invoice->items->count(),
                    'status' => $invoice->status,
                ];
            });

        return response()->json($invoices);
    }
}

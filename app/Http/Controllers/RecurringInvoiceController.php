<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Product;
use App\Models\RecurringInvoice;
use App\Models\RecurringInvoiceItem;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RecurringInvoiceController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $status = $request->get('status', '');
        $search = $request->get('search', '');

        $query = RecurringInvoice::with('contact');

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('contact', function ($c) use ($search) {
                $c->where('name', 'like', "%{$search}%")
                  ->orWhere('document_number', 'like', "%{$search}%");
            });
        }

        $recurringInvoices = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $recurringInvoices->map(function ($item) {
                    $statusColor = $item->status === 'active' ? 'success' : 'warning';
                    return [
                        'id' => $item->id,
                        'number' => str_pad($item->id, 4, '0', STR_PAD_LEFT),
                        'date' => $item->start_date?->format('d/m/Y') ?? '-',
                        'client' => $item->contact?->name ?? '-',
                        'total' => 'S/ ' . number_format($item->total_amount ?? 0, 2),
                        'status_badge' => ['text' => ucfirst($item->status ?? 'active'), 'color' => $statusColor],
                        'view_url' => route('sales.recurring.show', $item),
                        'edit_url' => route('sales.recurring.edit', $item),
                        'delete_url' => route('sales.recurring.destroy', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-semibold text-primary-600'],
                    ['key' => 'date', 'label' => 'Inicio', 'type' => 'text'],
                    ['key' => 'client', 'label' => 'Cliente', 'type' => 'text'],
                    ['key' => 'total', 'label' => 'Total', 'type' => 'text', 'class' => 'text-right font-semibold'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $recurringInvoices->currentPage(),
                    'last_page' => $recurringInvoices->lastPage(),
                    'per_page' => $recurringInvoices->perPage(),
                    'total' => $recurringInvoices->total(),
                    'from' => $recurringInvoices->firstItem(),
                    'to' => $recurringInvoices->lastItem(),
                ],
            ]);
        }
        
        $counts = [
            'active' => RecurringInvoice::where('status', 'active')->count(),
            'paused' => RecurringInvoice::where('status', 'paused')->count(),
            'monthly_total' => RecurringInvoice::where('status', 'active')->sum('total_amount'),
        ];

        return view('modulos.sales.recurring.index', compact('recurringInvoices', 'counts', 'status', 'search'));
    }

    public function create()
    {
        $contacts = Contact::where('type', 'cliente')->get();
        $products = Product::all();
        $number = str_pad((RecurringInvoice::max('id') ?? 0) + 1, 4, '0', STR_PAD_LEFT);
        
        return view('modulos.sales.recurring.create', compact('contacts', 'products', 'number'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'type' => 'required|string',
            'frequency' => 'required|string',
            'start_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'required|string',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $recurringInvoice = RecurringInvoice::create([
            'contact_id' => $validated['contact_id'],
            'type' => $validated['type'],
            'frequency' => $validated['frequency'],
            'start_date' => $validated['start_date'],
            'next_issue_date' => $validated['start_date'],
            'status' => 'active',
            'notes' => $validated['notes'] ?? null,
            'total_igv' => $request->total_igv ?? 0,
            'total_amount' => $request->total_amount ?? 0,
        ]);

        foreach ($validated['items'] as $item) {
            RecurringInvoiceItem::create([
                'recurring_invoice_id' => $recurringInvoice->id,
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function edit(RecurringInvoice $recurringInvoice)
    {
        $recurringInvoice->load('contact', 'items.product');
        $contacts = Contact::where('type', 'cliente')->get();
        $products = Product::all();
        
        // Formatear items para el componente
        $initialData = [
            'id' => $recurringInvoice->id,
            'number' => str_pad($recurringInvoice->id, 4, '0', STR_PAD_LEFT),
            'type' => $recurringInvoice->type,
            'contact_id' => $recurringInvoice->contact_id,
            'contact' => $recurringInvoice->contact,
            'notes' => $recurringInvoice->notes,
            'frequency' => $recurringInvoice->frequency,
            'start_date' => $recurringInvoice->start_date->format('Y-m-d'),
            'issue_date' => $recurringInvoice->start_date->format('Y-m-d'), // Para el componente
            'items' => $recurringInvoice->items->map(function($item) {
                return [
                    'product_id' => $item->product_id,
                    'name' => $item->name,
                    'description' => $item->description,
                    'quantity' => (float)$item->quantity,
                    'unit_price' => (float)$item->unit_price,
                    'qty' => (float)$item->quantity, // Para el componente
                    'price' => (float)$item->unit_price, // Para el componente
                    'product' => $item->product
                ];
            })
        ];

        return view('modulos.sales.recurring.edit', compact('recurringInvoice', 'contacts', 'products', 'initialData'));
    }

    public function update(Request $request, RecurringInvoice $recurringInvoice)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'type' => 'required|string',
            'frequency' => 'required|string',
            'start_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'nullable|exists:products,id',
            'items.*.name' => 'required|string',
            'items.*.description' => 'nullable|string',
            'items.*.quantity' => 'required|numeric|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $recurringInvoice->update([
            'contact_id' => $validated['contact_id'],
            'type' => $validated['type'],
            'frequency' => $validated['frequency'],
            'start_date' => $validated['start_date'],
            'notes' => $validated['notes'] ?? null,
            'total_igv' => $request->total_igv ?? 0,
            'total_amount' => $request->total_amount ?? 0,
        ]);

        $recurringInvoice->items()->delete();

        foreach ($validated['items'] as $item) {
            RecurringInvoiceItem::create([
                'recurring_invoice_id' => $recurringInvoice->id,
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $item['quantity'] * $item['unit_price'],
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function destroy(RecurringInvoice $recurringInvoice)
    {
        $recurringInvoice->delete();
        return redirect()->route('sales.recurring.index')->with('success', 'Factura recurrente eliminada');
    }

    public function toggleStatus(RecurringInvoice $recurringInvoice)
    {
        $recurringInvoice->status = $recurringInvoice->status === 'active' ? 'paused' : 'active';
        $recurringInvoice->save();
        
        return back()->with('success', 'Estado actualizado correctamente');
    }
}

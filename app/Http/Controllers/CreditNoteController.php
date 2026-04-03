<?php

namespace App\Http\Controllers;

use App\Models\CreditNote;
use App\Models\Invoice;
use App\Models\Contact;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreditNoteController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = CreditNote::with(['invoice.contact']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('series', 'like', "%{$search}%")
                  ->orWhere('number', 'like', "%{$search}%")
                  ->orWhereHas('invoice.contact', function ($c) use ($search) {
                      $c->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($dateFrom) {
            $query->whereDate('issue_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('issue_date', '<=', $dateTo);
        }

        $notes = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $notes->map(function ($item) {
                    $statusColor = $item->status === 'accepted' ? 'success' : 'warning';
                    return [
                        'id' => $item->id,
                        'number' => ($item->series ?? 'NC01') . '-' . str_pad($item->number ?? $item->id, 8, '0', STR_PAD_LEFT),
                        'date' => $item->issue_date?->format('d/m/Y') ?? '-',
                        'client' => $item->invoice?->contact?->name ?? '-',
                        'total' => 'S/ ' . number_format($item->total_amount ?? 0, 2),
                        'status_badge' => ['text' => ucfirst($item->status ?? 'pending'), 'color' => $statusColor],
                        'view_url' => route('sales.credit-notes.show', $item),
                        'edit_url' => null,
                        'delete_url' => route('sales.credit-notes.destroy', $item),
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
                    'current_page' => $notes->currentPage(),
                    'last_page' => $notes->lastPage(),
                    'per_page' => $notes->perPage(),
                    'total' => $notes->total(),
                    'from' => $notes->firstItem(),
                    'to' => $notes->lastItem(),
                ],
            ]);
        }

        $counts = [
            'total' => CreditNote::count(),
            'accepted' => CreditNote::where('status', 'accepted')->count(),
            'pending' => CreditNote::where('status', 'pending')->count(),
            'total_amount' => CreditNote::sum('total_amount'),
        ];

        return view('modulos.sales.credit-notes.index', compact('notes', 'counts', 'search', 'dateFrom', 'dateTo'));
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
        $lastNote = CreditNote::where('series', 'NC01')->orderBy('number', 'desc')->first();
        $nextNumber = $lastNote ? $lastNote->number + 1 : 1;
        $nextNumberFormatted = str_pad($nextNumber, 8, '0', STR_PAD_LEFT);
        
        // Motivos SUNAT
        $reasons = [
            '01' => 'Anulación de la operación',
            '02' => 'Anulación por error en el RUC',
            '03' => 'Corrección por error en la descripción',
            '04' => 'Descuento global',
            '05' => 'Descuento por ítem',
            '06' => 'Devolución total',
            '07' => 'Devolución por ítem',
            '08' => 'Bonificación',
            '09' => 'Disminución en el valor',
            '10' => 'Otros Conceptos',
        ];

        return view('modulos.sales.credit-notes.create', compact('invoices', 'contacts', 'products', 'reasons', 'selectedInvoice', 'nextNumberFormatted'));
    }

    public function store(Request $request)
    {
        if ($request->has('extraData')) {
            $extra = $request->get('extraData');
            unset($extra['contact_id'], $extra['items'], $extra['type'], $extra['number'], $extra['contact']);
            $request->merge($extra);
        }

        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'reason_code' => 'required|string',
            'issue_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $invoice = Invoice::findOrFail($validated['invoice_id']);
            
            // Determinar serie correlativa
            $lastNote = CreditNote::where('series', 'NC01')->orderBy('number', 'desc')->first();
            $nextNumber = $lastNote ? $lastNote->number + 1 : 1;

            $total_igv = 0;
            $total_amount = 0;

            // Recalcular totales desde los items enviados
            foreach ($request->items as $item) {
                $qty = $item['qty'] ?? $item['quantity'] ?? 0;
                $price = $item['price'] ?? $item['unit_price'] ?? 0;
                $subtotal = $qty * $price;
                $total_amount += $subtotal;
            }
            
            $total_igv = $total_amount * 0.18;

            $extraData = $request->extraData ?? [];
            $hasRefund = $request->has_refund ?? $extraData['has_refund'] ?? false;

            $creditNote = CreditNote::create([
                'invoice_id' => $invoice->id,
                'series' => 'NC01',
                'number' => $nextNumber,
                'reason_code' => $request->reason_code ?? $extraData['reason_code'] ?? $validated['reason_code'],
                'reason_description' => $request->reason_description ?? ($reasons[$validated['reason_code']] ?? ''),
                'issue_date' => $request->issue_date ?? $extraData['issue_date'] ?? $validated['issue_date'],
                'total_igv' => $total_igv,
                'total_amount' => $total_amount,
                'status' => 'accepted',
                // Campos de devolución
                'refund_amount' => $hasRefund ? ($request->refund_amount ?? $extraData['refund_amount'] ?? 0) : 0,
                'refund_method' => $hasRefund ? ($request->refund_method ?? $extraData['refund_method'] ?? null) : null,
                'refund_reference' => $hasRefund ? ($request->refund_reference ?? $extraData['refund_reference'] ?? null) : null,
            ]);

            foreach ($request->items as $item) {
                $qty = $item['qty'] ?? $item['quantity'] ?? 0;
                $price = $item['price'] ?? $item['unit_price'] ?? 0;
                
                $creditNote->items()->create([
                    'product_id' => $item['product_id'] ?? null,
                    'name' => $item['name'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'subtotal' => $qty * $price,
                ]);
            }

            // Si el motivo es anulación total o devolución total, marcamos la factura
            $reasonCode = $request->reason_code ?? $extraData['reason_code'] ?? $validated['reason_code'];
            if (in_array($reasonCode, ['01', '02', '06'])) {
                $invoice->update(['status' => 'anulada']);
            }

            DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show(CreditNote $creditNote)
    {
        $creditNote->load(['invoice.contact', 'items']);
        return view('modulos.sales.credit-notes.show', compact('creditNote'));
    }

    public function destroy(CreditNote $creditNote)
    {
        try {
            DB::beginTransaction();
            
            // Si anulamos la nota de crédito, la factura original podría volver a estar pagada/pendiente?
            // Depende del flujo, por ahora solo eliminamos
            $creditNote->delete();
            
            DB::commit();
            return redirect()->route('sales.credit-notes.index')->with('success', 'Nota de crédito eliminada correctamente');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al eliminar: ' . $e->getMessage());
        }
    }
}

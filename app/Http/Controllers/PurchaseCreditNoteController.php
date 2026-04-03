<?php

namespace App\Http\Controllers;

use App\Models\PurchaseCreditNote;
use App\Models\PurchaseCreditNoteItem;
use App\Models\PurchaseInvoice;
use App\Models\Contact;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseCreditNoteController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = PurchaseCreditNote::with(['contact', 'purchaseInvoice']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhere('series', 'like', "%{$search}%")
                  ->orWhereHas('contact', function ($c) use ($search) {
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

        $creditNotes = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $creditNotes->map(function ($item) {
                    $statusColor = $item->status === 'accepted' ? 'success' : 'danger';
                    return [
                        'id' => $item->id,
                        'number' => ($item->series ?? 'NC') . '-' . str_pad($item->number ?? $item->id, 8, '0', STR_PAD_LEFT),
                        'date' => $item->issue_date?->format('d/m/Y') ?? '-',
                        'client' => $item->contact?->name ?? '-',
                        'total' => 'S/ ' . number_format($item->total_amount ?? 0, 2),
                        'status_badge' => ['text' => $item->status === 'accepted' ? 'Aceptada' : 'Anulada', 'color' => $statusColor],
                        'view_url' => route('purchases.credit-notes.show', $item),
                        'edit_url' => null,
                        'delete_url' => $item->status === 'accepted' ? route('purchases.credit-notes.destroy', $item) : null,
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
                    'current_page' => $creditNotes->currentPage(),
                    'last_page' => $creditNotes->lastPage(),
                    'per_page' => $creditNotes->perPage(),
                    'total' => $creditNotes->total(),
                    'from' => $creditNotes->firstItem(),
                    'to' => $creditNotes->lastItem(),
                ],
            ]);
        }

        return view('modulos.purchases.credit-notes.index', compact('creditNotes', 'search', 'dateFrom', 'dateTo'));
    }

    public function create(Request $request)
    {
        $selectedInvoiceId = $request->query('purchase_invoice_id');
        $selectedInvoice = null;

        if ($selectedInvoiceId) {
            $selectedInvoice = PurchaseInvoice::with(['contact', 'items'])->find($selectedInvoiceId);
        }

        $invoices = PurchaseInvoice::with('contact')->where('status', '!=', 'voided')->orderBy('id', 'desc')->get();
        $contacts = Contact::where('type', 'proveedor')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();
        
        $lastNote = PurchaseCreditNote::latest('id')->first();
        $nextNumber = $lastNote ? $lastNote->number + 1 : 1;
        $nextNumberFormatted = 'NC01-' . str_pad($nextNumber, 8, '0', STR_PAD_LEFT);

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
            '10' => 'Otros Conceptos'
        ];

        return view('modulos.purchases.credit-notes.create', compact('invoices', 'selectedInvoice', 'contacts', 'products', 'nextNumberFormatted', 'reasons'));
    }

    public function store(Request $request)
    {
        if ($request->has('extraData')) {
            $extra = $request->get('extraData');
            unset($extra['contact_id'], $extra['items'], $extra['type'], $extra['number'], $extra['contact']);
            $request->merge($extra);
        }

        $validated = $request->validate([
            'purchase_invoice_id' => 'nullable|exists:purchase_invoices,id',
            'contact_id' => 'required|exists:contacts,id',
            'number' => 'required|string',
            'reason_code' => 'required|string',
            'issue_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'has_refund' => 'nullable|boolean',
            'refund_amount' => 'nullable|numeric|min:0',
            'refund_method' => 'nullable|string',
            'refund_reference' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $itemsData = [];

            foreach ($validated['items'] as $item) {
                $subtotal = $item['quantity'] * $item['unit_price'];
                // Notacredito ignores discount/tax logic from generic form if it's simplified
                $totalAmount += $subtotal;
                
                $itemsData[] = [
                    'product_id' => $item['product_id'] ?? null,
                    'name' => $item['name'],
                    'description' => $item['description'] ?? null,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal,
                ];
            }

            $totalIgv = $totalAmount - ($totalAmount / 1.18);

            // Split series and number
            $numberParts = explode('-', $validated['number']);
            $series = $numberParts[0] ?? 'NC01';
            $number = isset($numberParts[1]) ? (int) $numberParts[1] : 1;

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
                '10' => 'Otros Conceptos'
            ];
            $reasonDescription = $reasons[$validated['reason_code']] ?? 'Otros Conceptos';

            $creditNote = PurchaseCreditNote::create([
                'purchase_invoice_id' => $validated['purchase_invoice_id'] ?? null,
                'contact_id' => $validated['contact_id'],
                'series' => $series,
                'number' => $number,
                'reason_code' => $validated['reason_code'],
                'reason_description' => $reasonDescription,
                'issue_date' => $validated['issue_date'],
                'total_igv' => $totalIgv,
                'total_amount' => $totalAmount,
                'status' => 'accepted',
                'refund_amount' => $validated['has_refund'] ? ($validated['refund_amount'] ?? $totalAmount) : 0,
                'refund_method' => $validated['has_refund'] ? $validated['refund_method'] : null,
                'refund_reference' => $validated['has_refund'] ? $validated['refund_reference'] : null,
            ]);

            foreach ($itemsData as $itemData) {
                $creditNote->items()->create($itemData);
            }

            // Optional: refund logic if cashbox/bank module accepts it
            if ($validated['has_refund'] && $creditNote->refund_amount > 0) {
                \App\Models\Payment::create([
                    'contact_id' => $validated['contact_id'],
                    'number' => 'REF-' . str_pad($creditNote->id, 5, '0', STR_PAD_LEFT),
                    'payment_date' => $validated['issue_date'],
                    'amount' => $creditNote->refund_amount,
                    'payment_method' => $validated['refund_method'] ?? 'efectivo',
                    'transaction_number' => $validated['refund_reference'],
                    'notes' => 'Devolución de proveedor por Nota de Crédito ' . $validated['number'],
                    'payment_type' => 'received', // Because supplier gave us money back
                    'concept_type' => 'otros',
                    'payable_type' => PurchaseCreditNote::class,
                    'payable_id' => $creditNote->id,
                ]);
            }

            if (!empty($validated['purchase_invoice_id'])) {
                $purchaseInvoice = PurchaseInvoice::find($validated['purchase_invoice_id']);
                if ($purchaseInvoice && $purchaseInvoice->total_amount <= $totalAmount) {
                    $purchaseInvoice->update(['status' => 'voided']); // Or 'paid' depending on standard
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Nota de crédito registrada correctamente',
                'redirect' => route('purchases.credit-notes.index')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error creating purchase credit note: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar la nota de crédito: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(PurchaseCreditNote $purchaseCreditNote)
    {
        $purchaseCreditNote->load(['contact', 'purchaseInvoice', 'items']);
        // Reusing the same generic view style if created, we actually don't have show view yet. Let's just create it or return a generic visual
        return view('modulos.purchases.credit-notes.show', compact('purchaseCreditNote')); 
    }

    public function destroy(PurchaseCreditNote $purchaseCreditNote)
    {
        try {
            DB::beginTransaction();
            
            // Revert payments if any
            \App\Models\Payment::where('payable_type', PurchaseCreditNote::class)
                ->where('payable_id', $purchaseCreditNote->id)
                ->delete();

            $purchaseCreditNote->update(['status' => 'voided']);
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Nota de crédito anulada correctamente'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al anular la nota de crédito'
            ], 500);
        }
    }
}


<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PurchaseInvoice;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SupplierPaymentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $search = $request->get('search', '');
        $dateFrom = $request->get('date_from', '');
        $dateTo = $request->get('date_to', '');

        $query = Payment::with(['contact', 'payable'])
            ->where(function($q) {
                $q->where('payment_type', 'supplier')
                  ->orWhereNull('payment_type');
            });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                  ->orWhereHas('contact', function ($c) use ($search) {
                      $c->where('name', 'like', "%{$search}%")
                        ->orWhere('document_number', 'like', "%{$search}%");
                  });
            });
        }

        if ($dateFrom) {
            $query->whereDate('payment_date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('payment_date', '<=', $dateTo);
        }

        $payments = $query->orderBy('created_at', 'desc')->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $payments->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'number' => $item->number ?? ('PP-' . str_pad($item->id, 5, '0', STR_PAD_LEFT)),
                        'date' => $item->payment_date?->format('d/m/Y') ?? '-',
                        'client' => $item->contact?->name ?? '-',
                        'total' => 'S/ ' . number_format($item->amount ?? 0, 2),
                        'status_badge' => ['text' => 'Completado', 'color' => 'success'],
                        'view_url' => null,
                        'edit_url' => null,
                        'delete_url' => null,
                    ];
                }),
                'columns' => [
                    ['key' => 'number', 'label' => 'Número', 'type' => 'text', 'class' => 'font-semibold text-primary-600'],
                    ['key' => 'date', 'label' => 'Fecha', 'type' => 'text'],
                    ['key' => 'client', 'label' => 'Proveedor', 'type' => 'text'],
                    ['key' => 'total', 'label' => 'Monto', 'type' => 'text', 'class' => 'text-right font-semibold'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $payments->currentPage(),
                    'last_page' => $payments->lastPage(),
                    'per_page' => $payments->perPage(),
                    'total' => $payments->total(),
                    'from' => $payments->firstItem(),
                    'to' => $payments->lastItem(),
                ],
            ]);
        }

        $counts = [
            'total' => Payment::where(function($q) {
                $q->where('payment_type', 'supplier')->orWhereNull('payment_type');
            })->sum('amount'),
            'thisMonth' => Payment::where(function($q) {
                $q->where('payment_type', 'supplier')->orWhereNull('payment_type');
            })->whereMonth('payment_date', now()->month)->sum('amount'),
            'count' => Payment::where(function($q) {
                $q->where('payment_type', 'supplier')->orWhereNull('payment_type');
            })->count(),
            'pending' => PurchaseInvoice::where('status', 'pendiente')->sum('total_amount'),
        ];

        $nextNumber = $this->getNextPaymentNumber();

        return view('modulos.purchases.payments.index', compact('payments', 'counts', 'search', 'dateFrom', 'dateTo', 'nextNumber'));
    }

    public function getNextPaymentNumber()
    {
        $lastPayment = Payment::where('payment_type', 'supplier')
            ->orderBy('id', 'desc')
            ->first();
        
        $nextNumber = $lastPayment ? ($lastPayment->id + 1) : 1;
        return str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

    public function getInvoicesByContact(Request $request)
    {
        $contactId = $request->get('contact_id');
        
        $invoices = PurchaseInvoice::with(['contact', 'items'])
            ->where('contact_id', $contactId)
            ->where('status', 'pendiente')
            ->where('total_amount', '>', 0)
            ->get()
            ->map(function ($invoice) {
                return [
                    'id' => $invoice->id,
                    'number' => $invoice->number,
                    'issue_date' => $invoice->issue_date->format('Y-m-d'),
                    'due_date' => $invoice->due_date?->format('Y-m-d'),
                    'subtotal' => number_format($invoice->total_amount / 1.18, 2, '.', ''),
                    'igv' => number_format($invoice->total_amount - ($invoice->total_amount / 1.18), 2, '.', ''),
                    'total_amount' => number_format($invoice->total_amount, 2, '.', ''),
                    'items_count' => $invoice->items->count(),
                    'has_pending' => true,
                ];
            });

        return response()->json($invoices);
    }

    public function store(Request $request)
    {
        \Log::info('Supplier payment store called', $request->all());
        
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'payment_date' => 'required|date',
            'concept_type' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string',
            'bank_account' => 'nullable|string',
            'reference' => 'nullable|string',
            'notes' => 'nullable|string',
            'source_id' => 'nullable|integer',
            'source_type' => 'nullable|string',
        ]);

        try {
            $nextNumber = $this->getNextPaymentNumber();
            $paymentNumber = 'PP-' . $nextNumber;

            \Log::info('Creating payment', [
                'number' => $paymentNumber,
                'contact_id' => $validated['contact_id'],
                'amount' => $validated['amount']
            ]);

            $paymentData = [
                'contact_id' => $validated['contact_id'],
                'number' => $paymentNumber,
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_number' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'payment_type' => 'supplier',
                'concept_type' => $validated['concept_type'],
            ];

            if (!empty($validated['source_type']) && !empty($validated['source_id'])) {
                $paymentData['source_type'] = $validated['source_type'];
                $paymentData['source_id'] = $validated['source_id'];
            } elseif (!empty($validated['bank_account'])) {
                if ($validated['bank_account'] === 'caja') {
                    $cashBox = \App\Models\CashBox::first();
                    if ($cashBox) {
                        $paymentData['source_type'] = \App\Models\CashBox::class;
                        $paymentData['source_id'] = $cashBox->id;
                    }
                } else {
                    $paymentData['source_type'] = \App\Models\BankAccount::class;
                    $paymentData['source_id'] = $validated['bank_account'];
                }
            }

            $payment = Payment::create($paymentData);

            if ($validated['concept_type'] === 'factura' && $request->invoice_id) {
                $invoice = PurchaseInvoice::find($request->invoice_id);
                if ($invoice) {
                    $payment->payable()->associate($invoice);
                    $payment->save();

                    $totalPaid = $invoice->payments()->sum('amount');
                    if ($totalPaid >= $invoice->total_amount) {
                        $invoice->update(['status' => 'pagada']);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Pago registrado correctamente',
                'payment' => $payment
            ]);
        } catch (\Exception $e) {
            \Log::error('Payment error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar: ' . $e->getMessage()
            ], 500);
        }
    }

    public function checkContactInvoices(Request $request)
    {
        $contactId = $request->get('contact_id');
        
        $hasInvoices = PurchaseInvoice::where('contact_id', $contactId)
            ->where('status', 'pendiente')
            ->where('total_amount', '>', 0)
            ->exists();

        return response()->json(['has_pending_invoices' => $hasInvoices]);
    }

    public function show(Payment $supplierPayment)
    {
        $supplierPayment->load('contact', 'payable');
        return view('modulos.purchases.payments.show', compact('supplierPayment'));
    }

    public function edit(Payment $supplierPayment)
    {
        $supplierPayment->load('contact', 'payable');
        $proveedores = Contact::where('type', 'proveedor')->orderBy('name')->get();
        $cuentas = \App\Models\BankAccount::all()->map(function($c) {
            return ['id' => $c->id, 'nombre' => $c->bank_name, 'moneda' => $c->currency, 'numero' => $c->account_number];
        });
        
        if($cuentas->isEmpty()) {
            $cuentas = collect([['id' => 'caja', 'nombre' => 'Caja Chica', 'moneda' => 'Soles', 'numero' => '']]);
        }

        $conceptTypes = [
            'factura' => 'Factura de Proveedor',
            'anticipo' => 'Anticipo a Proveedor',
            'gasto' => 'Gasto General',
            'personal' => 'Pago a Personal',
            'transporte' => 'Servicio de Transporte',
            'alquiler' => 'Alquiler',
            'servicios' => 'Servicios Públicos',
            'otros' => 'Otros',
        ];

        return view('modulos.purchases.payments.edit', compact('supplierPayment', 'proveedores', 'cuentas', 'conceptTypes'));
    }

    public function update(Request $request, Payment $supplierPayment)
    {
        $validated = $request->validate([
            'contact_id' => 'required|exists:contacts,id',
            'payment_date' => 'required|date',
            'concept_type' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string',
            'bank_account' => 'nullable|string',
            'reference' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        try {
            $paymentData = [
                'contact_id' => $validated['contact_id'],
                'payment_date' => $validated['payment_date'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_number' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'concept_type' => $validated['concept_type'],
            ];

            if (isset($validated['bank_account'])) {
                if ($validated['bank_account'] === 'caja') {
                    $cashBox = \App\Models\CashBox::first();
                    if ($cashBox) {
                        $paymentData['source_type'] = \App\Models\CashBox::class;
                        $paymentData['source_id'] = $cashBox->id;
                    }
                } elseif (!empty($validated['bank_account'])) {
                    $paymentData['source_type'] = \App\Models\BankAccount::class;
                    $paymentData['source_id'] = $validated['bank_account'];
                } else {
                    $paymentData['source_type'] = null;
                    $paymentData['source_id'] = null;
                }
            }

            $supplierPayment->update($paymentData);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pago actualizado correctamente',
                ]);
            }

            return redirect()->route('purchases.supplier-payments.index')->with('success', 'Pago actualizado correctamente');
        } catch (\Exception $e) {
            \Log::error('Payment update error: ' . $e->getMessage());
            
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al actualizar: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Error al actualizar el pago');
        }
    }

    public function destroy(Payment $supplierPayment)
    {
        try {
            $invoice = $supplierPayment->payable;
            $supplierPayment->delete();
            
            if ($invoice && $invoice instanceof PurchaseInvoice) {
                $totalPaid = $invoice->payments()->sum('amount');
                if ($totalPaid < $invoice->total_amount) {
                    $invoice->update(['status' => 'pendiente']);
                }
            }
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pago eliminado correctamente'
                ]);
            }

            return redirect()->route('purchases.supplier-payments.index')->with('success', 'Pago eliminado correctamente');
        } catch (\Exception $e) {
            \Log::error('Payment delete error: ' . $e->getMessage());
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al eliminar: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Error al eliminar el pago');
        }
    }
}

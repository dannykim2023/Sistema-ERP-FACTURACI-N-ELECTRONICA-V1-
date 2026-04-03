<?php

namespace App\Http\Controllers;

use App\Models\RecurringPayment;
use App\Models\RecurringPaymentItem;
use App\Models\Contact;
use App\Models\BankAccount;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RecurringPaymentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 10);
        $status = $request->get('status', '');
        $search = $request->get('search', '');

        $query = RecurringPayment::with(['contact', 'paymentAccount']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('contact', function ($c) use ($search) {
                      $c->where('name', 'like', "%{$search}%")
                        ->orWhere('document_number', 'like', "%{$search}%");
                  });
            });
        }

        $recurringPayments = $query->latest()->paginate($perPage)->appends($request->query());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'rows' => $recurringPayments->map(function ($item) {
                    $statusColors = ['active' => 'success', 'paused' => 'warning', 'finished' => 'gray'];
                    $currencySymbol = $item->currency === 'USD' ? '$ ' : 'S/ ';
                    return [
                        'id' => $item->id,
                        'name' => $item->name,
                        'supplier' => $item->contact?->name ?? '-',
                        'frequency' => $item->frequency_label,
                        'amount' => $currencySymbol . number_format($item->amount ?? 0, 2),
                        'next_date' => $item->next_payment_date?->format('d/m/Y') ?? '-',
                        'status_badge' => [
                            'text' => $item->status === 'active' ? 'Activo' : ($item->status === 'paused' ? 'Pausado' : 'Finalizado'),
                            'color' => $statusColors[$item->status] ?? 'gray'
                        ],
                        'view_url' => route('purchases.recurring.show', $item),
                        'edit_url' => route('purchases.recurring.edit', $item),
                        'delete_url' => route('purchases.recurring.destroy', $item),
                        'toggle_url' => route('purchases.recurring.toggle', $item),
                    ];
                }),
                'columns' => [
                    ['key' => 'name', 'label' => 'Nombre', 'type' => 'text', 'class' => 'font-medium'],
                    ['key' => 'supplier', 'label' => 'Proveedor', 'type' => 'text'],
                    ['key' => 'frequency', 'label' => 'Frecuencia', 'type' => 'text'],
                    ['key' => 'amount', 'label' => 'Monto', 'type' => 'text', 'class' => 'text-right font-semibold'],
                    ['key' => 'next_date', 'label' => 'Próxima Fecha', 'type' => 'text'],
                    ['key' => 'status_badge', 'label' => 'Estado', 'type' => 'badge'],
                ],
                'meta' => [
                    'current_page' => $recurringPayments->currentPage(),
                    'last_page' => $recurringPayments->lastPage(),
                    'per_page' => $recurringPayments->perPage(),
                    'total' => $recurringPayments->total(),
                    'from' => $recurringPayments->firstItem(),
                    'to' => $recurringPayments->lastItem(),
                ],
            ]);
        }

        $counts = [
            'active' => RecurringPayment::where('status', 'active')->count(),
            'paused' => RecurringPayment::where('status', 'paused')->count(),
            'monthly_total' => RecurringPayment::where('status', 'active')->sum('amount'),
        ];

        $proveedores = Contact::where('type', 'proveedor')->orderBy('name')->get();
        $cuentas = BankAccount::all()->map(function($c) {
            return ['id' => $c->id, 'nombre' => $c->bank_name, 'moneda' => $c->currency, 'numero' => $c->account_number];
        });

        if ($cuentas->isEmpty()) {
            $cuentas = collect([['id' => 'caja', 'nombre' => 'Caja Chica', 'moneda' => 'Soles', 'numero' => '']]);
        }

        return view('modulos.purchases.recurring.index', compact('recurringPayments', 'counts', 'proveedores', 'cuentas', 'status', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:contacts,id',
            'name' => 'required|string|max:255',
            'frequency' => 'required|string|in:diario,semanal,quincenal,mensual,bimestral,trimestral,semestral,anual',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|in:PEN,USD',
            'payment_account_id' => 'nullable|string',
            'payment_method' => 'nullable|string',
            'description' => 'nullable|string',
            'auto_approve' => 'nullable|boolean',
        ]);

        $accountId = null;
        if (!empty($validated['payment_account_id']) && $validated['payment_account_id'] !== 'caja') {
            $accountId = (int) $validated['payment_account_id'];
        }

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $recurringPayment = RecurringPayment::create([
                'contact_id' => $validated['supplier_id'],
                'name' => $validated['name'],
                'frequency' => $validated['frequency'],
                'start_date' => $validated['start_date'],
                'next_payment_date' => $validated['start_date'],
                'end_date' => $validated['end_date'] ?? null,
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'payment_account_id' => $accountId,
                'payment_method' => $validated['payment_method'] ?? 'transferencia',
                'auto_approve' => $request->boolean('auto_approve'),
                'status' => 'active',
                'description' => $validated['description'] ?? null,
            ]);

            \Illuminate\Support\Facades\DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pago recurrente creado correctamente',
                    'payment' => $recurringPayment
                ]);
            }

            return redirect()->route('purchases.recurring.index')->with('success', 'Pago recurrente creado correctamente');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error creating recurring payment: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al crear el pago recurrente'
                ], 500);
            }

            return back()->withInput()->with('error', 'Error al crear el pago recurrente');
        }
    }

    public function edit(RecurringPayment $recurringPayment)
    {
        $recurringPayment->load(['contact', 'paymentAccount', 'items']);

        $proveedores = Contact::where('type', 'proveedor')->orderBy('name')->get();
        $cuentas = BankAccount::all()->map(function($c) {
            return ['id' => $c->id, 'nombre' => $c->bank_name, 'moneda' => $c->currency, 'numero' => $c->account_number];
        });

        if ($cuentas->isEmpty()) {
            $cuentas = collect([['id' => 'caja', 'nombre' => 'Caja Chica', 'moneda' => 'Soles', 'numero' => '']]);
        }

        return view('modulos.purchases.recurring.edit', compact('recurringPayment', 'proveedores', 'cuentas'));
    }

    public function update(Request $request, RecurringPayment $recurringPayment)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:contacts,id',
            'name' => 'required|string|max:255',
            'frequency' => 'required|string|in:diario,semanal,quincenal,mensual,bimestral,trimestral,semestral,anual',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|in:PEN,USD',
            'payment_account_id' => 'nullable|string',
            'payment_method' => 'nullable|string',
            'description' => 'nullable|string',
            'auto_approve' => 'nullable|boolean',
        ]);

        $accountId = null;
        if (!empty($validated['payment_account_id']) && $validated['payment_account_id'] !== 'caja') {
            $accountId = (int) $validated['payment_account_id'];
        }

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();
            
            // If the start date changed and it hasn't had any payments yet, update the next_payment_date
            $nextPaymentDate = $recurringPayment->next_payment_date;
            if (!$recurringPayment->last_payment_date && $recurringPayment->start_date->format('Y-m-d') !== $validated['start_date']) {
                $nextPaymentDate = $validated['start_date'];
            }

            $recurringPayment->update([
                'contact_id' => $validated['supplier_id'],
                'name' => $validated['name'],
                'frequency' => $validated['frequency'],
                'start_date' => $validated['start_date'],
                'next_payment_date' => $nextPaymentDate,
                'end_date' => $validated['end_date'] ?? null,
                'amount' => $validated['amount'],
                'currency' => $validated['currency'],
                'payment_account_id' => $accountId,
                'payment_method' => $validated['payment_method'] ?? 'transferencia',
                'auto_approve' => $request->boolean('auto_approve'),
                'description' => $validated['description'] ?? null,
            ]);

            \Illuminate\Support\Facades\DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pago recurrente actualizado correctamente',
                ]);
            }

            return redirect()->route('purchases.recurring.index')->with('success', 'Pago recurrente actualizado correctamente');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error updating recurring payment: ' . $e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al actualizar el pago recurrente'
                ], 500);
            }

            return back()->withInput()->with('error', 'Error al actualizar el pago recurrente');
        }
    }

    public function destroy(RecurringPayment $recurringPayment)
    {
        try {
            $recurringPayment->delete();

            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pago recurrente eliminado correctamente'
                ]);
            }

            return redirect()->route('purchases.recurring.index')->with('success', 'Pago recurrente eliminado correctamente');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting recurring payment: ' . $e->getMessage());
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al eliminar el pago recurrente'
                ], 500);
            }

            return back()->with('error', 'Error al eliminar el pago recurrente');
        }
    }

    public function toggleStatus(RecurringPayment $recurringPayment)
    {
        $newStatus = $recurringPayment->status === 'active' ? 'paused' : 'active';
        $recurringPayment->update(['status' => $newStatus]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $newStatus === 'active' ? 'Pago recurrente activado' : 'Pago recurrente pausado',
                'status' => $newStatus
            ]);
        }

        return back()->with('success', $newStatus === 'active' ? 'Pago recurrente activado' : 'Pago recurrente pausado');
    }

    public function executeNow(RecurringPayment $recurringPayment)
    {
        if ($recurringPayment->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'No se puede ejecutar un pago pausado o finalizado'
            ], 400);
        }

        try {
            \Illuminate\Support\Facades\DB::beginTransaction();

            $nextNumber = $this->getNextPaymentNumber();
            $paymentNumber = 'PP-' . $nextNumber;

            // Determine source based on payment_account_id 
            // Although payment uses morphs, the recurring payment does not correctly define morphs for source
            $sourceType = null;
            $sourceId = null;
            if ($recurringPayment->payment_account_id) {
                $sourceType = \App\Models\BankAccount::class;
                $sourceId = $recurringPayment->payment_account_id;
            } else {
                // Determine cash box
                $cashBox = \App\Models\CashBox::first();
                if ($cashBox) {
                    $sourceType = \App\Models\CashBox::class;
                    $sourceId = $cashBox->id;
                }
            }

            $payment = Payment::create([
                'contact_id' => $recurringPayment->contact_id,
                'number' => $paymentNumber,
                'payment_date' => Carbon::now(),
                'amount' => $recurringPayment->amount,
                'payment_method' => $recurringPayment->payment_method,
                'transaction_number' => $recurringPayment->description,
                'notes' => 'Pago recurrente: ' . $recurringPayment->name,
                'payment_type' => 'supplier',
                'concept_type' => 'gasto',
                'source_type' => $sourceType,
                'source_id' => $sourceId,
            ]);

            $recurringPayment->update([
                'last_payment_date' => Carbon::now(),
                'next_payment_date' => $recurringPayment->calculateNextPaymentDate(),
            ]);

            if ($recurringPayment->end_date && $recurringPayment->next_payment_date->gt($recurringPayment->end_date)) {
                $recurringPayment->update(['status' => 'finished']);
            }

            \Illuminate\Support\Facades\DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pago ejecutado correctamente',
                'payment_id' => $payment->id,
                'next_date' => $recurringPayment->next_payment_date->format('d/m/Y')
            ]);
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error executing recurring payment: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al generar el pago: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getNextPaymentNumber(): string
    {
        $lastPayment = Payment::where('payment_type', 'supplier')
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = $lastPayment ? ($lastPayment->id + 1) : 1;
        return str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }
}

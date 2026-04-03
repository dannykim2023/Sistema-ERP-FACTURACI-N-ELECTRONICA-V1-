<?php

namespace App\Console\Commands;

use App\Models\RecurringPayment;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateRecurringPayments extends Command
{
    protected $signature = 'payments:generate-recurring';
    protected $description = 'Procesa y genera pagos recurrentes a proveedores';

    public function handle()
    {
        $today = Carbon::today();
        $recurringPayments = RecurringPayment::where('status', 'active')
            ->where('next_payment_date', '<=', $today)
            ->get();

        if ($recurringPayments->isEmpty()) {
            $this->info('No hay pagos recurrentes para procesar hoy.');
            return;
        }

        $this->info("Procesando {$recurringPayments->count()} pagos recurrentes...");

        foreach ($recurringPayments as $recurring) {
            try {
                DB::transaction(function () use ($recurring) {
                    $this->createPayment($recurring);
                    $this->updateNextPaymentDate($recurring);
                });
                $this->info("Pago #{$recurring->id} - {$recurring->name} procesado correctamente.");
            } catch (\Exception $e) {
                $this->error("Error al procesar #{$recurring->id}: " . $e->getMessage());
            }
        }

        $this->info('Proceso completado.');
    }

    private function createPayment(RecurringPayment $recurring)
    {
        $nextNumber = $this->getNextPaymentNumber();
        $paymentNumber = 'PP-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);

        Payment::create([
            'contact_id' => $recurring->contact_id,
            'number' => $paymentNumber,
            'payment_date' => Carbon::now(),
            'amount' => $recurring->amount,
            'payment_method' => $recurring->payment_method,
            'transaction_number' => $recurring->description,
            'notes' => 'Pago recurrente: ' . $recurring->name,
            'payment_type' => 'supplier',
            'concept_type' => 'gasto',
        ]);
    }

    private function updateNextPaymentDate(RecurringPayment $recurring)
    {
        $nextDate = $recurring->calculateNextPaymentDate();

        $updateData = [
            'last_payment_date' => Carbon::now(),
            'next_payment_date' => $nextDate,
        ];

        if ($recurring->end_date && $nextDate->gt($recurring->end_date)) {
            $updateData['status'] = 'finished';
        }

        $recurring->update($updateData);
    }

    private function getNextPaymentNumber(): int
    {
        $lastPayment = Payment::where('payment_type', 'supplier')
            ->orderBy('id', 'desc')
            ->first();

        return $lastPayment ? ($lastPayment->id + 1) : 1;
    }
}

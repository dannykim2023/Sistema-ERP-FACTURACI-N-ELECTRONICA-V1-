<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\RecurringInvoice;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateRecurringInvoices extends Command
{
    protected $signature = 'invoices:generate-recurring';
    protected $description = 'Procesa y genera facturas basadas en patrones recurrentes';

    public function handle()
    {
        $today = Carbon::today();
        $recurringInvoices = RecurringInvoice::where('status', 'active')
            ->where('next_issue_date', '<=', $today)
            ->with('items')
            ->get();

        if ($recurringInvoices->isEmpty()) {
            $this->info('No hay facturas recurrentes para procesar hoy.');
            return;
        }

        $this->info("Procesando {$recurringInvoices->count()} facturas recurrentes...");

        foreach ($recurringInvoices as $recurring) {
            try {
                DB::transaction(function () use ($recurring) {
                    $this->createInvoice($recurring);
                    $this->calculateNextIssueDate($recurring);
                });
                $this->info("ID #{$recurring->id} procesado correctamente.");
            } catch (\Exception $e) {
                $this->error("Error al procesar ID #{$recurring->id}: " . $e->getMessage());
            }
        }

        $this->info('Proceso completado.');
    }

    private function createInvoice(RecurringInvoice $recurring)
    {
        // Obtener último número para el tipo/serie (Simulación simple)
        $series = $recurring->type === 'factura' ? 'F001' : 'B001';
        $lastInvoice = Invoice::where('type', $recurring->type)
            ->where('series', $series)
            ->orderBy('number', 'desc')
            ->first();
        
        $nextNumber = $lastInvoice ? (intval($lastInvoice->number) + 1) : 1;
        $formattedNumber = str_pad($nextNumber, 8, '0', STR_PAD_LEFT);

        $invoice = Invoice::create([
            'contact_id' => $recurring->contact_id,
            'type' => $recurring->type,
            'series' => $series,
            'number' => $formattedNumber,
            'issue_date' => Carbon::now(),
            'status' => 'pendiente',
            'total_igv' => $recurring->total_igv,
            'total_amount' => $recurring->total_amount,
        ]);

        foreach ($recurring->items as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $item->product_id,
                'name' => $item->name,
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'subtotal' => $item->subtotal,
            ]);
        }
    }

    private function calculateNextIssueDate(RecurringInvoice $recurring)
    {
        $currentDate = Carbon::parse($recurring->next_issue_date);
        
        switch ($recurring->frequency) {
            case 'semanal':
                $nextDate = $currentDate->addWeek();
                break;
            case 'quincenal':
                $nextDate = $currentDate->addDays(15);
                break;
            case 'mensual':
                $nextDate = $currentDate->addMonth();
                break;
            case 'bimestral':
                $nextDate = $currentDate->addMonths(2);
                break;
            case 'trimestral':
                $nextDate = $currentDate->addMonths(3);
                break;
            case 'semestral':
                $nextDate = $currentDate->addMonths(6);
                break;
            case 'anual':
                $nextDate = $currentDate->addYear();
                break;
            default:
                $nextDate = $currentDate->addMonth();
        }

        $recurring->update([
            'last_issue_date' => Carbon::now(),
            'next_issue_date' => $nextDate,
        ]);
    }
}

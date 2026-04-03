<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'invoice_items',
            'sales_note_items',
            'quotation_items',
            'credit_note_items',
            'dispatch_guide_items',
            'recurring_invoice_items'
        ];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                // tax_type
                if (!Schema::hasColumn($tableName, 'tax_type')) {
                    $table->string('tax_type', 20)->default('IGV')->nullable();
                }
                // tax_percentage
                if (!Schema::hasColumn($tableName, 'tax_percentage')) {
                    $table->decimal('tax_percentage', 5, 2)->default(18)->nullable();
                }
                // tax_amount
                if (!Schema::hasColumn($tableName, 'tax_amount')) {
                    $table->decimal('tax_amount', 12, 2)->default(0)->nullable();
                }
                // discount_percentage
                if (!Schema::hasColumn($tableName, 'discount_percentage')) {
                    $table->decimal('discount_percentage', 5, 2)->default(0)->nullable();
                }
                // discount_amount
                if (!Schema::hasColumn($tableName, 'discount_amount')) {
                    $table->decimal('discount_amount', 12, 2)->default(0)->nullable();
                }
                // subtotal (solo si no existe)
                if (!Schema::hasColumn($tableName, 'subtotal')) {
                    $table->decimal('subtotal', 12, 2)->default(0)->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'invoice_items',
            'sales_note_items',
            'quotation_items',
            'credit_note_items',
            'dispatch_guide_items',
            'recurring_invoice_items'
        ];

        $colsToDrop = [
            'tax_type',
            'tax_percentage',
            'tax_amount',
            'discount_percentage',
            'discount_amount',
        ];

        foreach ($tables as $tableName) {
            if (!Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName, $colsToDrop) {
                $existing = array_filter($colsToDrop, function($col) use ($tableName) {
                    return Schema::hasColumn($tableName, $col);
                });
                if (!empty($existing)) {
                    $table->dropColumn(array_values($existing));
                }
            });
        }
    }
};


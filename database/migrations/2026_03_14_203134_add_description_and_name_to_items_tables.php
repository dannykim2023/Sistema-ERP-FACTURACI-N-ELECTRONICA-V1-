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
        $tables = ['quotation_items', 'invoice_items', 'purchase_invoice_items'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('name')->after('product_id')->nullable();
                $table->text('description')->after('name')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = ['quotation_items', 'invoice_items', 'purchase_invoice_items'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn(['name', 'description']);
            });
        }
    }
};

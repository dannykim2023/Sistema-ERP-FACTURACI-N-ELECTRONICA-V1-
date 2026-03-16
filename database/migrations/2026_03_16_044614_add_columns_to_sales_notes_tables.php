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
        Schema::table('sales_notes', function (Blueprint $table) {
            $table->decimal('subtotal', 10, 2)->default(0)->after('status');
            $table->decimal('tax_amount', 10, 2)->default(0)->after('subtotal');
            $table->decimal('discount_amount', 10, 2)->default(0)->after('tax_amount');
            $table->text('notes')->nullable()->after('total_amount');
            // Factura asociada después de la conversión
            $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete()->after('id');
        });

        Schema::table('sales_note_items', function (Blueprint $table) {
            $table->string('name')->nullable()->after('product_id');
            $table->text('description')->nullable()->after('name');
            $table->decimal('discount', 10, 2)->default(0)->after('unit_price');
            $table->decimal('tax_amount', 10, 2)->default(0)->after('discount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_notes', function (Blueprint $table) {
            $table->dropForeign(['invoice_id']);
            $table->dropColumn(['invoice_id', 'subtotal', 'tax_amount', 'discount_amount', 'notes']);
        });

        Schema::table('sales_note_items', function (Blueprint $table) {
            $table->dropColumn(['name', 'description', 'discount', 'tax_amount']);
        });
    }
};

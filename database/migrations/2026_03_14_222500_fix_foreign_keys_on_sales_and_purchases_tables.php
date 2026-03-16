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
        Schema::table('invoices', function (Blueprint $table) {
            // Eliminar restricción antigua si existe
            $table->dropForeign('invoices_customer_id_foreign');
            // Crear nueva restricción apuntando a contacts
            $table->foreign('contact_id')->references('id')->on('contacts')->onDelete('cascade');
        });

        Schema::table('purchase_invoices', function (Blueprint $table) {
            // Eliminar restricción antigua si existe
            $table->dropForeign('purchase_invoices_supplier_id_foreign');
            // Crear nueva restricción apuntando a contacts
            $table->foreign('contact_id')->references('id')->on('contacts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['contact_id']);
            $table->foreign('contact_id')->references('id')->on('customers')->onDelete('cascade');
        });

        Schema::table('purchase_invoices', function (Blueprint $table) {
            $table->dropForeign(['contact_id']);
            $table->foreign('contact_id')->references('id')->on('suppliers')->onDelete('cascade');
        });
    }
};

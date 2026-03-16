<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('sales_notes', function (Blueprint $table) {
            // Intentar eliminar la llave foránea antigua que apunta a 'customers'
            // Usamos un try-catch manual o verificamos el nombre exacto del error
            try {
                $table->dropForeign('sales_notes_customer_id_foreign');
            } catch (\Exception $e) {
                // Si el nombre es diferente, intentamos con contact_id si ya se renombró
                try {
                    $table->dropForeign('sales_notes_contact_id_foreign');
                } catch (\Exception $e2) {
                    // Ignorar si no se encuentra
                }
            }

            // Crear la llave foránea correcta apuntando a 'contacts'
            $table->foreign('contact_id')->references('id')->on('contacts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_notes', function (Blueprint $table) {
            $table->dropForeign(['contact_id']);
            $table->foreign('contact_id')->references('id')->on('customers')->onDelete('cascade');
        });
    }
};

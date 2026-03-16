<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispatch_guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $table->string('series');
            $table->integer('number');
            $table->date('issue_date');
            $table->date('transfer_start_date');
            $table->string('reason_code'); // 01 Venta, 02 Compra, etc.
            $table->string('transport_mode'); // 01 Público, 02 Privado
            $table->string('transfer_modality')->nullable(); 
            $table->decimal('weight', 10, 2)->default(0);
            $table->string('unit_of_measure')->default('KGM');
            $table->integer('packages_count')->default(1);
            
            // Punto de Partida
            $table->string('origin_ubigeo')->nullable();
            $table->string('origin_address');
            
            // Punto de Llegada
            $table->string('destination_ubigeo')->nullable();
            $table->string('destination_address');
            
            // Datos del Transportista (Si es Público)
            $table->string('carrier_document_type')->nullable();
            $table->string('carrier_document_number')->nullable();
            $table->string('carrier_name')->nullable();
            $table->string('vehicle_plate')->nullable();
            
            // Datos del Conductor (Si es Privado)
            $table->string('driver_document_type')->nullable();
            $table->string('driver_document_number')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_license')->nullable();
            
            $table->string('status')->default('pending'); // pending, accepted, rejected, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispatch_guides');
    }
};

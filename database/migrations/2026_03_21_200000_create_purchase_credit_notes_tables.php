<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_credit_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_invoice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $table->string('series', 10);
            $table->integer('number');
            $table->string('reason_code')->comment('Código de motivo SUNAT');
            $table->string('reason_description')->nullable();
            $table->date('issue_date');
            $table->decimal('total_amount', 12, 2);
            $table->decimal('total_igv', 12, 2)->default(0);
            $table->string('status')->default('accepted');
            $table->decimal('refund_amount', 12, 2)->default(0);
            $table->string('refund_method')->nullable();
            $table->string('refund_reference')->nullable();
            $table->timestamps();
        });

        Schema::create('purchase_credit_note_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_credit_note_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('quantity', 12, 2);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_credit_note_items');
        Schema::dropIfExists('purchase_credit_notes');
    }
};

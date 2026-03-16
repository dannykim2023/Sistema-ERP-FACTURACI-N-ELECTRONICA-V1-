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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', 12, 2);
            $table->date('payment_date');
            $table->string('payment_method')->comment('efectivo, transferencia, etc');
            
            // Polymorphic relation to Invoice, PurchaseInvoice, SalesNote
            $table->morphs('payable'); 
            
            // Source of funds
            $table->nullableMorphs('source'); // Can be BankAccount or CashBox
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

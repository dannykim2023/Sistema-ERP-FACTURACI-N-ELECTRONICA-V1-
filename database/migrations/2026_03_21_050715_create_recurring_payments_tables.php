<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recurring_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('frequency', 20);
            $table->date('start_date');
            $table->date('next_payment_date');
            $table->date('last_payment_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('PEN');
            $table->foreignId('payment_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->string('payment_method', 30)->default('transferencia');
            $table->boolean('auto_approve')->default(false);
            $table->string('status', 20)->default('active');
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('recurring_payment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recurring_payment_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->decimal('amount', 12, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recurring_payment_items');
        Schema::dropIfExists('recurring_payments');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->enum('from_account_type', ['bank', 'cash']);
            $table->unsignedBigInteger('from_account_id');
            $table->enum('to_account_type', ['bank', 'cash']);
            $table->unsignedBigInteger('to_account_id');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('PEN');
            $table->string('reference')->nullable();
            $table->text('notes')->nullable();
            $table->date('transfer_date');
            $table->timestamps();

            $table->index(['from_account_type', 'from_account_id']);
            $table->index(['to_account_type', 'to_account_id']);
            $table->index('transfer_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};

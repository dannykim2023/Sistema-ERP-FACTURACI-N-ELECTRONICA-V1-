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
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('contact_id')->after('id')->nullable()->constrained()->onDelete('cascade');
            $table->string('transaction_number')->after('payment_method')->nullable();
            $table->text('notes')->after('transaction_number')->nullable();
            
            // Hacer payable nullable para anticipos
            $table->unsignedBigInteger('payable_id')->nullable()->change();
            $table->string('payable_type')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['contact_id']);
            $table->dropColumn(['contact_id', 'transaction_number', 'notes']);
            
            $table->unsignedBigInteger('payable_id')->nullable(false)->change();
            $table->string('payable_type')->nullable(false)->change();
        });
    }
};

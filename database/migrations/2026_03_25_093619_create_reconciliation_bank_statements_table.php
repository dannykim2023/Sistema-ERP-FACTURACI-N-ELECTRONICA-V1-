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
        if (Schema::hasTable('reconciliation_bank_statements')) {
            return;
        }

        Schema::create('reconciliation_bank_statements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reconciliation_id');
            $table->unsignedBigInteger('bank_statement_id');
            $table->timestamps();

            $table->unique(['reconciliation_id', 'bank_statement_id'], 'rec_stmt_unique');

            $table->foreign('reconciliation_id', 'fk_rec_stmt_reconciliation')
                ->references('id')->on('reconciliations')->onDelete('cascade');

            $table->foreign('bank_statement_id', 'fk_rec_stmt_bank_statement')
                ->references('id')->on('bank_statements')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reconciliation_bank_statements');
    }
};


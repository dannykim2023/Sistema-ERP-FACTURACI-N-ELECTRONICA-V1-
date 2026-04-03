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
        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->string('account_type')->default('bank')->after('account_number');
            $table->decimal('initial_balance', 15, 2)->default(0)->after('currency');
            $table->date('initial_balance_date')->nullable()->after('initial_balance');
            $table->text('description')->nullable()->after('initial_balance_date');
            $table->string('status')->default('active')->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bank_accounts', function (Blueprint $table) {
            $table->dropColumn(['account_type', 'initial_balance', 'initial_balance_date', 'description', 'status']);
        });
    }
};

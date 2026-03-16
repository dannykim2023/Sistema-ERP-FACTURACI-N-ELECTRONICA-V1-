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
        Schema::table('credit_notes', function (Blueprint $table) {
            $table->decimal('refund_amount', 12, 2)->default(0)->after('status');
            $table->string('refund_method')->nullable()->after('refund_amount');
            $table->string('refund_reference')->nullable()->after('refund_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('credit_notes', function (Blueprint $table) {
            $table->dropColumn(['refund_amount', 'refund_method', 'refund_reference']);
        });
    }
};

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
        if (Schema::hasColumn('sales_notes', 'customer_id')) {
            Schema::table('sales_notes', function (Blueprint $table) {
                $table->renameColumn('customer_id', 'contact_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('sales_notes', 'contact_id')) {
            Schema::table('sales_notes', function (Blueprint $table) {
                $table->renameColumn('contact_id', 'customer_id');
            });
        }
    }
};

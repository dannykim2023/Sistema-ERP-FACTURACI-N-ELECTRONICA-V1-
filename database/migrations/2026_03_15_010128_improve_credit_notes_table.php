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
            $table->string('series', 10)->after('invoice_id');
            $table->integer('number')->after('series');
            $table->string('reason_description')->nullable()->after('reason_code');
            $table->date('issue_date')->after('reason_description');
            $table->string('status')->default('accepted')->after('total_amount');
            $table->decimal('total_igv', 12, 2)->default(0)->after('total_amount');
            // Modificamos total_amount para que tenga más precisión
            $table->decimal('total_amount', 12, 2)->change();
        });

        Schema::create('credit_note_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credit_note_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('quantity', 12, 2);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('credit_note_items');
        Schema::table('credit_notes', function (Blueprint $table) {
            $table->dropColumn(['series', 'number', 'reason_description', 'issue_date', 'status', 'total_igv']);
        });
    }
};

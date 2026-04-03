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
        Schema::create('cancellations', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20);
            $table->string('document_type', 10);
            $table->string('series', 10);
            $table->string('correlative_from', 20);
            $table->string('correlative_to', 20);
            $table->date('cancellation_date');
            $table->text('reason');
            $table->enum('status', ['accepted', 'processing', 'rejected'])->default('processing');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cancellations');
    }
};

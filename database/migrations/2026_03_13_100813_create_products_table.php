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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique()->comment('Código interno o SKU del producto');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('purchase_price', 10, 2)->default(0)->comment('Costo de compra');
            $table->decimal('sale_price', 10, 2)->default(0)->comment('Precio de venta regular');
            $table->integer('stock')->default(0)->comment('Cantidad actual en inventario global');
            $table->integer('min_stock')->default(0)->comment('Alerta de reposición');
            $table->string('unit_type', 10)->default('NIU')->comment('Código de unidad de medida SUNAT (ej: NIU, ZZ)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

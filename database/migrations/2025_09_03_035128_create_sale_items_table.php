<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->integer('qty');
            $table->decimal('price', 12, 2);     // precio unitario en el momento
            $table->decimal('tax_rate', 5, 2);   // % aplicado
            $table->decimal('subtotal', 12, 2);  // qty * price sin impuestos
            $table->decimal('tax_amount', 12, 2);
            $table->decimal('total', 12, 2);     // subtotal + tax_amount
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};

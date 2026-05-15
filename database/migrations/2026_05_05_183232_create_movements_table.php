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
        Schema::create('movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained(); // Quien registra el movimiento en el sistema
            $table->enum('type', ['entry', 'exit']);
            $table->integer('quantity');
            $table->decimal('unit_cost', 10, 2)->default(0); // Costo de adquisición
            $table->decimal('unit_price', 10, 2)->default(0); // Precio de venta final
            $table->string('provider')->nullable(); // Opcional para compras externas
            $table->text('comments')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movements');
    }
};

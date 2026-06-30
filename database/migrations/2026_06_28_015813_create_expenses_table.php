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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            // Vinculamos el gasto al usuario que lo registra
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // El monto exacto del retiro
            $table->decimal('amount', 10, 2);
            // El motivo (opcional), con valor por defecto
            $table->string('reason')->default('otros gastos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};

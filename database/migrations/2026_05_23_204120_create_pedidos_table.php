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
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->foreignId('direccion_id')->constrained('direcciones');
            $table->foreignId('local_id')->constrained('locales');
            $table->foreignId('rider_id')->nullable()->constrained('riders');
            $table->enum('estado', ['pendiente', 'asignado', 'aceptado', 'en_camino', 'entregado', 'cancelado'])->default('pendiente');
            $table->timestamp('rider_aceptado_at')->nullable();
            $table->decimal('total', 10, 2)->default(0);
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};

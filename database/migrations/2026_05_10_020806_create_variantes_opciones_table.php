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
        Schema::create('variantes_opciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opcion_producto_id')->constrained('opciones_productos')->cascadeOnDelete();
            $table->string('nombre');
            $table->decimal('precio_adicional', 8, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('variantes_opciones');
    }
};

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
        Schema::create('riders', function (Blueprint $table) {
            $table->id();
            $table->string('primer_nombre', 100);
            $table->string('segundo_nombre', 100)->nullable();
            $table->string('primer_apellido', 100);
            $table->string('segundo_apellido', 100)->nullable();
            $table->boolean('activo')->default(true);
            $table->boolean('efectivo')->default(true);
            $table->boolean('post_venta')->default(true);
            $table->string('documento_identidad', 100);
            $table->string('nacionalidad', 100);
            $table->date('fecha_nacimiento');
            $table->string('tipo_vehiculo', 100);
            $table->string('marca_vehiculo', 100);
            $table->string('modelo_vehiculo', 100);
            $table->string('placa', 6);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riders');
    }
};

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
        Schema::create('locales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_local_id')->constrained('tipos_locales')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('direccion');
            $table->string('telefono');
            $table->string('logo')->nullable();
            $table->boolean('estatus')->default(true);
            $table->string('ruc')->unique();
            $table->string('banco');
            $table->string('cuenta_bancaria');
            $table->enum('tipo_cuenta', ['ahorro', 'corriente'])->default('ahorro');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locales');
    }
};

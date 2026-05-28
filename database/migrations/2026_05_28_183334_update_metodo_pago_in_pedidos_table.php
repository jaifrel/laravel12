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
    Schema::table('pedidos', function (Blueprint $table) {
        $table->enum('metodo_pago', ['efectivo', 'online', 'post'])->default('efectivo')->change();
    });
}

public function down(): void
{
    Schema::table('pedidos', function (Blueprint $table) {
        $table->enum('metodo_pago', ['efectivo', 'transferencia'])->default('efectivo')->change();
    });
}
};

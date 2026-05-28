<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riders', function (Blueprint $table) {
            $table->string('banco', 100)->nullable()->after('foto');
            $table->string('numero_cuenta', 100)->nullable()->after('banco');
            $table->enum('tipo_cuenta', ['ahorro', 'corriente'])->nullable()->after('numero_cuenta');
        });
    }

    public function down(): void
    {
        Schema::table('riders', function (Blueprint $table) {
            $table->dropColumn(['banco', 'numero_cuenta', 'tipo_cuenta']);
        });
    }
};

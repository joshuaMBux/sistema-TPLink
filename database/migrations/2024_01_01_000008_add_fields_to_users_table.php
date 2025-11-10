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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('rol', ['admin', 'gerente', 'tecnico', 'vendedor', 'contador'])->default('tecnico');
            $table->string('telefono')->nullable();
            $table->text('direccion')->nullable();
            $table->boolean('estado')->default(true);
            $table->date('fecha_registro')->default(now());
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['rol', 'telefono', 'direccion', 'estado', 'fecha_registro']);
        });
    }
};

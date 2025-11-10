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
        Schema::create('equipos_red', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('tipo'); // router, switch, access_point, etc.
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->string('numero_serie')->unique()->nullable();
            $table->string('direccion_ip')->nullable();
            $table->string('direccion_mac')->nullable();
            $table->text('ubicacion')->nullable();
            $table->enum('estado', ['activo', 'inactivo', 'mantenimiento', 'dañado'])->default('activo');
            $table->date('fecha_instalacion')->nullable();
            $table->date('fecha_mantenimiento')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipos_red');
    }
};
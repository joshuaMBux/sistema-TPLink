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
        Schema::create('tickets_soporte', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->foreignId('tecnico_id')->nullable()->constrained('users');
            $table->string('titulo');
            $table->text('descripcion');
            $table->enum('prioridad', ['baja', 'media', 'alta', 'critica']);
            $table->enum('estado', ['pendiente', 'asignado', 'en_proceso', 'resuelto', 'cerrado']);
            $table->string('categoria');
            $table->datetime('fecha_creacion');
            $table->datetime('fecha_asignacion')->nullable();
            $table->datetime('fecha_resolucion')->nullable();
            $table->text('observaciones')->nullable();
            $table->integer('satisfaccion_cliente')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets_soporte');
    }
};

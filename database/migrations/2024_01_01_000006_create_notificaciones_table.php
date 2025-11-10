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
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cliente_id');
            $table->enum('tipo', [
                'deuda_vencida',
                'deuda_proxima',
                'pago_recibido',
                'pago_verificado',
                'recordatorio_pago',
                'suspension_servicio',
                'reactivacion_servicio',
                'promociones',
                'mantenimiento'
            ]);
            $table->enum('canal', ['whatsapp', 'sms', 'email']);
            $table->string('destinatario'); // teléfono, email, etc.
            $table->string('titulo');
            $table->text('mensaje');
            $table->json('datos_adicionales')->nullable();
            $table->enum('estado', ['pendiente', 'enviado', 'entregado', 'leido', 'fallido', 'cancelado'])->default('pendiente');
            $table->timestamp('enviado_at')->nullable();
            $table->text('error_mensaje')->nullable();
            $table->integer('intentos')->default(0);
            $table->enum('prioridad', ['baja', 'normal', 'alta', 'urgente'])->default('normal');
            $table->timestamps();

            // Índices
            $table->index('cliente_id');
            $table->index('tipo');
            $table->index('canal');
            $table->index('estado');
            $table->index('prioridad');
            $table->index('enviado_at');
            $table->index(['estado', 'prioridad']);
            $table->index(['tipo', 'cliente_id']);

            // Clave foránea
            $table->foreign('cliente_id')->references('id')->on('clientes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};

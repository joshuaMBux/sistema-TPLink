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
        Schema::create('historial_deuda', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('deuda_id');
            $table->unsignedBigInteger('cliente_id');
            $table->enum('accion', ['creada', 'pagada', 'vencida', 'cancelada', 'modificada']);
            $table->decimal('monto_anterior', 10, 2)->nullable();
            $table->decimal('monto_nuevo', 10, 2)->nullable();
            $table->string('usuario_responsable');
            $table->text('observaciones')->nullable();
            $table->timestamps();
            
            $table->foreign('deuda_id')->references('id')->on('deudas');
            $table->foreign('cliente_id')->references('id')->on('clientes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_deuda');
    }
};

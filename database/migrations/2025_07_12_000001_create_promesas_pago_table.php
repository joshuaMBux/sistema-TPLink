<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('promesas_pago', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('deuda_id')->nullable()->constrained('deudas')->onDelete('set null');
            $table->date('fecha_promesa');
            $table->decimal('monto_prometido', 10, 2);
            $table->text('observaciones')->nullable();
            $table->enum('estado', ['pendiente', 'cumplida', 'incumplida'])->default('pendiente');
            $table->date('fecha_cumplimiento')->nullable();
            $table->string('usuario_registro')->nullable();
            $table->timestamps();
            
            $table->index(['cliente_id', 'estado']);
            $table->index('fecha_promesa');
        });
    }

    public function down()
    {
        Schema::dropIfExists('promesas_pago');
    }
};

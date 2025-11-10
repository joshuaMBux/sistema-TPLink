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
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('plan_id')->constrained('plan_internets')->onDelete('cascade');
            $table->string('numero_contrato')->unique();
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->enum('estado', ['activo', 'suspendido', 'terminado', 'pendiente'])->default('activo');
            $table->decimal('mensualidad', 10, 2);
            $table->decimal('saldo_pendiente', 10, 2)->default(0);
            $table->date('fecha_ultimo_pago')->nullable();
            $table->date('fecha_proximo_pago')->nullable();
            $table->integer('dia_corte')->default(15); // Día del mes para corte
            $table->text('observaciones')->nullable();
            $table->boolean('auto_renovacion')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};

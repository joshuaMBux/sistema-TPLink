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
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos');
            $table->enum('tipo_movimiento', ['entrada', 'salida', 'ajuste', 'merma', 'devolucion']);
            $table->integer('cantidad');
            $table->decimal('costo_unitario', 10, 2);
            $table->decimal('total', 10, 2);
            $table->datetime('fecha_movimiento');
            $table->foreignId('usuario_id')->constrained('users');
            $table->string('documento_referencia')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};

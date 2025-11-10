<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->string('concepto');
            $table->text('descripcion')->nullable();
            $table->decimal('monto', 10, 2);
            $table->date('fecha_gasto');
            $table->enum('categoria', [
                'operativo', 'administrativo', 'mantenimiento', 'marketing', 
                'infraestructura', 'personal', 'servicios', 'impuestos', 'otro'
            ])->default('operativo');
            $table->string('subcategoria')->nullable();
            $table->string('proveedor')->nullable();
            $table->enum('metodo_pago', [
                'efectivo', 'transferencia', 'deposito', 'tarjeta', 'credito'
            ])->default('efectivo');
            $table->string('comprobante')->nullable();
            $table->enum('estado', ['registrado', 'pagado', 'pendiente', 'anulado'])->default('registrado');
            $table->string('usuario_registro')->nullable();
            $table->timestamps();
            
            $table->index(['fecha_gasto', 'categoria']);
            $table->index('estado');
        });
    }

    public function down()
    {
        Schema::dropIfExists('gastos');
    }
};

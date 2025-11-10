<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('otros_ingresos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->onDelete('set null');
            $table->string('concepto');
            $table->text('descripcion')->nullable();
            $table->decimal('monto', 10, 2);
            $table->date('fecha_ingreso');
            $table->enum('tipo_ingreso', [
                'instalacion', 'reconexion', 'multa', 'venta_equipo', 
                'servicio_tecnico', 'capacitacion', 'alquiler', 'otro'
            ])->default('otro');
            $table->enum('metodo_pago', [
                'efectivo', 'transferencia', 'deposito', 'tarjeta', 'qr'
            ])->default('efectivo');
            $table->string('comprobante')->nullable();
            $table->enum('estado', ['registrado', 'confirmado', 'anulado'])->default('registrado');
            $table->string('usuario_registro')->nullable();
            $table->timestamps();
            
            $table->index(['fecha_ingreso', 'tipo_ingreso']);
            $table->index('estado');
        });
    }

    public function down()
    {
        Schema::dropIfExists('otros_ingresos');
    }
};

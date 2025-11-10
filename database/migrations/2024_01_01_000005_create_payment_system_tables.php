<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Crear tabla de configuración de pagos
        if (!Schema::hasTable('configuracion_pago')) {
            Schema::create('configuracion_pago', function (Blueprint $table) {
                $table->id();
                $table->string('metodo');
                $table->string('nombre_metodo');
                $table->boolean('activo')->default(true);
                $table->json('configuracion')->nullable();
                $table->text('instrucciones')->nullable();
                $table->timestamps();
            });
        }

        // Crear tabla de historial de deudas
        if (!Schema::hasTable('historial_deudas')) {
            Schema::create('historial_deudas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('deuda_id')->constrained('deudas')->onDelete('cascade');
                $table->string('accion');
                $table->string('estado_anterior')->nullable();
                $table->string('estado_nuevo')->nullable();
                $table->decimal('monto_anterior', 10, 2)->nullable();
                $table->decimal('monto_nuevo', 10, 2)->nullable();
                $table->text('observaciones')->nullable();
                $table->unsignedBigInteger('usuario_id')->nullable();
                $table->timestamps();
            });
        }

        // Asegurar que la tabla pagos tenga todas las columnas necesarias
        if (Schema::hasTable('pagos')) {
            if (!Schema::hasColumn('pagos', 'deuda_id')) {
                Schema::table('pagos', function (Blueprint $table) {
                    $table->foreignId('deuda_id')->nullable()->constrained('deudas')->onDelete('cascade');
                });
            }
            if (!Schema::hasColumn('pagos', 'usuario_id')) {
                Schema::table('pagos', function (Blueprint $table) {
                    $table->unsignedBigInteger('usuario_id')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_deudas');
        Schema::dropIfExists('configuracion_pago');
    }
};

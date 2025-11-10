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
        Schema::table('pagos', function (Blueprint $table) {
            $table->unsignedBigInteger('deuda_id')->nullable()->after('factura_id');
            $table->string('codigo_qr')->nullable()->after('referencia');
            $table->string('comprobante_path')->nullable()->after('codigo_qr');
            $table->enum('estado_verificacion', ['pendiente', 'verificado', 'rechazado'])->default('pendiente')->after('estado');
            $table->timestamp('fecha_verificacion')->nullable()->after('estado_verificacion');
            $table->string('verificado_por')->nullable()->after('fecha_verificacion');
            
            $table->foreign('deuda_id')->references('id')->on('deudas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropForeign(['deuda_id']);
            $table->dropColumn(['deuda_id', 'codigo_qr', 'comprobante_path', 'estado_verificacion', 'fecha_verificacion', 'verificado_por']);
        });
    }
};

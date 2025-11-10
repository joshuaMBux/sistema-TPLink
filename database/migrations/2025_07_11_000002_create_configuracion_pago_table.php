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
        Schema::create('configuracion_pago', function (Blueprint $table) {
            $table->id();
            $table->enum('metodo', ['qr', 'transferencia', 'efectivo']);
            $table->string('nombre_metodo');
            $table->boolean('activo')->default(true);
            $table->json('configuracion'); // Para QR, datos bancarios, etc.
            $table->text('instrucciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracion_pago');
    }
};

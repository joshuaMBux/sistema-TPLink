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
        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('razon_social');
            $table->string('nit')->unique();
            $table->string('telefono');
            $table->string('email')->unique();
            $table->text('direccion');
            $table->string('ciudad');
            $table->string('contacto_principal');
            $table->enum('tipo_proveedor', ['equipos', 'servicios', 'consumibles']);
            $table->boolean('estado')->default(true);
            $table->date('fecha_registro');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};

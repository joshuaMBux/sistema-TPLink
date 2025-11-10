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
        Schema::table('clientes', function (Blueprint $table) {
            $table->string('departamento')->nullable()->after('ciudad');
            $table->string('zona_nombre')->nullable()->after('empresa');
            $table->string('servicio')->nullable()->after('zona_nombre');
            $table->ipAddress('ip')->nullable()->after('servicio');
            $table->string('router')->nullable()->after('ip');
            $table->text('direccion_completa')->nullable()->after('router');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn([
                'departamento',
                'zona_nombre', 
                'servicio',
                'ip',
                'router',
                'direccion_completa'
            ]);
        });
    }
};

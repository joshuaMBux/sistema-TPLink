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
        Schema::table('equipos_red', function (Blueprint $table) {
            // Agregar campos que faltan basados en tu imagen
            $table->string('usuario')->nullable()->after('ip_address');
            $table->string('password')->nullable()->after('usuario');
            $table->integer('total_clientes')->default(0)->after('password');
            $table->text('comentarios')->nullable()->after('total_clientes');
            $table->integer('puerto')->nullable()->after('comentarios');
            $table->enum('protocolo', ['http', 'https', 'ssh', 'telnet', 'snmp', 'ftp'])->default('http')->after('puerto');
            $table->string('version_firmware')->nullable()->after('protocolo');
            $table->string('ancho_banda')->nullable()->after('version_firmware');
            $table->json('configuracion_adicional')->nullable()->after('ancho_banda');
            
            // Actualizar tipos existentes
            $table->enum('tipo', [
                'sectorial', 'nodo', 'nap', 'router', 'switch', 
                'access_point', 'repetidor', 'fibra_optica', 'modem', 'servidor'
            ])->change();
            
            // Actualizar estados
            $table->enum('estado', [
                'activo', 'inactivo', 'mantenimiento', 'averiado', 'configurando', 'suspendido'
            ])->default('activo')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipos_red', function (Blueprint $table) {
            $table->dropColumn([
                'usuario',
                'password', 
                'total_clientes',
                'comentarios',
                'puerto',
                'protocolo',
                'version_firmware',
                'ancho_banda',
                'configuracion_adicional'
            ]);
        });
    }
};

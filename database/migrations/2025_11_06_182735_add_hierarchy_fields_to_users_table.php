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
        Schema::table('users', function (Blueprint $table) {
            // Añadir campos si no existen
            if (!Schema::hasColumn('users', 'rol')) {
                $table->enum('rol', ['admin', 'gerente', 'tecnico', 'vendedor', 'contador'])->default('vendedor')->after('password');
            }
            if (!Schema::hasColumn('users', 'telefono')) {
                $table->string('telefono', 20)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'direccion')) {
                $table->string('direccion')->nullable()->after('telefono');
            }
            if (!Schema::hasColumn('users', 'estado')) {
                $table->boolean('estado')->default(true)->after('direccion');
            }
            if (!Schema::hasColumn('users', 'fecha_registro')) {
                $table->date('fecha_registro')->nullable()->after('estado');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['rol', 'telefono', 'direccion', 'estado', 'fecha_registro']);
        });
    }
};

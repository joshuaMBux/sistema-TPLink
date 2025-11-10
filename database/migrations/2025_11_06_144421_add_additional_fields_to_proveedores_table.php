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
        Schema::table('proveedores', function (Blueprint $table) {
            $table->string('pais', 100)->nullable()->after('ciudad');
            $table->string('sitio_web')->nullable()->after('email');
            $table->integer('calificacion')->nullable()->after('tipo_proveedor');
            $table->text('notas')->nullable()->after('calificacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proveedores', function (Blueprint $table) {
            $table->dropColumn(['pais', 'sitio_web', 'calificacion', 'notas']);
        });
    }
};

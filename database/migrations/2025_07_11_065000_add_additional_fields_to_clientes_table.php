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
            $table->string('servicio')->nullable()->after('plan_internet_id');
            $table->string('ip')->nullable()->after('servicio');
            $table->string('router')->nullable()->after('ip');
            $table->text('direccion_completa')->nullable()->after('direccion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table) {
            $table->dropColumn(['servicio', 'ip', 'router', 'direccion_completa']);
        });
    }
};

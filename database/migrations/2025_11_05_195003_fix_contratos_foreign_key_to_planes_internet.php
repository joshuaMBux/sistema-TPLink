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
        Schema::table('contratos', function (Blueprint $table) {
            // Eliminar la foreign key incorrecta
            $table->dropForeign(['plan_internet_id']);
            
            // Agregar la foreign key correcta
            $table->foreign('plan_internet_id')
                  ->references('id')
                  ->on('planes_internet')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contratos', function (Blueprint $table) {
            // Restaurar la foreign key original (incorrecta)
            $table->dropForeign(['plan_internet_id']);
            
            $table->foreign('plan_internet_id')
                  ->references('id')
                  ->on('plan_internets')
                  ->onDelete('cascade');
        });
    }
};

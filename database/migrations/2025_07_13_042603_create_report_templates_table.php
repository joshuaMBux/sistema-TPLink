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
        // Tabla de plantillas de reportes
        Schema::create('report_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('category', [
                'financiero', 
                'clientes', 
                'inventario', 
                'soporte', 
                'ventas', 
                'contratos',
                'administrativo'
            ]);
            $table->json('query_config'); // Configuración de la consulta
            $table->json('fields'); // Campos a mostrar
            $table->json('filters')->nullable(); // Filtros disponibles
            $table->json('formatting')->nullable(); // Formato del reporte
            $table->enum('output_format', ['pdf', 'excel', 'csv', 'html'])->default('pdf');
            $table->text('sql_query')->nullable(); // Query SQL personalizada
            $table->boolean('is_public')->default(false);
            $table->boolean('is_scheduled')->default(false);
            $table->string('schedule_frequency')->nullable(); // daily, weekly, monthly
            $table->json('schedule_config')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->boolean('active')->default(true);
            $table->timestamps();
            
            $table->index(['category', 'active']);
            $table->index('is_scheduled');
        });

        // Tabla de widgets para dashboard
        Schema::create('dashboard_widgets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // chart, table, metric, alert
            $table->text('description')->nullable();
            $table->json('config'); // Configuración específica del widget
            $table->json('data_source'); // De dónde obtiene los datos
            $table->integer('position_x')->default(0);
            $table->integer('position_y')->default(0);
            $table->integer('width')->default(1);
            $table->integer('height')->default(1);
            $table->integer('refresh_interval')->default(300); // Segundos
            $table->boolean('is_visible')->default(true);
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade'); // Widget personal
            $table->string('role')->nullable(); // Widget para rol específico
            $table->timestamps();
            
            $table->index(['user_id', 'is_visible']);
            $table->index('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboard_widgets');
        Schema::dropIfExists('report_templates');
    }
};

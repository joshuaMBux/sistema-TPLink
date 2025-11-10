<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('planes_internet', function (Blueprint $table) {
            // Agregar columnas si no existen
            if (!Schema::hasColumn('planes_internet', 'velocidad_bajada')) {
                $table->decimal('velocidad_bajada', 8, 2)->nullable()->after('descarga_subida');
            }
            if (!Schema::hasColumn('planes_internet', 'velocidad_subida')) {
                $table->decimal('velocidad_subida', 8, 2)->nullable()->after('velocidad_bajada');
            }
            if (!Schema::hasColumn('planes_internet', 'tipo')) {
                $table->enum('tipo', ['residencial', 'empresarial', 'corporativo'])->default('residencial')->after('descripcion');
            }
            if (!Schema::hasColumn('planes_internet', 'activo')) {
                $table->boolean('activo')->default(true)->after('estado');
            }
        });

        // Poblar datos completos para planes existentes
        $planesCompletos = [
            [
                'nombre' => 'PLAN BÁSICO 10MB',
                'descripcion' => 'Plan residencial básico ideal para navegación web, redes sociales y video streaming en calidad estándar',
                'precio' => 100.00,
                'descarga_subida' => '10M/5M',
                'velocidad_bajada' => 10.00,
                'velocidad_subida' => 5.00,
                'tipo' => 'residencial',
                'activos' => 25,
                'instalacion' => 50.00,
                'estado' => true,
                'activo' => true
            ],
            [
                'nombre' => 'PLAN ESTÁNDAR 15MB',
                'descripcion' => 'Plan residencial estándar perfecto para familias que necesitan mayor velocidad para streaming HD y videollamadas',
                'precio' => 150.00,
                'descarga_subida' => '15M/7M',
                'velocidad_bajada' => 15.00,
                'velocidad_subida' => 7.00,
                'tipo' => 'residencial',
                'activos' => 42,
                'instalacion' => 50.00,
                'estado' => true,
                'activo' => true
            ],
            [
                'nombre' => 'PLAN PREMIUM 20MB',
                'descripcion' => 'Plan residencial premium con alta velocidad para streaming 4K, gaming online y trabajo remoto',
                'precio' => 200.00,
                'descarga_subida' => '20M/10M',
                'velocidad_bajada' => 20.00,
                'velocidad_subida' => 10.00,
                'tipo' => 'residencial',
                'activos' => 38,
                'instalacion' => 80.00,
                'estado' => true,
                'activo' => true
            ],
            [
                'nombre' => 'PLAN EMPRESARIAL 30MB',
                'descripcion' => 'Plan empresarial con velocidad simétrica para oficinas pequeñas y medianas empresas',
                'precio' => 350.00,
                'descarga_subida' => '30M/15M',
                'velocidad_bajada' => 30.00,
                'velocidad_subida' => 15.00,
                'tipo' => 'empresarial',
                'activos' => 15,
                'instalacion' => 100.00,
                'estado' => true,
                'activo' => true
            ],
            [
                'nombre' => 'PLAN CORPORATIVO 50MB',
                'descripcion' => 'Plan corporativo de alta velocidad para grandes empresas con múltiples usuarios simultáneos',
                'precio' => 500.00,
                'descarga_subida' => '50M/25M',
                'velocidad_bajada' => 50.00,
                'velocidad_subida' => 25.00,
                'tipo' => 'corporativo',
                'activos' => 8,
                'instalacion' => 150.00,
                'estado' => true,
                'activo' => true
            ],
            [
                'nombre' => 'PLAN FIBRA ÓPTICA 100MB',
                'descripcion' => 'Plan de fibra óptica ultra rápido con velocidad simétrica para uso intensivo y servidores',
                'precio' => 800.00,
                'descarga_subida' => '100M/100M',
                'velocidad_bajada' => 100.00,
                'velocidad_subida' => 100.00,
                'tipo' => 'corporativo',
                'activos' => 5,
                'instalacion' => 200.00,
                'estado' => true,
                'activo' => true
            ],
            [
                'nombre' => 'PLAN ESTUDIANTE 8MB',
                'descripcion' => 'Plan especial para estudiantes con velocidad suficiente para clases virtuales y tareas online',
                'precio' => 80.00,
                'descarga_subida' => '8M/4M',
                'velocidad_bajada' => 8.00,
                'velocidad_subida' => 4.00,
                'tipo' => 'residencial',
                'activos' => 22,
                'instalacion' => 30.00,
                'estado' => true,
                'activo' => true
            ],
            [
                'nombre' => 'PLAN COMERCIAL 25MB',
                'descripcion' => 'Plan comercial intermedio para negocios locales con necesidades moderadas de conectividad',
                'precio' => 280.00,
                'descarga_subida' => '25M/12M',
                'velocidad_bajada' => 25.00,
                'velocidad_subida' => 12.00,
                'tipo' => 'empresarial',
                'activos' => 18,
                'instalacion' => 120.00,
                'estado' => true,
                'activo' => true
            ],
            [
                'nombre' => 'PLAN GAMING 40MB',
                'descripcion' => 'Plan optimizado para gaming con baja latencia y alta velocidad de subida para streaming',
                'precio' => 400.00,
                'descarga_subida' => '40M/20M',
                'velocidad_bajada' => 40.00,
                'velocidad_subida' => 20.00,
                'tipo' => 'residencial',
                'activos' => 12,
                'instalacion' => 100.00,
                'estado' => true,
                'activo' => true
            ],
            [
                'nombre' => 'PLAN HOGAR INTELIGENTE 35MB',
                'descripcion' => 'Plan diseñado para hogares con dispositivos IoT, cámaras de seguridad y domótica',
                'precio' => 320.00,
                'descarga_subida' => '35M/18M',
                'velocidad_bajada' => 35.00,
                'velocidad_subida' => 18.00,
                'tipo' => 'residencial',
                'activos' => 16,
                'instalacion' => 90.00,
                'estado' => true,
                'activo' => true
            ]
        ];

        // Limpiar tabla y insertar datos completos
        DB::table('planes_internet')->truncate();
        
        foreach ($planesCompletos as $plan) {
            DB::table('planes_internet')->insert(array_merge($plan, [
                'created_at' => now(),
                'updated_at' => now()
            ]));
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('planes_internet', function (Blueprint $table) {
            $table->dropColumn(['velocidad_bajada', 'velocidad_subida', 'tipo', 'activo']);
        });
    }
};

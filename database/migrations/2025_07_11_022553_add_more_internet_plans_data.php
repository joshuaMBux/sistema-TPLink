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
        // Agregar más planes de internet basados en las imágenes
        $planes = [
            [
                'nombre' => 'PLAN 10/100 SPLG',
                'precio' => 100.00,
                'descarga_subida' => '10M/5M',
                'activos' => 45,
                'instalacion' => 0,
                'descripcion' => 'Plan básico de internet con 10 Mbps de descarga'
            ],
            [
                'nombre' => 'PLAN 15/150 SPLG',
                'precio' => 150.00,
                'descarga_subida' => '15M/5M',
                'activos' => 12,
                'instalacion' => 0,
                'descripcion' => 'Plan intermedio con 15 Mbps de descarga'
            ],
            [
                'nombre' => 'PLAN 20/250 SPLG',
                'precio' => 250.00,
                'descarga_subida' => '20M/8M',
                'activos' => 5,
                'instalacion' => 0,
                'descripcion' => 'Plan avanzado con 20 Mbps de descarga'
            ],
            [
                'nombre' => 'PLAN 10/130 SPLG',
                'precio' => 130.00,
                'descarga_subida' => '10M/5M',
                'activos' => 0,
                'instalacion' => 0,
                'descripcion' => 'Plan básico alternativo'
            ],
            [
                'nombre' => 'PLAN 15/200 SPLG',
                'precio' => 200.00,
                'descarga_subida' => '15M/7M',
                'activos' => 8,
                'instalacion' => 0,
                'descripcion' => 'Plan intermedio premium'
            ],
            [
                'nombre' => 'PLAN 15MB 150 FIBRA',
                'precio' => 150.00,
                'descarga_subida' => '15M/15M',
                'activos' => 0,
                'instalacion' => 0,
                'descripcion' => 'PLAN FIBRA - Alta velocidad simétrica'
            ],
            [
                'nombre' => 'PLAN 10MB 150 FIBRA',
                'precio' => 150.00,
                'descarga_subida' => '10M/10M',
                'activos' => 2,
                'instalacion' => 0,
                'descripcion' => 'PLAN FIBRA - Velocidad simétrica básica'
            ],
            [
                'nombre' => 'Plan 15mb 210 bs',
                'precio' => 210.00,
                'descarga_subida' => '15M/7M',
                'activos' => 0,
                'instalacion' => 0,
                'descripcion' => 'Para tamon'
            ],
            [
                'nombre' => 'PLAN 270BS VV-COMBRE',
                'precio' => 270.00,
                'descarga_subida' => '11M/4M',
                'activos' => 0,
                'instalacion' => 0,
                'descripcion' => 'Plan especial VV-COMBRE'
            ]
        ];

        foreach ($planes as $plan) {
            DB::table('planes_internet')->insert([
                'nombre' => $plan['nombre'],
                'precio' => $plan['precio'],
                'descarga_subida' => $plan['descarga_subida'],
                'activos' => $plan['activos'],
                'instalacion' => $plan['instalacion'],
                'descripcion' => $plan['descripcion'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar los planes agregados
        DB::table('planes_internet')->whereIn('nombre', [
            'PLAN 10/100 SPLG',
            'PLAN 15/150 SPLG',
            'PLAN 20/250 SPLG',
            'PLAN 10/130 SPLG',
            'PLAN 15/200 SPLG',
            'PLAN 15MB 150 FIBRA',
            'PLAN 10MB 150 FIBRA',
            'Plan 15mb 210 bs',
            'PLAN 270BS VV-COMBRE'
        ])->delete();
    }
};

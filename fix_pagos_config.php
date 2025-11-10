<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "=== Verificando Configuraciones de Pago ===" . PHP_EOL;
    
    $configs = App\Models\ConfiguracionPago::all();
    echo "Total configuraciones: " . $configs->count() . PHP_EOL;
    
    foreach ($configs as $config) {
        echo "- ID: {$config->id}, Tipo: {$config->tipo_pago}, Activo: " . ($config->activo ? 'SÍ' : 'NO') . PHP_EOL;
    }
    
    if ($configs->count() == 0) {
        echo PHP_EOL . "Creando configuraciones..." . PHP_EOL;
        
        $configuraciones = [
            [
                'tipo_pago' => 'efectivo',
                'nombre' => 'Efectivo',
                'descripcion' => 'Pago en efectivo - Bolivianos (Bs)',
                'requiere_verificacion' => false,
                'activo' => true,
                'configuracion' => json_encode(['moneda' => 'BOB'])
            ],
            [
                'tipo_pago' => 'transferencia_bancaria',
                'nombre' => 'Transferencia Bancaria',
                'descripcion' => 'Transferencia bancaria - Bolivianos (Bs)',
                'requiere_verificacion' => true,
                'activo' => true,
                'configuracion' => json_encode([
                    'moneda' => 'BOB',
                    'bancos' => [
                        'Banco Nacional de Bolivia',
                        'Banco Mercantil Santa Cruz',
                        'Banco de Crédito de Bolivia',
                        'Banco Económico',
                        'Banco Solidario',
                        'Banco Ganadero',
                        'Banco de la Unión',
                        'Banco Fie',
                        'Banco Fortaleza',
                        'Banco Bisa'
                    ]
                ])
            ],
            [
                'tipo_pago' => 'qr',
                'nombre' => 'Código QR',
                'descripcion' => 'Pago con código QR - Bolivianos (Bs)',
                'requiere_verificacion' => true,
                'activo' => true,
                'configuracion' => json_encode(['moneda' => 'BOB'])
            ]
        ];
        
        foreach ($configuraciones as $config) {
            App\Models\ConfiguracionPago::create($config);
            echo "✅ Creada: " . $config['nombre'] . PHP_EOL;
        }
    }
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
    echo "Línea: " . $e->getLine() . PHP_EOL;
}
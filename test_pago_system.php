<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Deuda;
use App\Models\ConfiguracionPago;

try {
    echo "=== Probando Configuración de Pagos ===" . PHP_EOL;
    
    // Verificar deuda
    $deuda = Deuda::find(1);
    if (!$deuda) {
        echo "❌ No se encontró deuda con ID 1" . PHP_EOL;
        exit;
    }
    echo "✅ Deuda encontrada: {$deuda->concepto} - Bs {$deuda->monto}" . PHP_EOL;
    echo "   Estado: {$deuda->estado}" . PHP_EOL;
    
    // Verificar configuraciones de pago
    $configs = ConfiguracionPago::where('activo', true)->get();
    echo PHP_EOL . "=== Configuraciones de Pago ===" . PHP_EOL;
    foreach ($configs as $config) {
        echo "✅ {$config->nombre} ({$config->tipo_pago})" . PHP_EOL;
    }
    
    // Simular petición de pago
    echo PHP_EOL . "=== Simulando Pago en Efectivo ===" . PHP_EOL;
    
    $user = App\Models\User::first();
    if ($user) {
        app('auth')->login($user);
        echo "✅ Usuario autenticado: {$user->name}" . PHP_EOL;
    }
    
    // Crear pago simulado
    $pagoData = [
        'factura_id' => null,
        'deuda_id' => 1,
        'tipo_pago' => 'efectivo',
        'monto' => 100.00,
        'fecha_pago' => now(),
        'metodo_pago' => 'efectivo',
        'estado' => 'verificado',
        'usuario_id' => $user ? $user->id : 1
    ];
    
    $pago = App\Models\Pago::create($pagoData);
    echo "✅ Pago creado exitosamente - ID: {$pago->id}" . PHP_EOL;
    
    // Eliminar el pago de prueba
    $pago->delete();
    echo "✅ Pago de prueba eliminado" . PHP_EOL;
    
    echo PHP_EOL . "🎉 Todo funciona correctamente!" . PHP_EOL;
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . PHP_EOL;
}
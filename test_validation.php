<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "=== Probando validación directa ===" . PHP_EOL;
    
    $data = [
        'deuda_id' => '1',
        'tipo_pago' => 'efectivo',
        'monto' => '100.00'
    ];
    
    echo "Datos a validar:" . PHP_EOL;
    print_r($data);
    
    $validator = \Validator::make($data, [
        'deuda_id' => 'required|exists:deudas,id',
        'tipo_pago' => 'required|in:efectivo,transferencia_bancaria,qr',
        'monto' => 'required|numeric|min:0',
        'numero_referencia' => 'nullable|string',
        'banco' => 'nullable|string',
        'comprobante' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ]);
    
    if ($validator->fails()) {
        echo "❌ Errores de validación:" . PHP_EOL;
        foreach ($validator->errors()->all() as $error) {
            echo "  - $error" . PHP_EOL;
        }
    } else {
        echo "✅ Validación exitosa" . PHP_EOL;
        
        // Verificar deuda
        $deuda = App\Models\Deuda::find(1);
        echo "Deuda estado: " . $deuda->estado . PHP_EOL;
        
        // Verificar configuración de pago
        $config = App\Models\ConfiguracionPago::where('tipo_pago', 'efectivo')->first();
        if ($config) {
            echo "✅ Configuración encontrada: " . $config->nombre . PHP_EOL;
        } else {
            echo "❌ No se encontró configuración para efectivo" . PHP_EOL;
        }
    }
    
} catch(Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . PHP_EOL;
}
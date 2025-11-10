<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Contrato;
use App\Models\Deuda;
use App\Models\HistorialDeuda;

echo "=== PRUEBA DE CREACIÓN DE DEUDA ===\n\n";

try {
    // Buscar un contrato existente
    $contrato = Contrato::with('cliente')->first();
    
    if (!$contrato) {
        echo "❌ No hay contratos en la base de datos\n";
        exit(1);
    }
    
    echo "✓ Contrato encontrado: {$contrato->numero_contrato}\n";
    echo "  Cliente: {$contrato->cliente->nombre} {$contrato->cliente->apellido}\n";
    echo "  Cliente ID: {$contrato->cliente_id}\n\n";
    
    // Crear una deuda de prueba
    echo "Creando deuda...\n";
    $deuda = Deuda::create([
        'contrato_id' => $contrato->id,
        'cliente_id' => $contrato->cliente_id,
        'concepto' => 'Prueba de creación - Mensualidad ' . date('m/Y'),
        'monto' => 100.00,
        'fecha_vencimiento' => now()->addDays(15),
        'estado' => 'pendiente',
        'tipo' => 'mensualidad',
        'observaciones' => 'Deuda de prueba para verificar el fix'
    ]);
    
    echo "✓ Deuda creada con ID: {$deuda->id}\n\n";
    
    // Crear historial
    echo "Creando registro de historial...\n";
    $historial = HistorialDeuda::create([
        'deuda_id' => $deuda->id,
        'cliente_id' => $contrato->cliente_id,
        'accion' => 'creada',
        'monto_nuevo' => $deuda->monto,
        'usuario_responsable' => 'Test Script',
        'observaciones' => 'Prueba de creación de historial'
    ]);
    
    echo "✓ Historial creado con ID: {$historial->id}\n\n";
    
    // Verificar la deuda creada
    $deudaVerificada = Deuda::with('historial')->find($deuda->id);
    
    echo "=== VERIFICACIÓN ===\n";
    echo "Deuda ID: {$deudaVerificada->id}\n";
    echo "Cliente: {$deudaVerificada->cliente_id}\n";
    echo "Concepto: {$deudaVerificada->concepto}\n";
    echo "Monto: {$deudaVerificada->monto}\n";
    echo "Estado: {$deudaVerificada->estado}\n";
    echo "Registros de historial: " . $deudaVerificada->historial->count() . "\n\n";
    
    if ($deudaVerificada->historial->count() > 0) {
        echo "✓ Historial asociado correctamente\n";
        foreach ($deudaVerificada->historial as $h) {
            echo "  - Acción: {$h->accion}, Usuario: {$h->usuario_responsable}\n";
        }
    }
    
    // Limpiar la deuda de prueba
    echo "\nLimpiando datos de prueba...\n";
    $historial->delete();
    $deuda->delete();
    echo "✓ Datos de prueba eliminados\n\n";
    
    echo "✅ PRUEBA EXITOSA - La creación de deudas funciona correctamente\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    echo "Archivo: {$e->getFile()}\n";
    echo "Línea: {$e->getLine()}\n\n";
    echo "Stack trace:\n{$e->getTraceAsString()}\n";
    exit(1);
}

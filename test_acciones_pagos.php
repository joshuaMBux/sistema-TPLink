<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Pago;

echo "=== VERIFICACIÓN DE ACCIONES DE PAGOS ===\n\n";

try {
    // Buscar un pago de ejemplo
    $pago = Pago::with(['deuda.contrato.cliente', 'usuario'])->first();
    
    if (!$pago) {
        echo "❌ No hay pagos en la base de datos\n";
        echo "   Crea al menos un pago para probar las acciones\n";
        exit(1);
    }
    
    echo "✓ Pago encontrado: #" . $pago->id . "\n";
    echo "  Monto: \$" . number_format($pago->monto, 2) . "\n";
    echo "  Método: " . $pago->tipo_pago . "\n";
    echo "  Estado: " . $pago->estado . "\n\n";
    
    // Verificar relaciones
    echo "Verificando relaciones...\n";
    
    if ($pago->deuda) {
        echo "✓ Deuda: ID {$pago->deuda->id}\n";
        
        if ($pago->deuda->contrato) {
            echo "✓ Contrato: {$pago->deuda->contrato->numero_contrato}\n";
            
            if ($pago->deuda->contrato->cliente) {
                echo "✓ Cliente: {$pago->deuda->contrato->cliente->nombre} {$pago->deuda->contrato->cliente->apellido}\n";
            } else {
                echo "⚠ Cliente no encontrado\n";
            }
        } else {
            echo "⚠ Contrato no encontrado\n";
        }
    } else {
        echo "⚠ Deuda no encontrada\n";
    }
    
    if ($pago->usuario) {
        echo "✓ Usuario: {$pago->usuario->name}\n";
    } else {
        echo "⚠ Usuario no encontrado (esto es opcional)\n";
    }
    
    echo "\n=== RUTAS DISPONIBLES ===\n";
    echo "1. Ver detalle: http://127.0.0.1:8000/finanzas/pagos/{$pago->id}/detalle\n";
    echo "2. Imprimir recibo: http://127.0.0.1:8000/finanzas/pagos/{$pago->id}/recibo\n";
    echo "3. Lista de pagos: http://127.0.0.1:8000/finanzas/lista-pagos\n";
    
    echo "\n✅ VERIFICACIÓN COMPLETADA\n";
    echo "Las acciones deberían funcionar correctamente.\n";
    echo "Prueba haciendo clic en los botones de la tabla de pagos.\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    echo "Archivo: {$e->getFile()}\n";
    echo "Línea: {$e->getLine()}\n";
    exit(1);
}

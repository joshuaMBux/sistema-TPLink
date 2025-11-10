<?php

require_once 'vendor/autoload.php';

// Configurar la aplicación Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\HistorialDeuda;
use App\Models\Deuda;
use Illuminate\Support\Facades\DB;

echo "=== PRUEBA DE INSERCIÓN EN HISTORIAL_DEUDA ===\n\n";

// Verificar si hay constraints específicos
echo "Constraints en la tabla:\n";
try {
    $constraints = DB::select("SELECT sql FROM sqlite_master WHERE type='table' AND name='historial_deuda'");
    foreach ($constraints as $constraint) {
        echo $constraint->sql . "\n\n";
    }
} catch (Exception $e) {
    echo "Error al obtener constraints: " . $e->getMessage() . "\n";
}

// Obtener una deuda para la prueba
$deuda = Deuda::where('estado', 'pendiente')->first();

if (!$deuda) {
    echo "No hay deudas pendientes para probar\n";
    exit;
}

echo "Probando inserción con deuda ID: {$deuda->id}, Cliente ID: {$deuda->cliente_id}\n";

// Probar inserción directa
try {
    $historial = HistorialDeuda::create([
        'deuda_id' => $deuda->id,
        'cliente_id' => $deuda->cliente_id,
        'accion' => 'pagada',
        'monto_anterior' => $deuda->monto,
        'monto_nuevo' => 0,
        'usuario_responsable' => 'Test Usuario',
        'observaciones' => 'Prueba de inserción'
    ]);
    
    echo "✅ Inserción exitosa! ID: {$historial->id}\n";
    
    // Eliminar el registro de prueba
    $historial->delete();
    echo "Registro de prueba eliminado\n";
    
} catch (Exception $e) {
    echo "❌ Error en inserción: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . " Línea: " . $e->getLine() . "\n";
}

echo "\n=== PRUEBA COMPLETADA ===\n";

?>
<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Contrato;
use App\Models\Cliente;
use App\Models\PlanInternet;

echo "=== TEST CONTRATOS ===\n\n";

// 1. Verificar columnas
echo "1. Columnas de la tabla contratos:\n";
$columns = Schema::getColumnListing('contratos');
echo implode(", ", $columns) . "\n\n";

// 2. Verificar fillable del modelo
echo "2. Campos fillable del modelo Contrato:\n";
$model = new Contrato();
echo implode(", ", $model->getFillable()) . "\n\n";

// 3. Verificar relación con PlanInternet
echo "3. Verificando relación con PlanInternet...\n";
$cliente = Cliente::first();
$plan = PlanInternet::first();

if (!$cliente) {
    echo "❌ No hay clientes en la BD\n";
    exit;
}

if (!$plan) {
    echo "❌ No hay planes de internet en la BD\n";
    exit;
}

echo "Cliente: {$cliente->nombre} {$cliente->apellido}\n";
echo "Plan: {$plan->nombre} - Bs. {$plan->precio}\n\n";

try {
    echo "4. Intentando crear contrato de prueba...\n";
    
    $data = [
        'cliente_id' => $cliente->id,
        'plan_internet_id' => $plan->id,
        'numero_contrato' => 'TEST-' . time(),
        'fecha_inicio' => now(),
        'fecha_proximo_pago' => now()->addMonth(),
        'mensualidad' => $plan->precio,
        'dia_corte' => 15,
        'estado' => 'activo',
        'saldo_pendiente' => 0
    ];
    
    echo "Datos:\n";
    print_r($data);
    echo "\n";
    
    $contrato = Contrato::create($data);
    
    echo "✅ Contrato creado exitosamente!\n";
    echo "ID: {$contrato->id}\n";
    echo "Número: {$contrato->numero_contrato}\n";
    echo "Cliente: {$contrato->cliente->nombre}\n";
    echo "Plan (planInternet): {$contrato->planInternet->nombre}\n";
    echo "Plan (alias plan): {$contrato->plan->nombre}\n";
    echo "Mensualidad: Bs. {$contrato->mensualidad}\n\n";
    
    // 5. Listar contratos con relaciones
    echo "5. Listando todos los contratos...\n";
    $contratos = Contrato::with(['cliente', 'planInternet'])->get();
    echo "Total de contratos: {$contratos->count()}\n";
    
    foreach ($contratos as $c) {
        echo "- {$c->numero_contrato}: {$c->cliente->nombre} - {$c->planInternet->nombre}\n";
    }
    echo "\n";
    
    // 6. Eliminar el contrato de prueba
    echo "6. Eliminando contrato de prueba...\n";
    $contrato->delete();
    echo "✅ Contrato eliminado\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
}

echo "\n=== FIN DEL TEST ===\n";

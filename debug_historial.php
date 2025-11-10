<?php

require_once 'vendor/autoload.php';

// Configurar la aplicación Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DIAGNÓSTICO DEL ERROR DE CONSTRAINT ===\n\n";

// Verificar la estructura de la tabla historial_deuda
echo "Estructura de la tabla historial_deuda:\n";
try {
    $columns = DB::select("PRAGMA table_info(historial_deuda)");
    foreach ($columns as $column) {
        echo "- {$column->name}: {$column->type}, NOT NULL: " . ($column->notnull ? 'SÍ' : 'NO') . ", Default: " . ($column->dflt_value ?? 'NULL') . "\n";
    }
} catch (Exception $e) {
    echo "Error al obtener estructura: " . $e->getMessage() . "\n";
}

echo "\n";

// Verificar los últimos registros en historial_deuda
echo "Últimos 3 registros en historial_deuda:\n";
try {
    $registros = DB::select("SELECT * FROM historial_deuda ORDER BY created_at DESC LIMIT 3");
    foreach ($registros as $registro) {
        echo "- ID: {$registro->id}, Deuda: {$registro->deuda_id}, Cliente: {$registro->cliente_id}, Acción: {$registro->accion}\n";
        echo "  Monto anterior: {$registro->monto_anterior}, Monto nuevo: {$registro->monto_nuevo}\n";
        echo "  Usuario: {$registro->usuario_responsable}, Observaciones: {$registro->observaciones}\n";
        echo "  Created: {$registro->created_at}, Updated: {$registro->updated_at}\n\n";
    }
} catch (Exception $e) {
    echo "Error al obtener registros: " . $e->getMessage() . "\n";
}

echo "=== DIAGNÓSTICO COMPLETADO ===\n";

?>
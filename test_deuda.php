<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    $deuda = App\Models\Deuda::find(1);
    if($deuda) {
        echo "Deuda encontrada - ID: " . $deuda->id . PHP_EOL;
        echo "Cliente ID: " . $deuda->cliente_id . PHP_EOL;
        echo "Concepto: " . $deuda->concepto . PHP_EOL;
        
        // Verificar si existe el cliente
        $cliente = $deuda->cliente;
        if($cliente) {
            echo "Cliente: " . $cliente->nombre . " " . $cliente->apellido . PHP_EOL;
        } else {
            echo "ERROR: Cliente no encontrado" . PHP_EOL;
        }
        
        // Verificar contrato si existe la columna
        if(isset($deuda->contrato_id)) {
            $contrato = $deuda->contrato;
            if($contrato) {
                echo "Contrato encontrado: " . $contrato->id . PHP_EOL;
            } else {
                echo "Contrato no encontrado para ID: " . $deuda->contrato_id . PHP_EOL;
            }
        } else {
            echo "Campo contrato_id no existe en la deuda" . PHP_EOL;
        }
        
    } else {
        echo "No se encontró deuda con ID 1" . PHP_EOL;
    }
} catch(Exception $e) {
    echo "ERROR: " . $e->getMessage() . PHP_EOL;
}
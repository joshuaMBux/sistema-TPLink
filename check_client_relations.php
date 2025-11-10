<?php
require 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;

$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => __DIR__ . '/database/database.sqlite',
    'prefix' => '',
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

echo "=== VERIFICAR RELACIONES DE CLIENTES ===\n";

try {
    // Obtener todos los clientes
    $clientes = Capsule::table('clientes')->get();
    
    foreach($clientes as $cliente) {
        echo "\n--- CLIENTE: {$cliente->nombre} {$cliente->apellido} (ID: {$cliente->id}) ---\n";
        
        // Verificar facturas
        $facturas = Capsule::table('facturas')->where('cliente_id', $cliente->id)->count();
        echo "Facturas: $facturas\n";
        
        // Verificar tickets
        $tickets = Capsule::table('tickets_soporte')->where('cliente_id', $cliente->id)->count();
        echo "Tickets: $tickets\n";
        
        // Verificar contratos
        $contratos = Capsule::table('contratos')->where('cliente_id', $cliente->id)->count();
        echo "Contratos: $contratos\n";
        
        // Verificar si se puede eliminar
        $puedeEliminar = ($facturas == 0 && $tickets == 0 && $contratos == 0);
        echo "¿Puede eliminar permanentemente?: " . ($puedeEliminar ? "SÍ" : "NO") . "\n";
        
        if (!$puedeEliminar) {
            echo "⚠️ Este cliente NO puede eliminarse permanentemente\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
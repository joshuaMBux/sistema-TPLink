<?php
require 'vendor/autoload.php';

use Illuminate\Database\Capsule\Manager as Capsule;

$capsule = new Capsule;

$capsule->addConnection([
    'driver' => 'sqlite',
    'database' => __DIR__ . '/database/database.sqlite',
    'prefix' => '',
    'foreign_key_constraints' => true, // Importante para SQLite
]);

$capsule->setAsGlobal();
$capsule->bootEloquent();

echo "=== TESTING CLIENTE DELETION ===\n";

try {
    // Primero crear un cliente de prueba
    echo "1. Creando cliente de prueba...\n";
    
    $clienteId = Capsule::table('clientes')->insertGetId([
        'nombre' => 'Test Delete',
        'apellido' => 'Cliente',
        'email' => 'testdelete@test.com',
        'telefono' => '1234567890',
        'direccion' => 'Test Address',
        'ciudad' => 'Test City',
        'tipo_cliente' => 'residencial',
        'estado' => 1,
        'fecha_registro' => date('Y-m-d'),
        'documento_identidad' => '12345678',
        'zona_id' => 6, // Usar la primera zona válida (Centro de Santa Cruz)
        'plan_internet_id' => null, // Sin plan asignado
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    echo "Cliente creado con ID: $clienteId\n";
    
    // Verificar que el cliente existe
    $cliente = Capsule::table('clientes')->find($clienteId);
    if (!$cliente) {
        throw new Exception("No se pudo crear el cliente de prueba");
    }
    
    echo "2. Cliente verificado en base de datos\n";
    
    // Verificar foreign keys activas
    echo "3. Verificando foreign keys...\n";
    $pragmaFK = Capsule::connection()->getPdo()->query("PRAGMA foreign_keys")->fetch();
    echo "Foreign keys habilitadas: " . ($pragmaFK[0] ? 'SÍ' : 'NO') . "\n";
    
    // Intentar eliminación directa con SQL
    echo "4. Intentando eliminación directa con SQL...\n";
    $deleted = Capsule::table('clientes')->where('id', $clienteId)->delete();
    echo "Eliminación SQL exitosa: $deleted filas afectadas\n";
    
    echo "✅ PRUEBA EXITOSA - El cliente se eliminó correctamente\n";
    
} catch (Exception $e) {
    echo "❌ ERROR EN ELIMINACIÓN: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
    echo "\nTrace:\n" . $e->getTraceAsString() . "\n";
}

// Limpiar - eliminar cliente de prueba si existe
try {
    Capsule::table('clientes')->where('email', 'testdelete@test.com')->delete();
    echo "\n🧹 Cliente de prueba eliminado\n";
} catch (Exception $e) {
    echo "\n⚠️ No se pudo limpiar cliente de prueba: " . $e->getMessage() . "\n";
}
?>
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

try {
    // Marcar la migración problemática como ejecutada
    $migrationName = '2025_11_05_192237_add_missing_fields_to_clientes_table';
    
    $exists = Capsule::table('migrations')
        ->where('migration', $migrationName)
        ->exists();
    
    if (!$exists) {
        Capsule::table('migrations')->insert([
            'migration' => $migrationName,
            'batch' => 12
        ]);
        echo "✅ Migración marcada como ejecutada: $migrationName\n";
    } else {
        echo "ℹ️ La migración ya está marcada como ejecutada\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\EquipoRed;

echo "=== TEST CREACIÓN DE EQUIPO ===\n\n";

// Verificar columnas de la tabla
echo "Columnas de la tabla equipos_red:\n";
$columns = Schema::getColumnListing('equipos_red');
echo implode(", ", $columns) . "\n\n";

// Verificar campos fillable del modelo
echo "Campos fillable del modelo EquipoRed:\n";
$model = new EquipoRed();
echo implode(", ", $model->getFillable()) . "\n\n";

// Intentar crear un equipo de prueba
try {
    echo "Intentando crear equipo de prueba...\n";
    
    $data = [
        'nombre' => 'Test Equipo ' . time(),
        'tipo' => 'router',
        'marca' => 'MikroTik',
        'modelo' => 'RB2011',
        'direccion_ip' => '192.168.100.' . rand(1, 254),
        'direccion_mac' => '00:11:22:33:44:55',
        'ubicacion' => 'Sector Test',
        'estado' => 'activo',
        'usuario' => 'admin',
        'password' => 'test123',
        'observaciones' => 'Equipo de prueba creado desde script'
    ];
    
    echo "Datos a insertar:\n";
    print_r($data);
    echo "\n";
    
    $equipo = EquipoRed::create($data);
    
    echo "✅ Equipo creado exitosamente!\n";
    echo "ID: {$equipo->id}\n";
    echo "Nombre: {$equipo->nombre}\n";
    echo "IP: {$equipo->direccion_ip}\n";
    echo "MAC: {$equipo->direccion_mac}\n";
    echo "Observaciones: {$equipo->observaciones}\n\n";
    
    // Eliminar el equipo de prueba
    echo "Eliminando equipo de prueba...\n";
    $equipo->delete();
    echo "✅ Equipo eliminado\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
}

echo "\n=== FIN DEL TEST ===\n";

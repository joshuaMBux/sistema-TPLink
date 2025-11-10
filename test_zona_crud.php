<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Zona;

echo "=== TEST CRUD ZONAS ===\n\n";

// 1. Verificar columnas
echo "1. Columnas de la tabla zonas:\n";
$columns = Schema::getColumnListing('zonas');
echo implode(", ", $columns) . "\n\n";

// 2. Verificar fillable del modelo
echo "2. Campos fillable del modelo Zona:\n";
$model = new Zona();
echo implode(", ", $model->getFillable()) . "\n\n";

// 3. Intentar crear una zona
try {
    echo "3. Creando zona de prueba...\n";
    
    $data = [
        'nombre' => 'Zona Test ' . time(),
        'descripcion' => 'Zona de prueba para testing',
        'departamento' => 'La Paz',
        'estado' => true
    ];
    
    echo "Datos a insertar:\n";
    print_r($data);
    echo "\n";
    
    $zona = Zona::create($data);
    
    echo "✅ Zona creada exitosamente!\n";
    echo "ID: {$zona->id}\n";
    echo "Nombre: {$zona->nombre}\n";
    echo "Departamento: {$zona->departamento}\n";
    echo "Estado: " . ($zona->estado ? 'Activa' : 'Inactiva') . "\n\n";
    
    // 4. Actualizar la zona
    echo "4. Actualizando zona...\n";
    $zona->update([
        'descripcion' => 'Descripción actualizada',
        'estado' => false
    ]);
    echo "✅ Zona actualizada\n";
    echo "Estado: " . ($zona->estado ? 'Activa' : 'Inactiva') . "\n\n";
    
    // 5. Verificar relación con clientes
    echo "5. Verificando relación con clientes...\n";
    $clientesCount = $zona->clientes()->count();
    echo "Clientes en la zona: {$clientesCount}\n\n";
    
    // 6. Eliminar la zona
    echo "6. Eliminando zona de prueba...\n";
    $zona->delete();
    echo "✅ Zona eliminada\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "\n=== FIN DEL TEST ===\n";

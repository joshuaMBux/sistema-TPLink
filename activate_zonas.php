<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Zona;

echo "Activando zonas existentes...\n";

// Actualizar zonas para que estén activas
$count = Zona::where('estado', false)->orWhere('estado', null)->update(['estado' => true]);

echo "✅ Se activaron $count zonas\n";

// Mostrar algunas zonas activas
echo "\nPrimeras 10 zonas activas:\n";
$zonas = Zona::where('estado', true)->limit(10)->get(['id', 'nombre', 'departamento']);

foreach ($zonas as $zona) {
    echo "- {$zona->nombre} ({$zona->departamento})\n";
}

echo "\nTotal de zonas activas: " . Zona::where('estado', true)->count() . "\n";
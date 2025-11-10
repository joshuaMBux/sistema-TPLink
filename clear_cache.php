<?php

echo "LIMPIEZA DE CACHE DE LARAVEL\n";
echo "============================\n\n";

// Limpiar diferentes tipos de cache
$commands = array(
    'php artisan cache:clear',
    'php artisan config:clear',
    'php artisan route:clear',
    'php artisan view:clear',
    'php artisan optimize:clear'
);

foreach ($commands as $command) {
    echo "Ejecutando: $command\n";
    $output = array();
    $return_var = 0;
    exec($command . ' 2>&1', $output, $return_var);
    
    if ($return_var === 0) {
        echo "✅ Exitoso\n";
    } else {
        echo "❌ Error:\n";
        foreach ($output as $line) {
            echo "   $line\n";
        }
    }
    echo "\n";
}

echo "============================\n";
echo "Limpieza completada\n";
echo "Intenta acceder al sistema nuevamente\n";

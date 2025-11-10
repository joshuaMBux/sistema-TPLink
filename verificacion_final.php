<?php

// Cargar el framework de Laravel
require_once __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "🔍 VERIFICACIÓN FINAL DEL SISTEMA\n";
echo "=" . str_repeat("=", 60) . "\n\n";

$checks = [];
$errors = [];
$warnings = [];

// 1. Verificar estructura de directorios
echo "📁 VERIFICANDO ESTRUCTURA DE DIRECTORIOS...\n";
echo "-" . str_repeat("-", 50) . "\n";

$requiredDirs = [
    'app/Http/Controllers',
    'app/Models', 
    'database/migrations',
    'resources/views',
    'storage/app',
    'storage/logs',
    'public',
    'config'
];

foreach ($requiredDirs as $dir) {
    if (is_dir($dir)) {
        echo "✅ $dir\n";
        $checks[] = "Directorio $dir existe";
    } else {
        echo "❌ $dir - NO EXISTE\n";
        $errors[] = "Directorio $dir no existe";
    }
}

// 2. Verificar archivos de configuración
echo "\n⚙️ VERIFICANDO CONFIGURACIONES...\n";
echo "-" . str_repeat("-", 50) . "\n";

$configFiles = [
    '.env' => 'Configuración principal',
    '.env.production' => 'Configuración de producción',
    'composer.json' => 'Dependencias PHP',
    'package.json' => 'Dependencias Node.js'
];

foreach ($configFiles as $file => $description) {
    if (file_exists($file)) {
        echo "✅ $file - $description\n";
        $checks[] = "$description configurado";
    } else {
        echo "❌ $file - NO EXISTE\n";
        $errors[] = "$description no configurado";
    }
}

// 3. Verificar variables de entorno críticas
echo "\n🔧 VERIFICANDO VARIABLES DE ENTORNO...\n";
echo "-" . str_repeat("-", 50) . "\n";

$requiredEnvVars = [
    'APP_NAME' => env('APP_NAME', 'No configurado'),
    'APP_ENV' => env('APP_ENV', 'No configurado'),
    'APP_KEY' => env('APP_KEY') ? 'Configurado' : 'NO CONFIGURADO',
    'DB_CONNECTION' => env('DB_CONNECTION', 'No configurado'),
    'DB_DATABASE' => env('DB_DATABASE', 'No configurado')
];

foreach ($requiredEnvVars as $var => $value) {
    if ($value !== 'No configurado' && $value !== 'NO CONFIGURADO') {
        echo "✅ $var: $value\n";
        $checks[] = "Variable $var configurada";
    } else {
        echo "⚠️ $var: $value\n";
        $warnings[] = "Variable $var no configurada correctamente";
    }
}

// 4. Verificar conexión a base de datos
echo "\n🗄️ VERIFICANDO BASE DE DATOS...\n";
echo "-" . str_repeat("-", 50) . "\n";

try {
    $pdo = new PDO('sqlite:' . database_path('database.sqlite'));
    echo "✅ Conexión a base de datos establecida\n";
    $checks[] = "Conexión a BD funcionando";

    // Verificar migraciones
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='migrations'");
    if ($stmt->fetch()) {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM migrations");
        $migrationCount = $stmt->fetch()['count'];
        echo "✅ Migraciones ejecutadas: $migrationCount\n";
        $checks[] = "$migrationCount migraciones ejecutadas";
    } else {
        echo "❌ Tabla de migraciones no existe\n";
        $errors[] = "Migraciones no ejecutadas";
    }

    // Verificar tablas principales
    $mainTables = ['users', 'clientes', 'contratos', 'deudas', 'pagos'];
    foreach ($mainTables as $table) {
        $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='$table'");
        if ($stmt->fetch()) {
            echo "✅ Tabla $table existe\n";
            $checks[] = "Tabla $table creada";
        } else {
            echo "❌ Tabla $table no existe\n";
            $errors[] = "Tabla $table no existe";
        }
    }

} catch (Exception $e) {
    echo "❌ Error de conexión a BD: " . $e->getMessage() . "\n";
    $errors[] = "No se puede conectar a la base de datos";
}

// 5. Verificar permisos de directorios
echo "\n🔒 VERIFICANDO PERMISOS...\n";
echo "-" . str_repeat("-", 50) . "\n";

$writableDirs = ['storage', 'bootstrap/cache'];
foreach ($writableDirs as $dir) {
    if (is_writable($dir)) {
        echo "✅ $dir es escribible\n";
        $checks[] = "Directorio $dir escribible";
    } else {
        echo "⚠️ $dir no es escribible\n";
        $warnings[] = "Directorio $dir necesita permisos de escritura";
    }
}

// 6. Verificar archivos críticos del sistema
echo "\n📋 VERIFICANDO ARCHIVOS DEL SISTEMA...\n";
echo "-" . str_repeat("-", 50) . "\n";

$systemFiles = [
    'artisan' => 'Comando artisan de Laravel',
    'routes/web.php' => 'Rutas web',
    'app/Http/Kernel.php' => 'Kernel HTTP',
    'app/Providers/AppServiceProvider.php' => 'Service Provider principal'
];

foreach ($systemFiles as $file => $description) {
    if (file_exists($file)) {
        echo "✅ $file - $description\n";
        $checks[] = "$description presente";
    } else {
        echo "❌ $file - NO EXISTE\n";
        $errors[] = "$description no encontrado";
    }
}

// 7. Verificar que no hay archivos temporales
echo "\n🧹 VERIFICANDO LIMPIEZA...\n";
echo "-" . str_repeat("-", 50) . "\n";

$tempPatterns = [
    'check_*.php',
    'test_*.php', 
    'simple_*.php',
    'debug_*.php',
    'temp_*.php'
];

$tempFilesFound = 0;
foreach ($tempPatterns as $pattern) {
    $files = glob($pattern);
    $tempFilesFound += count($files);
    if (count($files) > 0) {
        foreach ($files as $file) {
            echo "⚠️ Archivo temporal encontrado: $file\n";
            $warnings[] = "Archivo temporal $file aún existe";
        }
    }
}

if ($tempFilesFound === 0) {
    echo "✅ No se encontraron archivos temporales\n";
    $checks[] = "Proyecto limpio de archivos temporales";
}

// 8. Resumen final
echo "\n📊 RESUMEN DE VERIFICACIÓN\n";
echo "=" . str_repeat("=", 60) . "\n";

echo "✅ CHECKS EXITOSOS: " . count($checks) . "\n";
foreach ($checks as $check) {
    echo "   • $check\n";
}

if (!empty($warnings)) {
    echo "\n⚠️ ADVERTENCIAS: " . count($warnings) . "\n";
    foreach ($warnings as $warning) {
        echo "   • $warning\n";
    }
}

if (!empty($errors)) {
    echo "\n❌ ERRORES CRÍTICOS: " . count($errors) . "\n";
    foreach ($errors as $error) {
        echo "   • $error\n";
    }
}

// Estado final
echo "\n🎯 ESTADO FINAL DEL SISTEMA\n";
echo "=" . str_repeat("=", 60) . "\n";

if (empty($errors)) {
    if (empty($warnings)) {
        echo "🎉 SISTEMA COMPLETAMENTE OPTIMIZADO\n";
        echo "✅ El proyecto está listo para producción\n";
        echo "✅ Todas las verificaciones pasaron exitosamente\n";
        echo "🚀 Puede proceder con el despliegue\n";
    } else {
        echo "✅ SISTEMA FUNCIONAL CON ADVERTENCIAS MENORES\n";
        echo "⚠️ Hay " . count($warnings) . " advertencias que pueden corregirse\n";
        echo "🚀 El sistema puede desplegarse, pero revise las advertencias\n";
    }
} else {
    echo "❌ SISTEMA CON ERRORES CRÍTICOS\n";
    echo "🔧 Debe corregir " . count($errors) . " errores antes del despliegue\n";
    echo "⚠️ No despliegue hasta resolver todos los errores\n";
}

echo "\n📋 PRÓXIMOS PASOS RECOMENDADOS:\n";
echo "1. Revisar GUIA_DESPLIEGUE_PRODUCCION.md\n";
echo "2. Configurar .env.production para su servidor\n";
echo "3. Ejecutar php artisan optimize en producción\n";
echo "4. Configurar backups automáticos\n";
echo "5. Implementar monitoreo de logs\n";

echo "\n🎉 VERIFICACIÓN COMPLETADA\n";
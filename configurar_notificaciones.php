<?php

/**
 * Script para configurar el sistema de notificaciones WhatsApp
 */

// Cargar Laravel
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use App\Models\Notificacion;
use App\Models\Cliente;

echo "🚀 Configurando Sistema de Notificaciones WhatsApp\n";
echo "================================================\n\n";

try {
    // 1. Ejecutar migraciones
    echo "1. Ejecutando migraciones...\n";
    Artisan::call('migrate', ['--force' => true]);
    echo "   ✅ Migraciones ejecutadas\n\n";

    // 2. Verificar tablas
    echo "2. Verificando estructura de base de datos...\n";
    
    $tablas = ['notificaciones', 'clientes', 'deudas', 'pagos'];
    foreach ($tablas as $tabla) {
        if (Schema::hasTable($tabla)) {
            echo "   ✅ Tabla '$tabla' existe\n";
        } else {
            echo "   ❌ Tabla '$tabla' no existe\n";
        }
    }
    echo "\n";

    // 3. Verificar configuración
    echo "3. Verificando configuración de WhatsApp...\n";
    
    $config = [
        'ULTRAMSG_INSTANCE_ID' => env('ULTRAMSG_INSTANCE_ID'),
        'ULTRAMSG_TOKEN' => env('ULTRAMSG_TOKEN'),
        'ULTRAMSG_BASE_URL' => env('ULTRAMSG_BASE_URL')
    ];
    
    foreach ($config as $key => $value) {
        if ($value && $value !== 'your_token_here' && $value !== 'instance123456') {
            echo "   ✅ $key configurado\n";
        } else {
            echo "   ⚠️ $key no configurado o usando valor por defecto\n";
        }
    }
    echo "\n";

    // 4. Crear datos de prueba
    echo "4. Creando datos de prueba...\n";
    
    // Verificar si hay clientes
    $clientesCount = DB::table('clientes')->count();
    echo "   Clientes existentes: $clientesCount\n";
    
    if ($clientesCount === 0) {
        echo "   Creando clientes de prueba...\n";
        
        $clientesPrueba = [
            ['nombre' => 'Juan Pérez', 'telefono' => '77123456', 'email' => 'juan@email.com'],
            ['nombre' => 'María González', 'telefono' => '77234567', 'email' => 'maria@email.com'],
            ['nombre' => 'Carlos Rodríguez', 'telefono' => '77345678', 'email' => 'carlos@email.com'],
        ];
        
        foreach ($clientesPrueba as $cliente) {
            DB::table('clientes')->insert([
                'nombre' => $cliente['nombre'],
                'telefono' => $cliente['telefono'],
                'email' => $cliente['email'],
                'direccion' => 'Dirección de prueba',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
        
        echo "   ✅ Clientes de prueba creados\n";
    }
    
    // Crear notificación de prueba
    echo "   Creando notificación de prueba...\n";
    
    $primerCliente = DB::table('clientes')->first();
    if ($primerCliente) {
        $notificacionPrueba = [
            'cliente_id' => $primerCliente->id,
            'tipo' => 'promociones',
            'canal' => 'whatsapp',
            'destinatario' => $primerCliente->telefono,
            'titulo' => 'Notificación de Prueba',
            'mensaje' => '🎉 ¡Hola! Esta es una notificación de prueba del sistema WhatsApp de TPLink Bolivia.',
            'estado' => 'pendiente',
            'prioridad' => 'normal',
            'created_at' => now(),
            'updated_at' => now()
        ];
        
        DB::table('notificaciones')->insert($notificacionPrueba);
        echo "   ✅ Notificación de prueba creada\n";
    }
    echo "\n";

    // 5. Mostrar estadísticas
    echo "5. Estadísticas del sistema...\n";
    
    $stats = [
        'Clientes' => DB::table('clientes')->count(),
        'Notificaciones' => DB::table('notificaciones')->count(),
        'Notificaciones Pendientes' => DB::table('notificaciones')->where('estado', 'pendiente')->count(),
        'Deudas' => DB::table('deudas')->count() ?? 0,
        'Pagos' => DB::table('pagos')->count() ?? 0,
    ];
    
    foreach ($stats as $key => $value) {
        echo "   $key: $value\n";
    }
    echo "\n";

    // 6. Mostrar comandos útiles
    echo "6. Comandos útiles para notificaciones:\n";
    echo "   php artisan notificaciones:procesar              # Procesar toda la cola\n";
    echo "   php artisan notificaciones:procesar --tipo=cola  # Solo cola pendiente\n";
    echo "   php artisan notificaciones:procesar --tipo=deudas # Solo deudas vencidas\n";
    echo "   php artisan notificaciones:procesar --tipo=recordatorios # Solo recordatorios\n";
    echo "\n";

    // 7. Mostrar configuración necesaria
    echo "7. Configuración necesaria en .env:\n";
    echo "   ULTRAMSG_INSTANCE_ID=tu_instance_id\n";
    echo "   ULTRAMSG_TOKEN=tu_token_aqui\n";
    echo "   ULTRAMSG_BASE_URL=https://api.ultramsg.com\n";
    echo "\n";

    // 8. Acceso al sistema
    echo "8. Acceso al sistema:\n";
    echo "   URL: http://localhost:8000/notificaciones\n";
    echo "   Menú: Notificaciones en el sidebar\n";
    echo "\n";

    echo "🎉 Sistema de Notificaciones WhatsApp configurado exitosamente!\n";
    echo "================================================\n";
    
    echo "\n📱 Próximos pasos:\n";
    echo "1. Configurar credenciales de UltraMsg en .env\n";
    echo "2. Probar conexión con WhatsApp\n";
    echo "3. Enviar notificaciones de prueba\n";
    echo "4. Configurar cron job para automatización\n";

} catch (Exception $e) {
    echo "❌ Error durante la configuración: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
?>

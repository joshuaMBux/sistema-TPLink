<?php

use Illuminate\Contracts\Console\Kernel;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

try {
    echo "== Prueba de Notificaciones ==\n";

    /** @var \App\Models\Cliente $cliente */
    $cliente = \App\Models\Cliente::first();
    if (!$cliente) {
        $cliente = \App\Models\Cliente::create([
            'nombre' => 'Cliente Prueba Noti',
            'telefono' => '70000000',
            'email' => 'prueba-noti@example.com',
            'direccion' => 'Calle Falsa 123',
            'estado' => true,
        ]);
        echo "Cliente de prueba creado: {$cliente->id}\n";
    } else {
        echo "Usando cliente existente: {$cliente->id}\n";
    }

    /** @var \App\Services\NotificacionService $service */
    $service = app(\App\Services\NotificacionService::class);

    $noti = $service->crearNotificacion([
        'cliente_id' => $cliente->id,
        'tipo' => 'promociones',
        'canal' => 'whatsapp',
        'destinatario' => $cliente->telefono ?? '70000000',
        'titulo' => 'Mensaje de Prueba',
        'mensaje' => 'Hola! Este es un mensaje de prueba desde el test_notificaciones.php',
        'prioridad' => 'baja'
    ]);

    if (!$noti) {
        echo "FALLO: No se pudo crear la notificación.\n";
        exit(1);
    }

    echo "Notificación creada: ID {$noti->id}, estado={$noti->estado}\n";

    // Intentar enviar (si no hay credenciales reales, probablemente fallará)
    $enviado = $service->enviarNotificacion($noti);

    $noti->refresh();
    echo "Resultado de envío: " . ($enviado ? 'OK' : 'FALLIDO') . "\n";
    echo "Estado final: {$noti->estado}\n";
    if ($noti->error_mensaje) {
        echo "Error: {$noti->error_mensaje}\n";
    }

    echo "Hecho.\n";
} catch (Throwable $e) {
    echo "ERROR: {$e->getMessage()}\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}

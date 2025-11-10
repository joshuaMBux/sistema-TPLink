<?php

return [
    'ultramsg' => [
        'instance_id' => env('ULTRAMSG_INSTANCE_ID', 'instance123456'),
        'token' => env('ULTRAMSG_TOKEN', 'your_token_here'),
        'base_url' => env('ULTRAMSG_BASE_URL', 'https://api.ultramsg.com'),
        'webhook_url' => env('ULTRAMSG_WEBHOOK_URL', null),
        'webhook_token' => env('ULTRAMSG_WEBHOOK_TOKEN', null),
    ],

    'configuracion' => [
        'max_intentos' => env('WHATSAPP_MAX_INTENTOS', 3),
        'pausa_entre_mensajes' => env('WHATSAPP_PAUSA_SEGUNDOS', 1),
        'limite_diario' => env('WHATSAPP_LIMITE_DIARIO', 1000),
        'horario_envio' => [
            'inicio' => env('WHATSAPP_HORARIO_INICIO', '08:00'),
            'fin' => env('WHATSAPP_HORARIO_FIN', '20:00'),
        ],
    ],

    'plantillas' => [
        'deuda_vencida' => [
            'emoji' => '🚨',
            'color' => '#dc3545',
            'urgencia' => 'alta'
        ],
        'pago_recibido' => [
            'emoji' => '✅',
            'color' => '#28a745',
            'urgencia' => 'normal'
        ],
        'recordatorio_pago' => [
            'emoji' => '⏰',
            'color' => '#ffc107',
            'urgencia' => 'normal'
        ],
        'promociones' => [
            'emoji' => '🎉',
            'color' => '#17a2b8',
            'urgencia' => 'baja'
        ],
        'mantenimiento' => [
            'emoji' => '🔧',
            'color' => '#6c757d',
            'urgencia' => 'normal'
        ],
    ],

    'logs' => [
        'habilitado' => env('WHATSAPP_LOGS_ENABLED', true),
        'nivel' => env('WHATSAPP_LOG_LEVEL', 'info'),
        'archivo' => storage_path('logs/whatsapp.log'),
    ],
];

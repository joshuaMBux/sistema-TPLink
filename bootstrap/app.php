<?php

use Illuminate\Foundation\Application;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function (Schedule $schedule): void {
        // Recordatorios 3 días antes del vencimiento (diario a las 09:00)
        $schedule->command('notificaciones:procesar --tipo=recordatorios')->dailyAt('09:00');

        // Procesar cola periódicamente para despachar los pendientes
        $schedule->command('notificaciones:procesar --tipo=cola')->everyTenMinutes();

        // (Opcional) Notificar deudas vencidas una vez al día
        $schedule->command('notificaciones:procesar --tipo=deudas')->dailyAt('10:00');
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

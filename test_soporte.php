<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TicketSoporte;
use App\Models\Cliente;

try {
    echo "=== PROBANDO SISTEMA DE SOPORTE ===\n\n";
    
    // Verificar cantidad actual de tickets
    $totalTickets = TicketSoporte::count();
    echo "📊 Total de tickets actuales: {$totalTickets}\n";
    
    // Buscar un ticket existente para probar acciones
    $ticket = TicketSoporte::first();
    if ($ticket) {
        echo "🎫 Ticket encontrado: #{$ticket->id} - {$ticket->titulo}\n";
        echo "   Estado actual: {$ticket->estado}\n";
        echo "   Prioridad: {$ticket->prioridad}\n";
        
        // Verificar si el cliente existe
        if ($ticket->cliente) {
            echo "   Cliente: {$ticket->cliente->nombre} {$ticket->cliente->apellido}\n";
        } else {
            echo "   ⚠️  Cliente no encontrado\n";
        }
    }
    
    // Verificar técnicos disponibles
    $tecnicos = \App\Models\User::where('rol', 'tecnico')->get();
    echo "\n👨‍💻 Técnicos disponibles: {$tecnicos->count()}\n";
    foreach ($tecnicos as $tecnico) {
        echo "   - {$tecnico->name} (ID: {$tecnico->id})\n";
    }
    
    // Probar estadísticas
    $estadisticas = [
        'pendientes' => TicketSoporte::where('estado', 'pendiente')->count(),
        'en_proceso' => TicketSoporte::where('estado', 'en_proceso')->count(),
        'resueltos' => TicketSoporte::where('estado', 'resuelto')->count(),
        'asignados' => TicketSoporte::where('estado', 'asignado')->count(),
    ];
    
    echo "\n📈 Estadísticas:\n";
    foreach ($estadisticas as $estado => $cantidad) {
        echo "   {$estado}: {$cantidad}\n";
    }
    
    echo "\n✅ Sistema de soporte verificado correctamente\n";
    echo "🌐 Accede a: http://127.0.0.1:8000/soporte\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
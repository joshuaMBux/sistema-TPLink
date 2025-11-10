<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TicketSoporte;
use App\Models\User;

try {
    echo "=== DEBUG: PROBLEMA CON MIS-TAREAS ===\n\n";
    
    // 1. Verificar usuarios técnicos
    $tecnicos = User::where('rol', 'tecnico')->get();
    echo "👨‍💻 Técnicos en base de datos: {$tecnicos->count()}\n";
    
    foreach ($tecnicos as $tecnico) {
        echo "   - {$tecnico->name} (ID: {$tecnico->id})\n";
        
        // Contar tickets asignados a cada técnico
        $ticketsAsignados = TicketSoporte::where('tecnico_id', $tecnico->id)->count();
        echo "     Tickets asignados: {$ticketsAsignados}\n";
    }
    
    // 2. Verificar todos los usuarios del sistema
    echo "\n👤 Todos los usuarios:\n";
    $usuarios = User::all();
    foreach ($usuarios as $usuario) {
        $rol = $usuario->rol ? $usuario->rol : 'sin rol';
        echo "   - {$usuario->name} (ID: {$usuario->id}, Rol: {$rol})\n";
    }
    
    // 3. Verificar tickets con técnicos asignados
    echo "\n🎫 Tickets con técnicos asignados:\n";
    $ticketsConTecnico = TicketSoporte::whereNotNull('tecnico_id')->with('tecnico')->get();
    
    foreach ($ticketsConTecnico as $ticket) {
        echo "   - Ticket #{$ticket->id}: {$ticket->titulo}\n";
        echo "     Técnico: " . ($ticket->tecnico ? $ticket->tecnico->name : 'NULL') . " (ID: {$ticket->tecnico_id})\n";
    }
    
    // 4. Simular el método misTareas con cada técnico
    echo "\n🔍 SIMULANDO MÉTODO misTareas:\n";
    foreach ($tecnicos as $tecnico) {
        echo "\n   Para técnico {$tecnico->name} (ID: {$tecnico->id}):\n";
        
        $soportes = TicketSoporte::where('tecnico_id', $tecnico->id)
                                  ->with('cliente')
                                  ->orderBy('prioridad', 'desc')
                                  ->get();
        
        echo "     Encontrados: {$soportes->count()} tickets\n";
        
        foreach ($soportes as $soporte) {
            echo "       - #{$soporte->id}: {$soporte->titulo} (Estado: {$soporte->estado})\n";
        }
    }
    
    echo "\n✅ Debug completado\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
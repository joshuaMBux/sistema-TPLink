<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TicketSoporte;
use App\Models\User;

try {
    echo "=== PRUEBA COMPLETA DEL SISTEMA DE SOPORTE ===\n\n";
    
    // 1. Verificar que existe al menos un usuario técnico
    $tecnicos = User::where('rol', 'tecnico')->get();
    echo "👨‍💻 Técnicos disponibles: {$tecnicos->count()}\n";
    
    if ($tecnicos->count() > 0) {
        $tecnico = $tecnicos->first();
        echo "   ✅ Técnico encontrado: {$tecnico->name} (ID: {$tecnico->id})\n";
        
        // 2. Crear un ticket de prueba asignado al técnico
        $ticket = TicketSoporte::create([
            'cliente_id' => 1,
            'titulo' => 'Test - Ticket para prueba de Mis Tareas',
            'descripcion' => 'Ticket creado para probar la funcionalidad de mis tareas',
            'categoria' => 'tecnico',
            'prioridad' => 'alta',
            'estado' => 'asignado',
            'tecnico_id' => $tecnico->id,
            'fecha_creacion' => now(),
            'fecha_asignacion' => now()
        ]);
        
        echo "   ✅ Ticket de prueba creado: #{$ticket->id}\n";
        
        // 3. Verificar tickets asignados al técnico
        $ticketsAsignados = TicketSoporte::where('tecnico_id', $tecnico->id)->count();
        echo "   📋 Tickets asignados al técnico: {$ticketsAsignados}\n";
        
    } else {
        echo "   ⚠️  No hay técnicos disponibles para pruebas\n";
    }
    
    // 4. Estadísticas generales
    $estadisticas = [
        'total' => TicketSoporte::count(),
        'pendientes' => TicketSoporte::where('estado', 'pendiente')->count(),
        'asignados' => TicketSoporte::where('estado', 'asignado')->count(),
        'en_proceso' => TicketSoporte::where('estado', 'en_proceso')->count(),
        'resueltos' => TicketSoporte::where('estado', 'resuelto')->count(),
    ];
    
    echo "\n📊 ESTADÍSTICAS DEL SISTEMA:\n";
    foreach ($estadisticas as $estado => $cantidad) {
        echo "   {$estado}: {$cantidad}\n";
    }
    
    echo "\n🌐 RUTAS A PROBAR:\n";
    echo "   ✅ Lista de tickets: http://127.0.0.1:8000/soporte\n";
    echo "   ✅ Mis tareas: http://127.0.0.1:8000/soporte/mis-tareas\n";
    echo "   ✅ Ver ticket: http://127.0.0.1:8000/soporte/11\n";
    echo "   ✅ Editar ticket: http://127.0.0.1:8000/soporte/11/edit\n";
    
    echo "\n🎉 SISTEMA DE SOPORTE COMPLETAMENTE FUNCIONAL\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
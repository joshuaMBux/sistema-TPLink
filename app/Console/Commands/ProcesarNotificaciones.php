<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\NotificacionService;
use App\Models\Cliente;
use App\Models\Deuda;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ProcesarNotificaciones extends Command
{
    protected $signature = 'notificaciones:procesar {--tipo=all : Tipo de notificación a procesar (all, cola, deudas, recordatorios)}';
    protected $description = 'Procesa notificaciones automáticamente';

    private $notificacionService;

    public function __construct(NotificacionService $notificacionService)
    {
        parent::__construct();
        $this->notificacionService = $notificacionService;
    }

    public function handle()
    {
        $tipo = $this->option('tipo');
        
        $this->info("🚀 Iniciando procesamiento de notificaciones: {$tipo}");
        
        try {
            switch ($tipo) {
                case 'cola':
                    $this->procesarCola();
                    break;
                case 'deudas':
                    $this->procesarDeudasVencidas();
                    break;
                case 'recordatorios':
                    $this->procesarRecordatorios();
                    break;
                case 'all':
                default:
                    $this->procesarCola();
                    $this->procesarDeudasVencidas();
                    $this->procesarRecordatorios();
                    break;
            }
            
            $this->info("✅ Procesamiento completado exitosamente");
            
        } catch (\Exception $e) {
            $this->error("❌ Error durante el procesamiento: " . $e->getMessage());
            Log::error('Error en comando procesar notificaciones', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    private function procesarCola()
    {
        $this->info("📨 Procesando cola de notificaciones pendientes...");
        
        $resultado = $this->notificacionService->procesarColaPendientes();
        
        $this->info("   ✓ Procesadas: {$resultado['procesadas']}");
        $this->info("   ✓ Exitosas: {$resultado['exitosas']}");
        
        if ($resultado['procesadas'] > 0) {
            $porcentaje = round(($resultado['exitosas'] / $resultado['procesadas']) * 100, 2);
            $this->info("   ✓ Tasa de éxito: {$porcentaje}%");
        }
    }

    private function procesarDeudasVencidas()
    {
        $this->info("🚨 Procesando deudas vencidas...");
        
        $deudasVencidas = DB::table('deudas')
            ->join('clientes', 'deudas.cliente_id', '=', 'clientes.id')
            ->where('deudas.estado', 'pendiente')
            ->where('deudas.fecha_vencimiento', '<', now())
            ->whereNotNull('clientes.telefono')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('notificaciones')
                    ->whereColumn('notificaciones.cliente_id', 'deudas.cliente_id')
                    ->where('notificaciones.tipo', 'deuda_vencida')
                    ->where('notificaciones.created_at', '>=', now()->subDays(1));
            })
            ->select('deudas.*', 'clientes.nombre as cliente_nombre', 'clientes.telefono')
            ->get();

        $notificacionesCreadas = 0;

        foreach ($deudasVencidas as $deuda) {
            $cliente = Cliente::find($deuda->cliente_id);
            
            if (!$cliente) {
                $this->warn("   ⚠️ Cliente no encontrado: {$deuda->cliente_id}");
                continue;
            }

            $deudaModel = (object) [
                'id' => $deuda->id,
                'monto' => $deuda->monto,
                'fecha_vencimiento' => $deuda->fecha_vencimiento
            ];

            $notificacion = $this->notificacionService->notificarDeudaVencida($cliente, $deudaModel);
            
            if ($notificacion) {
                $notificacionesCreadas++;
                $this->info("   ✓ Notificación creada para: {$cliente->nombre}");
            }
        }

        $this->info("   ✓ Total notificaciones de deudas vencidas creadas: {$notificacionesCreadas}");
    }

    private function procesarRecordatorios()
    {
        $this->info("⏰ Procesando recordatorios de pago...");
        
        // Recordatorios 3 días antes del vencimiento
        $deudasProximas = DB::table('deudas')
            ->join('clientes', 'deudas.cliente_id', '=', 'clientes.id')
            ->where('deudas.estado', 'pendiente')
            ->whereBetween('deudas.fecha_vencimiento', [
                now()->addDays(2)->startOfDay(),
                now()->addDays(4)->endOfDay()
            ])
            ->whereNotNull('clientes.telefono')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('notificaciones')
                    ->whereColumn('notificaciones.cliente_id', 'deudas.cliente_id')
                    ->where('notificaciones.tipo', 'recordatorio_pago')
                    ->where('notificaciones.created_at', '>=', now()->subDays(1));
            })
            ->select('deudas.*', 'clientes.nombre as cliente_nombre', 'clientes.telefono')
            ->get();

        $recordatoriosCreados = 0;

        foreach ($deudasProximas as $deuda) {
            $cliente = Cliente::find($deuda->cliente_id);
            
            if (!$cliente) {
                $this->warn("   ⚠️ Cliente no encontrado: {$deuda->cliente_id}");
                continue;
            }

            $deudaModel = (object) [
                'id' => $deuda->id,
                'monto' => $deuda->monto,
                'fecha_vencimiento' => $deuda->fecha_vencimiento
            ];

            $notificacion = $this->notificacionService->notificarRecordatorioPago($cliente, $deudaModel);
            
            if ($notificacion) {
                $recordatoriosCreados++;
                $this->info("   ✓ Recordatorio creado para: {$cliente->nombre}");
            }
        }

        $this->info("   ✓ Total recordatorios creados: {$recordatoriosCreados}");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Notificacion;
use App\Models\Cliente;
use App\Services\NotificacionService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class NotificacionController extends Controller
{
    private $notificacionService;
    private $whatsAppService;

    public function __construct(NotificacionService $notificacionService, WhatsAppService $whatsAppService)
    {
        $this->notificacionService = $notificacionService;
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Mostrar lista de notificaciones
     */
    public function index(Request $request)
    {
        try {
            $query = Notificacion::with('cliente')
                ->orderBy('created_at', 'desc');

            // Filtros
            if ($request->filled('estado')) {
                $query->where('estado', $request->estado);
            }

            if ($request->filled('tipo')) {
                $query->where('tipo', $request->tipo);
            }

            if ($request->filled('canal')) {
                $query->where('canal', $request->canal);
            }

            if ($request->filled('cliente_id')) {
                $query->where('cliente_id', $request->cliente_id);
            }

            $notificaciones = $query->paginate(20);

            // Estadísticas
            $estadisticas = [
                'total' => Notificacion::count(),
                'pendientes' => Notificacion::where('estado', 'pendiente')->count(),
                'enviadas' => Notificacion::where('estado', 'enviado')->count(),
                'fallidas' => Notificacion::where('estado', 'fallido')->count(),
                'whatsapp' => Notificacion::where('canal', 'whatsapp')->count()
            ];

            return view('notificaciones.index', compact('notificaciones', 'estadisticas'));
        } catch (\Exception $e) {
            Log::error('Error en notificaciones index', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error al cargar notificaciones');
        }
    }

    /**
     * Mostrar detalles de una notificación
     */
    public function show(Notificacion $notificacion)
    {
        try {
            $notificacion->load('cliente');
            return view('notificaciones.show', compact('notificacion'));
        } catch (\Exception $e) {
            Log::error('Error mostrando notificación', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error al cargar notificación');
        }
    }

    /**
     * Enviar notificación específica
     */
    public function enviar(Notificacion $notificacion)
    {
        try {
            if ($notificacion->estado !== 'pendiente') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo se pueden enviar notificaciones pendientes'
                ], 400);
            }

            $resultado = $this->notificacionService->enviarNotificacion($notificacion);

            if ($resultado) {
                return response()->json([
                    'success' => true,
                    'message' => 'Notificación enviada exitosamente'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al enviar notificación'
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('Error enviando notificación', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    /**
     * Procesar cola de notificaciones
     */
    public function procesarCola()
    {
        try {
            $resultado = $this->notificacionService->procesarColaPendientes();

            return response()->json([
                'success' => true,
                'message' => "Procesadas: {$resultado['procesadas']}, Exitosas: {$resultado['exitosas']}"
            ]);
        } catch (\Exception $e) {
            Log::error('Error procesando cola', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar cola'
            ], 500);
        }
    }

    /**
     * Enviar mensaje personalizado
     */
    public function enviarPersonalizado(Request $request)
    {
        try {
            $request->validate([
                'cliente_id' => 'required|exists:clientes,id',
                'mensaje' => 'required|string|max:1000',
                'tipo' => 'required|in:' . implode(',', array_keys(Notificacion::TIPOS))
            ]);

            $cliente = Cliente::findOrFail($request->cliente_id);

            // Validar que el cliente tenga teléfono para WhatsApp
            if (empty($cliente->telefono)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El cliente seleccionado no tiene un número de teléfono registrado.'
                ], 422);
            }

            $notificacion = $this->notificacionService->crearNotificacion([
                'cliente_id' => $cliente->id,
                'tipo' => $request->tipo,
                'canal' => 'whatsapp',
                'destinatario' => $cliente->telefono,
                'titulo' => 'Mensaje Personalizado',
                'mensaje' => $request->mensaje,
                'prioridad' => 'normal'
            ]);

            if ($notificacion) {
                $enviado = $this->notificacionService->enviarNotificacion($notificacion);
                
                if ($enviado) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Mensaje enviado exitosamente'
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al enviar mensaje'
            ], 500);

        } catch (\Exception $e) {
            Log::error('Error enviando mensaje personalizado', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    /**
     * Verificar estado de WhatsApp
     */
    public function verificarWhatsApp()
    {
        try {
            $estado = $this->whatsAppService->obtenerEstado();
            
            return response()->json([
                'success' => true,
                'estado' => $estado
            ]);
        } catch (\Exception $e) {
            Log::error('Error verificando WhatsApp', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al verificar estado de WhatsApp'
            ], 500);
        }
    }

    /**
     * Notificar deudas vencidas masivamente
     */
    public function notificarDeudasVencidas()
    {
        try {
            $deudasVencidas = DB::table('deudas')
                ->join('clientes', 'deudas.cliente_id', '=', 'clientes.id')
                ->where('deudas.estado', 'pendiente')
                ->where('deudas.fecha_vencimiento', '<', now())
                ->whereNotNull('clientes.telefono')
                ->select('deudas.*', 'clientes.nombre as cliente_nombre', 'clientes.telefono')
                ->get();

            $notificacionesCreadas = 0;

            foreach ($deudasVencidas as $deuda) {
                $cliente = Cliente::find($deuda->cliente_id);
                $deudaModel = (object) [
                    'id' => $deuda->id,
                    'monto' => $deuda->monto,
                    'fecha_vencimiento' => $deuda->fecha_vencimiento
                ];

                $notificacion = $this->notificacionService->notificarDeudaVencida($cliente, $deudaModel);
                
                if ($notificacion) {
                    $notificacionesCreadas++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Se crearon {$notificacionesCreadas} notificaciones de deudas vencidas"
            ]);

        } catch (\Exception $e) {
            Log::error('Error notificando deudas vencidas', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar notificaciones'
            ], 500);
        }
    }

    /**
     * Cancelar notificación
     */
    public function cancelar(Notificacion $notificacion)
    {
        try {
            if ($notificacion->estado !== 'pendiente') {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo se pueden cancelar notificaciones pendientes'
                ], 400);
            }

            $notificacion->update(['estado' => 'cancelado']);

            return response()->json([
                'success' => true,
                'message' => 'Notificación cancelada exitosamente'
            ]);
        } catch (\Exception $e) {
            Log::error('Error cancelando notificación', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Error al cancelar notificación'
            ], 500);
        }
    }
}

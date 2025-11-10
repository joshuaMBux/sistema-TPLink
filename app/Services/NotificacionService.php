<?php

namespace App\Services;

use App\Models\Notificacion;
use App\Models\Cliente;
use App\Models\Deuda;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class NotificacionService
{
    private $whatsAppService;

    public function __construct(WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Crear notificación de deuda vencida
     */
    public function notificarDeudaVencida(Cliente $cliente, Deuda $deuda)
    {
        $mensaje = $this->generarMensajeDeudaVencida($cliente, $deuda);
        
        return $this->crearNotificacion([
            'cliente_id' => $cliente->id,
            'tipo' => 'deuda_vencida',
            'canal' => 'whatsapp',
            'destinatario' => $cliente->telefono,
            'titulo' => 'Deuda Vencida',
            'mensaje' => $mensaje,
            'datos_adicionales' => [
                'deuda_id' => $deuda->id,
                'monto' => $deuda->monto,
                'fecha_vencimiento' => $deuda->fecha_vencimiento
            ],
            'prioridad' => 'alta'
        ]);
    }

    /**
     * Crear notificación de pago recibido
     */
    public function notificarPagoRecibido(Cliente $cliente, $pago)
    {
        $mensaje = $this->generarMensajePagoRecibido($cliente, $pago);
        
        return $this->crearNotificacion([
            'cliente_id' => $cliente->id,
            'tipo' => 'pago_recibido',
            'canal' => 'whatsapp',
            'destinatario' => $cliente->telefono,
            'titulo' => 'Pago Recibido',
            'mensaje' => $mensaje,
            'datos_adicionales' => [
                'pago_id' => $pago['id'] ?? null,
                'monto' => $pago['monto'] ?? null,
                'metodo' => $pago['metodo'] ?? null
            ],
            'prioridad' => 'normal'
        ]);
    }

    /**
     * Crear notificación de recordatorio de pago
     */
    public function notificarRecordatorioPago(Cliente $cliente, Deuda $deuda)
    {
        $mensaje = $this->generarMensajeRecordatorio($cliente, $deuda);
        
        return $this->crearNotificacion([
            'cliente_id' => $cliente->id,
            'tipo' => 'recordatorio_pago',
            'canal' => 'whatsapp',
            'destinatario' => $cliente->telefono,
            'titulo' => 'Recordatorio de Pago',
            'mensaje' => $mensaje,
            'datos_adicionales' => [
                'deuda_id' => $deuda->id,
                'monto' => $deuda->monto,
                'fecha_vencimiento' => $deuda->fecha_vencimiento
            ],
            'prioridad' => 'normal'
        ]);
    }

    /**
     * Crear notificación de promoción
     */
    public function notificarPromocion(Cliente $cliente, $titulo, $mensaje, $imagenUrl = null)
    {
        return $this->crearNotificacion([
            'cliente_id' => $cliente->id,
            'tipo' => 'promociones',
            'canal' => 'whatsapp',
            'destinatario' => $cliente->telefono,
            'titulo' => $titulo,
            'mensaje' => $mensaje,
            'datos_adicionales' => [
                'imagen_url' => $imagenUrl
            ],
            'prioridad' => 'baja'
        ]);
    }

    /**
     * Crear notificación genérica
     */
    public function crearNotificacion($datos)
    {
        try {
            $notificacion = Notificacion::create($datos);
            
            Log::info('Notificación creada', [
                'id' => $notificacion->id,
                'tipo' => $notificacion->tipo,
                'cliente_id' => $notificacion->cliente_id
            ]);

            return $notificacion;
        } catch (\Exception $e) {
            Log::error('Error creando notificación', [
                'error' => $e->getMessage(),
                'datos' => $datos
            ]);
            
            return null;
        }
    }

    /**
     * Enviar notificación
     */
    public function enviarNotificacion(Notificacion $notificacion)
    {
        try {
            if ($notificacion->canal === 'whatsapp') {
                return $this->enviarWhatsApp($notificacion);
            }

            Log::warning('Canal de notificación no soportado', [
                'canal' => $notificacion->canal,
                'notificacion_id' => $notificacion->id
            ]);

            return false;
        } catch (\Exception $e) {
            Log::error('Error enviando notificación', [
                'notificacion_id' => $notificacion->id,
                'error' => $e->getMessage()
            ]);

            $notificacion->marcarComoFallido($e->getMessage());
            return false;
        }
    }

    /**
     * Enviar por WhatsApp
     */
    private function enviarWhatsApp(Notificacion $notificacion)
    {
        $datos = $notificacion->datos_adicionales ?? [];
        $resultado = null;

        // Si tiene imagen, enviar con imagen
        if (isset($datos['imagen_url']) && $datos['imagen_url']) {
            $resultado = $this->whatsAppService->enviarImagen(
                $notificacion->destinatario,
                $notificacion->mensaje,
                $datos['imagen_url']
            );
        } else {
            // Enviar solo texto
            $resultado = $this->whatsAppService->enviarTexto(
                $notificacion->destinatario,
                $notificacion->mensaje
            );
        }

        if ($resultado['success']) {
            $notificacion->marcarComoEnviado();
            return true;
        } else {
            $notificacion->marcarComoFallido($resultado['error']);
            return false;
        }
    }

    /**
     * Procesar cola de notificaciones pendientes
     */
    public function procesarColaPendientes()
    {
        $notificaciones = Notificacion::pendientes()
            ->where('intentos', '<', 3)
            ->orderBy('prioridad', 'desc')
            ->orderBy('created_at', 'asc')
            ->limit(10)
            ->get();

        $procesadas = 0;
        $exitosas = 0;

        foreach ($notificaciones as $notificacion) {
            if ($this->enviarNotificacion($notificacion)) {
                $exitosas++;
            }
            $procesadas++;
            
            // Pausa entre mensajes para evitar límites de API
            sleep(1);
        }

        Log::info('Cola de notificaciones procesada', [
            'procesadas' => $procesadas,
            'exitosas' => $exitosas
        ]);

        return [
            'procesadas' => $procesadas,
            'exitosas' => $exitosas
        ];
    }

    /**
     * Generar mensaje de deuda vencida
     */
    private function generarMensajeDeudaVencida(Cliente $cliente, Deuda $deuda)
    {
        $diasVencidos = Carbon::now()->diffInDays(Carbon::parse($deuda->fecha_vencimiento));
        
        return "🚨 *DEUDA VENCIDA* 🚨\n\n" .
               "Hola *{$cliente->nombre}*,\n\n" .
               "Te recordamos que tienes una deuda vencida:\n" .
               "💰 *Monto:* Bs. " . number_format($deuda->monto, 2) . "\n" .
               "📅 *Vencimiento:* " . Carbon::parse($deuda->fecha_vencimiento)->format('d/m/Y') . "\n" .
               "⏰ *Días vencidos:* {$diasVencidos}\n\n" .
               "Por favor, realiza tu pago lo antes posible para evitar la suspensión del servicio.\n\n" .
               "Para más información, contáctanos.";
    }

    /**
     * Generar mensaje de pago recibido
     */
    private function generarMensajePagoRecibido(Cliente $cliente, $pago)
    {
        return "✅ *PAGO RECIBIDO* ✅\n\n" .
               "Hola *{$cliente->nombre}*,\n\n" .
               "¡Gracias por tu pago!\n" .
               "💰 *Monto:* Bs. " . number_format($pago['monto'], 2) . "\n" .
               "💳 *Método:* " . ucfirst($pago['metodo']) . "\n" .
               "📅 *Fecha:* " . date('d/m/Y H:i') . "\n\n" .
               "Tu pago está siendo procesado y se actualizará en tu cuenta pronto.\n\n" .
               "¡Gracias por tu confianza!";
    }

    /**
     * Generar mensaje de recordatorio
     */
    private function generarMensajeRecordatorio(Cliente $cliente, Deuda $deuda)
    {
        $diasParaVencer = Carbon::parse($deuda->fecha_vencimiento)->diffInDays(Carbon::now());
        
        return "⏰ *RECORDATORIO DE PAGO* ⏰\n\n" .
               "Hola *{$cliente->nombre}*,\n\n" .
               "Te recordamos que tienes un pago pendiente:\n" .
               "💰 *Monto:* Bs. " . number_format($deuda->monto, 2) . "\n" .
               "📅 *Vencimiento:* " . Carbon::parse($deuda->fecha_vencimiento)->format('d/m/Y') . "\n" .
               "⏰ *Días restantes:* {$diasParaVencer}\n\n" .
               "No olvides realizar tu pago a tiempo para evitar recargos.\n\n" .
               "¡Gracias por tu puntualidad!";
    }
}

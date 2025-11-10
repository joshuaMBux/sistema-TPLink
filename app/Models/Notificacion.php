<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notificacion extends Model
{
    protected $table = 'notificaciones';

    protected $fillable = [
        'cliente_id',
        'tipo',
        'canal',
        'destinatario',
        'titulo',
        'mensaje',
        'datos_adicionales',
        'estado',
        'enviado_at',
        'error_mensaje',
        'intentos',
        'prioridad'
    ];

    protected $casts = [
        'datos_adicionales' => 'json',
        'enviado_at' => 'datetime'
    ];

    const TIPOS = [
        'deuda_vencida' => 'Deuda Vencida',
        'deuda_proxima' => 'Deuda Próxima a Vencer',
        'pago_recibido' => 'Pago Recibido',
        'pago_verificado' => 'Pago Verificado',
        'recordatorio_pago' => 'Recordatorio de Pago',
        'suspension_servicio' => 'Suspensión de Servicio',
        'reactivacion_servicio' => 'Reactivación de Servicio',
        'promociones' => 'Promociones',
        'mantenimiento' => 'Mantenimiento Programado'
    ];

    const CANALES = [
        'whatsapp' => 'WhatsApp',
        'sms' => 'SMS',
        'email' => 'Email'
    ];

    const ESTADOS = [
        'pendiente' => 'Pendiente',
        'enviado' => 'Enviado',
        'entregado' => 'Entregado',
        'leido' => 'Leído',
        'fallido' => 'Fallido',
        'cancelado' => 'Cancelado'
    ];

    const PRIORIDADES = [
        'baja' => 'Baja',
        'normal' => 'Normal',
        'alta' => 'Alta',
        'urgente' => 'Urgente'
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }

    public function scopeEnviadas($query)
    {
        return $query->where('estado', 'enviado');
    }

    public function scopeFallidas($query)
    {
        return $query->where('estado', 'fallido');
    }

    public function scopeWhatsApp($query)
    {
        return $query->where('canal', 'whatsapp');
    }

    // Métodos auxiliares
    public function marcarComoEnviado()
    {
        $this->update([
            'estado' => 'enviado',
            'enviado_at' => now()
        ]);
    }

    public function marcarComoFallido($error = null)
    {
        $this->update([
            'estado' => 'fallido',
            'error_mensaje' => $error,
            'intentos' => $this->intentos + 1
        ]);
    }
}

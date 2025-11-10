<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    use HasFactory;

    const TIPOS_PAGO = [
        'efectivo' => 'Efectivo',
        'transferencia' => 'Transferencia Bancaria',
        'qr' => 'QR (SINPE Móvil)',
        'tarjeta' => 'Tarjeta de Crédito/Débito'
    ];

    protected $fillable = [
        'factura_id',
        'contrato_id',
        'deuda_id',
        'monto',
        'fecha_pago',
        'metodo_pago',
        'numero_referencia',
        'banco',
        'observaciones',
        'estado',
        'comprobante_path',
        'codigo_qr',
        'fecha_verificacion',
        'usuario_id',
        'verificado_por'
    ];

    protected $casts = [
        'fecha_pago' => 'date',
        'fecha_verificacion' => 'datetime',
        'monto' => 'decimal:2'
    ];

    const METODOS_PAGO = [
        'efectivo' => 'Efectivo',
        'transferencia_bancaria' => 'Transferencia Bancaria',
        'qr' => 'QR (SINPE Móvil)',
        'tarjeta' => 'Tarjeta de Crédito/Débito'
    ];

    const ESTADOS = [
        'pendiente' => 'Pendiente',
        'verificado' => 'Verificado',
        'rechazado' => 'Rechazado',
        'cancelado' => 'Cancelado'
    ];

    // Relación con factura
    public function factura(): BelongsTo
    {
        return $this->belongsTo(Factura::class);
    }

    // Relación con contrato
    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class);
    }

    // Relación con deuda
    public function deuda(): BelongsTo
    {
        return $this->belongsTo(Deuda::class);
    }

    // Relación con usuario que registró el pago
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relación con usuario que verificó el pago
    public function verificadoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verificado_por');
    }

    // Verificar si el pago requiere verificación
    public function requiereVerificacion(): bool
    {
        return in_array($this->metodo_pago, ['transferencia', 'qr']);
    }

    // Verificar si el pago está verificado
    public function estaVerificado(): bool
    {
        return $this->estado === 'verificado';
    }

    // Obtener el nombre del cliente
    public function getNombreClienteAttribute(): string
    {
        if ($this->deuda) {
            return $this->deuda->nombre_cliente;
        }
        if ($this->contrato) {
            return $this->contrato->cliente->nombre . ' ' . $this->contrato->cliente->apellido;
        }
        return '';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Deuda extends Model
{
    protected $table = 'deudas';

    protected $fillable = [
        'cliente_id',
        'contrato_id',
        'concepto',
        'monto',
        'fecha_vencimiento',
        'estado',
        'descripcion'
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
        'monto' => 'decimal:2'
    ];

    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class);
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }

    public function historial(): HasMany
    {
        return $this->hasMany(HistorialDeuda::class);
    }

    // Verificar si la deuda está vencida
    public function estaVencida(): bool
    {
        return $this->fecha_vencimiento->isPast() && $this->estado === 'pendiente';
    }

    // Obtener el nombre completo del cliente
    public function getNombreClienteAttribute(): string
    {
        return $this->cliente->nombre . ' ' . $this->cliente->apellido;
    }

    // Obtener días de vencimiento
    public function getDiasVencimientoAttribute(): int
    {
        if ($this->estado !== 'pendiente') {
            return 0;
        }

        $dias = now()->diffInDays($this->fecha_vencimiento, false);
        return $dias < 0 ? abs($dias) : 0;
    }
}

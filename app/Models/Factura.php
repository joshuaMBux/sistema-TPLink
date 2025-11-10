<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'contrato_id',
        'numero_factura',
        'fecha_emision',
        'fecha_vencimiento',
        'subtotal',
        'impuesto',
        'descuento',
        'total',
        'estado',
        'metodo_pago',
        'observaciones',
        'fecha_pago'
    ];

    protected $casts = [
        'fecha_emision' => 'date',
        'fecha_vencimiento' => 'date',
        'fecha_pago' => 'date',
        'subtotal' => 'decimal:2',
        'impuesto' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    const ESTADOS = [
        'pendiente' => 'Pendiente',
        'pagada' => 'Pagada',
        'vencida' => 'Vencida',
        'anulada' => 'Anulada'
    ];

    // Relación con cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // Relación con contrato
    public function contrato()
    {
        return $this->belongsTo(Contrato::class);
    }

    // Relación con detalles de factura
    public function detalles()
    {
        return $this->hasMany(DetalleFactura::class);
    }

    // Relación con pagos
    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    // Scope para facturas vencidas
    public function scopeVencidas($query)
    {
        return $query->where('estado', 'pendiente')
                    ->where('fecha_vencimiento', '<', now());
    }

    // Scope para facturas por estado
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }
}

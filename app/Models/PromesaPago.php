<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromesaPago extends Model
{
    use HasFactory;
    
    protected $table = 'promesas_pago';
    
    protected $fillable = [
        'cliente_id',
        'deuda_id',
        'fecha_promesa',
        'monto_prometido',
        'observaciones',
        'estado',
        'fecha_cumplimiento',
        'usuario_registro'
    ];
    
    protected $casts = [
        'fecha_promesa' => 'date',
        'fecha_cumplimiento' => 'date',
        'monto_prometido' => 'decimal:2'
    ];
    
    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
    
    public function deuda()
    {
        return $this->belongsTo(Deuda::class);
    }
    
    // Scopes
    public function scopePendientes($query)
    {
        return $query->where('estado', 'pendiente');
    }
    
    public function scopeCumplidas($query)
    {
        return $query->where('estado', 'cumplida');
    }
    
    public function scopeVencidas($query)
    {
        return $query->where('estado', 'pendiente')
                    ->where('fecha_promesa', '<', now());
    }
}

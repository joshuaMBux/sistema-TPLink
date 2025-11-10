<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketSoporte extends Model
{
    use HasFactory;

    protected $table = 'tickets_soporte';

    protected $fillable = [
        'cliente_id',
        'tecnico_id',
        'titulo',
        'descripcion',
        'prioridad',
        'estado',
        'categoria',
        'fecha_creacion',
        'fecha_asignacion',
        'fecha_resolucion',
        'observaciones',
        'satisfaccion_cliente'
    ];

    protected $casts = [
        'fecha_creacion' => 'datetime',
        'fecha_asignacion' => 'datetime',
        'fecha_resolucion' => 'datetime',
        'satisfaccion_cliente' => 'integer'
    ];

    const PRIORIDADES = [
        'baja' => 'Baja',
        'media' => 'Media',
        'alta' => 'Alta',
        'critica' => 'Crítica'
    ];

    const ESTADOS = [
        'pendiente' => 'Pendiente',
        'asignado' => 'Asignado',
        'en_proceso' => 'En Proceso',
        'resuelto' => 'Resuelto',
        'cerrado' => 'Cerrado'
    ];

    // Relación con cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // Relación con técnico
    public function tecnico()
    {
        return $this->belongsTo(User::class, 'tecnico_id');
    }

    // Relación con seguimientos (comentado temporalmente)
    // public function seguimientos()
    // {
    //     return $this->hasMany(SeguimientoTicket::class);
    // }

    // Scope para tickets por prioridad
    public function scopePorPrioridad($query, $prioridad)
    {
        return $query->where('prioridad', $prioridad);
    }

    // Scope para tickets por estado
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }
}

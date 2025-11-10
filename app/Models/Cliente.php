<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'telefono',
        'direccion',
        'ciudad',
        'departamento',
        'tipo_cliente',
        'estado',
        'fecha_registro',
        'documento_identidad',
        'empresa',
        'zona_id',
        'servicio',
        'ip',
        'router',
        'direccion_completa'
    ];

    protected $casts = [
        'fecha_registro' => 'date',
        'estado' => 'boolean'
    ];

    // Relación con planes de internet (ahora se maneja desde contratos)
    public function planInternet()
    {
        return $this->belongsTo(PlanInternet::class, 'plan_internet_id');
    }

    // Relación con equipos de red
    public function equiposRed()
    {
        return $this->hasMany(EquipoRed::class);
    }

    // Relación con zona
    public function zona()
    {
        return $this->belongsTo(Zona::class);
    }

    // Relación con servicios (temporalmente deshabilitada)
    // public function servicios()
    // {
    //     return $this->hasMany(Servicio::class);
    // }

    // Relación con facturas
    public function facturas()
    {
        return $this->hasMany(Factura::class);
    }

    // Relación con contratos
    public function contratos()
    {
        return $this->hasMany(Contrato::class);
    }

    // Relación con tickets de soporte
    public function tickets()
    {
        return $this->hasMany(TicketSoporte::class);
    }
}

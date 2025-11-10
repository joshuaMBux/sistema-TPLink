<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zona extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'estado',
        'departamento'
    ];

    protected $casts = [
        'estado' => 'boolean'
    ];

    // Relación con clientes
    public function clientes()
    {
        return $this->hasMany(Cliente::class);
    }
}

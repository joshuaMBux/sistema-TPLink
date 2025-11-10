<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    use HasFactory;

    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'razon_social',
        'nit',
        'telefono',
        'email',
        'direccion',
        'ciudad',
        'contacto_principal',
        'tipo_proveedor',
        'estado',
        'fecha_registro',
        'pais',
        'sitio_web',
        'calificacion',
        'notas'
    ];

    protected $casts = [
        'fecha_registro' => 'date',
        'estado' => 'boolean'
    ];

    // Accessors para compatibilidad
    public function getActivoAttribute()
    {
        return $this->estado;
    }

    public function setActivoAttribute($value)
    {
        $this->attributes['estado'] = $value;
    }

    public function getTipoAttribute()
    {
        return $this->tipo_proveedor;
    }

    public function setTipoAttribute($value)
    {
        $this->attributes['tipo_proveedor'] = $value;
    }

    // Relación con productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    // Relación con compras
    public function compras()
    {
        return $this->hasMany(Compra::class);
    }
}

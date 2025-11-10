<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanInternet extends Model
{
    protected $table = 'planes_internet';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'descarga_subida',
        'velocidad_bajada',
        'velocidad_subida',
        'activos',
        'instalacion',
        'estado',
        'tipo',
        'activo'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'velocidad_bajada' => 'decimal:2',
        'velocidad_subida' => 'decimal:2',
        'activos' => 'integer',
        'estado' => 'boolean',
        'activo' => 'boolean',
        'instalacion' => 'decimal:2'
    ];

    // Relaciones
    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'plan_internet_id');
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('estado', true)->orWhere('activo', true);
    }

    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    // Accesorios
    public function getNombreCompletoAttribute()
    {
        $velocidad = $this->velocidad_bajada && $this->velocidad_subida 
            ? $this->velocidad_bajada . '/' . $this->velocidad_subida . ' Mbps'
            : ($this->descarga_subida ?: 'N/A');
        
        return $this->nombre . ' - ' . $velocidad;
    }

    // Métodos auxiliares
    public function getVelocidadBajadaAttribute($value)
    {
        if ($value) return $value;
        
        // Extraer velocidad del campo descarga_subida
        if ($this->descarga_subida && preg_match('/(\d+)M?/', $this->descarga_subida, $matches)) {
            return floatval($matches[1]);
        }
        
        return 0;
    }

    public function getVelocidadSubidaAttribute($value)
    {
        if ($value) return $value;
        
        // Extraer velocidad del campo descarga_subida
        if ($this->descarga_subida && preg_match('/(\d+)M?\/(\d+)M?/', $this->descarga_subida, $matches)) {
            return floatval($matches[2]);
        }
        
        return 0;
    }

    public function getTipoAttribute($value)
    {
        if ($value) return $value;
        
        // Determinar tipo basado en precio o velocidad
        if ($this->precio > 500) return 'empresarial';
        if ($this->precio > 300) return 'corporativo';
        return 'residencial';
    }

    public function getActivoAttribute($value)
    {
        return $value ?? $this->estado ?? true;
    }
}

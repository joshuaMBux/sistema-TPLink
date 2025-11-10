<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gasto extends Model
{
    use HasFactory;
    
    protected $table = 'gastos';
    
    protected $fillable = [
        'concepto',
        'descripcion',
        'monto',
        'fecha_gasto',
        'categoria',
        'subcategoria',
        'proveedor',
        'metodo_pago',
        'comprobante',
        'estado',
        'usuario_registro'
    ];
    
    protected $casts = [
        'fecha_gasto' => 'date',
        'monto' => 'decimal:2'
    ];
    
    // Scopes
    public function scopeDelMes($query, $mes = null, $anio = null)
    {
        $mes = $mes ?? now()->month;
        $anio = $anio ?? now()->year;
        
        return $query->whereMonth('fecha_gasto', $mes)
                    ->whereYear('fecha_gasto', $anio);
    }
    
    public function scopeDelAnio($query, $anio = null)
    {
        $anio = $anio ?? now()->year;
        return $query->whereYear('fecha_gasto', $anio);
    }
    
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }
    
    public function scopeOperativos($query)
    {
        return $query->where('categoria', 'operativo');
    }
    
    public function scopeAdministrativos($query)
    {
        return $query->where('categoria', 'administrativo');
    }
    
    public function scopeMantenimiento($query)
    {
        return $query->where('categoria', 'mantenimiento');
    }
}

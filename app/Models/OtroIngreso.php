<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtroIngreso extends Model
{
    use HasFactory;
    
    protected $table = 'otros_ingresos';
    
    protected $fillable = [
        'cliente_id',
        'concepto',
        'descripcion',
        'monto',
        'fecha_ingreso',
        'tipo_ingreso',
        'metodo_pago',
        'comprobante',
        'estado',
        'usuario_registro'
    ];
    
    protected $casts = [
        'fecha_ingreso' => 'date',
        'monto' => 'decimal:2'
    ];
    
    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
    
    // Scopes
    public function scopeDelMes($query, $mes = null, $anio = null)
    {
        $mes = $mes ?? now()->month;
        $anio = $anio ?? now()->year;
        
        return $query->whereMonth('fecha_ingreso', $mes)
                    ->whereYear('fecha_ingreso', $anio);
    }
    
    public function scopeDelAnio($query, $anio = null)
    {
        $anio = $anio ?? now()->year;
        return $query->whereYear('fecha_ingreso', $anio);
    }
    
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo_ingreso', $tipo);
    }
}

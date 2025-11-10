<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
        'codigo',
        'categoria',
        'marca',
        'modelo',
        'precio_compra',
        'precio_venta',
        'stock_minimo',
        'stock_actual',
        'unidad_medida',
        'proveedor_id',
        'ubicacion',
        'estado',
        'fecha_registro'
    ];

    protected $casts = [
        'precio_compra' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'stock_minimo' => 'integer',
        'stock_actual' => 'integer',
        'fecha_registro' => 'date',
        'estado' => 'boolean'
    ];

    // Relación con proveedor
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class);
    }

    // Relación con movimientos de inventario
    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class);
    }

    // Relación con detalles de venta
    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    // Scope para productos con stock bajo
    public function scopeStockBajo($query)
    {
        return $query->whereRaw('stock_actual <= stock_minimo');
    }
}

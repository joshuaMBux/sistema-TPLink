<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportTemplate extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'category',
        'query_config',
        'fields',
        'filters',
        'formatting',
        'output_format',
        'sql_query',
        'is_public',
        'is_scheduled',
        'schedule_frequency',
        'schedule_config',
        'created_by',
        'updated_by',
        'active'
    ];

    protected $casts = [
        'query_config' => 'array',
        'fields' => 'array',
        'filters' => 'array',
        'formatting' => 'array',
        'schedule_config' => 'array',
        'is_public' => 'boolean',
        'is_scheduled' => 'boolean',
        'active' => 'boolean'
    ];

    // Relaciones
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeScheduled($query)
    {
        return $query->where('is_scheduled', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    // Métodos utilitarios
    public function generateReport($parameters = [])
    {
        // Aquí implementarías la lógica para generar el reporte
        // basado en query_config, fields, etc.
        return "Reporte generado para: {$this->name}";
    }

    public function getFormatColorAttribute()
    {
        return match($this->output_format) {
            'pdf' => 'danger',
            'excel' => 'success',
            'csv' => 'warning',
            'html' => 'info',
            default => 'secondary'
        };
    }

    public function getCategoryColorAttribute()
    {
        return match($this->category) {
            'financiero' => 'success',
            'clientes' => 'info',
            'inventario' => 'warning',
            'soporte' => 'danger',
            'ventas' => 'primary',
            'contratos' => 'secondary',
            'administrativo' => 'dark',
            default => 'light'
        };
    }

    // Constantes
    const CATEGORIES = [
        'financiero' => 'Financiero',
        'clientes' => 'Clientes',
        'inventario' => 'Inventario',
        'soporte' => 'Soporte',
        'ventas' => 'Ventas',
        'contratos' => 'Contratos',
        'administrativo' => 'Administrativo'
    ];

    const OUTPUT_FORMATS = [
        'pdf' => 'PDF',
        'excel' => 'Excel',
        'csv' => 'CSV',
        'html' => 'HTML'
    ];

    const FREQUENCIES = [
        'daily' => 'Diario',
        'weekly' => 'Semanal',
        'monthly' => 'Mensual'
    ];
}

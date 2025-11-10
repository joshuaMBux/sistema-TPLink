<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'action',
        'auditable_type',
        'auditable_id',
        'user_id',
        'user_email',
        'ip_address',
        'user_agent',
        'old_values',
        'new_values',
        'url',
        'description',
        'extra_data',
        'risk_level'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'extra_data' => 'array',
        'created_at' => 'datetime'
    ];

    public $timestamps = false;
    protected $dates = ['created_at'];

    // Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function auditable()
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByRiskLevel($query, $level)
    {
        return $query->where('risk_level', $level);
    }

    public function scopeHighRisk($query)
    {
        return $query->whereIn('risk_level', ['high', 'critical']);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForModel($query, $modelType, $modelId = null)
    {
        $query->where('auditable_type', $modelType);
        
        if ($modelId) {
            $query->where('auditable_id', $modelId);
        }
        
        return $query;
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Métodos utilitarios
    public function getActionColorAttribute()
    {
        return match($this->action) {
            'create' => 'success',
            'update' => 'warning',
            'delete' => 'danger',
            'restore' => 'info',
            'login' => 'primary',
            'logout' => 'secondary',
            'access' => 'light',
            default => 'dark'
        };
    }

    public function getRiskColorAttribute()
    {
        return match($this->risk_level) {
            'low' => 'success',
            'medium' => 'warning',
            'high' => 'danger',
            'critical' => 'dark',
            default => 'light'
        };
    }

    public function getModelNameAttribute()
    {
        $parts = explode('\\', $this->auditable_type);
        return end($parts);
    }

    // Método estático para crear auditorías
    public static function createAudit($action, $model, $oldValues = null, $newValues = null, $description = null, $riskLevel = 'low')
    {
        return self::create([
            'action' => $action,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->getKey(),
            'user_id' => auth()->id(),
            'user_email' => auth()->user()?->email,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'url' => request()->fullUrl(),
            'description' => $description,
            'risk_level' => $riskLevel,
            'created_at' => now()
        ]);
    }

    // Constantes
    const ACTIONS = [
        'create' => 'Crear',
        'update' => 'Actualizar',
        'delete' => 'Eliminar',
        'restore' => 'Restaurar',
        'login' => 'Iniciar Sesión',
        'logout' => 'Cerrar Sesión',
        'access' => 'Acceso'
    ];

    const RISK_LEVELS = [
        'low' => 'Bajo',
        'medium' => 'Medio',
        'high' => 'Alto',
        'critical' => 'Crítico'
    ];
}

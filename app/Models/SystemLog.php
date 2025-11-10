<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemLog extends Model
{
    protected $fillable = [
        'level',
        'message',
        'context',
        'channel',
        'user_id',
        'ip_address',
        'user_agent',
        'url',
        'method',
        'request_data',
        'session_id',
        'execution_time',
        'memory_usage',
        'read'
    ];

    protected $casts = [
        'context' => 'array',
        'request_data' => 'array',
        'execution_time' => 'decimal:3',
        'read' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relaciones
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('read', false);
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    public function scopeErrors($query)
    {
        return $query->whereIn('level', ['error', 'critical']);
    }

    public function scopeWarnings($query)
    {
        return $query->where('level', 'warning');
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Métodos utilitarios
    public function getLevelColorAttribute()
    {
        return match($this->level) {
            'debug' => 'secondary',
            'info' => 'info',
            'warning' => 'warning',
            'error' => 'danger',
            'critical' => 'dark',
            default => 'light'
        };
    }

    public function markAsRead()
    {
        $this->update(['read' => true]);
    }

    // Método estático para crear logs
    public static function createLog($level, $message, $context = [], $channel = 'system')
    {
        return self::create([
            'level' => $level,
            'message' => $message,
            'context' => $context,
            'channel' => $channel,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
            'request_data' => request()->except(['password', 'password_confirmation']),
            'session_id' => session()->getId(),
            'execution_time' => 0,
            'memory_usage' => memory_get_usage(true)
        ]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BackupRestoration extends Model
{
    use HasFactory;

    protected $fillable = [
        'backup_configuration_id',
        'backup_history_id',
        'restoration_type',
        'source_path',
        'target_path',
        'status',
        'started_at',
        'completed_at',
        'error_message',
        'verification_result',
        'settings',
        'restored_by'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'settings' => 'array',
        'verification_result' => 'array'
    ];

    // Estados de restauración
    const STATUS_PENDING = 'pending';
    const STATUS_RUNNING = 'running';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELLED = 'cancelled';

    // Tipos de restauración
    const TYPE_FULL = 'full';
    const TYPE_PARTIAL = 'partial';
    const TYPE_SELECTIVE = 'selective';

    /**
     * Relación con configuración de backup
     */
    public function backupConfiguration(): BelongsTo
    {
        return $this->belongsTo(BackupConfiguration::class);
    }

    /**
     * Relación con historial de backup
     */
    public function backupHistory(): BelongsTo
    {
        return $this->belongsTo(BackupHistory::class);
    }

    /**
     * Usuario que ejecutó la restauración
     */
    public function restoredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'restored_by');
    }

    /**
     * Scope para restauraciones exitosas
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', self::STATUS_COMPLETED);
    }

    /**
     * Scope para restauraciones fallidas
     */
    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    /**
     * Scope para restauraciones en progreso
     */
    public function scopeInProgress($query)
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_RUNNING]);
    }

    /**
     * Verificar si la restauración está en progreso
     */
    public function isInProgress(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_RUNNING]);
    }

    /**
     * Verificar si la restauración fue exitosa
     */
    public function isSuccessful(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Verificar si la restauración falló
     */
    public function hasFailed(): bool
    {
        return $this->status === self::STATUS_FAILED;
    }

    /**
     * Calcular duración de la restauración
     */
    public function getDurationInSeconds(): ?int
    {
        if (!$this->started_at || !$this->completed_at) {
            return null;
        }

        return $this->completed_at->diffInSeconds($this->started_at);
    }

    /**
     * Obtener duración formateada
     */
    public function getFormattedDuration(): string
    {
        $seconds = $this->getDurationInSeconds();
        
        if ($seconds === null) {
            return 'N/A';
        }

        if ($seconds < 60) {
            return "{$seconds}s";
        } elseif ($seconds < 3600) {
            $minutes = round($seconds / 60, 1);
            return "{$minutes}m";
        } else {
            $hours = round($seconds / 3600, 1);
            return "{$hours}h";
        }
    }

    /**
     * Marcar restauración como iniciada
     */
    public function markAsStarted(): void
    {
        $this->update([
            'status' => self::STATUS_RUNNING,
            'started_at' => now()
        ]);
    }

    /**
     * Marcar restauración como completada
     */
    public function markAsCompleted(array $verificationResult = []): void
    {
        $this->update([
            'status' => self::STATUS_COMPLETED,
            'completed_at' => now(),
            'verification_result' => $verificationResult
        ]);
    }

    /**
     * Marcar restauración como fallida
     */
    public function markAsFailed(string $errorMessage): void
    {
        $this->update([
            'status' => self::STATUS_FAILED,
            'completed_at' => now(),
            'error_message' => $errorMessage
        ]);
    }

    /**
     * Obtener estadísticas de restauraciones
     */
    public static function getStatistics(): array
    {
        return [
            'total' => self::count(),
            'successful' => self::where('status', self::STATUS_COMPLETED)->count(),
            'failed' => self::where('status', self::STATUS_FAILED)->count(),
            'in_progress' => self::whereIn('status', [self::STATUS_PENDING, self::STATUS_RUNNING])->count(),
            'today' => self::whereDate('created_at', today())->count(),
            'this_week' => self::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'this_month' => self::whereMonth('created_at', now()->month)->count()
        ];
    }
}

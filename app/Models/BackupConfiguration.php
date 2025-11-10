<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BackupConfiguration extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'frequency',
        'scheduled_time',
        'schedule_config',
        'include_tables',
        'exclude_tables',
        'include_files',
        'storage_driver',
        'storage_config',
        'compress',
        'retention_days',
        'max_backups',
        'active',
        'send_notifications',
        'notification_emails'
    ];

    protected $casts = [
        'scheduled_time' => 'datetime:H:i',
        'schedule_config' => 'array',
        'include_tables' => 'array',
        'exclude_tables' => 'array',
        'storage_config' => 'array',
        'notification_emails' => 'array',
        'include_files' => 'boolean',
        'compress' => 'boolean',
        'active' => 'boolean',
        'send_notifications' => 'boolean'
    ];

    // Relaciones
    public function backupHistory(): HasMany
    {
        return $this->hasMany(BackupHistory::class)->orderBy('created_at', 'desc');
    }

    public function recentBackups(): HasMany
    {
        return $this->hasMany(BackupHistory::class)
                    ->where('created_at', '>=', now()->subDays(30))
                    ->orderBy('created_at', 'desc');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeScheduled($query)
    {
        return $query->whereIn('frequency', ['daily', 'weekly', 'monthly']);
    }

    public function scopeAutomatic($query)
    {
        return $query->where('frequency', '!=', 'manual');
    }

    // Métodos utilitarios
    public function getNextExecutionAttribute()
    {
        if ($this->frequency === 'manual') {
            return null;
        }

        $now = now();
        $time = $this->scheduled_time ? 
               $now->copy()->setTimeFromTimeString($this->scheduled_time->format('H:i:s')) : 
               $now->copy()->setTime(2, 0); // Default 2:00 AM

        switch ($this->frequency) {
            case 'daily':
                return $time > $now ? $time : $time->addDay();
            case 'weekly':
                return $time->next(1); // Lunes
            case 'monthly':
                return $time->firstOfMonth()->addMonth();
            default:
                return null;
        }
    }

    public function shouldRunNow()
    {
        if (!$this->active || $this->frequency === 'manual') {
            return false;
        }

        $lastBackup = $this->backupHistory()->where('status', 'completed')->first();
        
        if (!$lastBackup) {
            return true;
        }

        $interval = match($this->frequency) {
            'daily' => now()->subDay(),
            'weekly' => now()->subWeek(),
            'monthly' => now()->subMonth(),
            default => now()
        };

        return $lastBackup->created_at < $interval;
    }

    public function createBackup($initiatedBy = null)
    {
        return BackupHistory::create([
            'backup_configuration_id' => $this->id,
            'filename' => $this->generateFilename(),
            'file_path' => '',
            'type' => $this->type,
            'status' => 'running',
            'started_at' => now(),
            'initiated_by' => $initiatedBy ?? auth()->id()
        ]);
    }

    protected function generateFilename()
    {
        $timestamp = now()->format('Y-m-d_H-i-s');
        $name = str_replace(' ', '_', strtolower($this->name));
        return "backup_{$name}_{$timestamp}.sql";
    }

    public function cleanupOldBackups()
    {
        $oldBackups = $this->backupHistory()
                          ->where('created_at', '<', now()->subDays($this->retention_days))
                          ->orWhere(function($query) {
                              $query->whereRaw('(SELECT COUNT(*) FROM backup_history WHERE backup_configuration_id = ? AND status = "completed") > ?', 
                                              [$this->id, $this->max_backups]);
                          })
                          ->get();

        foreach ($oldBackups as $backup) {
            $backup->delete();
        }
    }

    // Constantes
    const TYPES = [
        'full' => 'Completo',
        'incremental' => 'Incremental',
        'differential' => 'Diferencial'
    ];

    const FREQUENCIES = [
        'manual' => 'Manual',
        'daily' => 'Diario',
        'weekly' => 'Semanal',
        'monthly' => 'Mensual'
    ];

    const STORAGE_DRIVERS = [
        'local' => 'Local',
        's3' => 'Amazon S3',
        'ftp' => 'FTP',
        'sftp' => 'SFTP'
    ];
}

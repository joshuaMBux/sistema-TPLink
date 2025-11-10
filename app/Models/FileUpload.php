<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class FileUpload extends Model
{
    protected $fillable = [
        'filename',
        'stored_name',
        'path',
        'mime_type',
        'file_size',
        'hash',
        'category',
        'uploadable_type',
        'uploadable_id',
        'uploaded_by',
        'description',
        'metadata',
        'is_public',
        'is_verified',
        'verified_at',
        'verified_by',
        'expires_at'
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_public' => 'boolean',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'expires_at' => 'datetime'
    ];

    // Relaciones
    public function uploadable(): MorphTo
    {
        return $this->morphTo();
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Scopes
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeUnverified($query)
    {
        return $query->where('is_verified', false);
    }

    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    // Métodos utilitarios
    public function getFileSizeHumanAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getIsExpiredAttribute()
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function getDownloadUrlAttribute()
    {
        return route('files.download', $this->id);
    }

    public function verify($user_id = null)
    {
        $this->update([
            'is_verified' => true,
            'verified_at' => now(),
            'verified_by' => $user_id ?? auth()->id()
        ]);
    }

    public function delete()
    {
        // Eliminar el archivo físico antes de eliminar el registro
        if (Storage::exists($this->path)) {
            Storage::delete($this->path);
        }
        
        return parent::delete();
    }

    // Constantes
    const CATEGORIES = [
        'comprobante_pago' => 'Comprobante de Pago',
        'documento_cliente' => 'Documento de Cliente',
        'contrato' => 'Contrato',
        'factura' => 'Factura',
        'reporte' => 'Reporte',
        'respaldo' => 'Respaldo',
        'ticket_soporte' => 'Ticket de Soporte',
        'otro' => 'Otro'
    ];
}

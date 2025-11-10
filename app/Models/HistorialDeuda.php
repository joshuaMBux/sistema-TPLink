<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistorialDeuda extends Model
{
    protected $table = 'historial_deuda';

    protected $fillable = [
        'deuda_id',
        'cliente_id',
        'accion',
        'monto_anterior',
        'monto_nuevo',
        'usuario_responsable',
        'observaciones'
    ];

    protected $casts = [
        'monto_anterior' => 'decimal:2',
        'monto_nuevo' => 'decimal:2'
    ];

    public function deuda(): BelongsTo
    {
        return $this->belongsTo(Deuda::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

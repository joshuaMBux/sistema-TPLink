<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'plan_internet_id',
        'numero_contrato',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'mensualidad',
        'saldo_pendiente',
        'fecha_ultimo_pago',
        'fecha_proximo_pago',
        'dia_corte',
        'observaciones',
        'auto_renovacion'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'fecha_ultimo_pago' => 'date',
        'fecha_proximo_pago' => 'date',
        'mensualidad' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',
        'auto_renovacion' => 'boolean'
    ];

    // Relaciones
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function planInternet()
    {
        return $this->belongsTo(PlanInternet::class, 'plan_internet_id');
    }
    
    // Alias para compatibilidad
    public function plan()
    {
        return $this->planInternet();
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function facturas()
    {
        return $this->hasMany(Factura::class);
    }

    public function deudas()
    {
        return $this->hasMany(Deuda::class);
    }

    // Métodos utilitarios
    public function estaEnMora()
    {
        return $this->saldo_pendiente > 0 && $this->fecha_proximo_pago < now();
    }

    public function diasEnMora()
    {
        if (!$this->estaEnMora()) {
            return 0;
        }
        return now()->diffInDays($this->fecha_proximo_pago);
    }

    public function proximoVencimiento()
    {
        if ($this->fecha_proximo_pago) {
            return $this->fecha_proximo_pago->format('d/m/Y');
        }
        return 'No definido';
    }

    public function getEstadoColorAttribute()
    {
        switch ($this->estado) {
            case 'activo':
                return $this->estaEnMora() ? 'warning' : 'success';
            case 'suspendido':
                return 'danger';
            case 'terminado':
                return 'secondary';
            case 'pendiente':
                return 'info';
            default:
                return 'primary';
        }
    }

    // Obtener el nombre completo del cliente
    public function getNombreClienteAttribute()
    {
        return $this->cliente ? $this->cliente->nombre . ' ' . $this->cliente->apellido : 'Sin cliente';
    }

    // Generar deuda mensual automáticamente
    public function generarDeudaMensual()
    {
        if ($this->estado !== 'activo') {
            return false;
        }

        $fechaVencimiento = now()->addDays(30);
        $concepto = 'Mensualidad ' . now()->format('m/Y') . ' - ' . $this->plan->nombre;

        $deuda = Deuda::create([
            'contrato_id' => $this->id,
            'cliente_id' => $this->cliente_id,
            'concepto' => $concepto,
            'monto' => $this->mensualidad,
            'fecha_vencimiento' => $fechaVencimiento,
            'estado' => 'pendiente',
            'tipo' => 'mensualidad'
        ]);

        // Actualizar fecha próximo pago
        $this->update([
            'fecha_proximo_pago' => $fechaVencimiento,
            'saldo_pendiente' => $this->saldo_pendiente + $this->mensualidad
        ]);

        return $deuda;
    }
}

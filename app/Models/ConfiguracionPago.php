<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConfiguracionPago extends Model
{
    protected $table = 'configuraciones_pago';

    protected $fillable = [
        'tipo_pago',
        'nombre',
        'descripcion',
        'activo',
        'requiere_verificacion',
        'configuracion'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'configuracion' => 'json'
    ];

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'metodo_pago', 'metodo');
    }

    // Obtener configuración específica
    public function getConfiguracion($key = null)
    {
        if ($key) {
            return $this->configuracion[$key] ?? null;
        }
        return $this->configuracion;
    }

    // Configuraciones predeterminadas por tipo de pago
    public static function getDefaultConfig($tipo): array
    {
        $configs = [
            'efectivo' => [
                'require_verification' => false,
                'receipt_required' => false
            ],
            'transferencia_bancaria' => [
                'require_verification' => true,
                'receipt_required' => true,
                'banks' => [
                    'banco_nacional' => 'Banco Nacional',
                    'banco_popular' => 'Banco Popular',
                    'bac' => 'BAC San José'
                ]
            ],
            'qr' => [
                'require_verification' => true,
                'receipt_required' => true,
                'qr_timeout' => 300, // 5 minutos
                'providers' => [
                    'sinpe_movil' => 'SINPE Móvil',
                    'bac_qr' => 'BAC QR'
                ]
            ]
        ];

        return $configs[$tipo] ?? [];
    }
}

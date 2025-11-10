<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquipoRed extends Model
{
    protected $table = 'equipos_red';
    
    protected $fillable = [
        'nombre',
        'tipo',
        'marca',
        'modelo',
        'numero_serie',
        'direccion_ip',
        'direccion_mac',
        'ubicacion',
        'estado',
        'fecha_instalacion',
        'fecha_mantenimiento',
        'observaciones',
        'usuario',
        'password',
        'total_clientes',
        'puerto',
        'protocolo',
        'version_firmware',
        'ancho_banda',
        'configuracion_adicional'
    ];

    protected $casts = [
        'fecha_instalacion' => 'date',
        'total_clientes' => 'integer',
        'puerto' => 'integer',
        'configuracion_adicional' => 'json'
    ];

    // Constantes para tipos de equipos
    const TIPOS = [
        'sectorial' => 'Sectorial',
        'nodo' => 'Nodo',
        'nap' => 'NAP',
        'router' => 'Router',
        'switch' => 'Switch',
        'access_point' => 'Access Point',
        'repetidor' => 'Repetidor',
        'fibra_optica' => 'Fibra Óptica',
        'modem' => 'Módem',
        'servidor' => 'Servidor'
    ];

    // Constantes para estados
    const ESTADOS = [
        'activo' => 'Activo',
        'inactivo' => 'Inactivo',
        'mantenimiento' => 'Mantenimiento',
        'averiado' => 'Averiado',
        'configurando' => 'Configurando',
        'suspendido' => 'Suspendido'
    ];

    // Constantes para protocolos
    const PROTOCOLOS = [
        'http' => 'HTTP',
        'https' => 'HTTPS',
        'ssh' => 'SSH',
        'telnet' => 'Telnet',
        'snmp' => 'SNMP',
        'ftp' => 'FTP'
    ];

    // Relaciones
    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class);
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopeTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    public function scopeZona($query, $zona_id)
    {
        return $query->where('zona_id', $zona_id);
    }

    // Métodos auxiliares
    public function getUrlAccesoAttribute()
    {
        $protocolo = $this->protocolo ?? 'http';
        $puerto = $this->puerto ? ':' . $this->puerto : '';
        return $protocolo . '://' . $this->direccion_ip . $puerto;
    }

    public function getEstadoColorAttribute()
    {
        return match($this->estado) {
            'activo' => 'success',
            'inactivo' => 'secondary',
            'mantenimiento' => 'warning',
            'averiado' => 'danger',
            'configurando' => 'info',
            'suspendido' => 'dark',
            default => 'light'
        };
    }

    public function getTipoIconoAttribute()
    {
        return match($this->tipo) {
            'sectorial' => 'fas fa-wifi',
            'nodo' => 'fas fa-server',
            'nap' => 'fas fa-network-wired',
            'router' => 'fas fa-route',
            'switch' => 'fas fa-project-diagram',
            'access_point' => 'fas fa-broadcast-tower',
            'repetidor' => 'fas fa-sync-alt',
            'fibra_optica' => 'fas fa-ethernet',
            'modem' => 'fas fa-modem',
            'servidor' => 'fas fa-server',
            default => 'fas fa-microchip'
        };
    }

    public function getClientesConectadosAttribute()
    {
        // Aquí podrías implementar lógica para obtener clientes conectados en tiempo real
        return $this->total_clientes ?? 0;
    }

    public function isPingeable()
    {
        if (!$this->direccion_ip) return false;
        
        // Ejecutar ping básico
        $ping = exec("ping -n 1 {$this->direccion_ip} 2>&1");
        return strpos($ping, 'TTL') !== false;
    }
}

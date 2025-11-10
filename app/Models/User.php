<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'telefono',
        'direccion',
        'estado',
        'fecha_registro'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'fecha_registro' => 'date',
            'estado' => 'boolean'
        ];
    }

    const ROLES = [
        'admin' => 'Administrador',
        'gerente' => 'Gerente',
        'tecnico' => 'Técnico',
        'vendedor' => 'Vendedor',
        'contador' => 'Contador'
    ];

    // Jerarquía de roles (mayor número = mayor jerarquía)
    const ROLE_HIERARCHY = [
        'admin' => 100,
        'gerente' => 50,
        'tecnico' => 30,
        'contador' => 20,
        'vendedor' => 10
    ];

    // Permisos por módulo según rol
    const PERMISSIONS = [
        'admin' => ['*'], // Acceso total
        'gerente' => [
            'clientes.*', 'contratos.*', 'deudas.*', 'pagos.*', 
            'finanzas.*', 'reportes.*', 'notificaciones.*',
            'inventario.view', 'inventario.edit', 'soporte.view'
        ],
        'tecnico' => [
            'clientes.view', 'soporte.*', 'equipos-red.*', 
            'inventario.view', 'zonas.view'
        ],
        'vendedor' => [
            'clientes.*', 'contratos.create', 'contratos.view',
            'planes-internet.view', 'zonas.view'
        ],
        'contador' => [
            'finanzas.*', 'pagos.*', 'deudas.*', 'reportes.*',
            'clientes.view', 'contratos.view'
        ]
    ];

    // Relación con tickets asignados
    public function ticketsAsignados()
    {
        return $this->hasMany(TicketSoporte::class, 'tecnico_id');
    }

    // Relación con pagos registrados
    public function pagosRegistrados()
    {
        return $this->hasMany(Pago::class);
    }

    // Relación con movimientos de inventario
    public function movimientosInventario()
    {
        return $this->hasMany(MovimientoInventario::class);
    }

    // Verificar si el usuario tiene un rol específico
    public function hasRole($role)
    {
        return $this->rol === $role;
    }

    // Verificar si el usuario tiene alguno de los roles especificados
    public function hasAnyRole($roles)
    {
        return in_array($this->rol, $roles);
    }

    // Verificar si el usuario tiene jerarquía mayor o igual que el rol especificado
    public function hasRoleOrHigher($role)
    {
        $userLevel = self::ROLE_HIERARCHY[$this->rol] ?? 0;
        $requiredLevel = self::ROLE_HIERARCHY[$role] ?? 0;
        return $userLevel >= $requiredLevel;
    }

    // Verificar si el usuario puede gestionar a otro usuario (basado en jerarquía)
    public function canManageUser($targetUser)
    {
        // El admin puede gestionar a todos
        if ($this->rol === 'admin') {
            return true;
        }
        
        // Nadie puede gestionarse a sí mismo en jerarquía
        if ($this->id === $targetUser->id) {
            return false;
        }
        
        // Solo puede gestionar usuarios de menor jerarquía
        $myLevel = self::ROLE_HIERARCHY[$this->rol] ?? 0;
        $targetLevel = self::ROLE_HIERARCHY[$targetUser->rol] ?? 0;
        return $myLevel > $targetLevel;
    }

    // Verificar si el usuario tiene un permiso específico
    public function hasPermission($permission)
    {
        // Admin tiene todos los permisos
        if ($this->rol === 'admin') {
            return true;
        }

        $rolePermissions = self::PERMISSIONS[$this->rol] ?? [];
        
        // Si tiene permiso wildcard
        if (in_array('*', $rolePermissions)) {
            return true;
        }

        // Verificar permiso exacto
        if (in_array($permission, $rolePermissions)) {
            return true;
        }

        // Verificar permiso con wildcard (ej: clientes.*)
        foreach ($rolePermissions as $rolePermission) {
            if (str_ends_with($rolePermission, '.*')) {
                $prefix = str_replace('.*', '', $rolePermission);
                if (str_starts_with($permission, $prefix)) {
                    return true;
                }
            }
        }

        return false;
    }

    // Obtener badge HTML del rol
    public function getRoleBadgeAttribute()
    {
        $colors = [
            'admin' => 'danger',
            'gerente' => 'warning',
            'tecnico' => 'info',
            'vendedor' => 'success',
            'contador' => 'secondary'
        ];
        $color = $colors[$this->rol] ?? 'secondary';
        $name = self::ROLES[$this->rol] ?? ucfirst($this->rol);
        return "<span class='badge bg-{$color}'>{$name}</span>";
    }
}

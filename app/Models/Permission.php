<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'module',
        'action',
        'is_dangerous'
    ];

    protected $casts = [
        'is_dangerous' => 'boolean'
    ];

    // Relaciones
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permissions')
                    ->withPivot('conditions')
                    ->withTimestamps();
    }

    public function userPermissions(): HasMany
    {
        return $this->hasMany(UserPermission::class);
    }

    // Scopes
    public function scopeByModule($query, $module)
    {
        return $query->where('module', $module);
    }

    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    public function scopeDangerous($query)
    {
        return $query->where('is_dangerous', true);
    }

    public function scopeSafe($query)
    {
        return $query->where('is_dangerous', false);
    }

    // Métodos utilitarios
    public function getFullNameAttribute()
    {
        return "{$this->module}.{$this->action}";
    }

    public function getActionColorAttribute()
    {
        return match($this->action) {
            'view' => 'info',
            'create' => 'success',
            'edit' => 'warning',
            'delete' => 'danger',
            'export' => 'primary',
            'import' => 'secondary',
            'special' => 'dark',
            default => 'light'
        };
    }

    // Método estático para generar permisos automáticamente
    public static function generateForModule($module, $actions = null)
    {
        $actions = $actions ?: ['view', 'create', 'edit', 'delete'];
        $permissions = [];

        foreach ($actions as $action) {
            $permission = self::firstOrCreate([
                'name' => "{$module}.{$action}",
                'module' => $module,
                'action' => $action
            ], [
                'display_name' => ucfirst($action) . ' ' . ucfirst($module),
                'description' => "Permite {$action} en el módulo {$module}",
                'is_dangerous' => in_array($action, ['delete', 'import'])
            ]);

            $permissions[] = $permission;
        }

        return collect($permissions);
    }

    // Constantes
    const MODULES = [
        'clientes' => 'Clientes',
        'contratos' => 'Contratos',
        'deudas' => 'Deudas',
        'pagos' => 'Pagos',
        'facturas' => 'Facturas',
        'inventario' => 'Inventario',
        'productos' => 'Productos',
        'proveedores' => 'Proveedores',
        'soporte' => 'Soporte Técnico',
        'equipos' => 'Equipos de Red',
        'usuarios' => 'Usuarios',
        'roles' => 'Roles y Permisos',
        'reportes' => 'Reportes',
        'configuracion' => 'Configuración',
        'logs' => 'Logs del Sistema',
        'backup' => 'Backup y Restauración'
    ];

    const ACTIONS = [
        'view' => 'Ver',
        'create' => 'Crear',
        'edit' => 'Editar',
        'delete' => 'Eliminar',
        'export' => 'Exportar',
        'import' => 'Importar',
        'special' => 'Acción Especial'
    ];
}

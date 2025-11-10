<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'level',
        'is_system',
        'active',
        'restrictions'
    ];

    protected $casts = [
        'is_system' => 'boolean',
        'active' => 'boolean',
        'restrictions' => 'array'
    ];

    // Relaciones
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')
                    ->withPivot('conditions')
                    ->withTimestamps();
    }

    public function rolePermissions(): HasMany
    {
        return $this->hasMany(RolePermission::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeSystem($query)
    {
        return $query->where('is_system', true);
    }

    public function scopeCustom($query)
    {
        return $query->where('is_system', false);
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', '>=', $level);
    }

    // Métodos utilitarios
    public function hasPermission($permissionName)
    {
        return $this->permissions()->where('name', $permissionName)->exists();
    }

    public function givePermissionTo($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->first();
        }

        if ($permission && !$this->hasPermission($permission->name)) {
            $this->permissions()->attach($permission->id);
        }

        return $this;
    }

    public function revokePermissionTo($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('name', $permission)->first();
        }

        if ($permission) {
            $this->permissions()->detach($permission->id);
        }

        return $this;
    }

    public function syncPermissions($permissions)
    {
        $permissionIds = collect($permissions)->map(function ($permission) {
            if (is_string($permission)) {
                return Permission::where('name', $permission)->first()?->id;
            }
            return is_object($permission) ? $permission->id : $permission;
        })->filter()->values()->toArray();

        $this->permissions()->sync($permissionIds);
        return $this;
    }

    public function getPermissionNames()
    {
        return $this->permissions->pluck('name')->toArray();
    }

    public function canBeDeleted()
    {
        return !$this->is_system && $this->users()->count() === 0;
    }

    // Constantes
    const SYSTEM_ROLES = [
        'super_admin' => 'Super Administrador',
        'admin' => 'Administrador',
        'gerente' => 'Gerente',
        'tecnico' => 'Técnico',
        'vendedor' => 'Vendedor',
        'contador' => 'Contador'
    ];
}

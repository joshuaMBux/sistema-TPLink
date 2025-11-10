<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        echo "🔐 Creando sistema de roles y permisos...\n\n";

        // 1. Crear roles del sistema
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Administrador',
                'description' => 'Acceso completo a todo el sistema',
                'level' => 10,
                'is_system' => true,
                'active' => true
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrador',
                'description' => 'Administrador del sistema con acceso completo',
                'level' => 9,
                'is_system' => true,
                'active' => true
            ],
            [
                'name' => 'gerente',
                'display_name' => 'Gerente',
                'description' => 'Gerente con acceso a reportes y gestión',
                'level' => 7,
                'is_system' => true,
                'active' => true
            ],
            [
                'name' => 'contador',
                'display_name' => 'Contador',
                'description' => 'Acceso a módulos financieros y contables',
                'level' => 6,
                'is_system' => true,
                'active' => true
            ],
            [
                'name' => 'tecnico',
                'display_name' => 'Técnico',
                'description' => 'Técnico de soporte e inventario',
                'level' => 5,
                'is_system' => true,
                'active' => true
            ],
            [
                'name' => 'vendedor',
                'display_name' => 'Vendedor',
                'description' => 'Vendedor con acceso a clientes y contratos',
                'level' => 4,
                'is_system' => true,
                'active' => true
            ],
            [
                'name' => 'operador',
                'display_name' => 'Operador',
                'description' => 'Operador básico del sistema',
                'level' => 3,
                'is_system' => true,
                'active' => true
            ]
        ];

        foreach ($roles as $roleData) {
            $role = Role::firstOrCreate(['name' => $roleData['name']], $roleData);
            echo "✅ Rol creado: {$role->display_name}\n";
        }

        // 2. Crear permisos por módulo
        $modules = [
            'clientes' => ['view', 'create', 'edit', 'delete', 'export'],
            'contratos' => ['view', 'create', 'edit', 'delete', 'export'],
            'deudas' => ['view', 'create', 'edit', 'delete', 'export'],
            'pagos' => ['view', 'create', 'edit', 'delete', 'export', 'verify'],
            'facturas' => ['view', 'create', 'edit', 'delete', 'export'],
            'inventario' => ['view', 'create', 'edit', 'delete', 'export', 'adjust'],
            'productos' => ['view', 'create', 'edit', 'delete', 'export'],
            'proveedores' => ['view', 'create', 'edit', 'delete', 'export'],
            'soporte' => ['view', 'create', 'edit', 'delete', 'assign'],
            'equipos' => ['view', 'create', 'edit', 'delete', 'configure'],
            'usuarios' => ['view', 'create', 'edit', 'delete'],
            'roles' => ['view', 'create', 'edit', 'delete'],
            'reportes' => ['view', 'create', 'edit', 'delete', 'export'],
            'configuracion' => ['view', 'edit'],
            'logs' => ['view', 'delete'],
            'backup' => ['view', 'create', 'restore', 'delete'],
            'dashboard' => ['view', 'customize']
        ];

        echo "\n📋 Creando permisos por módulo...\n";
        
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $permission = Permission::firstOrCreate([
                    'name' => "{$module}.{$action}",
                    'module' => $module,
                    'action' => $action
                ], [
                    'display_name' => ucfirst($action) . ' ' . ucfirst($module),
                    'description' => "Permite {$action} en el módulo {$module}",
                    'is_dangerous' => in_array($action, ['delete', 'restore'])
                ]);
            }
            echo "✅ Permisos del módulo: {$module}\n";
        }

        // 3. Asignar permisos a roles
        echo "\n🔗 Asignando permisos a roles...\n";

        // Super Admin - Todos los permisos
        $superAdmin = Role::where('name', 'super_admin')->first();
        $allPermissions = Permission::all();
        $superAdmin->syncPermissions($allPermissions->pluck('name')->toArray());
        echo "✅ Super Admin: Todos los permisos asignados\n";

        // Admin - Casi todos los permisos (sin algunos críticos)
        $admin = Role::where('name', 'admin')->first();
        $adminPermissions = Permission::where('name', 'not like', 'backup.delete')
                                    ->where('name', 'not like', 'usuarios.delete')
                                    ->get();
        $admin->syncPermissions($adminPermissions->pluck('name')->toArray());
        echo "✅ Admin: Permisos administrativos asignados\n";

        // Gerente - Acceso a reportes y gestión
        $gerente = Role::where('name', 'gerente')->first();
        $gerentePermissions = [
            'clientes.view', 'clientes.edit', 'clientes.export',
            'contratos.view', 'contratos.edit', 'contratos.export',
            'deudas.view', 'deudas.export',
            'pagos.view', 'pagos.export',
            'facturas.view', 'facturas.export',
            'inventario.view', 'inventario.export',
            'soporte.view', 'soporte.assign',
            'equipos.view',
            'reportes.view', 'reportes.export',
            'dashboard.view', 'dashboard.customize'
        ];
        $gerente->syncPermissions($gerentePermissions);
        echo "✅ Gerente: Permisos de gestión asignados\n";

        // Contador - Módulos financieros
        $contador = Role::where('name', 'contador')->first();
        $contadorPermissions = [
            'clientes.view',
            'contratos.view',
            'deudas.view', 'deudas.create', 'deudas.edit',
            'pagos.view', 'pagos.create', 'pagos.verify',
            'facturas.view', 'facturas.create', 'facturas.edit',
            'reportes.view', 'reportes.export',
            'dashboard.view'
        ];
        $contador->syncPermissions($contadorPermissions);
        echo "✅ Contador: Permisos financieros asignados\n";

        // Técnico - Soporte e inventario
        $tecnico = Role::where('name', 'tecnico')->first();
        $tecnicoPermissions = [
            'clientes.view', 'clientes.edit',
            'soporte.view', 'soporte.create', 'soporte.edit',
            'inventario.view', 'inventario.edit', 'inventario.adjust',
            'productos.view', 'productos.edit',
            'equipos.view', 'equipos.edit', 'equipos.configure',
            'dashboard.view'
        ];
        $tecnico->syncPermissions($tecnicoPermissions);
        echo "✅ Técnico: Permisos técnicos asignados\n";

        // Vendedor - Clientes y contratos
        $vendedor = Role::where('name', 'vendedor')->first();
        $vendedorPermissions = [
            'clientes.view', 'clientes.create', 'clientes.edit',
            'contratos.view', 'contratos.create', 'contratos.edit',
            'dashboard.view'
        ];
        $vendedor->syncPermissions($vendedorPermissions);
        echo "✅ Vendedor: Permisos comerciales asignados\n";

        // Operador - Solo lectura básica
        $operador = Role::where('name', 'operador')->first();
        $operadorPermissions = [
            'clientes.view',
            'contratos.view',
            'deudas.view',
            'pagos.view',
            'dashboard.view'
        ];
        $operador->syncPermissions($operadorPermissions);
        echo "✅ Operador: Permisos básicos asignados\n";

        // 4. Asignar roles a usuarios existentes
        echo "\n👥 Asignando roles a usuarios existentes...\n";
        
        $adminUsers = User::whereIn('rol', ['admin', 'administrador'])->get();
        foreach ($adminUsers as $user) {
            $user->update(['role_id' => $admin->id]);
            echo "✅ Usuario {$user->email}: Rol Admin asignado\n";
        }

        $gerenteUsers = User::where('rol', 'gerente')->get();
        foreach ($gerenteUsers as $user) {
            $user->update(['role_id' => $gerente->id]);
            echo "✅ Usuario {$user->email}: Rol Gerente asignado\n";
        }

        $tecnicoUsers = User::where('rol', 'tecnico')->get();
        foreach ($tecnicoUsers as $user) {
            $user->update(['role_id' => $tecnico->id]);
            echo "✅ Usuario {$user->email}: Rol Técnico asignado\n";
        }

        echo "\n🎉 Sistema de roles y permisos configurado exitosamente!\n";
        echo "📊 Resumen:\n";
        echo "   • " . Role::count() . " roles creados\n";
        echo "   • " . Permission::count() . " permisos creados\n";
        echo "   • " . User::whereNotNull('role_id')->count() . " usuarios con roles asignados\n";
    }
}

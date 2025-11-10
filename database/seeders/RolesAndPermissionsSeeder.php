<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetear cache de permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos básicos
        $permissions = [
            // Usuarios
            'users-list',
            'users-create',
            'users-edit',
            'users-delete',
            
            // Clientes
            'clientes-list',
            'clientes-create',
            'clientes-edit',
            'clientes-delete',
            
            // Contratos
            'contratos-list',
            'contratos-create',
            'contratos-edit',
            'contratos-delete',
            
            // Pagos
            'pagos-list',
            'pagos-create',
            'pagos-edit',
            'pagos-delete',
            
            // Inventario
            'inventario-list',
            'inventario-create',
            'inventario-edit',
            'inventario-delete',
            
            // Reportes
            'reportes-list',
            'reportes-create',
            'reportes-edit',
            'reportes-delete',
            
            // Sistema
            'system-logs-list',
            'system-logs-export',
            'file-uploads-list',
            'file-uploads-create',
            'file-uploads-delete',
            'backup-create',
            'backup-restore',
            'backup-delete',
            'roles-list',
            'roles-create',
            'roles-edit',
            'roles-delete',
            'report-templates-list',
            'report-templates-create',
            'report-templates-edit',
            'report-templates-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Crear roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $gerenteRole = Role::firstOrCreate(['name' => 'gerente']);
        $tecnicoRole = Role::firstOrCreate(['name' => 'tecnico']);
        $vendedorRole = Role::firstOrCreate(['name' => 'vendedor']);
        $contadorRole = Role::firstOrCreate(['name' => 'contador']);

        // Asignar permisos a roles
        $adminRole->givePermissionTo(Permission::all());
        
        $gerenteRole->givePermissionTo([
            'users-list',
            'clientes-list', 'clientes-create', 'clientes-edit', 'clientes-delete',
            'contratos-list', 'contratos-create', 'contratos-edit', 'contratos-delete',
            'pagos-list', 'pagos-create', 'pagos-edit',
            'inventario-list', 'inventario-create', 'inventario-edit',
            'reportes-list', 'reportes-create',
            'system-logs-list',
            'file-uploads-list', 'file-uploads-create',
            'backup-create',
            'report-templates-list', 'report-templates-create', 'report-templates-edit',
        ]);

        $tecnicoRole->givePermissionTo([
            'clientes-list', 'clientes-edit',
            'contratos-list', 'contratos-edit',
            'inventario-list', 'inventario-create', 'inventario-edit',
            'reportes-list',
            'file-uploads-list', 'file-uploads-create',
        ]);

        $vendedorRole->givePermissionTo([
            'clientes-list', 'clientes-create', 'clientes-edit',
            'contratos-list', 'contratos-create', 'contratos-edit',
            'pagos-list',
            'reportes-list',
        ]);

        $contadorRole->givePermissionTo([
            'clientes-list',
            'contratos-list',
            'pagos-list', 'pagos-create', 'pagos-edit',
            'reportes-list', 'reportes-create',
            'system-logs-list',
            'file-uploads-list', 'file-uploads-create',
        ]);

        // Crear usuario admin por defecto si no existe
        if (!User::where('email', 'admin@sistema.com')->exists()) {
            $adminUser = User::create([
                'name' => 'Administrador',
                'email' => 'admin@sistema.com',
                'password' => bcrypt('admin123'),
                'rol' => 'admin',
                'telefono' => '123456789',
                'direccion' => 'Oficina Principal',
                'estado' => true,
                'fecha_registro' => now(),
            ]);

            $adminUser->assignRole('admin');
        }
    }
}

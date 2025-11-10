<?php

use Illuminate\Contracts\Console\Kernel;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

try {
    echo "=== Prueba de Jerarquía de Usuarios ===\n\n";

    // 1. Verificar Admin
    echo "1. Verificando usuario Admin...\n";
    $admin = \App\Models\User::where('rol', 'admin')->first();
    if ($admin) {
        echo "   ✓ Admin encontrado: {$admin->name}\n";
        echo "   ✓ Nivel jerárquico: " . \App\Models\User::ROLE_HIERARCHY[$admin->rol] . "\n";
        echo "   ✓ Tiene permiso 'clientes.edit': " . ($admin->hasPermission('clientes.edit') ? 'SÍ' : 'NO') . "\n";
        echo "   ✓ Tiene permiso 'finanzas.view': " . ($admin->hasPermission('finanzas.view') ? 'SÍ' : 'NO') . "\n\n";
    } else {
        echo "   ✗ No se encontró admin, creando...\n";
        $admin = \App\Models\User::create([
            'name' => 'Administrador Sistema',
            'email' => 'admin@tplink.bo',
            'password' => bcrypt('admin123'),
            'rol' => 'admin',
            'estado' => true,
            'email_verified_at' => now(),
            'fecha_registro' => now()
        ]);
        echo "   ✓ Admin creado: {$admin->email}\n\n";
    }

    // 2. Crear un gerente de prueba
    echo "2. Creando Gerente de prueba...\n";
    $gerente = \App\Models\User::firstOrCreate(
        ['email' => 'gerente@tplink.bo'],
        [
            'name' => 'Gerente General',
            'password' => bcrypt('gerente123'),
            'rol' => 'gerente',
            'telefono' => '70000001',
            'estado' => true,
            'email_verified_at' => now(),
            'fecha_registro' => now()
        ]
    );
    echo "   ✓ Gerente: {$gerente->name}\n";
    echo "   ✓ Nivel jerárquico: " . \App\Models\User::ROLE_HIERARCHY[$gerente->rol] . "\n";
    echo "   ✓ Tiene permiso 'clientes.edit': " . ($gerente->hasPermission('clientes.edit') ? 'SÍ' : 'NO') . "\n";
    echo "   ✓ Tiene permiso 'usuarios.create': " . ($gerente->hasPermission('usuarios.create') ? 'SÍ' : 'NO') . "\n\n";

    // 3. Crear un técnico de prueba
    echo "3. Creando Técnico de prueba...\n";
    $tecnico = \App\Models\User::firstOrCreate(
        ['email' => 'tecnico@tplink.bo'],
        [
            'name' => 'Técnico Juan',
            'password' => bcrypt('tecnico123'),
            'rol' => 'tecnico',
            'telefono' => '70000002',
            'estado' => true,
            'email_verified_at' => now(),
            'fecha_registro' => now()
        ]
    );
    echo "   ✓ Técnico: {$tecnico->name}\n";
    echo "   ✓ Nivel jerárquico: " . \App\Models\User::ROLE_HIERARCHY[$tecnico->rol] . "\n";
    echo "   ✓ Tiene permiso 'soporte.edit': " . ($tecnico->hasPermission('soporte.edit') ? 'SÍ' : 'NO') . "\n";
    echo "   ✓ Tiene permiso 'finanzas.edit': " . ($tecnico->hasPermission('finanzas.edit') ? 'SÍ' : 'NO') . "\n\n";

    // 4. Crear un vendedor de prueba
    echo "4. Creando Vendedor de prueba...\n";
    $vendedor = \App\Models\User::firstOrCreate(
        ['email' => 'vendedor@tplink.bo'],
        [
            'name' => 'Vendedor María',
            'password' => bcrypt('vendedor123'),
            'rol' => 'vendedor',
            'telefono' => '70000003',
            'estado' => true,
            'email_verified_at' => now(),
            'fecha_registro' => now()
        ]
    );
    echo "   ✓ Vendedor: {$vendedor->name}\n";
    echo "   ✓ Nivel jerárquico: " . \App\Models\User::ROLE_HIERARCHY[$vendedor->rol] . "\n";
    echo "   ✓ Tiene permiso 'clientes.create': " . ($vendedor->hasPermission('clientes.create') ? 'SÍ' : 'NO') . "\n";
    echo "   ✓ Tiene permiso 'equipos-red.edit': " . ($vendedor->hasPermission('equipos-red.edit') ? 'SÍ' : 'NO') . "\n\n";

    // 5. Probar jerarquía de gestión
    echo "5. Probando jerarquía de gestión:\n";
    echo "   • ¿Admin puede gestionar Gerente? " . ($admin->canManageUser($gerente) ? 'SÍ ✓' : 'NO ✗') . "\n";
    echo "   • ¿Admin puede gestionar Técnico? " . ($admin->canManageUser($tecnico) ? 'SÍ ✓' : 'NO ✗') . "\n";
    echo "   • ¿Gerente puede gestionar Técnico? " . ($gerente->canManageUser($tecnico) ? 'SÍ ✓' : 'NO ✗') . "\n";
    echo "   • ¿Gerente puede gestionar Admin? " . ($gerente->canManageUser($admin) ? 'SÍ (error)' : 'NO ✓') . "\n";
    echo "   • ¿Técnico puede gestionar Vendedor? " . ($tecnico->canManageUser($vendedor) ? 'SÍ ✓' : 'NO ✗') . "\n";
    echo "   • ¿Vendedor puede gestionar Técnico? " . ($vendedor->canManageUser($tecnico) ? 'SÍ (error)' : 'NO ✓') . "\n\n";

    // 6. Resumen
    echo "6. Resumen de usuarios:\n";
    $usuarios = \App\Models\User::all()->sortByDesc(function($u) {
        return \App\Models\User::ROLE_HIERARCHY[$u->rol] ?? 0;
    });
    foreach ($usuarios as $u) {
        $nivel = \App\Models\User::ROLE_HIERARCHY[$u->rol] ?? 0;
        $rolNombre = \App\Models\User::ROLES[$u->rol] ?? ucfirst($u->rol);
        echo sprintf("   • %-20s | %-15s (Nivel %d) | %s\n", 
            $u->name, 
            $rolNombre, 
            $nivel,
            $u->estado ? '✓ Activo' : '✗ Inactivo'
        );
    }

    echo "\n✅ Prueba completada exitosamente.\n";

} catch (Throwable $e) {
    echo "❌ ERROR: {$e->getMessage()}\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}

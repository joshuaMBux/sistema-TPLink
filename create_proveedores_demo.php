<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Proveedor;

echo "Creando proveedores de demostración...\n";

$proveedores = [
    [
        'nombre' => 'TechnoLink Bolivia',
        'razon_social' => 'TechnoLink S.R.L.',
        'nit' => '1234567890',
        'telefono' => '591-2-2345678',
        'email' => 'ventas@technolink.bo',
        'direccion' => 'Av. Arce 2455, Zona San Jorge',
        'ciudad' => 'La Paz',
        'contacto_principal' => 'Carlos Mendoza',
        'tipo_proveedor' => 'equipos',
        'estado' => true,
        'fecha_registro' => now()
    ],
    [
        'nombre' => 'Conectividad Total',
        'razon_social' => 'Conectividad Total LTDA.',
        'nit' => '9876543210',
        'telefono' => '591-3-3456789',
        'email' => 'info@conectividadtotal.bo',
        'direccion' => 'Calle Sucre 123, Zona Central',
        'ciudad' => 'Santa Cruz',
        'contacto_principal' => 'Ana Rodriguez',
        'tipo_proveedor' => 'consumibles',
        'estado' => true,
        'fecha_registro' => now()
    ],
    [
        'nombre' => 'Wireless Solutions',
        'razon_social' => 'Wireless Solutions S.A.',
        'nit' => '5555666677',
        'telefono' => '591-4-4567890',
        'email' => 'contacto@wirelesssolutions.bo',
        'direccion' => 'Av. América 890, Zona Norte',
        'ciudad' => 'Cochabamba',
        'contacto_principal' => 'Miguel Torres',
        'tipo_proveedor' => 'equipos',
        'estado' => true,
        'fecha_registro' => now()
    ],
    [
        'nombre' => 'NetWork Pro',
        'razon_social' => 'NetWork Pro Bolivia',
        'nit' => '1111222233',
        'telefono' => '591-2-5678901',
        'email' => 'ventas@networkpro.bo',
        'direccion' => 'Calle Comercio 456, Zona Sur',
        'ciudad' => 'La Paz',
        'contacto_principal' => 'Laura Vargas',
        'tipo_proveedor' => 'servicios',
        'estado' => true,
        'fecha_registro' => now()
    ],
    [
        'nombre' => 'Distribuidora Digital',
        'razon_social' => 'Distribuidora Digital S.R.L.',
        'nit' => '7777888899',
        'telefono' => '591-7-7890123',
        'email' => 'distribuidora@digital.bo',
        'direccion' => 'Av. 6 de Agosto 1234, Centro',
        'ciudad' => 'Tarija',
        'contacto_principal' => 'Roberto Silva',
        'tipo_proveedor' => 'equipos',
        'estado' => true,
        'fecha_registro' => now()
    ]
];

foreach ($proveedores as $proveedorData) {
    try {
        $proveedor = Proveedor::create($proveedorData);
        echo "✅ Proveedor creado: {$proveedor->nombre}\n";
    } catch (Exception $e) {
        echo "❌ Error creando {$proveedorData['nombre']}: " . $e->getMessage() . "\n";
    }
}

echo "\n🎉 Proceso completado. Total de proveedores: " . Proveedor::count() . "\n";
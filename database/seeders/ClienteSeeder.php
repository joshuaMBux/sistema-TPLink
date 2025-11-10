<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Cliente;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\TicketSoporte;
use App\Models\Factura;
use App\Models\Servicio;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuarios del sistema solo si no existen
        if (User::count() == 0) {
            $admin = User::create([
                'name' => 'Administrador TPLink',
                'email' => 'admin@tplinkbolivia.com',
                'password' => Hash::make('admin123'),
                'rol' => 'admin',
                'telefono' => '70000000',
                'direccion' => 'Oficina Central La Paz',
                'estado' => true,
                'fecha_registro' => now()
            ]);

            $gerente = User::create([
                'name' => 'Gerente General',
                'email' => 'gerente@tplinkbolivia.com',
                'password' => Hash::make('gerente123'),
                'rol' => 'gerente',
                'telefono' => '70000001',
                'direccion' => 'Oficina Central La Paz',
                'estado' => true,
                'fecha_registro' => now()
            ]);

            $tecnico1 = User::create([
                'name' => 'Juan Pérez',
                'email' => 'tecnico1@tplinkbolivia.com',
                'password' => Hash::make('tecnico123'),
                'rol' => 'tecnico',
                'telefono' => '70000002',
                'direccion' => 'La Paz',
                'estado' => true,
                'fecha_registro' => now()
            ]);

            $tecnico2 = User::create([
                'name' => 'María García',
                'email' => 'tecnico2@tplinkbolivia.com',
                'password' => Hash::make('tecnico123'),
                'rol' => 'tecnico',
                'telefono' => '70000003',
                'direccion' => 'Santa Cruz',
                'estado' => true,
                'fecha_registro' => now()
            ]);

            $vendedor = User::create([
                'name' => 'Carlos Mamani',
                'email' => 'vendedor@tplinkbolivia.com',
                'password' => Hash::make('vendedor123'),
                'rol' => 'vendedor',
                'telefono' => '70000004',
                'direccion' => 'Cochabamba',
                'estado' => true,
                'fecha_registro' => now()
            ]);
        }

        // Crear clientes
        $clientes = [
            [
                'nombre' => 'Roberto',
                'apellido' => 'Vásquez',
                'email' => 'roberto.vasquez@email.com',
                'telefono' => '70123456',
                'direccion' => 'Av. 6 de Agosto #1234, La Paz',
                'ciudad' => 'La Paz',
                'tipo_cliente' => 'individual',
                'documento_identidad' => '12345678',
                'empresa' => null,
                'fecha_registro' => now(),
                'estado' => true,
                'plan_internet_id' => 1,
                'zona_id' => 1,
                'servicio' => 'Internet + TV',
                'ip' => '192.168.1.101',
                'router' => 'TP-Link AC1350',
                'direccion_completa' => 'Av. 6 de Agosto #1234, La Paz, Bolivia'
            ],
            [
                'nombre' => 'Ana',
                'apellido' => 'Rodríguez',
                'email' => 'ana.rodriguez@empresa.com',
                'telefono' => '70234567',
                'direccion' => 'Calle Comercio #567, Santa Cruz',
                'ciudad' => 'Santa Cruz',
                'tipo_cliente' => 'empresa',
                'documento_identidad' => '87654321',
                'empresa' => 'Empresa Tecnológica SRL',
                'fecha_registro' => now(),
                'estado' => true,
                'plan_internet_id' => 2,
                'zona_id' => 2,
                'servicio' => 'Internet Empresarial',
                'ip' => '192.168.1.102',
                'router' => 'TP-Link AC1750',
                'direccion_completa' => 'Calle Comercio #567, Santa Cruz, Bolivia'
            ],
            [
                'nombre' => 'Luis',
                'apellido' => 'Morales',
                'email' => 'luis.morales@email.com',
                'telefono' => '70345678',
                'direccion' => 'Av. Heroínas #890, Cochabamba',
                'ciudad' => 'Cochabamba',
                'tipo_cliente' => 'individual',
                'documento_identidad' => '11223344',
                'empresa' => null,
                'fecha_registro' => now(),
                'estado' => true,
                'plan_internet_id' => 3,
                'zona_id' => 3,
                'servicio' => 'Internet Básico',
                'ip' => '192.168.1.103',
                'router' => 'TP-Link AC1200',
                'direccion_completa' => 'Av. Heroínas #890, Cochabamba, Bolivia'
            ],
            [
                'nombre' => 'Carmen',
                'apellido' => 'Flores',
                'email' => 'carmen.flores@consultora.com',
                'telefono' => '70456789',
                'direccion' => 'Calle Potosí #123, La Paz',
                'ciudad' => 'La Paz',
                'tipo_cliente' => 'empresa',
                'documento_identidad' => '55667788',
                'empresa' => 'Consultora Digital LTDA',
                'fecha_registro' => now(),
                'estado' => true,
                'plan_internet_id' => 1,
                'zona_id' => 1,
                'servicio' => 'Internet + Soporte',
                'ip' => '192.168.1.104',
                'router' => 'TP-Link AC1350',
                'direccion_completa' => 'Calle Potosí #123, La Paz, Bolivia'
            ],
            [
                'nombre' => 'Diego',
                'apellido' => 'Choque',
                'email' => 'diego.choque@email.com',
                'telefono' => '70567890',
                'direccion' => 'Av. América #456, Santa Cruz',
                'ciudad' => 'Santa Cruz',
                'tipo_cliente' => 'individual',
                'documento_identidad' => '99887766',
                'empresa' => null,
                'fecha_registro' => now(),
                'estado' => true,
                'plan_internet_id' => 2,
                'zona_id' => 2,
                'servicio' => 'Internet Residencial',
                'ip' => '192.168.1.105',
                'router' => 'TP-Link AC1200',
                'direccion_completa' => 'Av. América #456, Santa Cruz, Bolivia'
            ]
        ];

        foreach ($clientes as $clienteData) {
            Cliente::create($clienteData);
        }

        // Crear proveedores
        $proveedores = [
            [
                'nombre' => 'TP-Link Technologies',
                'razon_social' => 'TP-Link Technologies Co., Ltd.',
                'nit' => '1234567890',
                'telefono' => '4000000',
                'email' => 'contacto@tplink.com',
                'direccion' => 'Zona Industrial, La Paz',
                'ciudad' => 'La Paz',
                'contacto_principal' => 'Zhang Wei',
                'tipo_proveedor' => 'equipos',
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Distribuidora Tecnológica',
                'razon_social' => 'Distribuidora Tecnológica S.R.L.',
                'nit' => '2345678901',
                'telefono' => '4000001',
                'email' => 'ventas@distecnologica.com',
                'direccion' => 'Av. Industrial #789, Santa Cruz',
                'ciudad' => 'Santa Cruz',
                'contacto_principal' => 'Pedro Sánchez',
                'tipo_proveedor' => 'equipos',
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Servicios de Red Bolivia',
                'razon_social' => 'Servicios de Red Bolivia LTDA',
                'nit' => '3456789012',
                'telefono' => '4000002',
                'email' => 'info@redbolivia.com',
                'direccion' => 'Calle Técnica #321, Cochabamba',
                'ciudad' => 'Cochabamba',
                'contacto_principal' => 'Martha López',
                'tipo_proveedor' => 'servicios',
                'estado' => true,
                'fecha_registro' => now()
            ]
        ];

        foreach ($proveedores as $proveedor) {
            Proveedor::create($proveedor);
        }

        // Crear productos
        $productos = [
            [
                'nombre' => 'Router WiFi AC1200',
                'descripcion' => 'Router inalámbrico de doble banda AC1200',
                'codigo' => 'TPLINK-AC1200',
                'categoria' => 'Routers',
                'marca' => 'TP-Link',
                'modelo' => 'Archer C6',
                'precio_compra' => 280.00,
                'precio_venta' => 350.00,
                'stock_minimo' => 10,
                'stock_actual' => 25,
                'unidad_medida' => 'unidad',
                'proveedor_id' => 1,
                'ubicacion' => 'Almacén A - Estante 1',
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Switch Gigabit 8 puertos',
                'descripcion' => 'Switch no administrable de 8 puertos Gigabit',
                'codigo' => 'TPLINK-TL-SG108',
                'categoria' => 'Switches',
                'marca' => 'TP-Link',
                'modelo' => 'TL-SG108',
                'precio_compra' => 120.00,
                'precio_venta' => 150.00,
                'stock_minimo' => 15,
                'stock_actual' => 8,
                'unidad_medida' => 'unidad',
                'proveedor_id' => 1,
                'ubicacion' => 'Almacén A - Estante 2',
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Adaptador USB WiFi',
                'descripcion' => 'Adaptador USB WiFi AC600 de doble banda',
                'codigo' => 'TPLINK-AC600T2U',
                'categoria' => 'Adaptadores',
                'marca' => 'TP-Link',
                'modelo' => 'AC600 T2U',
                'precio_compra' => 45.00,
                'precio_venta' => 65.00,
                'stock_minimo' => 20,
                'stock_actual' => 35,
                'unidad_medida' => 'unidad',
                'proveedor_id' => 1,
                'ubicacion' => 'Almacén B - Estante 1',
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Access Point AC1750',
                'descripcion' => 'Access Point de techo AC1750 con PoE',
                'codigo' => 'TPLINK-EAP660HD',
                'categoria' => 'Access Points',
                'marca' => 'TP-Link',
                'modelo' => 'EAP660 HD',
                'precio_compra' => 450.00,
                'precio_venta' => 580.00,
                'stock_minimo' => 5,
                'stock_actual' => 12,
                'unidad_medida' => 'unidad',
                'proveedor_id' => 1,
                'ubicacion' => 'Almacén C - Estante 1',
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Cable UTP Cat6 305m',
                'descripcion' => 'Cable UTP Categoría 6 bobina de 305 metros',
                'codigo' => 'CABLE-CAT6-305M',
                'categoria' => 'Cables',
                'marca' => 'Generic',
                'modelo' => 'CAT6-305M',
                'precio_compra' => 85.00,
                'precio_venta' => 120.00,
                'stock_minimo' => 3,
                'stock_actual' => 2,
                'unidad_medida' => 'bobina',
                'proveedor_id' => 2,
                'ubicacion' => 'Almacén D - Piso',
                'estado' => true,
                'fecha_registro' => now()
            ]
        ];

        foreach ($productos as $producto) {
            Producto::create($producto);
        }

        // Crear servicios
        $servicios = [
            [
                'nombre' => 'Instalación de Router',
                'descripcion' => 'Instalación y configuración completa de router WiFi',
                'categoria' => 'Instalación',
                'precio_base' => 80.00,
                'duracion_estimada' => 2,
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Configuración de Red',
                'descripcion' => 'Configuración de red empresarial con VLANs',
                'categoria' => 'Configuración',
                'precio_base' => 150.00,
                'duracion_estimada' => 4,
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Soporte Técnico Remoto',
                'descripcion' => 'Soporte técnico remoto para equipos TP-Link',
                'categoria' => 'Soporte',
                'precio_base' => 50.00,
                'duracion_estimada' => 1,
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Mantenimiento Preventivo',
                'descripcion' => 'Mantenimiento preventivo de equipos de red',
                'categoria' => 'Mantenimiento',
                'precio_base' => 120.00,
                'duracion_estimada' => 3,
                'estado' => true,
                'fecha_registro' => now()
            ],
            [
                'nombre' => 'Capacitación Técnica',
                'descripcion' => 'Capacitación en uso de equipos TP-Link',
                'categoria' => 'Capacitación',
                'precio_base' => 200.00,
                'duracion_estimada' => 6,
                'estado' => true,
                'fecha_registro' => now()
            ]
        ];

        foreach ($servicios as $servicio) {
            Servicio::create($servicio);
        }

        // Crear algunos tickets de soporte
        $tickets = [
            [
                'cliente_id' => 1,
                'tecnico_id' => 3,
                'titulo' => 'Problemas de conexión WiFi',
                'descripcion' => 'El router no permite conectar más de 5 dispositivos simultáneamente',
                'prioridad' => 'alta',
                'categoria' => 'Router',
                'estado' => 'en_proceso',
                'fecha_creacion' => now()->subDays(2),
                'fecha_asignacion' => now()->subDays(1),
                'fecha_resolucion' => null,
                'observaciones' => 'Revisando configuración de límite de dispositivos'
            ],
            [
                'cliente_id' => 2,
                'tecnico_id' => 4,
                'titulo' => 'Configuración de red empresarial',
                'descripcion' => 'Necesito ayuda para configurar VLANs en el switch',
                'prioridad' => 'media',
                'categoria' => 'Switch',
                'estado' => 'resuelto',
                'fecha_creacion' => now()->subDays(5),
                'fecha_asignacion' => now()->subDays(4),
                'fecha_resolucion' => now()->subDays(1),
                'observaciones' => 'Configuración completada exitosamente'
            ],
            [
                'cliente_id' => 3,
                'tecnico_id' => null,
                'titulo' => 'Consulta sobre compatibilidad',
                'descripcion' => 'Quiero saber si el adaptador USB es compatible con Linux',
                'prioridad' => 'baja',
                'categoria' => 'Adaptador',
                'estado' => 'pendiente',
                'fecha_creacion' => now()->subHours(3),
                'fecha_asignacion' => null,
                'fecha_resolucion' => null,
                'observaciones' => null
            ],
            [
                'cliente_id' => 4,
                'tecnico_id' => 3,
                'titulo' => 'Instalación de Access Point',
                'descripcion' => 'Necesito asistencia para la instalación del AP en el techo',
                'prioridad' => 'alta',
                'categoria' => 'Access Point',
                'estado' => 'asignado',
                'fecha_creacion' => now()->subHours(6),
                'fecha_asignacion' => now()->subHours(2),
                'fecha_resolucion' => null,
                'observaciones' => 'Programada visita técnica para mañana'
            ]
        ];

        foreach ($tickets as $ticket) {
            TicketSoporte::create($ticket);
        }

        // Crear algunas facturas
        $facturas = [
            [
                'cliente_id' => 1,
                'numero_factura' => 'FAC-000001',
                'fecha_emision' => now()->subDays(30),
                'fecha_vencimiento' => now()->subDays(15),
                'subtotal' => 350.00,
                'impuesto' => 45.50,
                'descuento' => 0.00,
                'total' => 395.50,
                'estado' => 'vencida',
                'metodo_pago' => null,
                'observaciones' => 'Compra de Router WiFi AC1200'
            ],
            [
                'cliente_id' => 2,
                'numero_factura' => 'FAC-000002',
                'fecha_emision' => now()->subDays(20),
                'fecha_vencimiento' => now()->subDays(5),
                'subtotal' => 730.00,
                'impuesto' => 94.90,
                'descuento' => 50.00,
                'total' => 774.90,
                'estado' => 'pagada',
                'metodo_pago' => 'transferencia',
                'observaciones' => 'Equipos para red empresarial',
                'fecha_pago' => now()->subDays(10)
            ],
            [
                'cliente_id' => 3,
                'numero_factura' => 'FAC-000003',
                'fecha_emision' => now()->subDays(10),
                'fecha_vencimiento' => now()->addDays(5),
                'subtotal' => 65.00,
                'impuesto' => 8.45,
                'descuento' => 0.00,
                'total' => 73.45,
                'estado' => 'pendiente',
                'metodo_pago' => null,
                'observaciones' => 'Adaptador USB WiFi'
            ],
            [
                'cliente_id' => 4,
                'numero_factura' => 'FAC-000004',
                'fecha_emision' => now()->subDays(5),
                'fecha_vencimiento' => now()->addDays(10),
                'subtotal' => 580.00,
                'impuesto' => 75.40,
                'descuento' => 0.00,
                'total' => 655.40,
                'estado' => 'pendiente',
                'metodo_pago' => null,
                'observaciones' => 'Access Point AC1750'
            ]
        ];

        foreach ($facturas as $factura) {
            Factura::create($factura);
        }

        $this->command->info('Seeder Cliente ejecutado exitosamente!');
        $this->command->info('Datos creados:');
        $this->command->info('- Usuarios: ' . User::count());
        $this->command->info('- Clientes: ' . Cliente::count());
        $this->command->info('- Proveedores: ' . Proveedor::count());
        $this->command->info('- Productos: ' . Producto::count());
        $this->command->info('- Servicios: ' . Servicio::count());
        $this->command->info('- Tickets: ' . TicketSoporte::count());
        $this->command->info('- Facturas: ' . Factura::count());
    }
}

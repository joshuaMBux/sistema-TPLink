<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cliente;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\Zona;
use App\Models\Contrato;
use App\Models\Servicio;
use App\Models\TicketSoporte;
use App\Models\Factura;
use App\Models\DetalleFactura;
use App\Models\Pago;
use App\Models\EquipoRed;
use App\Models\MovimientoInventario;
use Carbon\Carbon;

class CompleteDataSeeder extends Seeder
{
    public function run(): void
    {
        echo "Creando datos completos de demostración...\n";

        // 1. Crear más clientes
        $clientesAdicionales = [
            [
                'nombre' => 'Patricia',
                'apellido' => 'Quispe Mamani',
                'email' => 'patricia.quispe@gmail.com',
                'telefono' => '76789012',
                'direccion' => 'Calle Illampu #234, La Paz',
                'ci' => '6789012 LP',
                'fecha_nacimiento' => '1992-12-18',
                'tipo_cliente' => 'residencial',
                'estado' => 'activo',
                'zona_id' => 1,
                'fecha_registro' => now()->subDays(8)
            ],
            [
                'nombre' => 'Eduardo',
                'apellido' => 'Montaño Rojas',
                'email' => 'eduardo.montano@outlook.com',
                'telefono' => '77890123',
                'direccion' => 'Av. América #567, La Paz',
                'ci' => '7890123 LP',
                'fecha_nacimiento' => '1980-06-30',
                'tipo_cliente' => 'residencial',
                'estado' => 'activo',
                'zona_id' => 2,
                'fecha_registro' => now()->subDays(12)
            ],
            [
                'nombre' => 'Consultoría Global',
                'apellido' => 'Ltda.',
                'email' => 'info@consultoriaglobal.bo',
                'telefono' => '78901234',
                'direccion' => 'Calle Rosendo Gutiérrez #890, La Paz',
                'ci' => '2038475619 LP',
                'fecha_nacimiento' => '1998-05-15',
                'tipo_cliente' => 'empresarial',
                'estado' => 'activo',
                'zona_id' => 3,
                'fecha_registro' => now()->subDays(35)
            ],
            [
                'nombre' => 'Lucía',
                'apellido' => 'Morales Fernández',
                'email' => 'lucia.morales@gmail.com',
                'telefono' => '79012345',
                'direccion' => 'Av. Kantutani #123, La Paz',
                'ci' => '8901234 LP',
                'fecha_nacimiento' => '1987-08-12',
                'tipo_cliente' => 'residencial',
                'estado' => 'activo',
                'zona_id' => 4,
                'fecha_registro' => now()->subDays(18)
            ],
            [
                'nombre' => 'Fernando',
                'apellido' => 'Callisaya Ticona',
                'email' => 'fernando.callisaya@gmail.com',
                'telefono' => '70111222',
                'direccion' => 'Calle Sagárnaga #456, La Paz',
                'ci' => '9012345 LP',
                'fecha_nacimiento' => '1991-04-25',
                'tipo_cliente' => 'residencial',
                'estado' => 'activo',
                'zona_id' => 5,
                'fecha_registro' => now()->subDays(22)
            ],
            [
                'nombre' => 'Rosa',
                'apellido' => 'Apaza Condori',
                'email' => 'rosa.apaza@hotmail.com',
                'telefono' => '71222333',
                'direccion' => 'Av. Max Paredes #789, La Paz',
                'ci' => '0123456 LP',
                'fecha_nacimiento' => '1989-11-08',
                'tipo_cliente' => 'residencial',
                'estado' => 'activo',
                'zona_id' => 1,
                'fecha_registro' => now()->subDays(6)
            ],
            [
                'nombre' => 'Servicios Profesionales',
                'apellido' => 'EIRL',
                'email' => 'contacto@serviciosprof.bo',
                'telefono' => '72333444',
                'direccion' => 'Av. Camacho #321, La Paz',
                'ci' => '3047586291 LP',
                'fecha_nacimiento' => '1995-07-20',
                'tipo_cliente' => 'empresarial',
                'estado' => 'activo',
                'zona_id' => 2,
                'fecha_registro' => now()->subDays(28)
            ],
            [
                'nombre' => 'Miguel',
                'apellido' => 'Huanca Flores',
                'email' => 'miguel.huanca@yahoo.com',
                'telefono' => '73444555',
                'direccion' => 'Calle Loayza #654, La Paz',
                'ci' => '1234567 LP',
                'fecha_nacimiento' => '1986-01-14',
                'tipo_cliente' => 'residencial',
                'estado' => 'activo',
                'zona_id' => 3,
                'fecha_registro' => now()->subDays(14)
            ]
        ];

        foreach ($clientesAdicionales as $cliente) {
            Cliente::create($cliente);
        }
        echo "✓ Clientes adicionales creados\n";

        // 2. Crear más proveedores
        $proveedoresAdicionales = [
            [
                'nombre' => 'Importaciones Electrónicas',
                'email' => 'ventas@importelectro.bo',
                'telefono' => '2567890',
                'direccion' => 'Av. Buenos Aires #654, La Paz',
                'contacto_principal' => 'Carmen Velasco',
                'nit' => '5678901234',
                'tipo_proveedor' => 'equipos',
                'estado' => 'activo',
                'fecha_registro' => now()->subDays(25)
            ],
            [
                'nombre' => 'Distribuidora TechBolivia',
                'email' => 'info@techbolivia.com',
                'telefono' => '2678901',
                'direccion' => 'Calle Potosí #987, La Paz',
                'contacto_principal' => 'Diego Morales',
                'nit' => '6789012345',
                'tipo_proveedor' => 'equipos',
                'estado' => 'activo',
                'fecha_registro' => now()->subDays(20)
            ],
            [
                'nombre' => 'Servicios de Red La Paz',
                'email' => 'soporte@redlapaz.bo',
                'telefono' => '2789012',
                'direccion' => 'Av. Arce #147, La Paz',
                'contacto_principal' => 'Ana Gutierrez',
                'nit' => '7890123456',
                'tipo_proveedor' => 'servicios',
                'estado' => 'activo',
                'fecha_registro' => now()->subDays(15)
            ]
        ];

        foreach ($proveedoresAdicionales as $proveedor) {
            Proveedor::create($proveedor);
        }
        echo "✓ Proveedores adicionales creados\n";

        // 3. Crear más productos
        $productosAdicionales = [
            [
                'nombre' => 'Cable Coaxial RG6',
                'descripcion' => 'Cable coaxial para TV por cable',
                'categoria' => 'cables',
                'precio_compra' => 2.50,
                'precio_venta' => 4.00,
                'stock_actual' => 300,
                'stock_minimo' => 50,
                'codigo_barras' => '7501234567900',
                'marca' => 'Belden',
                'modelo' => 'RG6-COAX',
                'proveedor_id' => 5,
                'estado' => 'disponible'
            ],
            [
                'nombre' => 'Splitter 1x4',
                'descripcion' => 'Divisor de señal 1 entrada 4 salidas',
                'categoria' => 'accesorios',
                'precio_compra' => 15.00,
                'precio_venta' => 25.00,
                'stock_actual' => 50,
                'stock_minimo' => 10,
                'codigo_barras' => '7501234567901',
                'marca' => 'Antronix',
                'modelo' => 'SDA-4',
                'proveedor_id' => 6,
                'estado' => 'disponible'
            ],
            [
                'nombre' => 'Repetidor WiFi',
                'descripcion' => 'Repetidor de señal WiFi 802.11n',
                'categoria' => 'repetidores',
                'precio_compra' => 80.00,
                'precio_venta' => 120.00,
                'stock_actual' => 20,
                'stock_minimo' => 5,
                'codigo_barras' => '7501234567902',
                'marca' => 'TP-Link',
                'modelo' => 'RE200',
                'proveedor_id' => 1,
                'estado' => 'disponible'
            ],
            [
                'nombre' => 'Organizador de Cables',
                'descripcion' => 'Organizador horizontal de cables 1U',
                'categoria' => 'organizadores',
                'precio_compra' => 35.00,
                'precio_venta' => 50.00,
                'stock_actual' => 25,
                'stock_minimo' => 5,
                'codigo_barras' => '7501234567903',
                'marca' => 'Panduit',
                'modelo' => 'WM1U',
                'proveedor_id' => 2,
                'estado' => 'disponible'
            ],
            [
                'nombre' => 'Terminador BNC',
                'descripcion' => 'Terminador BNC 75 ohms',
                'categoria' => 'terminadores',
                'precio_compra' => 5.00,
                'precio_venta' => 8.00,
                'stock_actual' => 100,
                'stock_minimo' => 20,
                'codigo_barras' => '7501234567904',
                'marca' => 'Amphenol',
                'modelo' => 'BNC-75T',
                'proveedor_id' => 7,
                'estado' => 'disponible'
            ]
        ];

        foreach ($productosAdicionales as $producto) {
            Producto::create($producto);
        }
        echo "✓ Productos adicionales creados\n";

        // 4. Crear servicios
        $servicios = [
            [
                'nombre' => 'Instalación de Internet Residencial',
                'descripcion' => 'Servicio completo de instalación de internet para hogares',
                'categoria' => 'instalacion',
                'precio' => 150.00,
                'duracion_estimada' => 120,
                'estado' => 'disponible'
            ],
            [
                'nombre' => 'Mantenimiento Preventivo',
                'descripcion' => 'Revisión y mantenimiento de equipos de red',
                'categoria' => 'mantenimiento',
                'precio' => 80.00,
                'duracion_estimada' => 60,
                'estado' => 'disponible'
            ],
            [
                'nombre' => 'Soporte Técnico a Domicilio',
                'descripcion' => 'Servicio técnico en el domicilio del cliente',
                'categoria' => 'soporte',
                'precio' => 100.00,
                'duracion_estimada' => 90,
                'estado' => 'disponible'
            ],
            [
                'nombre' => 'Configuración de Red Empresarial',
                'descripcion' => 'Configuración completa de red para empresas',
                'categoria' => 'configuracion',
                'precio' => 300.00,
                'duracion_estimada' => 240,
                'estado' => 'disponible'
            ],
            [
                'nombre' => 'Actualización de Plan',
                'descripcion' => 'Cambio de plan de internet sin costo de instalación',
                'categoria' => 'upgrade',
                'precio' => 0.00,
                'duracion_estimada' => 30,
                'estado' => 'disponible'
            ],
            [
                'nombre' => 'Reparación de Equipos',
                'descripcion' => 'Reparación de routers, módems y equipos de red',
                'categoria' => 'reparacion',
                'precio' => 120.00,
                'duracion_estimada' => 180,
                'estado' => 'disponible'
            ]
        ];

        foreach ($servicios as $servicio) {
            Servicio::create($servicio);
        }
        echo "✓ Servicios creados\n";

        // 5. Crear equipos de red
        $equipos = [
            [
                'nombre' => 'Router Principal Zona Norte',
                'tipo' => 'router',
                'marca' => 'TP-Link',
                'modelo' => 'AC1200',
                'ip_address' => '192.168.1.1',
                'mac_address' => '00:11:22:33:44:55',
                'ubicacion' => 'Torre Norte - Piso 5',
                'estado' => 'activo',
                'fecha_instalacion' => now()->subDays(30),
                'notas' => 'Router principal para la zona norte',
                'zona_id' => 1,
                'cliente_id' => 1
            ],
            [
                'nombre' => 'Switch Central',
                'tipo' => 'switch',
                'marca' => 'Cisco',
                'modelo' => 'SG350-24',
                'ip_address' => '192.168.1.10',
                'mac_address' => '00:11:22:33:44:66',
                'ubicacion' => 'Centro de Datos Principal',
                'estado' => 'activo',
                'fecha_instalacion' => now()->subDays(45),
                'notas' => 'Switch central del edificio',
                'zona_id' => 3,
                'cliente_id' => null
            ],
            [
                'nombre' => 'Antena Cliente Empresarial',
                'tipo' => 'antena',
                'marca' => 'Ubiquiti',
                'modelo' => 'NanoStation AC',
                'ip_address' => '192.168.2.50',
                'mac_address' => '00:11:22:33:44:77',
                'ubicacion' => 'Edificio TechSolutions - Terraza',
                'estado' => 'activo',
                'fecha_instalacion' => now()->subDays(20),
                'notas' => 'Antena para cliente empresarial',
                'zona_id' => 3,
                'cliente_id' => 3
            ],
            [
                'nombre' => 'Repetidor WiFi Casa Patricia',
                'tipo' => 'repetidor',
                'marca' => 'TP-Link',
                'modelo' => 'RE200',
                'ip_address' => '192.168.3.100',
                'mac_address' => '00:11:22:33:44:88',
                'ubicacion' => 'Casa Patricia - Sala',
                'estado' => 'activo',
                'fecha_instalacion' => now()->subDays(8),
                'notas' => 'Repetidor para ampliar cobertura',
                'zona_id' => 1,
                'cliente_id' => 11
            ],
            [
                'nombre' => 'Módem Fibra Eduardo',
                'tipo' => 'modem',
                'marca' => 'Huawei',
                'modelo' => 'HG8010H',
                'ip_address' => '192.168.4.1',
                'mac_address' => '00:11:22:33:44:99',
                'ubicacion' => 'Casa Eduardo - Estudio',
                'estado' => 'activo',
                'fecha_instalacion' => now()->subDays(12),
                'notas' => 'Módem de fibra óptica',
                'zona_id' => 2,
                'cliente_id' => 12
            ]
        ];

        foreach ($equipos as $equipo) {
            EquipoRed::create($equipo);
        }
        echo "✓ Equipos de Red creados\n";

        // 6. Crear tickets de soporte
        $tickets = [
            [
                'titulo' => 'Problema de conexión intermitente',
                'descripcion' => 'El cliente reporta cortes frecuentes de internet',
                'prioridad' => 'alta',
                'estado' => 'abierto',
                'categoria' => 'conectividad',
                'cliente_id' => 1,
                'tecnico_id' => 3,
                'fecha_reporte' => now()->subDays(2),
                'fecha_limite' => now()->addDays(1)
            ],
            [
                'titulo' => 'Solicitud de cambio de plan',
                'descripcion' => 'Cliente solicita upgrade a plan superior',
                'prioridad' => 'media',
                'estado' => 'en_proceso',
                'categoria' => 'comercial',
                'cliente_id' => 11,
                'tecnico_id' => 3,
                'fecha_reporte' => now()->subDays(5),
                'fecha_limite' => now()->addDays(3)
            ],
            [
                'titulo' => 'Instalación nueva',
                'descripcion' => 'Nueva instalación de servicio de internet',
                'prioridad' => 'media',
                'estado' => 'asignado',
                'categoria' => 'instalacion',
                'cliente_id' => 14,
                'tecnico_id' => 3,
                'fecha_reporte' => now()->subDays(1),
                'fecha_limite' => now()->addDays(5)
            ],
            [
                'titulo' => 'Mantenimiento preventivo',
                'descripcion' => 'Revisión programada de equipos empresariales',
                'prioridad' => 'baja',
                'estado' => 'cerrado',
                'categoria' => 'mantenimiento',
                'cliente_id' => 3,
                'tecnico_id' => 3,
                'fecha_reporte' => now()->subDays(10),
                'fecha_limite' => now()->subDays(5),
                'fecha_resolucion' => now()->subDays(6)
            ],
            [
                'titulo' => 'Configuración de red WiFi',
                'descripcion' => 'Cliente necesita ayuda para configurar red WiFi',
                'prioridad' => 'baja',
                'estado' => 'abierto',
                'categoria' => 'configuracion',
                'cliente_id' => 12,
                'tecnico_id' => 3,
                'fecha_reporte' => now()->subDays(3),
                'fecha_limite' => now()->addDays(2)
            ]
        ];

        foreach ($tickets as $ticket) {
            TicketSoporte::create($ticket);
        }
        echo "✓ Tickets de Soporte creados\n";

        // 7. Crear facturas
        $facturas = [
            [
                'numero_factura' => 'FAC-001-2025',
                'cliente_id' => 1,
                'fecha_emision' => now()->subDays(30),
                'fecha_vencimiento' => now()->subDays(15),
                'subtotal' => 300.00,
                'impuestos' => 39.00,
                'descuentos' => 0.00,
                'total' => 339.00,
                'estado' => 'pagada',
                'notas' => 'Factura por servicio mensual de internet'
            ],
            [
                'numero_factura' => 'FAC-002-2025',
                'cliente_id' => 11,
                'fecha_emision' => now()->subDays(25),
                'fecha_vencimiento' => now()->subDays(10),
                'subtotal' => 150.00,
                'impuestos' => 19.50,
                'descuentos' => 0.00,
                'total' => 169.50,
                'estado' => 'pagada',
                'notas' => 'Factura por instalación'
            ],
            [
                'numero_factura' => 'FAC-003-2025',
                'cliente_id' => 3,
                'fecha_emision' => now()->subDays(20),
                'fecha_vencimiento' => now()->subDays(5),
                'subtotal' => 800.00,
                'impuestos' => 104.00,
                'descuentos' => 50.00,
                'total' => 854.00,
                'estado' => 'pendiente',
                'notas' => 'Factura corporativa - Plan empresarial'
            ],
            [
                'numero_factura' => 'FAC-004-2025',
                'cliente_id' => 12,
                'fecha_emision' => now()->subDays(15),
                'fecha_vencimiento' => now(),
                'subtotal' => 250.00,
                'impuestos' => 32.50,
                'descuentos' => 0.00,
                'total' => 282.50,
                'estado' => 'vencida',
                'notas' => 'Factura mensual'
            ],
            [
                'numero_factura' => 'FAC-005-2025',
                'cliente_id' => 14,
                'fecha_emision' => now()->subDays(10),
                'fecha_vencimiento' => now()->addDays(5),
                'subtotal' => 350.00,
                'impuestos' => 45.50,
                'descuentos' => 0.00,
                'total' => 395.50,
                'estado' => 'pendiente',
                'notas' => 'Factura plan premium'
            ]
        ];

        foreach ($facturas as $index => $factura) {
            $facturaCreated = Factura::create($factura);
            
            // Crear detalles para cada factura
            if ($index == 0) {
                DetalleFactura::create([
                    'factura_id' => $facturaCreated->id,
                    'concepto' => 'Servicio de Internet 20Mbps',
                    'cantidad' => 1,
                    'precio_unitario' => 300.00,
                    'subtotal' => 300.00
                ]);
            } elseif ($index == 1) {
                DetalleFactura::create([
                    'factura_id' => $facturaCreated->id,
                    'concepto' => 'Instalación de Internet Residencial',
                    'cantidad' => 1,
                    'precio_unitario' => 150.00,
                    'subtotal' => 150.00
                ]);
            } elseif ($index == 2) {
                DetalleFactura::create([
                    'factura_id' => $facturaCreated->id,
                    'concepto' => 'Plan Empresarial 100Mbps',
                    'cantidad' => 1,
                    'precio_unitario' => 600.00,
                    'subtotal' => 600.00
                ]);
                DetalleFactura::create([
                    'factura_id' => $facturaCreated->id,
                    'concepto' => 'Soporte Técnico Premium',
                    'cantidad' => 1,
                    'precio_unitario' => 200.00,
                    'subtotal' => 200.00
                ]);
            } elseif ($index == 3) {
                DetalleFactura::create([
                    'factura_id' => $facturaCreated->id,
                    'concepto' => 'Servicio de Internet 20Mbps',
                    'cantidad' => 1,
                    'precio_unitario' => 250.00,
                    'subtotal' => 250.00
                ]);
            } else {
                DetalleFactura::create([
                    'factura_id' => $facturaCreated->id,
                    'concepto' => 'Plan Premium 50Mbps',
                    'cantidad' => 1,
                    'precio_unitario' => 350.00,
                    'subtotal' => 350.00
                ]);
            }
        }
        echo "✓ Facturas y Detalles creados\n";

        // 8. Crear pagos
        $pagos = [
            [
                'factura_id' => 1,
                'monto' => 339.00,
                'metodo_pago' => 'transferencia',
                'fecha_pago' => now()->subDays(20),
                'numero_transaccion' => 'TXN-2025-001',
                'estado' => 'completado',
                'notas' => 'Pago vía transferencia bancaria'
            ],
            [
                'factura_id' => 2,
                'monto' => 169.50,
                'metodo_pago' => 'efectivo',
                'fecha_pago' => now()->subDays(15),
                'numero_transaccion' => 'TXN-2025-002',
                'estado' => 'completado',
                'notas' => 'Pago en efectivo en oficina'
            ],
            [
                'factura_id' => 3,
                'monto' => 400.00,
                'metodo_pago' => 'qr',
                'fecha_pago' => now()->subDays(5),
                'numero_transaccion' => 'TXN-2025-003',
                'estado' => 'pendiente',
                'notas' => 'Pago parcial vía QR'
            ]
        ];

        foreach ($pagos as $pago) {
            Pago::create($pago);
        }
        echo "✓ Pagos creados\n";

        // 9. Crear movimientos de inventario
        $movimientos = [
            [
                'producto_id' => 1,
                'tipo_movimiento' => 'entrada',
                'cantidad' => 50,
                'motivo' => 'Compra inicial de stock',
                'fecha' => now()->subDays(60),
                'usuario_id' => 1,
                'documento_referencia' => 'COMP-001-2025'
            ],
            [
                'producto_id' => 1,
                'tipo_movimiento' => 'salida',
                'cantidad' => 25,
                'motivo' => 'Venta a clientes',
                'fecha' => now()->subDays(30),
                'usuario_id' => 4,
                'documento_referencia' => 'VTA-001-2025'
            ],
            [
                'producto_id' => 2,
                'tipo_movimiento' => 'entrada',
                'cantidad' => 1000,
                'motivo' => 'Compra de cable UTP',
                'fecha' => now()->subDays(45),
                'usuario_id' => 1,
                'documento_referencia' => 'COMP-002-2025'
            ],
            [
                'producto_id' => 2,
                'tipo_movimiento' => 'salida',
                'cantidad' => 500,
                'motivo' => 'Instalaciones realizadas',
                'fecha' => now()->subDays(20),
                'usuario_id' => 3,
                'documento_referencia' => 'INST-001-2025'
            ],
            [
                'producto_id' => 11,
                'tipo_movimiento' => 'entrada',
                'cantidad' => 100,
                'motivo' => 'Compra de cable coaxial',
                'fecha' => now()->subDays(35),
                'usuario_id' => 1,
                'documento_referencia' => 'COMP-003-2025'
            ],
            [
                'producto_id' => 13,
                'tipo_movimiento' => 'salida',
                'cantidad' => 5,
                'motivo' => 'Instalación equipos WiFi',
                'fecha' => now()->subDays(10),
                'usuario_id' => 3,
                'documento_referencia' => 'INST-002-2025'
            ]
        ];

        foreach ($movimientos as $movimiento) {
            MovimientoInventario::create($movimiento);
        }
        echo "✓ Movimientos de Inventario creados\n";

        // 10. Crear contratos adicionales
        $contratosAdicionales = [
            [
                'cliente_id' => 11,
                'plan_id' => 1,
                'fecha_inicio' => now()->subDays(8),
                'fecha_fin' => now()->addDays(357),
                'estado' => 'activo',
                'precio_mensual' => 150.00,
                'descuento' => 0.00,
                'notas' => 'Nuevo contrato Patricia'
            ],
            [
                'cliente_id' => 12,
                'plan_id' => 2,
                'fecha_inicio' => now()->subDays(12),
                'fecha_fin' => now()->addDays(353),
                'estado' => 'activo',
                'precio_mensual' => 250.00,
                'descuento' => 0.00,
                'notas' => 'Contrato Eduardo'
            ],
            [
                'cliente_id' => 13,
                'plan_id' => 4,
                'fecha_inicio' => now()->subDays(35),
                'fecha_fin' => now()->addDays(330),
                'estado' => 'activo',
                'precio_mensual' => 800.00,
                'descuento' => 0.00,
                'notas' => 'Contrato empresarial Consultoría Global'
            ],
            [
                'cliente_id' => 14,
                'plan_id' => 3,
                'fecha_inicio' => now()->subDays(18),
                'fecha_fin' => now()->addDays(347),
                'estado' => 'activo',
                'precio_mensual' => 400.00,
                'descuento' => 0.00,
                'notas' => 'Contrato premium Lucía'
            ],
            [
                'cliente_id' => 15,
                'plan_id' => 1,
                'fecha_inicio' => now()->subDays(22),
                'fecha_fin' => now()->addDays(343),
                'estado' => 'activo',
                'precio_mensual' => 150.00,
                'descuento' => 0.00,
                'notas' => 'Contrato Fernando'
            ],
            [
                'cliente_id' => 16,
                'plan_id' => 2,
                'fecha_inicio' => now()->subDays(6),
                'fecha_fin' => now()->addDays(359),
                'estado' => 'activo',
                'precio_mensual' => 250.00,
                'descuento' => 0.00,
                'notas' => 'Contrato Rosa'
            ],
            [
                'cliente_id' => 17,
                'plan_id' => 4,
                'fecha_inicio' => now()->subDays(28),
                'fecha_fin' => now()->addDays(337),
                'estado' => 'activo',
                'precio_mensual' => 800.00,
                'descuento' => 100.00,
                'notas' => 'Contrato empresarial Servicios Profesionales'
            ],
            [
                'cliente_id' => 18,
                'plan_id' => 2,
                'fecha_inicio' => now()->subDays(14),
                'fecha_fin' => now()->addDays(351),
                'estado' => 'activo',
                'precio_mensual' => 250.00,
                'descuento' => 0.00,
                'notas' => 'Contrato Miguel'
            ]
        ];

        foreach ($contratosAdicionales as $contrato) {
            Contrato::create($contrato);
        }
        echo "✓ Contratos adicionales creados\n";

        echo "\n🎉 ¡Datos completos de demostración creados exitosamente!\n";
        echo "📊 Resumen completo:\n";
        echo "   - 8 Clientes adicionales\n";
        echo "   - 3 Proveedores adicionales\n";
        echo "   - 5 Productos adicionales\n";
        echo "   - 6 Servicios\n";
        echo "   - 5 Equipos de Red\n";
        echo "   - 5 Tickets de Soporte\n";
        echo "   - 5 Facturas con detalles\n";
        echo "   - 3 Pagos\n";
        echo "   - 6 Movimientos de Inventario\n";
        echo "   - 8 Contratos adicionales\n";
        echo "\nEl sistema ahora tiene datos completos para todas las funcionalidades excepto planes de internet.\n";
    }
}

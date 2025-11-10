<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Cliente;
use App\Models\PlanInternet;
use App\Models\Zona;
use App\Models\Contrato;
use App\Models\Producto;
use App\Models\Proveedor;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuarios de ejemplo
        $users = [
            [
                'name' => 'Administrador Sistema',
                'email' => 'admin@tplink.bo',
                'password' => Hash::make('admin123'),
                'rol' => 'admin',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Gerente General',
                'email' => 'gerente@tplink.bo',
                'password' => Hash::make('gerente123'),
                'rol' => 'gerente',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Técnico Juan',
                'email' => 'tecnico1@tplink.bo',
                'password' => Hash::make('tecnico123'),
                'rol' => 'tecnico',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Vendedor María',
                'email' => 'ventas@tplink.bo',
                'password' => Hash::make('ventas123'),
                'rol' => 'vendedor',
                'email_verified_at' => now(),
            ]
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }

        // Crear zonas
        $zonas = [
            ['nombre' => 'Zona Norte', 'descripcion' => 'Zona Norte de La Paz', 'estado' => true],
            ['nombre' => 'Zona Sur', 'descripcion' => 'Zona Sur de La Paz', 'estado' => true],
            ['nombre' => 'El Alto Centro', 'descripcion' => 'Centro de El Alto', 'estado' => true],
            ['nombre' => 'Villa Fátima', 'descripcion' => 'Villa Fátima - La Paz', 'estado' => true],
            ['nombre' => 'Sopocachi', 'descripcion' => 'Sopocachi - La Paz', 'estado' => true],
        ];

        foreach ($zonas as $zonaData) {
            Zona::updateOrCreate(
                ['nombre' => $zonaData['nombre']],
                $zonaData
            );
        }

        // Crear planes de internet
        $planes = [
            [
                'nombre' => 'Plan Básico',
                'descarga_subida' => '10 Mbps',
                'precio' => 150.00,
                'descripcion' => 'Plan básico para uso doméstico',
                'activos' => true,
                'instalacion' => 50.00,
                'estado' => true
            ],
            [
                'nombre' => 'Plan Estándar',
                'descarga_subida' => '20 Mbps',
                'precio' => 250.00,
                'descripcion' => 'Plan estándar para familias',
                'activos' => true,
                'instalacion' => 50.00,
                'estado' => true
            ],
            [
                'nombre' => 'Plan Premium',
                'descarga_subida' => '50 Mbps',
                'precio' => 400.00,
                'descripcion' => 'Plan premium para streaming y gaming',
                'activos' => true,
                'instalacion' => 100.00,
                'estado' => true
            ],
            [
                'nombre' => 'Plan Empresarial',
                'descarga_subida' => '100 Mbps',
                'precio' => 800.00,
                'descripcion' => 'Plan empresarial con soporte prioritario',
                'activos' => true,
                'instalacion' => 150.00,
                'estado' => true
            ],
        ];

        foreach ($planes as $planData) {
            PlanInternet::updateOrCreate(
                ['nombre' => $planData['nombre']],
                $planData
            );
        }

        // Crear proveedores
        $proveedores = [
            [
                'nombre' => 'TP-Link Technologies',
                'contacto' => 'María González',
                'telefono' => '2-2334455',
                'email' => 'ventas@tplink.com',
                'direccion' => 'Av. Camacho 1234, La Paz'
            ],
            [
                'nombre' => 'Fibra Óptica Bolivia',
                'contacto' => 'Carlos Mendoza',
                'telefono' => '2-2556677',
                'email' => 'info@fibrabolivia.com',
                'direccion' => 'Calle Comercio 567, La Paz'
            ]
        ];

        foreach ($proveedores as $proveedorData) {
            Proveedor::updateOrCreate(
                ['nombre' => $proveedorData['nombre']],
                $proveedorData
            );
        }

        // Crear productos de ejemplo
        $productos = [
            [
                'nombre' => 'Router TP-Link AC1200',
                'descripcion' => 'Router WiFi dual band',
                'precio_compra' => 350.00,
                'precio_venta' => 450.00,
                'stock_actual' => 25,
                'stock_minimo' => 5,
                'categoria' => 'Routers',
                'proveedor_id' => 1
            ],
            [
                'nombre' => 'Cable UTP Cat 6',
                'descripcion' => 'Cable de red categoría 6 por metro',
                'precio_compra' => 8.00,
                'precio_venta' => 12.00,
                'stock_actual' => 500,
                'stock_minimo' => 100,
                'categoria' => 'Cables',
                'proveedor_id' => 2
            ],
            [
                'nombre' => 'Switch 24 puertos',
                'descripcion' => 'Switch administrable 24 puertos',
                'precio_compra' => 1200.00,
                'precio_venta' => 1500.00,
                'stock_actual' => 8,
                'stock_minimo' => 2,
                'categoria' => 'Switches',
                'proveedor_id' => 1
            ]
        ];

        foreach ($productos as $productoData) {
            Producto::updateOrCreate(
                ['nombre' => $productoData['nombre']],
                $productoData
            );
        }

        // Crear clientes de ejemplo
        $clientes = [
            [
                'nombre' => 'Juan Carlos',
                'apellido' => 'Pérez Mamani',
                'email' => 'juan.perez@email.com',
                'telefono' => '70123456',
                'direccion' => 'Av. 6 de Agosto #123',
                'ci' => '12345678',
                'zona_id' => 1,
                'fecha_registro' => Carbon::now()->subMonths(6)
            ],
            [
                'nombre' => 'María Elena',
                'apellido' => 'López Quispe',
                'email' => 'maria.lopez@email.com',
                'telefono' => '71234567',
                'direccion' => 'Calle Murillo #456',
                'ci' => '23456789',
                'zona_id' => 2,
                'fecha_registro' => Carbon::now()->subMonths(4)
            ],
            [
                'nombre' => 'Carlos Eduardo',
                'apellido' => 'Mendoza Silva',
                'email' => 'carlos.mendoza@email.com',
                'telefono' => '72345678',
                'direccion' => 'Av. América #789',
                'ci' => '34567890',
                'zona_id' => 3,
                'fecha_registro' => Carbon::now()->subMonths(3)
            ],
            [
                'nombre' => 'Ana Patricia',
                'apellido' => 'Vargas Rojas',
                'email' => 'ana.vargas@email.com',
                'telefono' => '73456789',
                'direccion' => 'Calle Sagárnaga #321',
                'ci' => '45678901',
                'zona_id' => 4,
                'fecha_registro' => Carbon::now()->subMonths(2)
            ],
            [
                'nombre' => 'Roberto',
                'apellido' => 'Flores Condori',
                'email' => 'roberto.flores@email.com',
                'telefono' => '74567890',
                'direccion' => 'Av. Ballivián #654',
                'ci' => '56789012',
                'zona_id' => 5,
                'fecha_registro' => Carbon::now()->subMonths(1)
            ]
        ];

        foreach ($clientes as $clienteData) {
            Cliente::updateOrCreate(
                ['email' => $clienteData['email']],
                $clienteData
            );
        }

        // Crear contratos de ejemplo
        $contratos = [
            [
                'numero_contrato' => 'CNT-2024-001',
                'cliente_id' => 1,
                'plan_id' => 2, // Plan Estándar
                'fecha_inicio' => Carbon::now()->subMonths(6),
                'mensualidad' => 250.00,
                'dia_corte' => 15,
                'estado' => 'activo',
                'saldo_pendiente' => 0.00,
                'fecha_proximo_pago' => Carbon::now()->addDays(10),
                'observaciones' => 'Cliente puntual en pagos'
            ],
            [
                'numero_contrato' => 'CNT-2024-002',
                'cliente_id' => 2,
                'plan_id' => 1, // Plan Básico
                'fecha_inicio' => Carbon::now()->subMonths(4),
                'mensualidad' => 150.00,
                'dia_corte' => 20,
                'estado' => 'activo',
                'saldo_pendiente' => 150.00, // En mora
                'fecha_proximo_pago' => Carbon::now()->subDays(5),
                'observaciones' => 'Cliente con retraso en el último pago'
            ],
            [
                'numero_contrato' => 'CNT-2024-003',
                'cliente_id' => 3,
                'plan_id' => 3, // Plan Premium
                'fecha_inicio' => Carbon::now()->subMonths(3),
                'mensualidad' => 400.00,
                'dia_corte' => 10,
                'estado' => 'activo',
                'saldo_pendiente' => 0.00,
                'fecha_proximo_pago' => Carbon::now()->addDays(5),
                'observaciones' => 'Cliente empresarial'
            ],
            [
                'numero_contrato' => 'CNT-2024-004',
                'cliente_id' => 4,
                'plan_id' => 2, // Plan Estándar
                'fecha_inicio' => Carbon::now()->subMonths(2),
                'mensualidad' => 250.00,
                'dia_corte' => 25,
                'estado' => 'suspendido',
                'saldo_pendiente' => 500.00, // 2 meses de mora
                'fecha_proximo_pago' => Carbon::now()->subDays(30),
                'observaciones' => 'Suspendido por falta de pago'
            ],
            [
                'numero_contrato' => 'CNT-2024-005',
                'cliente_id' => 5,
                'plan_id' => 4, // Plan Empresarial
                'fecha_inicio' => Carbon::now()->subMonths(1),
                'mensualidad' => 800.00,
                'dia_corte' => 5,
                'estado' => 'activo',
                'saldo_pendiente' => 0.00,
                'fecha_proximo_pago' => Carbon::now()->addDays(15),
                'observaciones' => 'Cliente nuevo con plan empresarial'
            ]
        ];

        foreach ($contratos as $contratoData) {
            Contrato::updateOrCreate(
                ['numero_contrato' => $contratoData['numero_contrato']],
                $contratoData
            );
        }

        $this->command->info('Datos de demostración creados exitosamente!');
        $this->command->info('Usuarios creados:');
        $this->command->info('- admin@tplink.bo / admin123 (Administrador)');
        $this->command->info('- gerente@tplink.bo / gerente123 (Gerente)');
        $this->command->info('- tecnico1@tplink.bo / tecnico123 (Técnico)');
        $this->command->info('- ventas@tplink.bo / ventas123 (Vendedor)');
    }
}

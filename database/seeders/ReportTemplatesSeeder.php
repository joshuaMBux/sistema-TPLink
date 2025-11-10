<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReportTemplate;
use App\Models\User;

class ReportTemplatesSeeder extends Seeder
{
    public function run(): void
    {
        echo "📊 Creando plantillas de reportes predefinidas...\n\n";

        $adminUser = User::where('rol', 'admin')->first();
        $userId = $adminUser ? $adminUser->id : 1;

        $templates = [
            [
                'name' => 'reporte_ventas_mensual',
                'slug' => 'reporte-ventas-mensual',
                'description' => 'Reporte detallado de ventas y contratos del mes',
                'category' => 'ventas',
                'query_config' => json_encode([
                    'tables' => ['contratos', 'clientes', 'plan_internets'],
                    'joins' => [
                        'contratos.cliente_id = clientes.id',
                        'contratos.plan_internet_id = plan_internets.id'
                    ]
                ]),
                'fields' => json_encode([
                    'clientes.nombre_completo',
                    'contratos.fecha_inicio',
                    'plan_internets.nombre as plan',
                    'contratos.precio_mensual',
                    'contratos.estado'
                ]),
                'filters' => json_encode([
                    'contratos.fecha_inicio >= :start_date',
                    'contratos.fecha_inicio <= :end_date'
                ]),
                'formatting' => json_encode([
                    'order_by' => 'contratos.fecha_inicio DESC'
                ]),
                'output_format' => 'pdf',
                'sql_query' => 'SELECT clientes.nombre_completo, contratos.fecha_inicio, plan_internets.nombre as plan, contratos.precio_mensual, contratos.estado FROM contratos JOIN clientes ON contratos.cliente_id = clientes.id JOIN plan_internets ON contratos.plan_internet_id = plan_internets.id WHERE contratos.fecha_inicio >= :start_date AND contratos.fecha_inicio <= :end_date ORDER BY contratos.fecha_inicio DESC',
                'is_public' => true,
                'is_scheduled' => true,
                'schedule_frequency' => 'monthly',
                'schedule_config' => json_encode([
                    'day_of_month' => 1,
                    'time' => '08:00:00'
                ]),
                'created_by' => $userId,
                'updated_by' => $userId,
                'active' => true
            ],
            [
                'name' => 'reporte_pagos_diario',
                'slug' => 'reporte-pagos-diario',
                'description' => 'Resumen de pagos recibidos en el día',
                'category' => 'finanzas',
                'query_config' => json_encode([
                    'tables' => ['pagos', 'clientes', 'contratos'],
                    'joins' => [
                        'pagos.cliente_id = clientes.id',
                        'pagos.contrato_id = contratos.id'
                    ]
                ]),
                'fields' => json_encode([
                    'clientes.nombre_completo',
                    'contratos.numero_contrato',
                    'pagos.monto',
                    'pagos.metodo_pago',
                    'pagos.fecha_pago',
                    'pagos.estado'
                ]),
                'filters' => json_encode([
                    'DATE(pagos.fecha_pago) = :fecha'
                ]),
                'formatting' => json_encode([
                    'order_by' => 'pagos.fecha_pago DESC'
                ]),
                'output_format' => 'excel',
                'sql_query' => 'SELECT clientes.nombre_completo, contratos.numero_contrato, pagos.monto, pagos.metodo_pago, pagos.fecha_pago, pagos.estado FROM pagos JOIN clientes ON pagos.cliente_id = clientes.id JOIN contratos ON pagos.contrato_id = contratos.id WHERE DATE(pagos.fecha_pago) = :fecha ORDER BY pagos.fecha_pago DESC',
                'is_public' => true,
                'is_scheduled' => true,
                'schedule_frequency' => 'daily',
                'schedule_config' => json_encode([
                    'time' => '06:00:00'
                ]),
                'created_by' => $userId,
                'updated_by' => $userId,
                'active' => true
            ],
            [
                'name' => 'reporte_deudas_vencidas',
                'slug' => 'reporte-deudas-vencidas',
                'description' => 'Listado de clientes con deudas vencidas',
                'category' => 'cobranza',
                'query_config' => json_encode([
                    'tables' => ['deudas', 'clientes', 'contratos'],
                    'joins' => [
                        'deudas.cliente_id = clientes.id',
                        'deudas.contrato_id = contratos.id'
                    ]
                ]),
                'fields' => json_encode([
                    'clientes.nombre_completo',
                    'clientes.telefono',
                    'contratos.numero_contrato',
                    'deudas.concepto',
                    'deudas.monto_original',
                    'deudas.monto_pendiente',
                    'deudas.fecha_vencimiento'
                ]),
                'filters' => json_encode([
                    'deudas.estado = "pendiente"',
                    'deudas.fecha_vencimiento < NOW()'
                ]),
                'formatting' => json_encode([
                    'order_by' => 'deudas.fecha_vencimiento ASC'
                ]),
                'output_format' => 'pdf',
                'sql_query' => 'SELECT clientes.nombre_completo, clientes.telefono, contratos.numero_contrato, deudas.concepto, deudas.monto_original, deudas.monto_pendiente, deudas.fecha_vencimiento FROM deudas JOIN clientes ON deudas.cliente_id = clientes.id JOIN contratos ON deudas.contrato_id = contratos.id WHERE deudas.estado = "pendiente" AND deudas.fecha_vencimiento < NOW() ORDER BY deudas.fecha_vencimiento ASC',
                'is_public' => true,
                'is_scheduled' => true,
                'schedule_frequency' => 'weekly',
                'schedule_config' => json_encode([
                    'day_of_week' => 1,
                    'time' => '07:00:00'
                ]),
                'created_by' => $userId,
                'updated_by' => $userId,
                'active' => true
            ],
            [
                'name' => 'reporte_inventario_stock',
                'slug' => 'reporte-inventario-stock',
                'description' => 'Estado actual del inventario y stock bajo',
                'category' => 'inventario',
                'query_config' => json_encode([
                    'tables' => ['inventarios', 'productos'],
                    'joins' => [
                        'inventarios.producto_id = productos.id'
                    ]
                ]),
                'fields' => json_encode([
                    'productos.nombre',
                    'productos.codigo',
                    'inventarios.cantidad_actual',
                    'inventarios.cantidad_minima',
                    'inventarios.ubicacion',
                    'inventarios.ultima_actualizacion'
                ]),
                'filters' => json_encode([
                    'inventarios.activo = 1'
                ]),
                'formatting' => json_encode([
                    'order_by' => 'inventarios.cantidad_actual ASC'
                ]),
                'output_format' => 'excel',
                'sql_query' => 'SELECT productos.nombre, productos.codigo, inventarios.cantidad_actual, inventarios.cantidad_minima, inventarios.ubicacion, inventarios.ultima_actualizacion FROM inventarios JOIN productos ON inventarios.producto_id = productos.id WHERE inventarios.activo = 1 ORDER BY inventarios.cantidad_actual ASC',
                'is_public' => true,
                'is_scheduled' => false,
                'schedule_frequency' => null,
                'schedule_config' => null,
                'created_by' => $userId,
                'updated_by' => $userId,
                'active' => true
            ],
            [
                'name' => 'reporte_tickets_soporte',
                'slug' => 'reporte-tickets-soporte',
                'description' => 'Estado y métricas de tickets de soporte técnico',
                'category' => 'soporte',
                'query_config' => json_encode([
                    'tables' => ['soporte_tickets', 'clientes', 'users'],
                    'joins' => [
                        'soporte_tickets.cliente_id = clientes.id',
                        'soporte_tickets.asignado_a = users.id'
                    ]
                ]),
                'fields' => json_encode([
                    'soporte_tickets.numero_ticket',
                    'clientes.nombre_completo',
                    'soporte_tickets.asunto',
                    'soporte_tickets.prioridad',
                    'soporte_tickets.estado',
                    'users.name as tecnico_asignado',
                    'soporte_tickets.fecha_creacion',
                    'soporte_tickets.fecha_resolucion'
                ]),
                'filters' => json_encode([
                    'soporte_tickets.fecha_creacion >= :start_date',
                    'soporte_tickets.fecha_creacion <= :end_date'
                ]),
                'formatting' => json_encode([
                    'order_by' => 'soporte_tickets.fecha_creacion DESC'
                ]),
                'output_format' => 'pdf',
                'sql_query' => 'SELECT soporte_tickets.numero_ticket, clientes.nombre_completo, soporte_tickets.asunto, soporte_tickets.prioridad, soporte_tickets.estado, users.name as tecnico_asignado, soporte_tickets.fecha_creacion, soporte_tickets.fecha_resolucion FROM soporte_tickets JOIN clientes ON soporte_tickets.cliente_id = clientes.id JOIN users ON soporte_tickets.asignado_a = users.id WHERE soporte_tickets.fecha_creacion >= :start_date AND soporte_tickets.fecha_creacion <= :end_date ORDER BY soporte_tickets.fecha_creacion DESC',
                'is_public' => true,
                'is_scheduled' => true,
                'schedule_frequency' => 'weekly',
                'schedule_config' => json_encode([
                    'day_of_week' => 5,
                    'time' => '09:00:00'
                ]),
                'created_by' => $userId,
                'updated_by' => $userId,
                'active' => true
            ],
            [
                'name' => 'reporte_clientes_nuevos',
                'slug' => 'reporte-clientes-nuevos',
                'description' => 'Clientes registrados en período específico',
                'category' => 'clientes',
                'query_config' => json_encode([
                    'tables' => ['clientes']
                ]),
                'fields' => json_encode([
                    'nombre_completo',
                    'email',
                    'telefono',
                    'direccion',
                    'barrio',
                    'fecha_registro',
                    'estado'
                ]),
                'filters' => json_encode([
                    'fecha_registro >= :start_date',
                    'fecha_registro <= :end_date'
                ]),
                'formatting' => json_encode([
                    'order_by' => 'fecha_registro DESC'
                ]),
                'output_format' => 'excel',
                'sql_query' => 'SELECT nombre_completo, email, telefono, direccion, barrio, fecha_registro, estado FROM clientes WHERE fecha_registro >= :start_date AND fecha_registro <= :end_date ORDER BY fecha_registro DESC',
                'is_public' => true,
                'is_scheduled' => false,
                'schedule_frequency' => null,
                'schedule_config' => null,
                'created_by' => $userId,
                'updated_by' => $userId,
                'active' => true
            ]
        ];

        foreach ($templates as $templateData) {
            $template = ReportTemplate::create($templateData);
            echo "✅ Plantilla creada: {$template->name}\n";
        }

        echo "\n🎉 Plantillas de reportes creadas exitosamente!\n";
        echo "📊 Total de plantillas: " . count($templates) . "\n";
        echo "📋 Categorías disponibles: ventas, finanzas, cobranza, inventario, soporte, clientes\n";
    }
}

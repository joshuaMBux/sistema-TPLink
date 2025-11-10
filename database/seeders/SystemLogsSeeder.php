<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemLog;
use App\Models\User;
use Carbon\Carbon;

class SystemLogsSeeder extends Seeder
{
    public function run(): void
    {
        echo "📋 Creando logs del sistema de ejemplo...\n\n";

        $adminUser = User::where('rol', 'admin')->first();
        $userId = $adminUser ? $adminUser->id : 1;

        // Logs de sistema críticos adaptados a la estructura existente
        $systemLogs = [
            [
                'level' => 'info',
                'message' => 'Sistema iniciado correctamente',
                'context' => json_encode([
                    'action' => 'system.startup',
                    'module' => 'sistema',
                    'version' => '1.0.0',
                    'environment' => 'production',
                    'memory_usage' => '45MB'
                ]),
                'channel' => 'system',
                'user_id' => null,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/1.0',
                'url' => null,
                'method' => null,
                'request_data' => null,
                'session_id' => null,
                'execution_time' => 0.5,
                'memory_usage' => 45000000,
                'read' => false,
                'created_at' => Carbon::now()->subDays(7)
            ],
            [
                'level' => 'warning',
                'message' => 'Conexión lenta a la base de datos detectada',
                'context' => json_encode([
                    'action' => 'database.connection',
                    'module' => 'database',
                    'response_time' => '2.5s',
                    'threshold' => '1s',
                    'query' => 'SELECT * FROM clientes'
                ]),
                'channel' => 'database',
                'user_id' => null,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/1.0',
                'url' => null,
                'method' => null,
                'request_data' => null,
                'session_id' => null,
                'execution_time' => 2.5,
                'memory_usage' => 52000000,
                'read' => false,
                'created_at' => Carbon::now()->subDays(5)
            ],
            [
                'level' => 'error',
                'message' => 'Error al procesar pago automático',
                'context' => json_encode([
                    'action' => 'payment.failed',
                    'module' => 'pagos',
                    'payment_id' => 123,
                    'amount' => 50.00,
                    'error_code' => 'INSUFFICIENT_FUNDS',
                    'gateway' => 'stripe'
                ]),
                'channel' => 'payments',
                'user_id' => $userId,
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'url' => '/pagos/procesar',
                'method' => 'POST',
                'request_data' => json_encode(['payment_id' => 123, 'amount' => 50.00]),
                'session_id' => 'sess_' . uniqid(),
                'execution_time' => 1.2,
                'memory_usage' => 48000000,
                'read' => false,
                'created_at' => Carbon::now()->subDays(3)
            ],
            [
                'level' => 'info',
                'message' => 'Usuario autenticado exitosamente',
                'context' => json_encode([
                    'action' => 'user.login',
                    'module' => 'auth',
                    'login_method' => 'email',
                    'browser' => 'Chrome 91.0',
                    'os' => 'Windows 11'
                ]),
                'channel' => 'auth',
                'user_id' => $userId,
                'ip_address' => '192.168.1.50',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                'url' => '/login',
                'method' => 'POST',
                'request_data' => json_encode(['email' => 'admin@tplink.bo']),
                'session_id' => 'sess_' . uniqid(),
                'execution_time' => 0.8,
                'memory_usage' => 42000000,
                'read' => false,
                'created_at' => Carbon::now()->subHours(2)
            ],
            [
                'level' => 'critical',
                'message' => 'Fallo crítico en backup automático',
                'context' => json_encode([
                    'action' => 'backup.failed',
                    'module' => 'backup',
                    'backup_type' => 'full',
                    'error' => 'Disk space insufficient',
                    'required_space' => '2GB',
                    'available_space' => '500MB'
                ]),
                'channel' => 'backup',
                'user_id' => null,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/1.0',
                'url' => null,
                'method' => null,
                'request_data' => null,
                'session_id' => null,
                'execution_time' => 0.1,
                'memory_usage' => 38000000,
                'read' => false,
                'created_at' => Carbon::now()->subHours(1)
            ],
            [
                'level' => 'info',
                'message' => 'Nuevo contrato creado',
                'context' => json_encode([
                    'action' => 'contract.created',
                    'module' => 'contratos',
                    'contract_id' => 456,
                    'client_id' => 789,
                    'plan' => 'Plan Premium 100MB',
                    'monthly_fee' => 75.00
                ]),
                'channel' => 'contracts',
                'user_id' => $userId,
                'ip_address' => '192.168.1.75',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'url' => '/contratos/crear',
                'method' => 'POST',
                'request_data' => json_encode(['client_id' => 789, 'plan_id' => 1]),
                'session_id' => 'sess_' . uniqid(),
                'execution_time' => 1.5,
                'memory_usage' => 46000000,
                'read' => false,
                'created_at' => Carbon::now()->subMinutes(30)
            ],
            [
                'level' => 'warning',
                'message' => 'Stock bajo detectado en producto',
                'context' => json_encode([
                    'action' => 'inventory.low_stock',
                    'module' => 'inventario',
                    'product_id' => 15,
                    'product_name' => 'Router TP-Link AC1200',
                    'current_stock' => 3,
                    'minimum_stock' => 10
                ]),
                'channel' => 'inventory',
                'user_id' => null,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System/1.0',
                'url' => null,
                'method' => null,
                'request_data' => null,
                'session_id' => null,
                'execution_time' => 0.3,
                'memory_usage' => 41000000,
                'read' => false,
                'created_at' => Carbon::now()->subMinutes(15)
            ],
            [
                'level' => 'info',
                'message' => 'Reporte mensual generado',
                'context' => json_encode([
                    'action' => 'report.generated',
                    'module' => 'reportes',
                    'report_type' => 'monthly_sales',
                    'period' => date('Y-m'),
                    'total_records' => 1250,
                    'generation_time' => '3.2s'
                ]),
                'channel' => 'reports',
                'user_id' => $userId,
                'ip_address' => '192.168.1.25',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'url' => '/reportes/generar',
                'method' => 'POST',
                'request_data' => json_encode(['type' => 'monthly_sales', 'period' => date('Y-m')]),
                'session_id' => 'sess_' . uniqid(),
                'execution_time' => 3.2,
                'memory_usage' => 55000000,
                'read' => false,
                'created_at' => Carbon::now()->subMinutes(5)
            ]
        ];

        foreach ($systemLogs as $logData) {
            SystemLog::create($logData);
            $context = json_decode($logData['context'], true);
            echo "✅ Log creado: {$context['action']} - {$logData['level']}\n";
        }

        echo "\n🎉 Logs del sistema creados exitosamente!\n";
        echo "📊 Total de logs creados: " . count($systemLogs) . "\n";
    }
}

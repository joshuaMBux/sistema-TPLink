<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BackupConfiguration;
use App\Models\User;

class BackupSeeder extends Seeder
{
    public function run(): void
    {
        echo "💾 Creando configuraciones de backup predefinidas...\n\n";

        $adminUser = User::where('rol', 'admin')->first();
        $userId = $adminUser ? $adminUser->id : 1;

        $backupConfigs = [
            [
                'name' => 'backup_diario_completo',
                'description' => 'Backup completo diario de toda la base de datos',
                'type' => 'full',
                'frequency' => 'daily',
                'scheduled_time' => '02:00:00',
                'schedule_config' => json_encode([
                    'time' => '02:00:00',
                    'timezone' => 'America/La_Paz'
                ]),
                'include_tables' => json_encode(['*']),
                'exclude_tables' => json_encode(['sessions', 'password_resets']),
                'include_files' => true,
                'storage_driver' => 'local',
                'storage_config' => json_encode([
                    'path' => '/backups/daily/',
                    'compress_level' => 9,
                    'verify_integrity' => true
                ]),
                'compress' => true,
                'retention_days' => 30,
                'max_backups' => 30,
                'active' => true,
                'send_notifications' => true,
                'notification_emails' => json_encode(['admin@isp.com'])
            ],
            [
                'name' => 'backup_semanal_archivos',
                'description' => 'Backup semanal de archivos y documentos',
                'type' => 'incremental',
                'frequency' => 'weekly',
                'scheduled_time' => '01:00:00',
                'schedule_config' => json_encode([
                    'time' => '01:00:00',
                    'day_of_week' => 0,
                    'timezone' => 'America/La_Paz'
                ]),
                'include_tables' => json_encode(['file_uploads', 'documents']),
                'exclude_tables' => json_encode([]),
                'include_files' => true,
                'storage_driver' => 'local',
                'storage_config' => json_encode([
                    'path' => '/backups/weekly/files/',
                    'compress_level' => 6,
                    'exclude_patterns' => ['*.tmp', '*.log', 'cache/*'],
                    'encryption' => true
                ]),
                'compress' => true,
                'retention_days' => 90,
                'max_backups' => 12,
                'active' => true,
                'send_notifications' => true,
                'notification_emails' => json_encode(['admin@isp.com'])
            ],
            [
                'name' => 'backup_mensual_completo',
                'description' => 'Backup mensual completo para archivo a largo plazo',
                'type' => 'full',
                'frequency' => 'monthly',
                'scheduled_time' => '00:30:00',
                'schedule_config' => json_encode([
                    'time' => '00:30:00',
                    'day_of_month' => 1,
                    'timezone' => 'America/La_Paz'
                ]),
                'include_tables' => json_encode(['*']),
                'exclude_tables' => json_encode([]),
                'include_files' => true,
                'storage_driver' => 'local',
                'storage_config' => json_encode([
                    'path' => '/backups/monthly/',
                    'compress_level' => 9,
                    'include_system_files' => true,
                    'include_logs' => true,
                    'include_cache' => false,
                    'encryption' => true
                ]),
                'compress' => true,
                'retention_days' => 365,
                'max_backups' => 12,
                'active' => true,
                'send_notifications' => true,
                'notification_emails' => json_encode(['admin@isp.com'])
            ],
            [
                'name' => 'backup_critico_tiempo_real',
                'description' => 'Backup crítico para datos importantes en tiempo real',
                'type' => 'differential',
                'frequency' => 'hourly',
                'scheduled_time' => '00:00:00',
                'schedule_config' => json_encode([
                    'interval_minutes' => 60,
                    'timezone' => 'America/La_Paz'
                ]),
                'include_tables' => json_encode(['clientes', 'contratos', 'pagos', 'deudas']),
                'exclude_tables' => json_encode([]),
                'include_files' => false,
                'storage_driver' => 'local',
                'storage_config' => json_encode([
                    'path' => '/backups/critical/',
                    'real_time_sync' => true,
                    'encryption' => true,
                    'failure_alerts' => true
                ]),
                'compress' => false,
                'retention_days' => 7,
                'max_backups' => 168,
                'active' => true,
                'send_notifications' => true,
                'notification_emails' => json_encode(['admin@isp.com'])
            ],
            [
                'name' => 'backup_desarrollo',
                'description' => 'Backup para entorno de desarrollo y pruebas',
                'type' => 'full',
                'frequency' => 'weekly',
                'scheduled_time' => '23:00:00',
                'schedule_config' => json_encode([
                    'time' => '23:00:00',
                    'day_of_week' => 5,
                    'timezone' => 'America/La_Paz'
                ]),
                'include_tables' => json_encode(['*']),
                'exclude_tables' => json_encode(['system_logs', 'audit_logs']),
                'include_files' => true,
                'storage_driver' => 'local',
                'storage_config' => json_encode([
                    'path' => '/backups/development/',
                    'sanitize_data' => true,
                    'remove_sensitive_data' => true
                ]),
                'compress' => true,
                'retention_days' => 14,
                'max_backups' => 2,
                'active' => false,
                'send_notifications' => true,
                'notification_emails' => json_encode(['dev@isp.com'])
            ],
            [
                'name' => 'backup_emergencia',
                'description' => 'Configuración de backup de emergencia manual',
                'type' => 'full',
                'frequency' => 'manual',
                'scheduled_time' => null,
                'schedule_config' => json_encode([
                    'manual_trigger' => true,
                    'priority' => 'high'
                ]),
                'include_tables' => json_encode(['*']),
                'exclude_tables' => json_encode([]),
                'include_files' => true,
                'storage_driver' => 'local',
                'storage_config' => json_encode([
                    'path' => '/backups/emergency/',
                    'compress_level' => 9,
                    'encryption' => true,
                    'immediate_verification' => true
                ]),
                'compress' => true,
                'retention_days' => 180,
                'max_backups' => 5,
                'active' => true,
                'send_notifications' => true,
                'notification_emails' => json_encode(['admin@isp.com', 'tecnico@isp.com'])
            ]
        ];

        foreach ($backupConfigs as $configData) {
            $config = BackupConfiguration::create($configData);
            echo "✅ Configuración creada: {$config->name}\n";
            echo "   📋 Tipo: {$config->type} | Frecuencia: {$config->frequency}\n";
        }

        echo "\n🎉 Configuraciones de backup creadas exitosamente!\n";
        echo "📊 Resumen:\n";
        echo "   • " . BackupConfiguration::where('active', true)->count() . " configuraciones activas\n";
        echo "   • " . BackupConfiguration::where('active', false)->count() . " configuraciones inactivas\n";
        echo "   • Tipos: full, incremental, differential\n";
        echo "   • Frecuencias: daily, weekly, monthly, hourly, manual\n";
    }
}

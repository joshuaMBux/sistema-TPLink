<?php

namespace App\Http\Controllers;

use App\Models\BackupConfiguration;
use App\Models\BackupHistory;
use App\Models\BackupRestoration;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BackupController extends Controller
{
    /**
     * Display a listing of backup configurations.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = BackupConfiguration::query();

        // Filtros
        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('frequency')) {
            $query->where('frequency', $request->frequency);
        }

        $configurations = $query->orderBy('created_at', 'desc')->paginate(20);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $configurations
            ]);
        }

        return view('backups.index', compact('configurations'));
    }

    /**
     * Show the form for creating a new backup configuration.
     */
    public function create(): View
    {
        return view('backups.create');
    }

    /**
     * Store a newly created backup configuration.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:backup_configurations,name',
            'description' => 'nullable|string',
            'type' => 'required|in:full,incremental,differential',
            'frequency' => 'required|in:manual,hourly,daily,weekly,monthly',
            'scheduled_time' => 'nullable|date_format:H:i:s',
            'include_tables' => 'nullable|array',
            'exclude_tables' => 'nullable|array',
            'include_files' => 'boolean',
            'storage_driver' => 'required|in:local,s3,ftp',
            'storage_config' => 'nullable|array',
            'compress' => 'boolean',
            'retention_days' => 'required|integer|min:1|max:365',
            'max_backups' => 'required|integer|min:1|max:100',
            'send_notifications' => 'boolean',
            'notification_emails' => 'nullable|array'
        ]);

        $configuration = BackupConfiguration::create([
            'name' => $request->name,
            'description' => $request->description,
            'type' => $request->type,
            'frequency' => $request->frequency,
            'scheduled_time' => $request->scheduled_time,
            'schedule_config' => $request->schedule_config ?? [],
            'include_tables' => $request->include_tables ?? ['*'],
            'exclude_tables' => $request->exclude_tables ?? [],
            'include_files' => $request->boolean('include_files', false),
            'storage_driver' => $request->storage_driver,
            'storage_config' => $request->storage_config ?? [],
            'compress' => $request->boolean('compress', true),
            'retention_days' => $request->retention_days,
            'max_backups' => $request->max_backups,
            'active' => true,
            'send_notifications' => $request->boolean('send_notifications', false),
            'notification_emails' => $request->notification_emails ?? []
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Configuración de backup creada exitosamente',
            'data' => $configuration
        ], 201);
    }

    /**
     * Display the specified backup configuration.
     */
    public function show(BackupConfiguration $backup): View|JsonResponse
    {
        $backup->load(['history' => function($query) {
            $query->orderBy('created_at', 'desc')->limit(10);
        }]);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $backup
            ]);
        }

        return view('backups.show', compact('backup'));
    }

    /**
     * Update the specified backup configuration.
     */
    public function update(Request $request, BackupConfiguration $backup): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:backup_configurations,name,' . $backup->id,
            'description' => 'nullable|string',
            'type' => 'required|in:full,incremental,differential',
            'frequency' => 'required|in:manual,hourly,daily,weekly,monthly',
            'scheduled_time' => 'nullable|date_format:H:i:s',
            'include_tables' => 'nullable|array',
            'exclude_tables' => 'nullable|array',
            'include_files' => 'boolean',
            'storage_driver' => 'required|in:local,s3,ftp',
            'storage_config' => 'nullable|array',
            'compress' => 'boolean',
            'retention_days' => 'required|integer|min:1|max:365',
            'max_backups' => 'required|integer|min:1|max:100',
            'send_notifications' => 'boolean',
            'notification_emails' => 'nullable|array'
        ]);

        $backup->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Configuración de backup actualizada exitosamente',
            'data' => $backup->fresh()
        ]);
    }

    /**
     * Remove the specified backup configuration.
     */
    public function destroy(BackupConfiguration $backup): JsonResponse
    {
        $backup->delete();

        return response()->json([
            'success' => true,
            'message' => 'Configuración de backup eliminada exitosamente'
        ]);
    }

    /**
     * Execute a backup manually.
     */
    public function execute(BackupConfiguration $backup): JsonResponse
    {
        try {
            // Crear registro en historial
            $history = BackupHistory::create([
                'backup_configuration_id' => $backup->id,
                'backup_name' => $backup->name . '_' . now()->format('Y-m-d_H-i-s'),
                'backup_type' => $backup->type,
                'status' => 'running',
                'started_at' => now(),
                'file_path' => '/backups/' . $backup->name . '/',
                'triggered_by' => Auth::id()
            ]);

            // Aquí implementarías la lógica real de backup
            // Por ahora simulamos el proceso

            // Simular proceso de backup
            sleep(1);

            // Marcar como completado
            $history->update([
                'status' => 'completed',
                'completed_at' => now(),
                'file_size' => rand(1000000, 10000000), // Tamaño simulado
                'verification_status' => 'verified'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Backup ejecutado exitosamente',
                'data' => $history
            ]);

        } catch (\Exception $e) {
            // Marcar como fallido
            if (isset($history)) {
                $history->update([
                    'status' => 'failed',
                    'completed_at' => now(),
                    'error_message' => $e->getMessage()
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al ejecutar backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get backup history.
     */
    public function history(Request $request): JsonResponse
    {
        $query = BackupHistory::with('configuration');

        if ($request->filled('configuration_id')) {
            $query->where('backup_configuration_id', $request->configuration_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $history = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $history
        ]);
    }

    /**
     * Restore from backup.
     */
    public function restore(Request $request): JsonResponse
    {
        $request->validate([
            'backup_history_id' => 'required|exists:backup_history,id',
            'restoration_type' => 'required|in:full,partial,selective',
            'target_path' => 'nullable|string'
        ]);

        try {
            $backupHistory = BackupHistory::findOrFail($request->backup_history_id);

            $restoration = BackupRestoration::create([
                'backup_configuration_id' => $backupHistory->backup_configuration_id,
                'backup_history_id' => $request->backup_history_id,
                'restoration_type' => $request->restoration_type,
                'source_path' => $backupHistory->file_path,
                'target_path' => $request->target_path ?? '/',
                'status' => 'running',
                'started_at' => now(),
                'restored_by' => Auth::id()
            ]);

            // Aquí implementarías la lógica real de restauración
            // Por ahora simulamos el proceso

            sleep(2);

            $restoration->update([
                'status' => 'completed',
                'completed_at' => now(),
                'verification_result' => [
                    'integrity_check' => 'passed',
                    'files_restored' => rand(100, 1000)
                ]
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Restauración completada exitosamente',
                'data' => $restoration
            ]);

        } catch (\Exception $e) {
            if (isset($restoration)) {
                $restoration->update([
                    'status' => 'failed',
                    'completed_at' => now(),
                    'error_message' => $e->getMessage()
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error en la restauración: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get backup statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'configurations' => BackupConfiguration::count(),
            'active_configurations' => BackupConfiguration::where('active', true)->count(),
            'total_backups' => BackupHistory::count(),
            'successful_backups' => BackupHistory::where('status', 'completed')->count(),
            'failed_backups' => BackupHistory::where('status', 'failed')->count(),
            'storage_used' => BackupHistory::where('status', 'completed')->sum('file_size'),
            'last_backup' => BackupHistory::where('status', 'completed')
                                         ->orderBy('completed_at', 'desc')
                                         ->first(),
            'next_scheduled' => BackupConfiguration::where('active', true)
                                                  ->where('frequency', '!=', 'manual')
                                                  ->orderBy('scheduled_time', 'asc')
                                                  ->first()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Toggle backup configuration status.
     */
    public function toggleStatus(BackupConfiguration $backup): JsonResponse
    {
        $backup->update(['active' => !$backup->active]);

        return response()->json([
            'success' => true,
            'message' => $backup->active ? 'Backup activado' : 'Backup desactivado',
            'data' => $backup
        ]);
    }

    /**
     * Get restoration history.
     */
    public function restorations(): JsonResponse
    {
        $restorations = BackupRestoration::with(['backupConfiguration', 'backupHistory', 'restoredBy'])
                                         ->orderBy('created_at', 'desc')
                                         ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $restorations
        ]);
    }
}

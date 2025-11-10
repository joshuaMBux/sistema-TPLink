<?php

namespace App\Http\Controllers;

use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class SystemLogController extends Controller
{
    /**
     * Display a listing of the system logs.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = SystemLog::with('user')
            ->orderBy('created_at', 'desc');

        // Filtros
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        if ($request->filled('action')) {
            $query->where('action', 'like', '%' . $request->action . '%');
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $logs,
                'statistics' => SystemLog::getStatistics()
            ]);
        }

        return view('system_logs.index', compact('logs'));
    }

    /**
     * Show the form for creating a new system log.
     */
    public function create(): View
    {
        return view('system_logs.create');
    }

    /**
     * Store a newly created system log in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'level' => 'required|in:debug,info,notice,warning,error,critical,alert,emergency',
            'action' => 'required|string|max:255',
            'module' => 'required|string|max:100',
            'description' => 'required|string',
            'details' => 'nullable|array',
            'user_id' => 'nullable|exists:users,id',
            'ip_address' => 'nullable|ip'
        ]);

        $log = SystemLog::create([
            'level' => $request->level,
            'action' => $request->action,
            'module' => $request->module,
            'description' => $request->description,
            'details' => $request->details,
            'user_id' => $request->user_id ?? Auth::id(),
            'ip_address' => $request->ip_address ?? $request->ip()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Log del sistema creado exitosamente',
            'data' => $log->load('user')
        ], 201);
    }

    /**
     * Display the specified system log.
     */
    public function show(SystemLog $systemLog): View|JsonResponse
    {
        $systemLog->load('user');

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $systemLog
            ]);
        }

        return view('system_logs.show', compact('systemLog'));
    }

    /**
     * Show the form for editing the specified system log.
     */
    public function edit(SystemLog $systemLog): View
    {
        return view('system_logs.edit', compact('systemLog'));
    }

    /**
     * Update the specified system log in storage.
     */
    public function update(Request $request, SystemLog $systemLog): JsonResponse
    {
        $request->validate([
            'level' => 'required|in:debug,info,notice,warning,error,critical,alert,emergency',
            'action' => 'required|string|max:255',
            'module' => 'required|string|max:100',
            'description' => 'required|string',
            'details' => 'nullable|array'
        ]);

        $systemLog->update($request->only([
            'level', 'action', 'module', 'description', 'details'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Log del sistema actualizado exitosamente',
            'data' => $systemLog->fresh()->load('user')
        ]);
    }

    /**
     * Remove the specified system log from storage.
     */
    public function destroy(SystemLog $systemLog): JsonResponse
    {
        $systemLog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Log del sistema eliminado exitosamente'
        ]);
    }

    /**
     * Get system log statistics
     */
    public function statistics(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => SystemLog::getStatistics()
        ]);
    }

    /**
     * Get critical logs
     */
    public function critical(): JsonResponse
    {
        $criticalLogs = SystemLog::critical()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $criticalLogs
        ]);
    }

    /**
     * Get recent logs
     */
    public function recent(): JsonResponse
    {
        $recentLogs = SystemLog::recent()
            ->with('user')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $recentLogs
        ]);
    }

    /**
     * Get logs by user
     */
    public function byUser(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $logs = SystemLog::where('user_id', $request->user_id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    /**
     * Get logs by module
     */
    public function byModule(Request $request): JsonResponse
    {
        $request->validate([
            'module' => 'required|string'
        ]);

        $logs = SystemLog::where('module', $request->module)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    /**
     * Clear old logs
     */
    public function clearOld(Request $request): JsonResponse
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365'
        ]);

        $deleted = SystemLog::clearOldLogs($request->days);

        return response()->json([
            'success' => true,
            'message' => "Se eliminaron {$deleted} logs antiguos",
            'deleted_count' => $deleted
        ]);
    }

    /**
     * Bulk delete logs
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:system_logs,id'
        ]);

        $deleted = SystemLog::whereIn('id', $request->ids)->delete();

        return response()->json([
            'success' => true,
            'message' => "Se eliminaron {$deleted} logs",
            'deleted_count' => $deleted
        ]);
    }

    /**
     * Export logs
     */
    public function export(Request $request): JsonResponse
    {
        $request->validate([
            'format' => 'required|in:csv,json,txt',
            'filters' => 'nullable|array'
        ]);

        // Aquí implementarías la lógica de exportación
        // Por ahora retornamos un mensaje de éxito

        return response()->json([
            'success' => true,
            'message' => 'Exportación iniciada',
            'format' => $request->format
        ]);
    }
}

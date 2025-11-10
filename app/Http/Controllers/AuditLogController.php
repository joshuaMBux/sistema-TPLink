<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class AuditLogController extends Controller
{
    /**
     * Display a listing of audit logs.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = AuditLog::with(['user', 'auditable']);

        // Filtros
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', $request->auditable_type);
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

        if ($request->filled('ip_address')) {
            $query->where('ip_address', $request->ip_address);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(50);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $logs,
                'statistics' => AuditLog::getStatistics()
            ]);
        }

        return view('audit_logs.index', compact('logs'));
    }

    /**
     * Display the specified audit log.
     */
    public function show(AuditLog $auditLog): View|JsonResponse
    {
        $auditLog->load(['user', 'auditable']);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $auditLog
            ]);
        }

        return view('audit_logs.show', compact('auditLog'));
    }

    /**
     * Get audit statistics.
     */
    public function statistics(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => AuditLog::getStatistics()
        ]);
    }

    /**
     * Get high risk logs.
     */
    public function highRisk(): JsonResponse
    {
        $highRiskLogs = AuditLog::highRisk()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $highRiskLogs
        ]);
    }

    /**
     * Get recent audit logs.
     */
    public function recent(): JsonResponse
    {
        $recentLogs = AuditLog::recent()
            ->with('user')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $recentLogs
        ]);
    }

    /**
     * Get logs by user.
     */
    public function byUser(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        $logs = AuditLog::where('user_id', $request->user_id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    /**
     * Get logs by entity.
     */
    public function byEntity(Request $request): JsonResponse
    {
        $request->validate([
            'auditable_type' => 'required|string',
            'auditable_id' => 'required|integer'
        ]);

        $logs = AuditLog::where('auditable_type', $request->auditable_type)
            ->where('auditable_id', $request->auditable_id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $logs
        ]);
    }

    /**
     * Get security events.
     */
    public function securityEvents(): JsonResponse
    {
        $securityEvents = AuditLog::whereIn('action', [
                'login_failed',
                'password_changed',
                'permission_denied',
                'suspicious_activity',
                'data_export',
                'admin_access'
            ])
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $securityEvents
        ]);
    }

    /**
     * Get activity timeline for an entity.
     */
    public function timeline(Request $request): JsonResponse
    {
        $request->validate([
            'auditable_type' => 'required|string',
            'auditable_id' => 'required|integer'
        ]);

        $timeline = AuditLog::where('auditable_type', $request->auditable_type)
            ->where('auditable_id', $request->auditable_id)
            ->with('user')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'action' => $log->action,
                    'description' => $log->description,
                    'user' => $log->user ? $log->user->name : 'Sistema',
                    'timestamp' => $log->created_at,
                    'risk_level' => $log->risk_level,
                    'changes' => $log->old_values && $log->new_values ? [
                        'old' => $log->old_values,
                        'new' => $log->new_values
                    ] : null
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $timeline
        ]);
    }

    /**
     * Export audit logs.
     */
    public function export(Request $request): JsonResponse
    {
        $request->validate([
            'format' => 'required|in:csv,excel,pdf',
            'date_from' => 'required|date',
            'date_to' => 'required|date|after:date_from',
            'filters' => 'nullable|array'
        ]);

        // Aquí implementarías la lógica de exportación
        // Por ahora retornamos un mensaje de éxito

        return response()->json([
            'success' => true,
            'message' => 'Exportación de auditoría iniciada',
            'format' => $request->format
        ]);
    }

    /**
     * Get audit summary by date range.
     */
    public function summary(Request $request): JsonResponse
    {
        $request->validate([
            'date_from' => 'required|date',
            'date_to' => 'required|date|after:date_from'
        ]);

        $summary = DB::table('audit_logs')
            ->selectRaw('
                action,
                COUNT(*) as total,
                COUNT(DISTINCT user_id) as unique_users,
                COUNT(DISTINCT ip_address) as unique_ips,
                risk_level
            ')
            ->whereBetween('created_at', [$request->date_from, $request->date_to])
            ->groupBy('action', 'risk_level')
            ->orderBy('total', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $summary
        ]);
    }

    /**
     * Clear old audit logs.
     */
    public function clearOld(Request $request): JsonResponse
    {
        $request->validate([
            'days' => 'required|integer|min:30|max:365'
        ]);

        $deleted = AuditLog::clearOldLogs($request->days);

        return response()->json([
            'success' => true,
            'message' => "Se eliminaron {$deleted} logs de auditoría antiguos",
            'deleted_count' => $deleted
        ]);
    }
}

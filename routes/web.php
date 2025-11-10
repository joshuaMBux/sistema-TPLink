<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\SoporteController;
use App\Http\Controllers\FacturacionController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlanInternetController;
use App\Http\Controllers\EquipoRedController;
use App\Http\Controllers\ZonaController;
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DeudaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\FinanzasController;
use App\Http\Controllers\SimpleFinanzasController;
use App\Http\Controllers\SimplePagoController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\ConfiguracionController;

// Rutas públicas
Route::get('/', function () {
    return view('auth.login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    
    // Cambiar contraseña
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('auth.change-password');
    Route::post('/change-password', [AuthController::class, 'changePassword'])->name('auth.change-password.update');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData'])->name('dashboard.chart-data');
    Route::get('/dashboard/estadisticas', [DashboardController::class, 'estadisticas'])->name('dashboard.estadisticas');
    Route::get('/dashboard/exportar', [DashboardController::class, 'exportar'])->name('dashboard.exportar');

    // Clientes
    Route::resource('clientes', ClienteController::class);
    Route::get('/clientes/search', [ClienteController::class, 'search'])->name('clientes.search');
    Route::delete('/clientes/{cliente}/force-destroy', [ClienteController::class, 'forceDestroy'])->name('clientes.force-destroy');

    // Proveedores
    Route::get('/proveedores/search', [ProveedorController::class, 'search'])->name('proveedores.search');
    // Forzar el nombre correcto del parámetro del recurso (evitar {proveedore})
    Route::resource('proveedores', ProveedorController::class)
        ->parameters(['proveedores' => 'proveedor']);

    // Planes de Internet
    Route::resource('planes-internet', PlanInternetController::class)
        ->parameters(['planes-internet' => 'planInternet']);
    Route::post('/planes-internet/{planInternet}/toggle-status', [PlanInternetController::class, 'toggleStatus'])->name('planes-internet.toggle-status');

    // Inventario - Rutas específicas ANTES de resource
    Route::get('/inventario/search', [InventarioController::class, 'search'])->name('inventario.search');
    Route::get('/inventario/alertas', [InventarioController::class, 'alertas'])->name('inventario.alertas');
    Route::post('/inventario/{producto}/ajustar-stock', [InventarioController::class, 'ajustarStock'])->name('inventario.ajustar-stock');
    Route::resource('inventario', InventarioController::class);

    // Soporte Técnico - Rutas específicas ANTES del resource
    Route::get('/soporte/search', [SoporteController::class, 'search'])->name('soporte.search');
    Route::get('/soporte/mis-tareas', [SoporteController::class, 'misTareas'])->name('soporte.mis-tareas');
    Route::post('/soporte/{soporte}/asignar', [SoporteController::class, 'asignar'])->name('soporte.asignar');
    Route::post('/soporte/{soporte}/cambiar-estado', [SoporteController::class, 'cambiarEstado'])->name('soporte.cambiar-estado');
    
    // Resource route DESPUÉS de las rutas específicas
    Route::resource('soporte', SoporteController::class);

    // Módulo de Finanzas
    Route::prefix('finanzas')->group(function () {
        Route::get('/dashboard', [FinanzasController::class, 'dashboard'])->name('finanzas.dashboard');
        
        // Otros Ingresos
        Route::get('/otros-ingresos', [FinanzasController::class, 'otrosIngresos'])->name('finanzas.otros-ingresos');
        Route::post('/otros-ingresos', [FinanzasController::class, 'storeOtroIngreso'])->name('finanzas.otros-ingresos.store');
        
        // Reportes y Análisis
        Route::get('/estadisticas', [FinanzasController::class, 'estadisticas'])->name('finanzas.estadisticas');
        Route::get('/contabilidad', [FinanzasController::class, 'contabilidad'])->name('finanzas.contabilidad');
        
        // Métodos de Pago
        Route::get('/formas-pago', [FinanzasController::class, 'formasPago'])->name('finanzas.formas-pago');
        Route::get('/formas-pago/{id}', [FinanzasController::class, 'obtenerFormaPago'])->name('finanzas.formas-pago.show');
        Route::post('/formas-pago', [FinanzasController::class, 'guardarFormaPago'])->name('finanzas.formas-pago.store');
        Route::put('/formas-pago/{id}', [FinanzasController::class, 'actualizarFormaPago'])->name('finanzas.formas-pago.update');
        Route::post('/formas-pago/{id}/toggle', [FinanzasController::class, 'toggleFormaPago'])->name('finanzas.formas-pago.toggle');
        Route::delete('/formas-pago/{id}', [FinanzasController::class, 'eliminarFormaPago'])->name('finanzas.formas-pago.destroy');
        
        // Gestión de Pagos
        Route::get('/lista-pagos', [FinanzasController::class, 'listaPagos'])->name('finanzas.lista-pagos');
        Route::get('/pagos/{id}/detalle', [FinanzasController::class, 'detallePago'])->name('finanzas.pagos.detalle');
        Route::get('/pagos/{id}/recibo', [FinanzasController::class, 'imprimirRecibo'])->name('finanzas.pagos.recibo');
        Route::get('/pagos/exportar/excel', [FinanzasController::class, 'exportarExcel'])->name('finanzas.pagos.exportar-excel');
        Route::get('/pagos/exportar/pdf', [FinanzasController::class, 'exportarPDF'])->name('finanzas.pagos.exportar-pdf');
        Route::get('/registrar-excel', [FinanzasController::class, 'registrarDesdeExcel'])->name('finanzas.registrar-excel');
        // Descarga de plantilla y procesamiento de archivos para carga masiva
        Route::get('/descargar-plantilla', [FinanzasController::class, 'descargarPlantilla'])
            ->name('finanzas.descargar-plantilla');
        Route::post('/procesar-excel', [FinanzasController::class, 'procesarExcel'])
            ->name('finanzas.procesar-excel');
        // (Opcional legacy) mantener ruta original si alguna vista antigua la usa
        Route::post('/registrar-excel', [FinanzasController::class, 'procesarExcel'])->name('finanzas.registrar-excel.import');
        
        // Ruta de prueba para verificar dropdown
        Route::get('/test-dropdown', function() {
            return view('finanzas.test-dropdown');
        })->name('finanzas.test-dropdown');
        
        // Ruta de prueba para verificar deuda cliente
        Route::get('/test-deuda', function() {
            return view('finanzas.test-deuda');
        })->name('finanzas.test-deuda');
    });

    // Facturación y Pagos
    Route::resource('facturacion', FacturacionController::class);
    Route::get('/facturacion/search', [FacturacionController::class, 'search'])->name('facturacion.search');
    Route::get('/facturacion/vencidas', [FacturacionController::class, 'vencidas'])->name('facturacion.vencidas');
    Route::get('/facturacion/{factura}/pagar', [FacturacionController::class, 'pagar'])->name('facturacion.pagar');
    Route::post('/facturacion/{factura}/procesar-pago', [FacturacionController::class, 'procesarPago'])->name('facturacion.procesarPago');

    // Equipos de Red
    Route::resource('equipos-red', EquipoRedController::class)
        ->parameters(['equipos-red' => 'equipoRed']);
    Route::post('/equipos-red/{equipoRed}/verificar-conectividad', [EquipoRedController::class, 'verificarConectividad'])->name('equipos-red.verificar-conectividad');
    Route::post('/equipos-red/{equipoRed}/acceso-remoto', [EquipoRedController::class, 'accesoRemoto'])->name('equipos-red.acceso-remoto');

    // Zonas
    Route::resource('zonas', ZonaController::class);
    Route::get('/zonas/search', [ZonaController::class, 'search'])->name('zonas.search');
    
    // Contratos
    Route::resource('contratos', ContratoController::class);
    Route::get('/contratos/mora', [ContratoController::class, 'mora'])->name('contratos.mora');
    Route::post('/contratos/generar-cobranza', [ContratoController::class, 'generarCobranza'])->name('contratos.generar-cobranza');

    // Reportes
    Route::prefix('reportes')->name('reportes.')->group(function () {
        Route::get('/clientes', function() { return view('reportes.clientes'); })->name('clientes');
        Route::get('/inventario', function() { return view('reportes.inventario'); })->name('inventario');
        Route::get('/soporte', function() { return view('reportes.soporte'); })->name('soporte');
        Route::get('/ventas', function() { return view('reportes.ventas'); })->name('ventas');
        Route::get('/financiero', function() { return view('reportes.financiero'); })->name('financiero');
        Route::get('/contratos', function() { return view('reportes.contratos'); })->name('contratos');
    });

    // Configuración del sistema (solo para admins)
    Route::middleware(['role:admin'])->prefix('configuracion')->name('configuracion.')->group(function () {
        // Redirigir /configuracion a /configuracion/sistema
        Route::get('/', function() { return redirect()->route('configuracion.sistema'); });

        // Vista principal gestionada por controlador (incluye tabs)
        Route::get('/sistema', [ConfiguracionController::class, 'index'])->name('sistema');

        // Acciones de guardado
        Route::post('/guardar-general', [ConfiguracionController::class, 'saveGeneral'])->name('guardar-general');
        Route::post('/guardar-usuarios', [ConfiguracionController::class, 'saveUserPolicy'])->name('guardar-usuarios');

        // Backups
        Route::post('/backup/crear', [ConfiguracionController::class, 'createBackup'])->name('backup.crear');
        Route::get('/backup/descargar/{file}', [ConfiguracionController::class, 'downloadBackup'])->name('backup.descargar');
        Route::delete('/backup/eliminar/{file}', [ConfiguracionController::class, 'deleteBackup'])->name('backup.eliminar');

        // Mantenimiento
        Route::post('/mantenimiento/limpiar-cache', [ConfiguracionController::class, 'clearCache'])->name('mantenimiento.limpiar-cache');
        Route::post('/mantenimiento/limpiar-logs', [ConfiguracionController::class, 'clearLogs'])->name('mantenimiento.limpiar-logs');
        Route::post('/mantenimiento/optimizar-bd', [ConfiguracionController::class, 'optimizeDB'])->name('mantenimiento.optimizar-bd');
    });

    // Admin - Usuarios (solo para admins)
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/usuarios', [AdminUserController::class, 'index'])->name('admin.usuarios');
        Route::post('/admin/usuarios', [AdminUserController::class, 'store'])->name('admin.usuarios.store');
        Route::put('/admin/usuarios/{user}', [AdminUserController::class, 'update'])->name('admin.usuarios.update');
        Route::put('/admin/usuarios/{user}/password', [AdminUserController::class, 'updatePassword'])->name('admin.usuarios.password');
        Route::delete('/admin/usuarios/{user}', [AdminUserController::class, 'destroy'])->name('admin.usuarios.destroy');
        Route::get('/admin/logs', function() { return view('admin.logs'); })->name('admin.logs');
        Route::get('/admin/configuracion', function() { return view('admin.configuracion'); })->name('admin.configuracion');
    });
});

// Rutas para roles específicos (comentadas - ahora usando middleware inline)
// Route::middleware(['auth', 'role:admin'])->group(function () {
//     // Estas rutas requieren rol admin específico
//     // Route::get('/admin/usuarios', function() { return view('admin.usuarios'); })->name('admin.usuarios');
//     // Route::get('/admin/logs', function() { return view('admin.logs'); })->name('admin.logs');
//     // Route::get('/admin/configuracion', function() { return view('admin.configuracion'); })->name('admin.configuracion');
// });

// Ruta de debug para verificar datos del formulario de clientes
Route::get('/test-clientes-form', function() {
    try {
        $zonas = \App\Models\Zona::where('estado', true)->orderBy('nombre')->get();
        $planes = \App\Models\PlanInternet::where('activo', true)->orderBy('nombre')->get();
        
        return response()->json([
            'status' => 'success',
            'zonas_count' => $zonas->count(),
            'planes_count' => $planes->count(),
            'zonas' => $zonas->toArray(),
            'planes' => $planes->toArray()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
});

// Rutas para el sistema de deudas y pagos
Route::middleware(['auth'])->group(function () {
    
    // Rutas de deudas
    Route::get('/deudas', [DeudaController::class, 'index'])->name('deudas.index');
    Route::get('/deudas/create', [DeudaController::class, 'create'])->name('deudas.create');
    Route::post('/deudas', [DeudaController::class, 'store'])->name('deudas.store');
    Route::get('/deudas/{id}', [DeudaController::class, 'show'])->name('deudas.show');
    Route::post('/deudas/{id}/pagar', [SimplePagoController::class, 'procesarPago'])->name('deudas.pagar');
    Route::post('/deudas/generar-mensuales', [DeudaController::class, 'generarDeudasMensuales'])->name('deudas.generar-mensuales');
    Route::get('/deudas/reporte', [DeudaController::class, 'reporteDeudas'])->name('deudas.reporte');
    
    // Configuración de pagos
    Route::post('/pagos/configurar', [SimplePagoController::class, 'configurarPagos'])->name('pagos.configurar');
    
    // Rutas de pagos
    Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
    Route::get('/pagos/pendientes', [PagoController::class, 'pendientes'])->name('pagos.pendientes');
    Route::get('/pagos/reporte', [PagoController::class, 'reportePagos'])->name('pagos.reporte');
    Route::get('/pagos/qr/{deuda_id}', [PagoController::class, 'generarQRSINPE'])->name('pagos.qr');
    Route::post('/pagos/procesar', [PagoController::class, 'procesarPago'])->name('pagos.procesar');
    Route::get('/pagos/{id}', [PagoController::class, 'show'])->name('pagos.show');
    Route::post('/pagos/{id}/verificar', [PagoController::class, 'verificar'])->name('pagos.verificar');
    
    // Rutas de notificaciones
    Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones.index');
    Route::get('/notificaciones/{notificacion}', [NotificacionController::class, 'show'])->name('notificaciones.show');
    Route::post('/notificaciones/{notificacion}/enviar', [NotificacionController::class, 'enviar'])->name('notificaciones.enviar');
    Route::post('/notificaciones/{notificacion}/cancelar', [NotificacionController::class, 'cancelar'])->name('notificaciones.cancelar');
    Route::post('/notificaciones/procesar-cola', [NotificacionController::class, 'procesarCola'])->name('notificaciones.procesar-cola');
    Route::post('/notificaciones/personalizado', [NotificacionController::class, 'enviarPersonalizado'])->name('notificaciones.personalizado');
    Route::get('/notificaciones/verificar-whatsapp', [NotificacionController::class, 'verificarWhatsApp'])->name('notificaciones.verificar-whatsapp');
    Route::post('/notificaciones/deudas-vencidas', [NotificacionController::class, 'notificarDeudasVencidas'])->name('notificaciones.deudas-vencidas');
    
    // ========== NUEVAS RUTAS DEL SISTEMA AVANZADO ==========
    
    // Rutas de Sistema de Logs - Solo Admin y Super Admin
    Route::middleware(['permission:logs.view'])->group(function () {
        Route::get('/system-logs', [\App\Http\Controllers\SystemLogController::class, 'index'])->name('system-logs.index');
        Route::get('/system-logs/statistics', [\App\Http\Controllers\SystemLogController::class, 'statistics'])->name('system-logs.statistics');
        Route::get('/system-logs/critical', [\App\Http\Controllers\SystemLogController::class, 'critical'])->name('system-logs.critical');
        Route::get('/system-logs/recent', [\App\Http\Controllers\SystemLogController::class, 'recent'])->name('system-logs.recent');
        Route::get('/system-logs/{systemLog}', [\App\Http\Controllers\SystemLogController::class, 'show'])->name('system-logs.show');
        Route::post('/system-logs/by-user', [\App\Http\Controllers\SystemLogController::class, 'byUser'])->name('system-logs.by-user');
        Route::post('/system-logs/by-module', [\App\Http\Controllers\SystemLogController::class, 'byModule'])->name('system-logs.by-module');
        Route::post('/system-logs/export', [\App\Http\Controllers\SystemLogController::class, 'export'])->name('system-logs.export');
    });
    
    Route::middleware(['permission:logs.delete'])->group(function () {
        Route::post('/system-logs/clear-old', [\App\Http\Controllers\SystemLogController::class, 'clearOld'])->name('system-logs.clear-old');
        Route::post('/system-logs/bulk-delete', [\App\Http\Controllers\SystemLogController::class, 'bulkDelete'])->name('system-logs.bulk-delete');
    });
    
    // Rutas de Gestión de Archivos
    Route::middleware(['permission:archivos.view'])->group(function () {
        Route::get('/file-uploads', [\App\Http\Controllers\FileUploadController::class, 'index'])->name('file-uploads.index');
        Route::get('/file-uploads/create', [\App\Http\Controllers\FileUploadController::class, 'create'])->name('file-uploads.create');
        Route::get('/file-uploads/{fileUpload}', [\App\Http\Controllers\FileUploadController::class, 'show'])->name('file-uploads.show');
        Route::get('/file-uploads/{fileUpload}/download', [\App\Http\Controllers\FileUploadController::class, 'download'])->name('file-uploads.download');
        Route::post('/file-uploads/by-entity', [\App\Http\Controllers\FileUploadController::class, 'byEntity'])->name('file-uploads.by-entity');
        Route::get('/file-uploads/statistics', [\App\Http\Controllers\FileUploadController::class, 'statistics'])->name('file-uploads.statistics');
    });
    
    Route::middleware(['permission:archivos.create'])->group(function () {
        Route::post('/file-uploads', [\App\Http\Controllers\FileUploadController::class, 'store'])->name('file-uploads.store');
    });
    
    Route::middleware(['permission:archivos.edit'])->group(function () {
        Route::put('/file-uploads/{fileUpload}', [\App\Http\Controllers\FileUploadController::class, 'update'])->name('file-uploads.update');
        Route::post('/file-uploads/{fileUpload}/verify', [\App\Http\Controllers\FileUploadController::class, 'verify'])->name('file-uploads.verify');
    });
    
    Route::middleware(['permission:archivos.delete'])->group(function () {
        Route::delete('/file-uploads/{fileUpload}', [\App\Http\Controllers\FileUploadController::class, 'destroy'])->name('file-uploads.destroy');
        Route::post('/file-uploads/bulk-delete', [\App\Http\Controllers\FileUploadController::class, 'bulkDelete'])->name('file-uploads.bulk-delete');
    });
    
    // Rutas de Auditoría
    Route::middleware(['permission:auditoria.view'])->group(function () {
        Route::get('/audit-logs', [\App\Http\Controllers\AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/audit-logs/statistics', [\App\Http\Controllers\AuditLogController::class, 'statistics'])->name('audit-logs.statistics');
        Route::get('/audit-logs/high-risk', [\App\Http\Controllers\AuditLogController::class, 'highRisk'])->name('audit-logs.high-risk');
        Route::get('/audit-logs/recent', [\App\Http\Controllers\AuditLogController::class, 'recent'])->name('audit-logs.recent');
        Route::get('/audit-logs/security-events', [\App\Http\Controllers\AuditLogController::class, 'securityEvents'])->name('audit-logs.security-events');
        Route::get('/audit-logs/{auditLog}', [\App\Http\Controllers\AuditLogController::class, 'show'])->name('audit-logs.show');
        Route::post('/audit-logs/by-user', [\App\Http\Controllers\AuditLogController::class, 'byUser'])->name('audit-logs.by-user');
        Route::post('/audit-logs/by-entity', [\App\Http\Controllers\AuditLogController::class, 'byEntity'])->name('audit-logs.by-entity');
        Route::post('/audit-logs/timeline', [\App\Http\Controllers\AuditLogController::class, 'timeline'])->name('audit-logs.timeline');
        Route::post('/audit-logs/summary', [\App\Http\Controllers\AuditLogController::class, 'summary'])->name('audit-logs.summary');
        Route::post('/audit-logs/export', [\App\Http\Controllers\AuditLogController::class, 'export'])->name('audit-logs.export');
    });
    
    Route::middleware(['permission:auditoria.delete'])->group(function () {
        Route::post('/audit-logs/clear-old', [\App\Http\Controllers\AuditLogController::class, 'clearOld'])->name('audit-logs.clear-old');
    });
    
    // Rutas de Gestión de Roles y Permisos
    Route::middleware(['permission:roles.view'])->group(function () {
        Route::get('/roles', [\App\Http\Controllers\RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/{role}', [\App\Http\Controllers\RoleController::class, 'show'])->name('roles.show');
        Route::get('/roles/{role}/permissions', [\App\Http\Controllers\RoleController::class, 'permissions'])->name('roles.permissions');
        Route::get('/roles/{role}/users', [\App\Http\Controllers\RoleController::class, 'users'])->name('roles.users');
        Route::get('/permissions/available', [\App\Http\Controllers\RoleController::class, 'availablePermissions'])->name('roles.available-permissions');
    });
    
    Route::middleware(['permission:roles.create'])->group(function () {
        Route::get('/roles/create', [\App\Http\Controllers\RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [\App\Http\Controllers\RoleController::class, 'store'])->name('roles.store');
        Route::post('/roles/{role}/duplicate', [\App\Http\Controllers\RoleController::class, 'duplicate'])->name('roles.duplicate');
    });
    
    Route::middleware(['permission:roles.edit'])->group(function () {
        Route::get('/roles/{role}/edit', [\App\Http\Controllers\RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [\App\Http\Controllers\RoleController::class, 'update'])->name('roles.update');
        Route::post('/roles/{role}/permissions', [\App\Http\Controllers\RoleController::class, 'updatePermissions'])->name('roles.update-permissions');
        Route::post('/roles/{role}/assign-users', [\App\Http\Controllers\RoleController::class, 'assignUsers'])->name('roles.assign-users');
        Route::post('/roles/{role}/remove-users', [\App\Http\Controllers\RoleController::class, 'removeUsers'])->name('roles.remove-users');
        Route::post('/roles/{role}/toggle-status', [\App\Http\Controllers\RoleController::class, 'toggleStatus'])->name('roles.toggle-status');
    });
    
    Route::middleware(['permission:roles.delete'])->group(function () {
        Route::delete('/roles/{role}', [\App\Http\Controllers\RoleController::class, 'destroy'])->name('roles.destroy');
    });
    
    // Rutas de Plantillas de Reportes
    Route::middleware(['permission:reportes.view'])->group(function () {
        Route::get('/report-templates', [\App\Http\Controllers\ReportTemplateController::class, 'index'])->name('report-templates.index');
        Route::get('/report-templates/{reportTemplate}', [\App\Http\Controllers\ReportTemplateController::class, 'show'])->name('report-templates.show');
    });
    
    Route::middleware(['permission:reportes.create'])->group(function () {
        Route::get('/report-templates/create', [\App\Http\Controllers\ReportTemplateController::class, 'create'])->name('report-templates.create');
        Route::post('/report-templates', [\App\Http\Controllers\ReportTemplateController::class, 'store'])->name('report-templates.store');
    });
    
    Route::middleware(['permission:reportes.edit'])->group(function () {
        Route::get('/report-templates/{reportTemplate}/edit', [\App\Http\Controllers\ReportTemplateController::class, 'edit'])->name('report-templates.edit');
        Route::put('/report-templates/{reportTemplate}', [\App\Http\Controllers\ReportTemplateController::class, 'update'])->name('report-templates.update');
    });
    
    Route::middleware(['permission:reportes.delete'])->group(function () {
        Route::delete('/report-templates/{reportTemplate}', [\App\Http\Controllers\ReportTemplateController::class, 'destroy'])->name('report-templates.destroy');
    });
    
    // Rutas de Sistema de Backup
    Route::middleware(['permission:backup.view'])->group(function () {
        Route::get('/backups', [\App\Http\Controllers\BackupController::class, 'index'])->name('backups.index');
        Route::get('/backups/{backup}', [\App\Http\Controllers\BackupController::class, 'show'])->name('backups.show');
        Route::get('/backups/history', [\App\Http\Controllers\BackupController::class, 'history'])->name('backups.history');
        Route::get('/backups/statistics', [\App\Http\Controllers\BackupController::class, 'statistics'])->name('backups.statistics');
        Route::get('/backups/restorations', [\App\Http\Controllers\BackupController::class, 'restorations'])->name('backups.restorations');
    });
    
    Route::middleware(['permission:backup.create'])->group(function () {
        Route::get('/backups/create', [\App\Http\Controllers\BackupController::class, 'create'])->name('backups.create');
        Route::post('/backups', [\App\Http\Controllers\BackupController::class, 'store'])->name('backups.store');
        Route::post('/backups/{backup}/execute', [\App\Http\Controllers\BackupController::class, 'execute'])->name('backups.execute');
        Route::post('/backups/{backup}/toggle-status', [\App\Http\Controllers\BackupController::class, 'toggleStatus'])->name('backups.toggle-status');
    });
    
    Route::middleware(['permission:backup.restore'])->group(function () {
        Route::post('/backups/restore', [\App\Http\Controllers\BackupController::class, 'restore'])->name('backups.restore');
    });
    
    Route::middleware(['permission:backup.delete'])->group(function () {
        Route::put('/backups/{backup}', [\App\Http\Controllers\BackupController::class, 'update'])->name('backups.update');
        Route::delete('/backups/{backup}', [\App\Http\Controllers\BackupController::class, 'destroy'])->name('backups.destroy');
    });
    
});

// Ruta pública para pagos (acceso directo para clientes)
Route::get('/pagar-deuda/{id?}', function($id = null) {
    return view('pagos.cliente', compact('id'));
})->name('pagar.deuda.cliente');

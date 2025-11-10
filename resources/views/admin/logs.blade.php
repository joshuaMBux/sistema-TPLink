@extends('layouts.app')

@section('title', 'Logs del Sistema')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-file-alt"></i> Logs del Sistema
                </h1>
                <div>
                    <button class="btn btn-warning" onclick="clearLogs()">
                        <i class="fas fa-trash"></i> Limpiar Logs
                    </button>
                    <button class="btn btn-info" onclick="refreshLogs()">
                        <i class="fas fa-sync"></i> Actualizar
                    </button>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Nivel de Log</label>
                            <select class="form-select" id="logLevel">
                                <option value="">Todos</option>
                                <option value="error">Error</option>
                                <option value="warning">Warning</option>
                                <option value="info">Info</option>
                                <option value="debug">Debug</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha Desde</label>
                            <input type="date" class="form-control" id="dateFrom">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha Hasta</label>
                            <input type="date" class="form-control" id="dateTo">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Buscar</label>
                            <input type="text" class="form-control" id="searchLog" placeholder="Buscar en logs...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Logs -->
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list"></i> Registros de Actividad
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Fecha/Hora</th>
                                    <th>Nivel</th>
                                    <th>Mensaje</th>
                                    <th>Usuario</th>
                                    <th>IP</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="logsTableBody">
                                <tr>
                                    <td>{{ now()->format('Y-m-d H:i:s') }}</td>
                                    <td><span class="badge bg-success">INFO</span></td>
                                    <td>Usuario admin accedió al sistema</td>
                                    <td>admin@wispnett.com</td>
                                    <td>127.0.0.1</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ now()->subMinutes(5)->format('Y-m-d H:i:s') }}</td>
                                    <td><span class="badge bg-info">INFO</span></td>
                                    <td>Nuevo cliente registrado: Juan Pérez</td>
                                    <td>admin@wispnett.com</td>
                                    <td>127.0.0.1</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ now()->subMinutes(10)->format('Y-m-d H:i:s') }}</td>
                                    <td><span class="badge bg-warning">WARNING</span></td>
                                    <td>Stock bajo detectado: Router TP-Link</td>
                                    <td>Sistema</td>
                                    <td>-</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ now()->subMinutes(15)->format('Y-m-d H:i:s') }}</td>
                                    <td><span class="badge bg-success">INFO</span></td>
                                    <td>Factura generada: FAC-2025-000001</td>
                                    <td>admin@wispnett.com</td>
                                    <td>127.0.0.1</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ now()->subMinutes(20)->format('Y-m-d H:i:s') }}</td>
                                    <td><span class="badge bg-danger">ERROR</span></td>
                                    <td>Error de conexión con proveedor de servicios</td>
                                    <td>Sistema</td>
                                    <td>-</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" title="Ver Detalles">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Estadísticas de Logs -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body text-center">
                            <h3>1</h3>
                            <p class="mb-0">Errores Hoy</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h3>1</h3>
                            <p class="mb-0">Warnings Hoy</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h3>3</h3>
                            <p class="mb-0">Info Hoy</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h3>5</h3>
                            <p class="mb-0">Total Hoy</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function clearLogs() {
    if (confirm('¿Está seguro de que desea limpiar todos los logs?')) {
        alert('Funcionalidad de limpieza de logs - Por implementar');
    }
}

function refreshLogs() {
    location.reload();
}
</script>
@endsection

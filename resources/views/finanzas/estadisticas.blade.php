@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="fas fa-chart-pie me-3"></i>Estadísticas Financieras</h1>
            </div>
        </div>
    </div>

    <!-- Filtros de período -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="periodo" class="form-label">Período</label>
                            <select name="periodo" id="periodo" class="form-select">
                                <option value="mes_actual" {{ request('periodo', 'mes_actual') == 'mes_actual' ? 'selected' : '' }}>Mes Actual</option>
                                <option value="trimestre" {{ request('periodo') == 'trimestre' ? 'selected' : '' }}>Último Trimestre</option>
                                <option value="semestre" {{ request('periodo') == 'semestre' ? 'selected' : '' }}>Último Semestre</option>
                                <option value="anio" {{ request('periodo') == 'anio' ? 'selected' : '' }}>Año Actual</option>
                                <option value="personalizado" {{ request('periodo') == 'personalizado' ? 'selected' : '' }}>Personalizado</option>
                            </select>
                        </div>
                        <div class="col-md-2" id="fecha_desde_container" style="display: {{ request('periodo') == 'personalizado' ? 'block' : 'none' }}">
                            <label for="fecha_desde" class="form-label">Desde</label>
                            <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" value="{{ request('fecha_desde') }}">
                        </div>
                        <div class="col-md-2" id="fecha_hasta_container" style="display: {{ request('periodo') == 'personalizado' ? 'block' : 'none' }}">
                            <label for="fecha_hasta" class="form-label">Hasta</label>
                            <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" value="{{ request('fecha_hasta') }}">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Métricas principales -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Ingresos Totales</h5>
                            <h3 class="mb-0">${{ number_format($ingresosTotales, 2) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-arrow-up fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Gastos Totales</h5>
                            <h3 class="mb-0">${{ number_format($gastosTotales, 2) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-arrow-down fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-{{ $utilidadNeta >= 0 ? 'primary' : 'warning' }} text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Utilidad Neta</h5>
                            <h3 class="mb-0">${{ number_format($utilidadNeta, 2) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-{{ $utilidadNeta >= 0 ? 'chart-line' : 'exclamation-triangle' }} fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Margen %</h5>
                            <h3 class="mb-0">{{ number_format($margenPorcentaje, 1) }}%</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-percentage fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-line me-2"></i>Evolución Mensual</h5>
                </div>
                <div class="card-body">
                    <canvas id="evolucionChart" height="100"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-pie me-2"></i>Distribución de Ingresos</h5>
                </div>
                <div class="card-body">
                    <canvas id="ingresosChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-bar me-2"></i>Gastos por Categoría</h5>
                </div>
                <div class="card-body">
                    <canvas id="gastosCategoriaChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-credit-card me-2"></i>Métodos de Pago</h5>
                </div>
                <div class="card-body">
                    <canvas id="metodosPagoChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Tablas de resumen -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-users me-2"></i>Top 10 Clientes por Pagos</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Total Pagado</th>
                                    <th>Última Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topClientes as $cliente)
                                    <tr>
                                        <td>{{ $cliente->nombre }}</td>
                                        <td class="text-end">${{ number_format($cliente->total_pagado, 2) }}</td>
                                        <td>{{ $cliente->ultima_fecha ? $cliente->ultima_fecha->format('d/m/Y') : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Deudas por Antigüedad</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Período</th>
                                    <th>Cantidad</th>
                                    <th>Monto Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deudasAntiguedad as $periodo => $datos)
                                    <tr>
                                        <td>{{ $periodo }}</td>
                                        <td>{{ $datos['cantidad'] }}</td>
                                        <td class="text-end text-danger">${{ number_format($datos['monto'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Mostrar/ocultar campos de fecha personalizada
    document.getElementById('periodo').addEventListener('change', function() {
        const fechaDesdeContainer = document.getElementById('fecha_desde_container');
        const fechaHastaContainer = document.getElementById('fecha_hasta_container');
        
        if (this.value === 'personalizado') {
            fechaDesdeContainer.style.display = 'block';
            fechaHastaContainer.style.display = 'block';
        } else {
            fechaDesdeContainer.style.display = 'none';
            fechaHastaContainer.style.display = 'none';
        }
    });

    // Gráfico de Evolución Mensual
    const ctxEvolucion = document.getElementById('evolucionChart').getContext('2d');
    new Chart(ctxEvolucion, {
        type: 'line',
        data: {
            labels: {!! json_encode($evolucionMeses) !!},
            datasets: [{
                label: 'Ingresos',
                data: {!! json_encode($evolucionIngresos) !!},
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                tension: 0.4
            }, {
                label: 'Gastos',
                data: {!! json_encode($evolucionGastos) !!},
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.4
            }, {
                label: 'Utilidad',
                data: {!! json_encode($evolucionUtilidad) !!},
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Gráfico de Distribución de Ingresos
    const ctxIngresos = document.getElementById('ingresosChart').getContext('2d');
    new Chart(ctxIngresos, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($distribucionIngresosLabels) !!},
            datasets: [{
                data: {!! json_encode($distribucionIngresosData) !!},
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Gráfico de Gastos por Categoría
    const ctxGastos = document.getElementById('gastosCategoriaChart').getContext('2d');
    new Chart(ctxGastos, {
        type: 'bar',
        data: {
            labels: {!! json_encode($gastosCategoriaLabels) !!},
            datasets: [{
                label: 'Gastos',
                data: {!! json_encode($gastosCategoriaData) !!},
                backgroundColor: '#dc3545',
                borderColor: '#c82333',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Gráfico de Métodos de Pago
    const ctxMetodos = document.getElementById('metodosPagoChart').getContext('2d');
    new Chart(ctxMetodos, {
        type: 'pie',
        data: {
            labels: {!! json_encode($metodosPagoLabels) !!},
            datasets: [{
                data: {!! json_encode($metodosPagoData) !!},
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1', '#20c997']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>
@endpush
@endsection

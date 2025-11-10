@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h1><i class="fas fa-calculator me-3"></i>Contabilidad</h1>
            </div>
        </div>
    </div>

    <!-- Balance General -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-balance-scale me-2"></i>Balance General</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Activos -->
                        <div class="col-md-6">
                            <h6 class="text-success"><strong>ACTIVOS</strong></h6>
                            <table class="table table-sm">
                                <tr>
                                    <td>Efectivo en Caja</td>
                                    <td class="text-end">${{ number_format($efectivoCaja, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Cuentas por Cobrar</td>
                                    <td class="text-end">${{ number_format($cuentasPorCobrar, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Equipos e Instalaciones</td>
                                    <td class="text-end">${{ number_format($equipos, 2) }}</td>
                                </tr>
                                <tr class="table-success">
                                    <td><strong>Total Activos</strong></td>
                                    <td class="text-end"><strong>${{ number_format($totalActivos, 2) }}</strong></td>
                                </tr>
                            </table>
                        </div>
                        
                        <!-- Pasivos y Patrimonio -->
                        <div class="col-md-6">
                            <h6 class="text-danger"><strong>PASIVOS</strong></h6>
                            <table class="table table-sm">
                                <tr>
                                    <td>Cuentas por Pagar</td>
                                    <td class="text-end">${{ number_format($cuentasPorPagar, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Préstamos</td>
                                    <td class="text-end">${{ number_format($prestamos, 2) }}</td>
                                </tr>
                                <tr class="table-danger">
                                    <td><strong>Total Pasivos</strong></td>
                                    <td class="text-end"><strong>${{ number_format($totalPasivos, 2) }}</strong></td>
                                </tr>
                            </table>
                            
                            <h6 class="text-primary mt-3"><strong>PATRIMONIO</strong></h6>
                            <table class="table table-sm">
                                <tr>
                                    <td>Capital Social</td>
                                    <td class="text-end">${{ number_format($capitalSocial, 2) }}</td>
                                </tr>
                                <tr>
                                    <td>Utilidades Retenidas</td>
                                    <td class="text-end">${{ number_format($utilidadesRetenidas, 2) }}</td>
                                </tr>
                                <tr class="table-primary">
                                    <td><strong>Total Patrimonio</strong></td>
                                    <td class="text-end"><strong>${{ number_format($totalPatrimonio, 2) }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estado de Resultados -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-line me-2"></i>Estado de Resultados - {{ date('F Y') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <table class="table">
                                <tr>
                                    <td><strong>INGRESOS</strong></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td class="ps-3">Pagos de Servicios de Internet</td>
                                    <td class="text-end">${{ number_format($ingresosPagos, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-3">Otros Ingresos</td>
                                    <td class="text-end">${{ number_format($ingresosOtros, 2) }}</td>
                                </tr>
                                <tr class="table-success">
                                    <td><strong>Total Ingresos</strong></td>
                                    <td class="text-end"><strong>${{ number_format($totalIngresos, 2) }}</strong></td>
                                </tr>
                                
                                <tr class="mt-3">
                                    <td><strong>GASTOS</strong></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td class="ps-3">Gastos Operativos</td>
                                    <td class="text-end">${{ number_format($gastosOperativos, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-3">Gastos Administrativos</td>
                                    <td class="text-end">${{ number_format($gastosAdministrativos, 2) }}</td>
                                </tr>
                                <tr>
                                    <td class="ps-3">Gastos de Mantenimiento</td>
                                    <td class="text-end">${{ number_format($gastosMantenimiento, 2) }}</td>
                                </tr>
                                <tr class="table-danger">
                                    <td><strong>Total Gastos</strong></td>
                                    <td class="text-end"><strong>${{ number_format($totalGastos, 2) }}</strong></td>
                                </tr>
                                
                                <tr class="table-{{ $utilidadNeta >= 0 ? 'success' : 'warning' }}">
                                    <td><strong>UTILIDAD NETA</strong></td>
                                    <td class="text-end"><strong>${{ number_format($utilidadNeta, 2) }}</strong></td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-4">
                            <canvas id="resultadosChart" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Flujo de Efectivo -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-coins me-2"></i>Flujo de Efectivo - Últimos 12 Meses</h5>
                </div>
                <div class="card-body">
                    <canvas id="flujoEfectivoChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Reportes Rápidos -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-file-alt me-2"></i>Generar Reportes</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-primary w-100 mb-2">
                                <i class="fas fa-balance-scale me-2"></i>Balance General
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-success w-100 mb-2">
                                <i class="fas fa-chart-line me-2"></i>Estado de Resultados
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-info w-100 mb-2">
                                <i class="fas fa-coins me-2"></i>Flujo de Efectivo
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-warning w-100 mb-2">
                                <i class="fas fa-file-excel me-2"></i>Exportar a Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gráfico de Estado de Resultados
    const ctxResultados = document.getElementById('resultadosChart').getContext('2d');
    new Chart(ctxResultados, {
        type: 'doughnut',
        data: {
            labels: ['Ingresos', 'Gastos'],
            datasets: [{
                data: [{{ $totalIngresos }}, {{ $totalGastos }}],
                backgroundColor: ['#28a745', '#dc3545'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Gráfico de Flujo de Efectivo
    const ctxFlujo = document.getElementById('flujoEfectivoChart').getContext('2d');
    new Chart(ctxFlujo, {
        type: 'line',
        data: {
            labels: {!! json_encode($mesesFlujo) !!},
            datasets: [{
                label: 'Ingresos',
                data: {!! json_encode($datosFlujoIngresos) !!},
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                tension: 0.4
            }, {
                label: 'Gastos',
                data: {!! json_encode($datosFlujoGastos) !!},
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                tension: 0.4
            }, {
                label: 'Flujo Neto',
                data: {!! json_encode($datosFlujoNeto) !!},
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
</script>
@endpush
@endsection

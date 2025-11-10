@extends('layouts.app')

@section('title', 'Contratos en Mora')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-exclamation-triangle text-warning"></i> Contratos en Mora
                </h1>
                <div>
                    <a href="{{ route('contratos.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver a Contratos
                    </a>
                </div>
            </div>

            <!-- Resumen de Mora -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Total en Mora</h5>
                                    <h3 class="mb-0">{{ $contratos->count() }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-exclamation-triangle" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Deuda Total</h5>
                                    <h3 class="mb-0">Bs. {{ number_format($contratos->sum('saldo_pendiente'), 2) }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-dollar-sign" style="font-size: 2rem;"></i>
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
                                    <h5 class="card-title">Promedio Días</h5>
                                    <h3 class="mb-0">{{ $contratos->count() > 0 ? round($contratos->avg(function($c) { return $c->diasEnMora(); })) : 0 }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-calendar-alt" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-secondary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Mora Crítica</h5>
                                    <h3 class="mb-0">{{ $contratos->filter(function($c) { return $c->diasEnMora() > 30; })->count() }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-ban" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de Contratos en Mora -->
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-table"></i> Contratos con Deuda Pendiente
                    </h5>
                </div>
                <div class="card-body">
                    @if($contratos->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Contrato</th>
                                    <th>Cliente</th>
                                    <th>Plan</th>
                                    <th>Deuda</th>
                                    <th>Vencimiento</th>
                                    <th>Días Mora</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($contratos->sortByDesc(function($c) { return $c->diasEnMora(); }) as $contrato)
                                <tr class="table-{{ $contrato->diasEnMora() > 30 ? 'danger' : 'warning' }}">
                                    <td>
                                        <strong>{{ $contrato->numero_contrato }}</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $contrato->cliente->nombre ?? 'N/A' }} {{ $contrato->cliente->apellido ?? '' }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $contrato->cliente->email ?? 'N/A' }}</small>
                                            <br>
                                            <small class="text-muted">{{ $contrato->cliente->telefono ?? 'N/A' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $contrato->plan->nombre ?? 'N/A' }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $contrato->plan->velocidad ?? 'N/A' }}</small>
                                            <br>
                                            <small class="text-muted">Bs. {{ number_format($contrato->mensualidad, 2) }}/mes</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger fs-6">
                                            Bs. {{ number_format($contrato->saldo_pendiente, 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-dark">
                                            {{ $contrato->fecha_proximo_pago->format('d/m/Y') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $contrato->diasEnMora() > 30 ? 'danger' : 'warning' }} fs-6">
                                            {{ $contrato->diasEnMora() }} días
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $contrato->estado_color }}">
                                            {{ ucfirst($contrato->estado) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('contratos.show', $contrato) }}" 
                                               class="btn btn-sm btn-outline-primary" title="Ver Detalle">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-success" 
                                                    onclick="registrarPago({{ $contrato->id }})" title="Registrar Pago">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-warning" 
                                                    onclick="contactarCliente({{ $contrato->id }})" title="Contactar Cliente">
                                                <i class="fas fa-phone"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                                    onclick="suspenderServicio({{ $contrato->id }})" title="Suspender Servicio">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-smile-beam fa-4x text-success mb-3"></i>
                        <h4 class="text-success">¡Excelente!</h4>
                        <p class="text-muted">No hay contratos en mora en este momento</p>
                        <a href="{{ route('contratos.index') }}" class="btn btn-primary">
                            <i class="fas fa-arrow-left"></i> Volver a Contratos
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Acciones Masivas -->
            @if($contratos->count() > 0)
            <div class="card shadow mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-tools"></i> Acciones Masivas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <button type="button" class="btn btn-warning btn-lg w-100" onclick="enviarRecordatorios()">
                                <i class="fas fa-envelope"></i>
                                <br>
                                Enviar Recordatorios
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-danger btn-lg w-100" onclick="suspenderServicios()">
                                <i class="fas fa-ban"></i>
                                <br>
                                Suspender Servicios
                            </button>
                        </div>
                        <div class="col-md-4">
                            <button type="button" class="btn btn-info btn-lg w-100" onclick="exportarReporte()">
                                <i class="fas fa-file-export"></i>
                                <br>
                                Exportar Reporte
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function registrarPago(contratoId) {
    // Aquí iría la lógica para registrar un pago
    alert('Función de registro de pago - Contrato ID: ' + contratoId);
}

function contactarCliente(contratoId) {
    // Aquí iría la lógica para contactar al cliente
    alert('Función de contacto con cliente - Contrato ID: ' + contratoId);
}

function suspenderServicio(contratoId) {
    if (confirm('¿Está seguro de que desea suspender este servicio?')) {
        // Aquí iría la lógica para suspender el servicio
        alert('Función de suspensión de servicio - Contrato ID: ' + contratoId);
    }
}

function enviarRecordatorios() {
    if (confirm('¿Enviar recordatorios de pago a todos los clientes en mora?')) {
        alert('Enviando recordatorios...');
    }
}

function suspenderServicios() {
    if (confirm('¿Suspender todos los servicios con más de 30 días de mora?')) {
        alert('Suspendiendo servicios...');
    }
}

function exportarReporte() {
    alert('Exportando reporte de mora...');
}
</script>
@endsection

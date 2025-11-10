@extends('layouts.app')

@section('title', 'Detalle del Contrato')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-file-contract"></i> Contrato {{ $contrato->numero_contrato }}
                </h1>
                <div>
                    <a href="{{ route('contratos.edit', $contrato) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('contratos.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Información del Contrato -->
                <div class="col-md-6">
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle"></i> Información del Contrato
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4"><strong>Número:</strong></div>
                                <div class="col-sm-8">{{ $contrato->numero_contrato }}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Cliente:</strong></div>
                                <div class="col-sm-8">
                                    {{ $contrato->cliente->nombre ?? 'N/A' }} {{ $contrato->cliente->apellido ?? '' }}
                                    <br>
                                    <small class="text-muted">{{ $contrato->cliente->email ?? 'N/A' }}</small>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Plan:</strong></div>
                                <div class="col-sm-8">
                                    {{ $contrato->planInternet->nombre ?? 'N/A' }}
                                    <br>
                                    <small class="text-muted">{{ $contrato->planInternet->velocidad_bajada ?? 'N/A' }}MB / {{ $contrato->planInternet->velocidad_subida ?? 'N/A' }}MB</small>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Estado:</strong></div>
                                <div class="col-sm-8">
                                    <span class="badge bg-{{ $contrato->estado_color }}">
                                        {{ ucfirst($contrato->estado) }}
                                    </span>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Fecha Inicio:</strong></div>
                                <div class="col-sm-8">{{ $contrato->fecha_inicio->format('d/m/Y') }}</div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Mensualidad:</strong></div>
                                <div class="col-sm-8">
                                    <span class="badge bg-info">Bs. {{ number_format($contrato->mensualidad, 2) }}</span>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Día de Corte:</strong></div>
                                <div class="col-sm-8">{{ $contrato->dia_corte }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Estado Financiero -->
                <div class="col-md-6">
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-money-bill-wave"></i> Estado Financiero
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-4"><strong>Saldo Pendiente:</strong></div>
                                <div class="col-sm-8">
                                    @if($contrato->saldo_pendiente > 0)
                                        <span class="badge bg-danger">Bs. {{ number_format($contrato->saldo_pendiente, 2) }}</span>
                                    @else
                                        <span class="badge bg-success">Al día</span>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Último Pago:</strong></div>
                                <div class="col-sm-8">
                                    @if($contrato->fecha_ultimo_pago)
                                        {{ $contrato->fecha_ultimo_pago->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">Sin pagos</span>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Próximo Pago:</strong></div>
                                <div class="col-sm-8">
                                    @if($contrato->fecha_proximo_pago)
                                        <span class="badge bg-{{ $contrato->estaEnMora() ? 'danger' : 'primary' }}">
                                            {{ $contrato->fecha_proximo_pago->format('d/m/Y') }}
                                        </span>
                                        @if($contrato->estaEnMora())
                                            <br><small class="text-danger">{{ $contrato->diasEnMora() }} días de mora</small>
                                        @endif
                                    @else
                                        <span class="text-muted">No definido</span>
                                    @endif
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-sm-4"><strong>Auto Renovación:</strong></div>
                                <div class="col-sm-8">
                                    @if($contrato->auto_renovacion)
                                        <span class="badge bg-success">Activa</span>
                                    @else
                                        <span class="badge bg-secondary">Inactiva</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Observaciones -->
            @if($contrato->observaciones)
            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-sticky-note"></i> Observaciones
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $contrato->observaciones }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Historial de Pagos -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-history"></i> Historial de Pagos
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($contrato->pagos->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Fecha</th>
                                            <th>Monto</th>
                                            <th>Método</th>
                                            <th>Referencia</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($contrato->pagos as $pago)
                                        <tr>
                                            <td>{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                                            <td>Bs. {{ number_format($pago->monto, 2) }}</td>
                                            <td>{{ $pago->metodo_pago }}</td>
                                            <td>{{ $pago->numero_referencia ?? '-' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $pago->estado == 'completado' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($pago->estado) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No hay pagos registrados</h5>
                                <p class="text-muted">Los pagos aparecerán aquí una vez que se registren</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Historial de Facturas -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-receipt"></i> Historial de Facturas
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($contrato->facturas->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Número</th>
                                            <th>Fecha Emisión</th>
                                            <th>Vencimiento</th>
                                            <th>Total</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($contrato->facturas as $factura)
                                        <tr>
                                            <td>{{ $factura->numero_factura }}</td>
                                            <td>{{ $factura->fecha_emision->format('d/m/Y') }}</td>
                                            <td>{{ $factura->fecha_vencimiento->format('d/m/Y') }}</td>
                                            <td>Bs. {{ number_format($factura->total, 2) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $factura->estado == 'pagada' ? 'success' : ($factura->estado == 'vencida' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($factura->estado) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('facturacion.show', $factura) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No hay facturas registradas</h5>
                                <p class="text-muted">Las facturas aparecerán aquí una vez que se generen</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

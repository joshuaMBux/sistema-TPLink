@extends('layouts.app')

@section('title', 'Detalles del Cliente')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">👤 {{ $cliente->nombre }} {{ $cliente->apellido }}</h1>
                <div>
                    <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-warning me-2">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información Personal -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0"><i class="fas fa-user"></i> Información Personal</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <strong>Nombre:</strong>
                            <p>{{ $cliente->nombre }} {{ $cliente->apellido }}</p>
                        </div>
                        <div class="col-sm-6">
                            <strong>Email:</strong>
                            <p>{{ $cliente->email }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <strong>Teléfono:</strong>
                            <p>{{ $cliente->telefono }}</p>
                        </div>
                        <div class="col-sm-6">
                            <strong>Documento:</strong>
                            <p>{{ $cliente->documento_identidad }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <strong>Tipo:</strong>
                            <p>{{ ucfirst($cliente->tipo_cliente) }}</p>
                        </div>
                        <div class="col-sm-6">
                            <strong>Estado:</strong>
                            <p>
                                @if($cliente->estado)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-danger">Inactivo</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    @if($cliente->empresa)
                        <div class="row">
                            <div class="col-12">
                                <strong>Empresa:</strong>
                                <p>{{ $cliente->empresa }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Información de Contacto y Ubicación -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0"><i class="fas fa-map-marker-alt"></i> Ubicación y Contacto</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <strong>Ciudad:</strong>
                            <p>{{ $cliente->ciudad }}</p>
                        </div>
                        <div class="col-sm-6">
                            <strong>Zona:</strong>
                            <p>{{ $cliente->zona ? $cliente->zona->nombre : 'No asignada' }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <strong>Dirección:</strong>
                            <p>{{ $cliente->direccion }}</p>
                        </div>
                    </div>
                    @if($cliente->direccion_completa)
                        <div class="row">
                            <div class="col-12">
                                <strong>Dirección Completa:</strong>
                                <p>{{ $cliente->direccion_completa }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información Técnica -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0"><i class="fas fa-cogs"></i> Información Técnica</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <strong>Servicio:</strong>
                            <p>{{ $cliente->servicio ?? 'No especificado' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <strong>IP Asignada:</strong>
                            <p><code>{{ $cliente->ip ?? 'No asignada' }}</code></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <strong>Router/Equipo:</strong>
                            <p>{{ $cliente->router ?? 'No asignado' }}</p>
                        </div>
                        <div class="col-sm-6">
                            <strong>Plan de Internet:</strong>
                            <p>
                                @if($cliente->planInternet)
                                    {{ $cliente->planInternet->nombre }}
                                    <br><small class="text-muted">Bs. {{ number_format($cliente->planInternet->precio, 2) }}</small>
                                @else
                                    No asignado
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <strong>Fecha de Registro:</strong>
                            <p>{{ $cliente->fecha_registro ? \Carbon\Carbon::parse($cliente->fecha_registro)->format('d/m/Y') : 'No especificada' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0"><i class="fas fa-chart-bar"></i> Resumen de Actividad</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="border rounded p-3">
                                <h4 class="text-primary">{{ $cliente->facturas->count() }}</h4>
                                <small class="text-muted">Facturas</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-3">
                                <h4 class="text-warning">{{ $cliente->tickets->count() }}</h4>
                                <small class="text-muted">Tickets</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-3">
                                <h4 class="text-success">
                                    @if($cliente->facturas->where('estado', 'pagada')->count() > 0)
                                        {{ $cliente->facturas->where('estado', 'pagada')->count() }}
                                    @else
                                        0
                                    @endif
                                </h4>
                                <small class="text-muted">Pagadas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($cliente->facturas->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0"><i class="fas fa-file-invoice"></i> Últimas Facturas</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cliente->facturas->take(5) as $factura)
                                    <tr>
                                        <td>{{ $factura->numero_factura }}</td>
                                        <td>{{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y') }}</td>
                                        <td>Bs. {{ number_format($factura->total, 2) }}</td>
                                        <td>
                                            @if($factura->estado == 'pagada')
                                                <span class="badge bg-success">Pagada</span>
                                            @elseif($factura->estado == 'pendiente')
                                                <span class="badge bg-warning">Pendiente</span>
                                            @else
                                                <span class="badge bg-danger">Vencida</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

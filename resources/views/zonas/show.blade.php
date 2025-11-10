@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h3 mb-0"><i class="fas fa-map-marked-alt"></i> Detalles de la Zona</h2>
                <div>
                    <a href="{{ route('zonas.edit', $zona) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="{{ route('zonas.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información de la Zona -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Información General</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="40%">Nombre:</th>
                            <td><strong>{{ $zona->nombre }}</strong></td>
                        </tr>
                        <tr>
                            <th>Departamento:</th>
                            <td>{{ $zona->departamento }}</td>
                        </tr>
                        <tr>
                            <th>Descripción:</th>
                            <td>{{ $zona->descripcion ?: 'Sin descripción' }}</td>
                        </tr>
                        <tr>
                            <th>Estado:</th>
                            <td>
                                @if($zona->estado)
                                    <span class="badge bg-success">Activa</span>
                                @else
                                    <span class="badge bg-danger">Inactiva</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Fecha de creación:</th>
                            <td>{{ $zona->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Última actualización:</th>
                            <td>{{ $zona->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Estadísticas de Clientes -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Estadísticas</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="display-4 mb-2">{{ $zona->clientes->count() }}</div>
                        <p class="text-muted mb-0">Clientes asignados</p>
                    </div>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <h5 class="text-success">{{ $zona->clientes->where('estado', 'activo')->count() }}</h5>
                                <small class="text-muted">Activos</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-3">
                                <h5 class="text-danger">{{ $zona->clientes->where('estado', 'inactivo')->count() }}</h5>
                                <small class="text-muted">Inactivos</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Clientes -->
    @if($zona->clientes->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Clientes en esta Zona</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Correo</th>
                                    <th>Teléfono</th>
                                    <th>Plan</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($zona->clientes as $cliente)
                                <tr>
                                    <td>{{ $cliente->nombre }}</td>
                                    <td>{{ $cliente->apellido }}</td>
                                    <td>{{ $cliente->correo }}</td>
                                    <td>{{ $cliente->telefono }}</td>
                                    <td>
                                        @if($cliente->planInternet)
                                            <span class="badge bg-info">{{ $cliente->planInternet->nombre }}</span>
                                        @else
                                            <span class="text-muted">Sin plan</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($cliente->estado == 'activo')
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-danger">Inactivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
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
@extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="page-title">Proveedores</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Proveedores</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('proveedores.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus-circle"></i> Nuevo Proveedor
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title mb-0">Filtros</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('proveedores.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <select name="estado" class="form-select">
                            <option value="">Todos los estados</option>
                            <option value="1" {{ request('estado') === '1' ? 'selected' : '' }}>Activos</option>
                            <option value="0" {{ request('estado') === '0' ? 'selected' : '' }}>Inactivos</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="tipo" class="form-select">
                            <option value="">Todos los tipos</option>
                            <option value="equipos" {{ request('tipo') === 'equipos' ? 'selected' : '' }}>Equipos</option>
                            <option value="servicios" {{ request('tipo') === 'servicios' ? 'selected' : '' }}>Servicios</option>
                            <option value="materiales" {{ request('tipo') === 'materiales' ? 'selected' : '' }}>Materiales</option>
                            <option value="otros" {{ request('tipo') === 'otros' ? 'selected' : '' }}>Otros</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="buscar" class="form-control" value="{{ request('buscar') }}" placeholder="Buscar por nombre, email o teléfono...">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary me-2">
                            <i class="fas fa-search"></i> Filtrar
                        </button>
                        <a href="{{ route('proveedores.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times-circle"></i> Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Total Proveedores</h5>
                            <h3 class="mb-0">{{ $proveedores->total() }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-building fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Activos</h5>
                            <h3 class="mb-0">{{ $proveedores->where('activo', true)->count() }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-check-circle fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Inactivos</h5>
                            <h3 class="mb-0">{{ $proveedores->where('activo', false)->count() }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-times-circle fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Tipos</h5>
                            <h3 class="mb-0">{{ $proveedores->groupBy('tipo')->count() }}</h3>
                        </div>
                        <div>
                            <i class="fas fa-tags fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de proveedores -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Lista de Proveedores</h5>
        </div>
        <div class="card-body">
            @if($proveedores->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Nombre/Empresa</th>
                                <th>Contacto</th>
                                <th>Tipo</th>
                                <th>Ubicación</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proveedores as $proveedor)
                                <tr>
                                    <td>
                                        <div>
                                            <strong>{{ $proveedor->nombre }}</strong>
                                            @if($proveedor->contacto_principal)
                                                <br><small class="text-muted">{{ $proveedor->contacto_principal }}</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            @if($proveedor->email)
                                                <i class="fas fa-envelope"></i> {{ $proveedor->email }}<br>
                                            @endif
                                            @if($proveedor->telefono)
                                                <i class="fas fa-phone"></i> {{ $proveedor->telefono }}
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($proveedor->tipo ?? 'No especificado') }}</span>
                                    </td>
                                    <td>
                                        {{ $proveedor->ciudad ?? 'No especificado' }}
                                        @if($proveedor->direccion)
                                            <br><small class="text-muted">{{ $proveedor->direccion }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($proveedor->activo)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('proveedores.show', $proveedor->id) }}" class="btn btn-sm btn-outline-info" title="Ver detalles">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('proveedores.destroy', $proveedor->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Está seguro de eliminar este proveedor?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="d-flex justify-content-center">
                    {{ $proveedores->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-building fs-1 text-muted"></i>
                    <h5 class="mt-3 text-muted">No hay proveedores</h5>
                    <p class="text-muted">No se encontraron proveedores que coincidan con los filtros aplicados.</p>
                    <a href="{{ route('proveedores.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Crear Primer Proveedor
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Confirmación antes de eliminar
    function confirmarEliminacion(event) {
        if (!confirm('¿Está seguro de que desea eliminar este proveedor?')) {
            event.preventDefault();
        }
    }
</script>
@endsection

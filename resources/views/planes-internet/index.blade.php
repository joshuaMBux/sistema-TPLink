@extends('layouts.app')

@section('title', 'Planes de Internet')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">🌐 Planes de Internet</h1>
                <a href="{{ route('planes-internet.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nuevo Plan
                </a>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-2">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Total Planes</h6>
                            <h3 class="mb-0">{{ $estadisticas['total'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-wifi fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Activos</h6>
                            <h3 class="mb-0">{{ $estadisticas['activos'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Inactivos</h6>
                            <h3 class="mb-0">{{ $estadisticas['inactivos'] }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-times-circle fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Precio Promedio</h6>
                            <h3 class="mb-0">Bs. {{ number_format($estadisticas['precio_promedio'] ?? 0, 0) }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Velocidad Promedio</h6>
                            <h3 class="mb-0">{{ number_format($estadisticas['velocidad_promedio'] ?? 0, 0) }} Mbps</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-tachometer-alt fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6 class="text-white-50">Clientes Activos</h6>
                            <h3 class="mb-0">{{ $estadisticas['clientes_activos'] ?? 0 }}</h3>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de planes -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Lista de Planes de Internet</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Plan</th>
                                    <th>Tipo</th>
                                    <th>Velocidad</th>
                                    <th>Precio</th>
                                    <th>Instalación</th>
                                    <th>Clientes</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($planes as $plan)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $plan->nombre }}</strong>
                                                <br>
                                                <small class="text-muted">{{ Str::limit($plan->descripcion, 60) }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $plan->tipo == 'residencial' ? 'info' : ($plan->tipo == 'empresarial' ? 'warning' : 'primary') }}">
                                                {{ ucfirst($plan->tipo) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <small class="text-success">
                                                    <i class="fas fa-download"></i> {{ number_format($plan->velocidad_bajada, 0) }} Mbps
                                                </small>
                                                <small class="text-info">
                                                    <i class="fas fa-upload"></i> {{ number_format($plan->velocidad_subida, 0) }} Mbps
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <strong class="text-success">Bs. {{ number_format($plan->precio, 0) }}</strong>
                                        </td>
                                        <td>
                                            <span class="text-warning">Bs. {{ number_format($plan->instalacion, 0) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $plan->activos ?? 0 }}</span>
                                        </td>
                                        <td>
                                            @if($plan->activo)
                                                <span class="badge bg-success">Activo</span>
                                            @else
                                                <span class="badge bg-secondary">Inactivo</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('planes-internet.show', $plan) }}" class="btn btn-sm btn-outline-info" title="Ver detalles">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('planes-internet.edit', $plan) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="toggleStatus({{ $plan->id }})" class="btn btn-sm btn-outline-{{ $plan->activo ? 'secondary' : 'success' }}" title="{{ $plan->activo ? 'Desactivar' : 'Activar' }}">
                                                    <i class="fas fa-{{ $plan->activo ? 'pause' : 'play' }}"></i>
                                                </button>
                                                <form action="{{ route('planes-internet.destroy', $plan) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar este plan?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-wifi fa-3x mb-3"></i>
                                                <p>No hay planes de internet registrados</p>
                                                <a href="{{ route('planes-internet.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus"></i> Crear primer plan
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    @if($planes->hasPages())
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $planes->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleStatus(planId) {
    if (confirm('¿Está seguro de cambiar el estado de este plan?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/planes-internet/' + planId + '/toggle-status';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection

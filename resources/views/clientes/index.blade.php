@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">👥 Gestión de Clientes</h1>
                <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Agregar Cliente
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">Lista de Clientes</h6>
                </div>
                <div class="card-body">
                    @if($clientes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Servicio</th>
                                        <th>IP</th>
                                        <th>Estado</th>
                                        <th>Plan Internet</th>
                                        <th>Router</th>
                                        <th>Dirección</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($clientes as $cliente)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <i class="fas fa-user text-white"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $cliente->nombre }} {{ $cliente->apellido }}</div>
                                                        <small class="text-muted">{{ $cliente->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">
                                                    {{ $cliente->servicio ?? 'No especificado' }}
                                                </span>
                                            </td>
                                            <td>
                                                <code>{{ $cliente->ip ?? 'Sin asignar' }}</code>
                                            </td>
                                            <td>
                                                @if($cliente->estado)
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle"></i> Activo
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times-circle"></i> Inactivo
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($cliente->planInternet)
                                                    <div>
                                                        <strong>{{ $cliente->planInternet->nombre }}</strong>
                                                        <br>
                                                        <small class="text-muted">Bs. {{ number_format($cliente->planInternet->precio, 2) }}</small>
                                                    </div>
                                                @else
                                                    <span class="text-muted">Sin plan</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="text-truncate d-inline-block" style="max-width: 150px;">
                                                    {{ $cliente->router ?? 'No asignado' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 200px;" title="{{ $cliente->direccion_completa ?? $cliente->direccion }}">
                                                    {{ $cliente->direccion }}
                                                    @if($cliente->zona)
                                                        <br><small class="text-muted">{{ $cliente->zona->nombre }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('clientes.show', $cliente->id) }}" class="btn btn-sm btn-outline-info" title="Ver detalles">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-outline-warning" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    @if($cliente->estado)
                                                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display: inline-block;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="Desactivar Cliente" data-action="deactivate">
                                                                <i class="fas fa-ban"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form action="{{ route('clientes.force-destroy', $cliente->id) }}" method="POST" style="display: inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar Permanentemente" data-action="delete">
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
                        @if($clientes->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $clientes->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay clientes registrados</h5>
                            <p class="text-muted">Comience agregando su primer cliente.</p>
                            <a href="{{ route('clientes.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Agregar Primer Cliente
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 35px;
    height: 35px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Manejar confirmación de desactivación y eliminación
    const actionButtons = document.querySelectorAll('button[data-action]');
    
    actionButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const action = this.getAttribute('data-action');
            const form = this.closest('form');
            let confirmMessage = '';
            let confirmStyle = '';
            
            if (action === 'deactivate') {
                confirmMessage = '¿Está seguro de que desea DESACTIVAR este cliente?\n\n✓ El cliente se marcará como INACTIVO\n✓ Se puede reactivar posteriormente\n✓ Se conservan todos los datos';
                confirmStyle = 'Desactivar Cliente';
            } else if (action === 'delete') {
                confirmMessage = '⚠️ ¿Está seguro de que desea ELIMINAR PERMANENTEMENTE este cliente?\n\n❌ Esta acción NO se puede deshacer\n❌ Se eliminarán todos los datos del cliente\n❌ Solo se permite si no tiene pagos, tickets o contratos\n\n¿Desea continuar?';
                confirmStyle = 'ELIMINAR PERMANENTEMENTE';
            }
            
            if (confirm(confirmMessage)) {
                form.submit();
            }
        });
    });
});
</script>
@endsection

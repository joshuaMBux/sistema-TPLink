@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1><i class="fas fa-clock text-warning me-3"></i>Pagos Pendientes de Verificación</h1>
                <a href="{{ route('pagos.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Volver a Gestión de Pagos
                </a>
            </div>
        </div>
    </div>

    <!-- Resumen -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Pendientes</h5>
                    <h3 class="mb-0">{{ $pagos->total() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Monto Total</h5>
                    <h3 class="mb-0">Bs {{ number_format($pagos->sum('monto'), 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Pagos Pendientes -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Lista de Pagos Pendientes</h5>
                </div>
                <div class="card-body">
                    @if($pagos->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Fecha</th>
                                        <th>Cliente</th>
                                        <th>Deuda</th>
                                        <th>Monto</th>
                                        <th>Método</th>
                                        <th>Referencia</th>
                                        <th>Registrado por</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pagos as $pago)
                                        <tr>
                                            <td><span class="badge bg-secondary">#{{ $pago->id }}</span></td>
                                            <td>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                                            <td>
                                                @if($pago->deuda && $pago->deuda->cliente)
                                                    {{ $pago->deuda->cliente->nombre }} {{ $pago->deuda->cliente->apellido }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                @if($pago->deuda)
                                                    {{ \Str::limit($pago->deuda->concepto, 30) }}
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <strong class="text-success">Bs {{ number_format($pago->monto, 2) }}</strong>
                                            </td>
                                            <td>
                                                <i class="fas fa-{{ 
                                                    $pago->metodo_pago == 'efectivo' ? 'money-bill' : 
                                                    ($pago->metodo_pago == 'transferencia' ? 'exchange-alt' : 
                                                    ($pago->metodo_pago == 'tarjeta' ? 'credit-card' : 'qr-code'))
                                                }} me-1"></i>
                                                {{ ucfirst(str_replace('_', ' ', $pago->metodo_pago ?? 'N/A')) }}
                                            </td>
                                            <td>{{ $pago->numero_referencia ?? '-' }}</td>
                                            <td>
                                                @if($pago->usuario)
                                                    {{ $pago->usuario->name }}
                                                @else
                                                    Sistema
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-success" onclick="verificarPago({{ $pago->id }}, 'aprobar')" title="Aprobar">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-danger" onclick="verificarPago({{ $pago->id }}, 'rechazar')" title="Rechazar">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-info" onclick="verDetalle({{ $pago->id }})" title="Ver detalle">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                Mostrando {{ $pagos->firstItem() }} a {{ $pagos->lastItem() }} de {{ $pagos->total() }} pagos
                            </div>
                            <div>
                                {{ $pagos->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-muted">No hay pagos pendientes de verificación</h5>
                            <p class="text-muted">Todos los pagos han sido verificados</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para observaciones -->
<div class="modal fade" id="modalObservaciones" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Verificar Pago</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formVerificacion">
                    <input type="hidden" id="pagoId" name="pago_id">
                    <input type="hidden" id="accion" name="accion">
                    
                    <div class="mb-3">
                        <label for="observaciones" class="form-label">Observaciones</label>
                        <textarea class="form-control" id="observaciones" name="observaciones" rows="3" placeholder="Ingrese observaciones (opcional)"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarVerificacion()">Confirmar</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let modalVerificacion;
    
    document.addEventListener('DOMContentLoaded', function() {
        modalVerificacion = new bootstrap.Modal(document.getElementById('modalObservaciones'));
    });

    function verificarPago(pagoId, accion) {
        document.getElementById('pagoId').value = pagoId;
        document.getElementById('accion').value = accion;
        
        const modalTitle = document.getElementById('modalTitle');
        if (accion === 'aprobar') {
            modalTitle.textContent = 'Aprobar Pago';
            modalTitle.className = 'modal-title text-success';
        } else {
            modalTitle.textContent = 'Rechazar Pago';
            modalTitle.className = 'modal-title text-danger';
        }
        
        modalVerificacion.show();
    }

    function confirmarVerificacion() {
        const pagoId = document.getElementById('pagoId').value;
        const accion = document.getElementById('accion').value;
        const observaciones = document.getElementById('observaciones').value;
        
        fetch(`/pagos/${pagoId}/verificar`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                accion: accion,
                observaciones: observaciones
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + (data.error || 'Error desconocido'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al procesar la verificación');
        });
    }

    function verDetalle(pagoId) {
        window.location.href = `/pagos/${pagoId}`;
    }
</script>
@endpush
@endsection

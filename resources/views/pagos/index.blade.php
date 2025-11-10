@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Gestión de Pagos</h3>
                    <div>
                        <a href="{{ route('pagos.pendientes') }}" class="btn btn-warning">
                            <i class="fas fa-clock"></i> Pagos Pendientes
                        </a>
                        <a href="{{ route('pagos.reporte') }}" class="btn btn-info">
                            <i class="fas fa-chart-bar"></i> Reporte
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Cliente</th>
                                    <th>Concepto</th>
                                    <th>Monto</th>
                                    <th>Método</th>
                                    <th>Fecha</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pagos as $pago)
                                <tr>
                                    <td>{{ $pago->id }}</td>
                                    <td>{{ $pago->nombre_cliente }}</td>
                                    <td>{{ $pago->deuda->concepto ?? 'N/A' }}</td>
                                    <td>₡{{ number_format($pago->monto, 2) }}</td>
                                    <td>
                                        @if($pago->tipo_pago == 'efectivo')
                                            <span class="badge badge-success">💵 Efectivo</span>
                                        @elseif($pago->tipo_pago == 'transferencia_bancaria')
                                            <span class="badge badge-primary">🏦 Transferencia</span>
                                        @elseif($pago->tipo_pago == 'qr')
                                            <span class="badge badge-info">📱 QR/SINPE</span>
                                        @endif
                                    </td>
                                    <td>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($pago->estado == 'pendiente')
                                            <span class="badge badge-warning">Pendiente</span>
                                        @elseif($pago->estado == 'verificado')
                                            <span class="badge badge-success">Verificado</span>
                                        @elseif($pago->estado == 'rechazado')
                                            <span class="badge badge-danger">Rechazado</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('pagos.show', $pago->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                        
                                        @if($pago->estado == 'pendiente')
                                            <button class="btn btn-sm btn-success" onclick="verificarPago({{ $pago->id }}, 'aprobar')">
                                                <i class="fas fa-check"></i> Aprobar
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="verificarPago({{ $pago->id }}, 'rechazar')">
                                                <i class="fas fa-times"></i> Rechazar
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    {{ $pagos->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para verificar pago -->
<div class="modal fade" id="modalVerificar" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verificar Pago</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formVerificar">
                    <input type="hidden" id="pago_id" name="pago_id">
                    <input type="hidden" id="accion" name="accion">
                    
                    <div class="alert" id="alertVerificar">
                        <p id="mensajeVerificar"></p>
                    </div>
                    
                    <div class="form-group">
                        <label>Observaciones:</label>
                        <textarea name="observaciones" class="form-control" rows="3" placeholder="Comentarios sobre la verificación"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarVerificacion()">Confirmar</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function verificarPago(pagoId, accion) {
    document.getElementById('pago_id').value = pagoId;
    document.getElementById('accion').value = accion;
    
    const alert = document.getElementById('alertVerificar');
    const mensaje = document.getElementById('mensajeVerificar');
    
    if (accion === 'aprobar') {
        alert.className = 'alert alert-success';
        mensaje.textContent = '¿Está seguro de que desea APROBAR este pago?';
    } else {
        alert.className = 'alert alert-danger';
        mensaje.textContent = '¿Está seguro de que desea RECHAZAR este pago?';
    }
    
    $('#modalVerificar').modal('show');
}

function confirmarVerificacion() {
    const formData = new FormData(document.getElementById('formVerificar'));
    const pagoId = formData.get('pago_id');
    
    fetch(`/pagos/${pagoId}/verificar`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            $('#modalVerificar').modal('hide');
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al verificar el pago');
    });
}
</script>
@endsection

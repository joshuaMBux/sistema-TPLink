@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Gestión de Deudas</h3>
                    <a href="{{ route('deudas.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nueva Deuda
                    </a>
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
                                    <th>Fecha Vencimiento</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deudas as $deuda)
                                <tr>
                                    <td>{{ $deuda->id }}</td>
                                    <td>{{ $deuda->nombre_cliente }}</td>
                                    <td>{{ $deuda->concepto }}</td>
                                    <td>Bs {{ number_format($deuda->monto, 2) }}</td>
                                    <td>{{ $deuda->fecha_vencimiento->format('d/m/Y') }}</td>
                                    <td>
                                        @if($deuda->estado == 'pendiente')
                                            <span class="badge badge-warning">Pendiente</span>
                                        @elseif($deuda->estado == 'pagada')
                                            <span class="badge badge-success">Pagada</span>
                                        @elseif($deuda->estado == 'vencida')
                                            <span class="badge badge-danger">Vencida</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('deudas.show', $deuda->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> Ver
                                        </a>
                                        @if($deuda->estado == 'pendiente')
                                            <button class="btn btn-sm btn-success" onclick="mostrarModalPago({{ $deuda->id }})">
                                                <i class="fas fa-dollar-sign"></i> Pagar
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    {{ $deudas->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Procesar Pago -->
<div class="modal fade" id="modalPago" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Procesar Pago</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formPago">
                    <input type="hidden" id="deuda_id" name="deuda_id">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Cliente:</label>
                                <input type="text" id="cliente_nombre" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Concepto:</label>
                                <input type="text" id="concepto" class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Monto a Pagar (Bs):</label>
                                <input type="number" id="monto" name="monto" class="form-control" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Método de Pago:</label>
                                <select id="tipo_pago" name="tipo_pago" class="form-control" required>
                                    <option value="">Seleccione un método</option>
                                    <option value="efectivo">💵 Efectivo (Bs)</option>
                                    <option value="transferencia_bancaria">🏦 Transferencia Bancaria (Bs)</option>
                                    <option value="qr">📱 Código QR (Bs)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Campos adicionales para transferencia bancaria -->
                    <div id="campos_transferencia" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Banco:</label>
                                    <select name="banco" class="form-control">
                                        <option value="">Seleccione banco</option>
                                        <option value="banco_nacional">Banco Nacional</option>
                                        <option value="banco_popular">Banco Popular</option>
                                        <option value="bac">BAC San José</option>
                                        <option value="banco_costa_rica">Banco de Costa Rica</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Número de Referencia:</label>
                                    <input type="text" name="numero_referencia" class="form-control" placeholder="Número de transferencia">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Comprobante:</label>
                            <input type="file" name="comprobante" class="form-control-file" accept="image/*,application/pdf">
                            <small class="form-text text-muted">Suba el comprobante de transferencia (JPG, PNG, PDF)</small>
                        </div>
                    </div>
                    
                    <!-- Información para QR -->
                    <div id="info_qr" style="display: none;">
                        <div class="alert alert-info">
                            <h6><i class="fas fa-qrcode"></i> Información para pago QR:</h6>
                            <p><strong>Teléfono SINPE:</strong> 8888-8888</p>
                            <p><strong>Nombre:</strong> Internet Services CR</p>
                            <p>Después de realizar el pago, ingrese el número de referencia del SINPE.</p>
                        </div>
                        <div class="form-group">
                            <label>Número de Referencia SINPE:</label>
                            <input type="text" name="numero_referencia_qr" class="form-control" placeholder="Número de referencia SINPE">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Observaciones:</label>
                        <textarea name="observaciones" class="form-control" rows="3" placeholder="Observaciones adicionales"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="procesarPago()">
                    <i class="fas fa-check"></i> Procesar Pago
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
let deudaActual = null;

function mostrarModalPago(deudaId) {
    // Obtener información de la deuda
    fetch(`/deudas/${deudaId}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                throw new Error(data.message || 'Error desconocido');
            }
            
            deudaActual = data.deuda;
            
            // Llenar el formulario
            document.getElementById('deuda_id').value = deudaActual.id;
            document.getElementById('cliente_nombre').value = deudaActual.nombre_cliente;
            document.getElementById('concepto').value = deudaActual.concepto;
            document.getElementById('monto').value = deudaActual.monto;
            
            // Mostrar modal
            $('#modalPago').modal('show');
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al obtener información de la deuda: ' + error.message);
        });
}

// Manejar cambio de método de pago
document.getElementById('tipo_pago').addEventListener('change', function() {
    const metodo = this.value;
    
    // Ocultar todos los campos adicionales
    document.getElementById('campos_transferencia').style.display = 'none';
    document.getElementById('info_qr').style.display = 'none';
    
    // Mostrar campos específicos según el método
    if (metodo === 'transferencia') {
        document.getElementById('campos_transferencia').style.display = 'block';
    } else if (metodo === 'qr') {
        document.getElementById('info_qr').style.display = 'block';
    }
});

function procesarPago() {
    const formData = new FormData(document.getElementById('formPago'));
    
    // Validar campos requeridos
    const tipoSimpago = formData.get('tipo_pago');
    if (!tipoSimpago) {
        alert('Por favor seleccione un método de pago');
        return;
    }
    
    if (!formData.get('monto')) {
        alert('Por favor ingrese el monto');
        return;
    }
    
    // Agregar token CSRF al FormData
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    formData.append('_token', csrfToken);
    
    // Mostrar indicador de carga
    const btnProcesar = document.querySelector('[onclick="procesarPago()"]');
    const textoOriginal = btnProcesar.innerHTML;
    btnProcesar.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';
    btnProcesar.disabled = true;
    
    // Enviar datos
    fetch('/pagos/procesar', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert('¡Pago registrado exitosamente!');
            
            // Cerrar modal y recargar página
            $('#modalPago').modal('hide');
            location.reload();
        } else {
            alert('Error al procesar el pago: ' + (data.message || data.error || 'Error desconocido'));
        }
    })
    .catch(error => {
        console.error('Error completo:', error);
        alert('Error al procesar el pago: ' + error.message);
    })
    .finally(() => {
        // Restaurar botón
        btnProcesar.innerHTML = textoOriginal;
        btnProcesar.disabled = false;
    });
}
</script>
@endsection

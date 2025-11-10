<div class="row">
    <div class="col-md-6">
        <h6 class="text-muted">Información del Pago</h6>
        <table class="table table-sm">
            <tr>
                <th width="40%">ID de Pago:</th>
                <td><span class="badge bg-secondary">#{{ $pago->id }}</span></td>
            </tr>
            <tr>
                <th>Fecha de Pago:</th>
                <td>{{ $pago->fecha_pago->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <th>Monto:</th>
                <td><strong class="text-success">${{ number_format($pago->monto, 2) }}</strong></td>
            </tr>
            <tr>
                <th>Método de Pago:</th>
                <td>
                    <i class="fas fa-{{ 
                        $pago->metodo_pago == 'efectivo' ? 'money-bill' : 
                        ($pago->metodo_pago == 'transferencia' ? 'exchange-alt' : 
                        ($pago->metodo_pago == 'tarjeta' ? 'credit-card' : 'qr-code'))
                    }} me-1"></i>
                    {{ ucfirst($pago->metodo_pago) }}
                </td>
            </tr>
            <tr>
                <th>Estado:</th>
                <td>
                    <span class="badge bg-{{ 
                        $pago->estado == 'verificado' ? 'success' : 
                        ($pago->estado == 'pendiente' ? 'warning' : 'danger') 
                    }}">
                        {{ ucfirst($pago->estado) }}
                    </span>
                </td>
            </tr>
            @if($pago->numero_referencia)
            <tr>
                <th>Referencia:</th>
                <td>{{ $pago->numero_referencia }}</td>
            </tr>
            @endif
            @if($pago->banco)
            <tr>
                <th>Banco:</th>
                <td>{{ $pago->banco }}</td>
            </tr>
            @endif
        </table>
    </div>
    
    <div class="col-md-6">
        <h6 class="text-muted">Información del Cliente</h6>
        <table class="table table-sm">
            @if($pago->deuda && $pago->deuda->contrato && $pago->deuda->contrato->cliente)
            <tr>
                <th width="40%">Cliente:</th>
                <td>{{ $pago->deuda->contrato->cliente->nombre }} {{ $pago->deuda->contrato->cliente->apellido }}</td>
            </tr>
            <tr>
                <th>CI/NIT:</th>
                <td>{{ $pago->deuda->contrato->cliente->ci ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Teléfono:</th>
                <td>{{ $pago->deuda->contrato->cliente->telefono ?? 'N/A' }}</td>
            </tr>
            @endif
            @if($pago->deuda && $pago->deuda->contrato)
            <tr>
                <th>Contrato:</th>
                <td><span class="badge bg-info">#{{ $pago->deuda->contrato->numero_contrato }}</span></td>
            </tr>
            @endif
            @if($pago->deuda)
            <tr>
                <th>Concepto:</th>
                <td>{{ $pago->deuda->concepto }}</td>
            </tr>
            @endif
        </table>
    </div>
</div>

@if($pago->observaciones)
<div class="row mt-3">
    <div class="col-12">
        <h6 class="text-muted">Observaciones</h6>
        <p class="border rounded p-2 bg-light">{{ $pago->observaciones }}</p>
    </div>
</div>
@endif

@if($pago->usuario)
<div class="row mt-3">
    <div class="col-12">
        <small class="text-muted">
            <i class="fas fa-user me-1"></i>Registrado por: {{ $pago->usuario->name }}
            @if($pago->fecha_verificacion)
                | <i class="fas fa-check me-1"></i>Verificado: {{ $pago->fecha_verificacion->format('d/m/Y H:i') }}
            @endif
        </small>
    </div>
</div>
@endif

<div class="row mt-4">
    <div class="col-12 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <a href="{{ route('finanzas.pagos.recibo', $pago->id) }}" class="btn btn-primary" target="_blank">
            <i class="fas fa-print me-1"></i>Imprimir Recibo
        </a>
    </div>
</div>

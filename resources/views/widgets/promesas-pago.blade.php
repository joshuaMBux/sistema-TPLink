<!-- Widget Promesas de Pago -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-warning text-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0">
            <i class="fas fa-handshake me-2"></i>Promesas de Pago
        </h6>
        <a href="{{ route('finanzas.promesas-pago') }}" class="btn btn-light btn-sm">
            <i class="fas fa-eye me-1"></i>Ver todas
        </a>
    </div>
    <div class="card-body p-0">
        @php
            $promesasVencidas = App\Models\PromesaPago::where('estado', 'pendiente')
                ->where('fecha_promesa', '<', now())
                ->with('cliente')
                ->orderBy('fecha_promesa', 'asc')
                ->limit(5)
                ->get();
            
            $promesasHoy = App\Models\PromesaPago::where('estado', 'pendiente')
                ->whereDate('fecha_promesa', now())
                ->with('cliente')
                ->get();
        @endphp

        <!-- Resumen rápido -->
        <div class="p-3 border-bottom bg-light">
            <div class="row text-center">
                <div class="col-4">
                    <small class="text-muted d-block">Vencidas</small>
                    <strong class="text-danger">{{ $promesasVencidas->count() }}</strong>
                </div>
                <div class="col-4">
                    <small class="text-muted d-block">Hoy</small>
                    <strong class="text-warning">{{ $promesasHoy->count() }}</strong>
                </div>
                <div class="col-4">
                    <small class="text-muted d-block">Pendientes</small>
                    <strong class="text-info">{{ App\Models\PromesaPago::where('estado', 'pendiente')->count() }}</strong>
                </div>
            </div>
        </div>

        <!-- Lista de promesas críticas -->
        @if($promesasVencidas->count() > 0 || $promesasHoy->count() > 0)
            <div class="list-group list-group-flush">
                @foreach($promesasHoy as $promesa)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <div>
                            <div class="fw-bold text-warning">{{ $promesa->cliente->nombre }} {{ $promesa->cliente->apellido }}</div>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>Promesa para HOY - ${{ number_format($promesa->monto_prometido, 2) }}
                            </small>
                        </div>
                        <span class="badge bg-warning">HOY</span>
                    </div>
                @endforeach
                
                @foreach($promesasVencidas->take(3) as $promesa)
                    <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                        <div>
                            <div class="fw-bold text-danger">{{ $promesa->cliente->nombre }} {{ $promesa->cliente->apellido }}</div>
                            <small class="text-muted">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Vencida {{ now()->diffInDays($promesa->fecha_promesa) }} días - ${{ number_format($promesa->monto_prometido, 2) }}
                            </small>
                        </div>
                        <span class="badge bg-danger">VENCIDA</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <p class="text-muted mb-0">No hay promesas críticas</p>
            </div>
        @endif

        <!-- Acciones rápidas -->
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#nuevaPromesaQuickModal">
                    <i class="fas fa-plus me-1"></i>Nueva
                </button>
                <a href="{{ route('finanzas.promesas-pago') }}?estado=pendiente" class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-list me-1"></i>Pendientes
                </a>
                <a href="{{ route('finanzas.promesas-pago') }}?fecha_hasta={{ now()->format('Y-m-d') }}&estado=pendiente" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-exclamation-triangle me-1"></i>Vencidas
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal rápido para nueva promesa -->
<div class="modal fade" id="nuevaPromesaQuickModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('finanzas.promesas-pago.store') }}">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h6 class="modal-title">
                        <i class="fas fa-handshake me-2"></i>Nueva Promesa Rápida
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="cliente_id_quick" class="form-label">Cliente *</label>
                        <select name="cliente_id" id="cliente_id_quick" class="form-select" required>
                            <option value="">Seleccionar...</option>
                            @foreach(App\Models\Cliente::all() as $cliente)
                                <option value="{{ $cliente->id }}">{{ $cliente->nombre }} {{ $cliente->apellido }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="fecha_promesa_quick" class="form-label">Fecha *</label>
                                <input type="date" name="fecha_promesa" id="fecha_promesa_quick" class="form-control" required min="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label for="monto_prometido_quick" class="form-label">Monto *</label>
                                <input type="number" step="0.01" name="monto_prometido" id="monto_prometido_quick" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="observaciones_quick" class="form-label">Observaciones</label>
                        <textarea name="observaciones" id="observaciones_quick" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

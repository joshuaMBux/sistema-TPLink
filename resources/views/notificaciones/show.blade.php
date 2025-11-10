@extends('layouts.app')

@section('title', 'Detalle de Notificación')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex justify-content-between align-items-center">
                <h4 class="page-title">Detalle de Notificación #{{ $notificacion->id }}</h4>
                <div>
                    <a href="{{ route('notificaciones.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    @php
                        $num = preg_replace('/[^0-9]/', '', $notificacion->destinatario);
                        if (!str_starts_with($num, '591')) { $num = '591' . $num; }
                        $waUrl = 'https://wa.me/' . $num . '?text=' . urlencode($notificacion->mensaje);
                    @endphp
                    <a href="{{ $waUrl }}" class="btn btn-outline-success" target="_blank">
                        <i class="fab fa-whatsapp"></i> Abrir en WhatsApp
                    </a>
                    @if($notificacion->estado === 'pendiente')
                        <button class="btn btn-success" onclick="enviarNotificacion({{ $notificacion->id }})">
                            <i class="fas fa-paper-plane"></i> Enviar
                        </button>
                        <button class="btn btn-danger" onclick="cancelarNotificacion({{ $notificacion->id }})">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                    @elseif($notificacion->estado === 'fallido')
                        <button class="btn btn-warning" onclick="enviarNotificacion({{ $notificacion->id }})">
                            <i class="fas fa-redo"></i> Reintentar
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">Información principal</div>
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <strong>Cliente:</strong>
                            <div>{{ $notificacion->cliente->nombre ?? 'N/A' }}</div>
                        </div>
                        <div class="col-md-6">
                            <strong>Teléfono:</strong>
                            <div>{{ $notificacion->destinatario }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Tipo:</strong>
                            <div>
                                <span class="badge bg-secondary">{{ \App\Models\Notificacion::TIPOS[$notificacion->tipo] ?? $notificacion->tipo }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <strong>Canal:</strong>
                            <div>
                                <span class="badge bg-info">{{ \App\Models\Notificacion::CANALES[$notificacion->canal] ?? $notificacion->canal }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <strong>Prioridad:</strong>
                            <div>
                                @php
                                    $prioridadClass = match($notificacion->prioridad) {
                                        'urgente' => 'bg-danger',
                                        'alta' => 'bg-warning',
                                        'normal' => 'bg-info',
                                        'baja' => 'bg-secondary',
                                        default => 'bg-light'
                                    };
                                @endphp
                                <span class="badge {{ $prioridadClass }}">{{ \App\Models\Notificacion::PRIORIDADES[$notificacion->prioridad] ?? $notificacion->prioridad }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Estado:</strong>
                            <div>
                                @php
                                    $badgeClass = match($notificacion->estado) {
                                        'pendiente' => 'bg-warning',
                                        'enviado' => 'bg-success',
                                        'fallido' => 'bg-danger',
                                        'cancelado' => 'bg-secondary',
                                        default => 'bg-light'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ \App\Models\Notificacion::ESTADOS[$notificacion->estado] ?? $notificacion->estado }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <strong>Intentos:</strong>
                            <div>{{ $notificacion->intentos }}</div>
                        </div>
                        <div class="col-md-4">
                            <strong>Enviado en:</strong>
                            <div>{{ $notificacion->enviado_at ? $notificacion->enviado_at->format('d/m/Y H:i') : '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Mensaje</div>
                <div class="card-body">
                    <h5 class="mb-2">{{ $notificacion->titulo }}</h5>
                    <pre class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $notificacion->mensaje }}</pre>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">Datos adicionales</div>
                <div class="card-body">
                    @if(is_array($notificacion->datos_adicionales) && count($notificacion->datos_adicionales))
                        <ul class="list-group list-group-flush">
                            @foreach($notificacion->datos_adicionales as $k => $v)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span class="text-muted">{{ \Illuminate\Support\Str::title(str_replace('_', ' ', $k)) }}</span>
                                    <span>{{ is_array($v) ? json_encode($v) : (string) $v }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <span class="text-muted">Sin datos adicionales</span>
                    @endif
                </div>
            </div>

            @if($notificacion->error_mensaje)
            <div class="card">
                <div class="card-header text-danger"><i class="fas fa-triangle-exclamation me-1"></i> Último error</div>
                <div class="card-body">
                    <pre class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $notificacion->error_mensaje }}</pre>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function enviarNotificacion(id) {
    if (confirm('¿Enviar esta notificación?')) {
        fetch(`/notificaciones/${id}/enviar`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                alert('Notificación enviada');
                location.reload();
            } else {
                alert('Error: ' + d.message);
            }
        })
        .catch(e => {
            console.error(e);
            alert('Error al enviar notificación');
        });
    }
}

function cancelarNotificacion(id) {
    if (confirm('¿Cancelar esta notificación?')) {
        fetch(`/notificaciones/${id}/cancelar`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(d => {
            if (d.success) {
                alert('Notificación cancelada');
                window.location.href = '{{ route('notificaciones.index') }}';
            } else {
                alert('Error: ' + d.message);
            }
        })
        .catch(e => {
            console.error(e);
            alert('Error al cancelar notificación');
        });
    }
}
</script>
@endsection

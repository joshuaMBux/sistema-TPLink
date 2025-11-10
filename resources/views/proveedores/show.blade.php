@extends('layouts.app')

@section('title', 'Proveedor: ' . $proveedor->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="page-title">{{ $proveedor->nombre }}</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('proveedores.index') }}">Proveedores</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $proveedor->nombre }}</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                        <a href="{{ route('proveedores.edit', $proveedor->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Información Principal -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Información General</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Nombre/Empresa:</th>
                                    <td>{{ $proveedor->nombre }}</td>
                                </tr>
                                @if($proveedor->razon_social)
                                    <tr>
                                        <th>Razón Social:</th>
                                        <td>{{ $proveedor->razon_social }}</td>
                                    </tr>
                                @endif
                                @if($proveedor->nit)
                                    <tr>
                                        <th>NIT:</th>
                                        <td>{{ $proveedor->nit }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <th>Tipo:</th>
                                    <td>
                                        <span class="badge bg-secondary">{{ ucfirst($proveedor->tipo ?? 'No especificado') }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Estado:</th>
                                    <td>
                                        @if($proveedor->activo)
                                            <span class="badge bg-success">Activo</span>
                                        @else
                                            <span class="badge bg-secondary">Inactivo</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">Contacto Principal:</th>
                                    <td>{{ $proveedor->contacto_principal ?? 'No especificado' }}</td>
                                </tr>
                                <tr>
                                    <th>Teléfono:</th>
                                    <td>
                                        @if($proveedor->telefono)
                                            <a href="tel:{{ $proveedor->telefono }}">{{ $proveedor->telefono }}</a>
                                        @else
                                            No especificado
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>
                                        @if($proveedor->email)
                                            <a href="mailto:{{ $proveedor->email }}">{{ $proveedor->email }}</a>
                                        @else
                                            No especificado
                                        @endif
                                    </td>
                                </tr>
                                @if($proveedor->sitio_web)
                                    <tr>
                                        <th>Sitio Web:</th>
                                        <td>
                                            <a href="{{ $proveedor->sitio_web }}" target="_blank">{{ $proveedor->sitio_web }}</a>
                                        </td>
                                    </tr>
                                @endif
                                @if($proveedor->calificacion)
                                    <tr>
                                        <th>Calificación:</th>
                                        <td>
                                            @for($i = 1; $i <= 5; $i++)
                                                @if($i <= $proveedor->calificacion)
                                                    <span class="text-warning">⭐</span>
                                                @else
                                                    <span class="text-muted">☆</span>
                                                @endif
                                            @endfor
                                            ({{ $proveedor->calificacion }}/5)
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    @if($proveedor->direccion || $proveedor->ciudad)
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6>Dirección:</h6>
                                <p>
                                    @if($proveedor->direccion)
                                        {{ $proveedor->direccion }}<br>
                                    @endif
                                    @if($proveedor->ciudad)
                                        {{ $proveedor->ciudad }}
                                    @endif
                                    @if($proveedor->pais)
                                        , {{ $proveedor->pais }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif

                    @if($proveedor->notas)
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6>Notas:</h6>
                                <p>{{ $proveedor->notas }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Panel Lateral -->
        <div class="col-md-4">
            <!-- Estadísticas -->
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="card-title mb-0">Estadísticas</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-2">
                            <div class="bg-light p-2 rounded">
                                <h5 class="mb-1">{{ $proveedor->productos_count ?? 0 }}</h5>
                                <small class="text-muted">Productos</small>
                            </div>
                        </div>
                        {{-- TODO: Implementar módulo de compras
                        <div class="col-12 mb-2">
                            <div class="bg-light p-2 rounded">
                                <h5 class="mb-1">{{ $proveedor->compras_count ?? 0 }}</h5>
                                <small class="text-muted">Compras</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="bg-light p-2 rounded">
                                <h5 class="mb-1">${{ number_format($proveedor->total_compras ?? 0, 2) }}</h5>
                                <small class="text-muted">Total Compras</small>
                            </div>
                        </div>
                        --}}
                    </div>
                </div>
            </div>

            <!-- Información de Registro -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">Información de Registro</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <th>Registrado:</th>
                            <td>{{ $proveedor->created_at->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Última actualización:</th>
                            <td>{{ $proveedor->updated_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>ID del sistema:</th>
                            <td><code>{{ $proveedor->id }}</code></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- TODO: Implementar módulo de compras
    <!-- Historial de Compras -->
    @if($proveedor->compras && $proveedor->compras->count() > 0)
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Historial de Compras</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Fecha</th>
                                        <th>Descripción</th>
                                        <th>Cantidad</th>
                                        <th>Precio Unitario</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($proveedor->compras->take(10) as $compra)
                                        <tr>
                                            <td>{{ $compra->fecha_compra->format('d/m/Y') }}</td>
                                            <td>{{ $compra->descripcion }}</td>
                                            <td>{{ $compra->cantidad }}</td>
                                            <td>${{ number_format($compra->precio_unitario, 2) }}</td>
                                            <td><strong>${{ number_format($compra->total, 2) }}</strong></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($proveedor->compras->count() > 10)
                            <div class="text-center">
                                <small class="text-muted">Mostrando las últimas 10 compras de {{ $proveedor->compras->count() }} totales</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
    --}}
</div>
@endsection

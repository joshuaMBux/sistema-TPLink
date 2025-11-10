@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h3 mb-0">Inventario de Productos</h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('inventario.alertas') }}" class="btn btn-warning">
                        <i class="fas fa-exclamation-triangle"></i> Alertas de Stock
                    </a>
                    <a href="{{ route('inventario.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Producto
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y búsqueda -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('inventario.index') }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="search" class="form-label">Buscar producto</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="{{ request('search') }}" placeholder="Nombre, código o descripción">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="categoria" class="form-label">Categoría</label>
                                    <select class="form-select" id="categoria" name="categoria">
                                        <option value="">Todas las categorías</option>
                                        <option value="Routers" {{ request('categoria') == 'Routers' ? 'selected' : '' }}>Routers</option>
                                        <option value="Switches" {{ request('categoria') == 'Switches' ? 'selected' : '' }}>Switches</option>
                                        <option value="Access Points" {{ request('categoria') == 'Access Points' ? 'selected' : '' }}>Access Points</option>
                                        <option value="Adaptadores" {{ request('categoria') == 'Adaptadores' ? 'selected' : '' }}>Adaptadores</option>
                                        <option value="Cables" {{ request('categoria') == 'Cables' ? 'selected' : '' }}>Cables</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="estado" class="form-label">Estado</label>
                                    <select class="form-select" id="estado" name="estado">
                                        <option value="">Todos los estados</option>
                                        <option value="1" {{ request('estado') == '1' ? 'selected' : '' }}>Activo</option>
                                        <option value="0" {{ request('estado') == '0' ? 'selected' : '' }}>Inactivo</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        <a href="{{ route('inventario.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Estadísticas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Total Productos</h5>
                            <h2 class="mb-0">{{ $productos->total() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-boxes fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Stock Disponible</h5>
                            <h2 class="mb-0">{{ $productos->sum('stock_actual') }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-warehouse fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Stock Bajo</h5>
                            <h2 class="mb-0">{{ $productos->where('stock_actual', '<=', 'stock_minimo')->count() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-exclamation-triangle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Valor Inventario</h5>
                            <h2 class="mb-0">Bs. {{ number_format($productos->sum(function($p) { return $p->precio_compra * $p->stock_actual; }), 2) }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de productos -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th>Marca/Modelo</th>
                                    <th>Stock Actual</th>
                                    <th>Stock Mínimo</th>
                                    <th>Precio Compra</th>
                                    <th>Precio Venta</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($productos as $producto)
                                    <tr>
                                        <td>
                                            <strong>{{ $producto->codigo }}</strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $producto->nombre }}</strong>
                                                @if($producto->descripcion)
                                                    <br><small class="text-muted">{{ Str::limit($producto->descripcion, 50) }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $producto->categoria }}</span>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>{{ $producto->marca }}</strong>
                                                @if($producto->modelo)
                                                    <br><small class="text-muted">{{ $producto->modelo }}</small>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="badge {{ $producto->stock_actual <= $producto->stock_minimo ? 'bg-danger' : 'bg-success' }}">
                                                    {{ $producto->stock_actual }}
                                                </span>
                                                <span class="ms-2 text-muted">{{ $producto->unidad_medida }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-warning">{{ $producto->stock_minimo }}</span>
                                        </td>
                                        <td>
                                            <strong>Bs. {{ number_format($producto->precio_compra, 2) }}</strong>
                                        </td>
                                        <td>
                                            <strong>Bs. {{ number_format($producto->precio_venta, 2) }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge {{ $producto->estado ? 'bg-success' : 'bg-danger' }}">
                                                {{ $producto->estado ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="{{ route('inventario.show', $producto) }}">
                                                        <i class="fas fa-eye"></i> Ver
                                                    </a></li>
                                                    <li><a class="dropdown-item" href="{{ route('inventario.edit', $producto) }}">
                                                        <i class="fas fa-edit"></i> Editar
                                                    </a></li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <form action="{{ route('inventario.destroy', $producto) }}" method="POST" 
                                                              onsubmit="return confirm('¿Estás seguro de que quieres eliminar este producto?')"
                                                              style="display: inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger" style="border: none; background: none; width: 100%; text-align: left;">
                                                                <i class="fas fa-trash"></i> Eliminar
                                                            </button>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-box-open fa-3x mb-3"></i>
                                                <p>No hay productos registrados</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="d-flex justify-content-center">
                        {{ $productos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

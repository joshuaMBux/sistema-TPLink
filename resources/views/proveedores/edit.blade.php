@extends('layouts.app')

@section('title', 'Editar Proveedor: ' . $proveedor->nombre)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="page-title">Editar Proveedor</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('proveedores.index') }}">Proveedores</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('proveedores.show', $proveedor) }}">{{ $proveedor->nombre }}</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Editar</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('proveedores.show', $proveedor) }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Información del Proveedor</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('proveedores.update', $proveedor) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre/Empresa <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" name="nombre" value="{{ old('nombre', $proveedor->nombre) }}" required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="razon_social" class="form-label">Razón Social</label>
                                    <input type="text" class="form-control @error('razon_social') is-invalid @enderror" 
                                           id="razon_social" name="razon_social" value="{{ old('razon_social', $proveedor->razon_social) }}">
                                    @error('razon_social')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nit" class="form-label">NIT</label>
                                    <input type="text" class="form-control @error('nit') is-invalid @enderror" 
                                           id="nit" name="nit" value="{{ old('nit', $proveedor->nit) }}">
                                    @error('nit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tipo" class="form-label">Tipo de Proveedor <span class="text-danger">*</span></label>
                                    <select class="form-select @error('tipo') is-invalid @enderror" id="tipo" name="tipo" required>
                                        <option value="">Seleccionar tipo...</option>
                                        <option value="equipos" {{ old('tipo', $proveedor->tipo) === 'equipos' ? 'selected' : '' }}>Equipos</option>
                                        <option value="servicios" {{ old('tipo', $proveedor->tipo) === 'servicios' ? 'selected' : '' }}>Servicios</option>
                                        <option value="materiales" {{ old('tipo', $proveedor->tipo) === 'materiales' ? 'selected' : '' }}>Materiales</option>
                                        <option value="otros" {{ old('tipo', $proveedor->tipo) === 'otros' ? 'selected' : '' }}>Otros</option>
                                    </select>
                                    @error('tipo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contacto_principal" class="form-label">Contacto Principal <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('contacto_principal') is-invalid @enderror" 
                                           id="contacto_principal" name="contacto_principal" value="{{ old('contacto_principal', $proveedor->contacto_principal) }}" required>
                                    @error('contacto_principal')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telefono" class="form-label">Teléfono <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                           id="telefono" name="telefono" value="{{ old('telefono', $proveedor->telefono) }}" required>
                                    @error('telefono')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $proveedor->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sitio_web" class="form-label">Sitio Web</label>
                                    <input type="url" class="form-control @error('sitio_web') is-invalid @enderror" 
                                           id="sitio_web" name="sitio_web" value="{{ old('sitio_web', $proveedor->sitio_web) }}" placeholder="https://ejemplo.com">
                                    @error('sitio_web')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="direccion" class="form-label">Dirección <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('direccion') is-invalid @enderror" 
                                              id="direccion" name="direccion" rows="3" required>{{ old('direccion', $proveedor->direccion) }}</textarea>
                                    @error('direccion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ciudad" class="form-label">Ciudad <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('ciudad') is-invalid @enderror" 
                                           id="ciudad" name="ciudad" value="{{ old('ciudad', $proveedor->ciudad) }}" required>
                                    @error('ciudad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="pais" class="form-label">País</label>
                                    <input type="text" class="form-control @error('pais') is-invalid @enderror" 
                                           id="pais" name="pais" value="{{ old('pais', $proveedor->pais) }}">
                                    @error('pais')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="calificacion" class="form-label">Calificación</label>
                                    <select class="form-select @error('calificacion') is-invalid @enderror" id="calificacion" name="calificacion">
                                        <option value="">Sin calificación</option>
                                        <option value="1" {{ old('calificacion', $proveedor->calificacion) == '1' ? 'selected' : '' }}>⭐ 1 - Muy Malo</option>
                                        <option value="2" {{ old('calificacion', $proveedor->calificacion) == '2' ? 'selected' : '' }}>⭐⭐ 2 - Malo</option>
                                        <option value="3" {{ old('calificacion', $proveedor->calificacion) == '3' ? 'selected' : '' }}>⭐⭐⭐ 3 - Regular</option>
                                        <option value="4" {{ old('calificacion', $proveedor->calificacion) == '4' ? 'selected' : '' }}>⭐⭐⭐⭐ 4 - Bueno</option>
                                        <option value="5" {{ old('calificacion', $proveedor->calificacion) == '5' ? 'selected' : '' }}>⭐⭐⭐⭐⭐ 5 - Excelente</option>
                                    </select>
                                    @error('calificacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1" {{ old('activo', $proveedor->activo) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="activo">
                                            Proveedor Activo
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="notas" class="form-label">Notas Adicionales</label>
                                    <textarea class="form-control" id="notas" name="notas" rows="3" 
                                              placeholder="Información adicional sobre el proveedor...">{{ old('notas', $proveedor->notas) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 text-end">
                                <a href="{{ route('proveedores.show', $proveedor) }}" class="btn btn-secondary me-2">Cancelar</a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Actualizar Proveedor
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

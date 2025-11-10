@extends('layouts.app')

@section('title', 'Nuevo Cliente')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">
                        <i class="fas fa-user-plus"></i> Nuevo Cliente
                    </h3>
                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('clientes.store') }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="apellido" class="form-label">Apellido <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('apellido') is-invalid @enderror" 
                                           id="apellido" name="apellido" value="{{ old('apellido') }}" required>
                                    @error('apellido')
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
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telefono" class="form-label">Teléfono <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('telefono') is-invalid @enderror" 
                                           id="telefono" name="telefono" value="{{ old('telefono') }}" required>
                                    @error('telefono')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="documento_identidad" class="form-label">Documento de Identidad <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('documento_identidad') is-invalid @enderror" 
                                           id="documento_identidad" name="documento_identidad" value="{{ old('documento_identidad') }}" required>
                                    @error('documento_identidad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tipo_cliente" class="form-label">Tipo de Cliente <span class="text-danger">*</span></label>
                                    <select class="form-control @error('tipo_cliente') is-invalid @enderror" 
                                            id="tipo_cliente" name="tipo_cliente" required>
                                        <option value="">Seleccionar tipo</option>
                                        <option value="individual" {{ old('tipo_cliente') == 'individual' ? 'selected' : '' }}>Individual</option>
                                        <option value="empresa" {{ old('tipo_cliente') == 'empresa' ? 'selected' : '' }}>Empresa</option>
                                    </select>
                                    @error('tipo_cliente')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row" id="empresa_field" style="display: {{ old('tipo_cliente') == 'empresa' ? 'block' : 'none' }};">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="empresa" class="form-label">Nombre de la Empresa</label>
                                    <input type="text" class="form-control @error('empresa') is-invalid @enderror" 
                                           id="empresa" name="empresa" value="{{ old('empresa') }}">
                                    @error('empresa')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="direccion" class="form-label">Dirección <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('direccion') is-invalid @enderror" 
                                              id="direccion" name="direccion" rows="3" required>{{ old('direccion') }}</textarea>
                                    @error('direccion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="ciudad" class="form-label">Ciudad <span class="text-danger">*</span></label>
                                    <select class="form-control @error('ciudad') is-invalid @enderror" 
                                            id="ciudad" name="ciudad" required>
                                        <option value="">Seleccionar ciudad</option>
                                        <option value="La Paz" {{ old('ciudad') == 'La Paz' ? 'selected' : '' }}>La Paz</option>
                                        <option value="Santa Cruz" {{ old('ciudad') == 'Santa Cruz' ? 'selected' : '' }}>Santa Cruz</option>
                                        <option value="Cochabamba" {{ old('ciudad') == 'Cochabamba' ? 'selected' : '' }}>Cochabamba</option>
                                        <option value="Oruro" {{ old('ciudad') == 'Oruro' ? 'selected' : '' }}>Oruro</option>
                                        <option value="Potosí" {{ old('ciudad') == 'Potosí' ? 'selected' : '' }}>Potosí</option>
                                        <option value="Tarija" {{ old('ciudad') == 'Tarija' ? 'selected' : '' }}>Tarija</option>
                                        <option value="Sucre" {{ old('ciudad') == 'Sucre' ? 'selected' : '' }}>Sucre</option>
                                        <option value="Trinidad" {{ old('ciudad') == 'Trinidad' ? 'selected' : '' }}>Trinidad</option>
                                        <option value="Cobija" {{ old('ciudad') == 'Cobija' ? 'selected' : '' }}>Cobija</option>
                                    </select>
                                    @error('ciudad')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="estado" class="form-label">Estado</label>
                                    <select class="form-control @error('estado') is-invalid @enderror" 
                                            id="estado" name="estado">
                                        <option value="1" {{ old('estado', '1') == '1' ? 'selected' : '' }}>Activo</option>
                                        <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>Inactivo</option>
                                    </select>
                                    @error('estado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary me-2">
                                        <i class="fas fa-times"></i> Cancelar
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Guardar Cliente
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tipoClienteSelect = document.getElementById('tipo_cliente');
    const empresaField = document.getElementById('empresa_field');
    
    tipoClienteSelect.addEventListener('change', function() {
        if (this.value === 'empresa') {
            empresaField.style.display = 'block';
        } else {
            empresaField.style.display = 'none';
        }
    });
});
</script>
@endpush

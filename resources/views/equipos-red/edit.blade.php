@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h3 mb-0">Editar Equipo de Red</h2>
                <a href="{{ route('equipos-red.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Volver
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('equipos-red.update', $equipoRed) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">Nombre del Equipo</label>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                           id="nombre" name="nombre" value="{{ old('nombre', $equipoRed->nombre) }}" required>
                                    @error('nombre')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tipo" class="form-label">Tipo de Equipo</label>
                                    <select class="form-select @error('tipo') is-invalid @enderror" 
                                            id="tipo" name="tipo" required>
                                        <option value="">Seleccionar tipo</option>
                                        <option value="router" {{ old('tipo', $equipoRed->tipo) == 'router' ? 'selected' : '' }}>Router</option>
                                        <option value="switch" {{ old('tipo', $equipoRed->tipo) == 'switch' ? 'selected' : '' }}>Switch</option>
                                        <option value="access_point" {{ old('tipo', $equipoRed->tipo) == 'access_point' ? 'selected' : '' }}>Access Point</option>
                                        <option value="modem" {{ old('tipo', $equipoRed->tipo) == 'modem' ? 'selected' : '' }}>Módem</option>
                                        <option value="firewall" {{ old('tipo', $equipoRed->tipo) == 'firewall' ? 'selected' : '' }}>Firewall</option>
                                        <option value="repetidor" {{ old('tipo', $equipoRed->tipo) == 'repetidor' ? 'selected' : '' }}>Repetidor</option>
                                        <option value="antenna" {{ old('tipo', $equipoRed->tipo) == 'antenna' ? 'selected' : '' }}>Antena</option>
                                        <option value="otro" {{ old('tipo', $equipoRed->tipo) == 'otro' ? 'selected' : '' }}>Otro</option>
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
                                    <label for="marca" class="form-label">Marca</label>
                                    <input type="text" class="form-control @error('marca') is-invalid @enderror" 
                                           id="marca" name="marca" value="{{ old('marca', $equipoRed->marca) }}">
                                    @error('marca')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="modelo" class="form-label">Modelo</label>
                                    <input type="text" class="form-control @error('modelo') is-invalid @enderror" 
                                           id="modelo" name="modelo" value="{{ old('modelo', $equipoRed->modelo) }}">
                                    @error('modelo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="direccion_ip" class="form-label">Dirección IP</label>
                                    <input type="text" class="form-control @error('direccion_ip') is-invalid @enderror" 
                                           id="direccion_ip" name="direccion_ip" value="{{ old('direccion_ip', $equipoRed->direccion_ip) }}" 
                                           placeholder="192.168.1.1">
                                    @error('direccion_ip')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="direccion_mac" class="form-label">Dirección MAC</label>
                                    <input type="text" class="form-control @error('direccion_mac') is-invalid @enderror" 
                                           id="direccion_mac" name="direccion_mac" value="{{ old('direccion_mac', $equipoRed->direccion_mac) }}" 
                                           placeholder="00:11:22:33:44:55">
                                    @error('direccion_mac')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="zona_id" class="form-label">Zona</label>
                                    <select class="form-select @error('zona_id') is-invalid @enderror" 
                                            id="zona_id" name="zona_id">
                                        <option value="">Seleccionar zona</option>
                                            @foreach($zonas as $zona)
                                            <option value="{{ $zona->id }}" {{ old('zona_id', $equipoRed->zona_id) == $zona->id ? 'selected' : '' }}>
                                                {{ $zona->nombre }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('zona_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cliente_id" class="form-label">Cliente Asignado</label>
                                    <select class="form-select @error('cliente_id') is-invalid @enderror" 
                                            id="cliente_id" name="cliente_id">
                                        <option value="">Sin asignar</option>
                                            @foreach($clientes as $cliente)
                                            <option value="{{ $cliente->id }}" {{ old('cliente_id', $equipoRed->cliente_id) == $cliente->id ? 'selected' : '' }}>
                                                {{ $cliente->nombre }} {{ $cliente->apellido }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cliente_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="estado" class="form-label">Estado</label>
                                    <select class="form-select @error('estado') is-invalid @enderror" 
                                            id="estado" name="estado" required>
                                        <option value="activo" {{ old('estado', $equipoRed->estado) == 'activo' ? 'selected' : '' }}>Activo</option>
                                        <option value="inactivo" {{ old('estado', $equipoRed->estado) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                        <option value="mantenimiento" {{ old('estado', $equipoRed->estado) == 'mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                                        <option value="dañado" {{ old('estado', $equipoRed->estado) == 'dañado' ? 'selected' : '' }}>Dañado</option>
                                    </select>
                                    @error('estado')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fecha_instalacion" class="form-label">Fecha de Instalación</label>
                                    <input type="date" class="form-control @error('fecha_instalacion') is-invalid @enderror" 
                                           id="fecha_instalacion" name="fecha_instalacion" 
                                           value="{{ old('fecha_instalacion', $equipoRed->fecha_instalacion?->format('Y-m-d')) }}">
                                    @error('fecha_instalacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="ubicacion" class="form-label">Ubicación</label>
                                    <textarea class="form-control @error('ubicacion') is-invalid @enderror" 
                                              id="ubicacion" name="ubicacion" rows="2" 
                                              placeholder="Descripción de la ubicación física del equipo">{{ old('ubicacion', $equipoRed->ubicacion) }}</textarea>
                                    @error('ubicacion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="notas" class="form-label">Notas</label>
                                    <textarea class="form-control @error('notas') is-invalid @enderror" 
                                              id="notas" name="notas" rows="3" 
                                              placeholder="Notas adicionales sobre el equipo">{{ old('notas', $equipoRed->notas) }}</textarea>
                                    @error('notas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('equipos-red.index') }}" class="btn btn-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Actualizar Equipo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

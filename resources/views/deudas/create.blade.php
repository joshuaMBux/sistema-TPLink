@extends('layouts.app')

@section('title', 'Crear Nueva Deuda')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="page-title">Crear Nueva Deuda</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('deudas.index') }}">Deudas</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Crear</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('deudas.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Volver
                        </a>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-plus me-2"></i>Nueva Deuda</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('deudas.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contrato_id" class="form-label">Contrato</label>
                                    <select class="form-select" id="contrato_id" name="contrato_id" required>
                                        <option value="">Seleccionar contrato...</option>
                                        @foreach($contratos as $contrato)
                                            <option value="{{ $contrato->id }}" {{ old('contrato_id') == $contrato->id ? 'selected' : '' }}>
                                                {{ $contrato->cliente->nombre }} {{ $contrato->cliente->apellido }} - {{ $contrato->numero_contrato }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('contrato_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="concepto" class="form-label">Concepto</label>
                                    <input type="text" class="form-control" id="concepto" name="concepto" value="{{ old('concepto') }}" required>
                                    @error('concepto')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="monto" class="form-label">Monto</label>
                                    <input type="number" class="form-control" id="monto" name="monto" step="0.01" min="0" value="{{ old('monto') }}" required>
                                    @error('monto')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fecha_vencimiento" class="form-label">Fecha de Vencimiento</label>
                                    <input type="date" class="form-control" id="fecha_vencimiento" name="fecha_vencimiento" value="{{ old('fecha_vencimiento') }}" required>
                                    @error('fecha_vencimiento')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tipo" class="form-label">Tipo</label>
                                    <select class="form-select" id="tipo" name="tipo" required>
                                        <option value="">Seleccionar tipo...</option>
                                        <option value="mensualidad" {{ old('tipo') == 'mensualidad' ? 'selected' : '' }}>Mensualidad</option>
                                        <option value="instalacion" {{ old('tipo') == 'instalacion' ? 'selected' : '' }}>Instalación</option>
                                        <option value="reconexion" {{ old('tipo') == 'reconexion' ? 'selected' : '' }}>Reconexión</option>
                                        <option value="servicio_adicional" {{ old('tipo') == 'servicio_adicional' ? 'selected' : '' }}>Servicio Adicional</option>
                                        <option value="multa" {{ old('tipo') == 'multa' ? 'selected' : '' }}>Multa</option>
                                        <option value="otros" {{ old('tipo') == 'otros' ? 'selected' : '' }}>Otros</option>
                                    </select>
                                    @error('tipo')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-end">
                            <a href="{{ route('deudas.index') }}" class="btn btn-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Crear Deuda
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
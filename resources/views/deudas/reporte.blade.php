@extends('layouts.app')

@section('title', 'Reporte de Deudas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h1 class="page-title">Reporte de Deudas</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('deudas.index') }}">Deudas</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Reporte</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Métricas principales -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Deudas Vencidas</h5>
                                    <h3 class="mb-0">{{ $deudas_vencidas->count() }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Deudas Pendientes</h5>
                                    <h3 class="mb-0">{{ $deudas_pendientes->count() }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Deudas Pagadas</h5>
                                    <h3 class="mb-0">{{ $deudas_pagadas->count() }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-check-circle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="card-title">Monto Total</h5>
                                    <h3 class="mb-0">${{ number_format($monto_total, 2) }}</h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-dollar-sign fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de deudas vencidas -->
            @if($deudas_vencidas->count() > 0)
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Deudas Vencidas ({{ $deudas_vencidas->count() }})</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Concepto</th>
                                    <th>Monto</th>
                                    <th>Fecha Venc.</th>
                                    <th>Días Vencido</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deudas_vencidas as $deuda)
                                <tr>
                                    <td>{{ $deuda->cliente->nombre }} {{ $deuda->cliente->apellido }}</td>
                                    <td>{{ $deuda->concepto }}</td>
                                    <td>${{ number_format($deuda->monto, 2) }}</td>
                                    <td>{{ $deuda->fecha_vencimiento->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-danger">
                                            {{ $deuda->dias_vencimiento }} días
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Resumen por mes -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-chart-bar me-2"></i>Resumen General</h5>
                </div>
                <div class="card-body">
                    <p>Este reporte muestra el estado actual de todas las deudas en el sistema.</p>
                    <ul>
                        <li><strong>Deudas Vencidas:</strong> {{ $deudas_vencidas->count() }} ({{ number_format($deudas_vencidas->sum('monto'), 2) }})</li>
                        <li><strong>Deudas Pendientes:</strong> {{ $deudas_pendientes->count() }} ({{ number_format($deudas_pendientes->sum('monto'), 2) }})</li>
                        <li><strong>Deudas Pagadas:</strong> {{ $deudas_pagadas->count() }} ({{ number_format($deudas_pagadas->sum('monto'), 2) }})</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
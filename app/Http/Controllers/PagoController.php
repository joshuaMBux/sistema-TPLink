<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pago;
use App\Models\Deuda;
use App\Models\ConfiguracionPago;
use App\Models\HistorialDeuda;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = Pago::with(['deuda.cliente', 'usuario', 'verificadoPor'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('pagos.index', compact('pagos'));
    }
    
    public function show($id)
    {
        $pago = Pago::with(['deuda.cliente', 'deuda.contrato', 'usuario', 'verificadoPor'])
            ->findOrFail($id);
        
        return view('pagos.show', compact('pago'));
    }
    
    public function pendientes()
    {
        $pagos = Pago::with(['deuda.cliente', 'usuario'])
            ->where('estado', 'pendiente')
            ->orderBy('created_at', 'asc')
            ->paginate(20);
        
        return view('pagos.pendientes', compact('pagos'));
    }
    
    public function procesarPago(Request $request)
    {
        try {
            \Log::info('Iniciando procesamiento de pago', $request->all());
            
            $validator = \Validator::make($request->all(), [
                'deuda_id' => 'required|exists:deudas,id',
                'tipo_pago' => 'required|in:efectivo,transferencia_bancaria,qr',
                'monto' => 'required|numeric|min:0',
                'numero_referencia' => 'nullable|string',
                'banco' => 'nullable|string',
                'comprobante' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
            ]);
            
            if ($validator->fails()) {
                \Log::error('Errores de validación', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'error' => 'Datos de entrada inválidos',
                    'details' => $validator->errors()
                ], 400);
            }
            
            $deuda = Deuda::findOrFail($request->deuda_id);
            
            if ($deuda->estado !== 'pendiente') {
                return response()->json([
                    'success' => false,
                    'error' => 'La deuda no está disponible para pago'
                ], 400);
            }
            
            $configuracionPago = ConfiguracionPago::where('tipo_pago', $request->tipo_pago)->first();
            
            if (!$configuracionPago || !$configuracionPago->activo) {
                return response()->json([
                    'success' => false,
                    'error' => 'Método de pago no disponible'
                ], 400);
        }
        
        $datosEspecificos = [];
        
        // Procesar según el tipo de pago
        switch ($request->tipo_pago) {
            case 'transferencia_bancaria':
                $datosEspecificos = [
                    'numero_referencia' => $request->numero_referencia,
                    'banco' => $request->banco,
                    'requiere_verificacion' => false
                ];
                break;
                
            case 'qr':
                $datosEspecificos = [
                    'qr_code' => $this->generarQRCode($deuda, $request->monto),
                    'requiere_verificacion' => false
                ];
                break;
                
            case 'efectivo':
                $datosEspecificos = [
                    'requiere_verificacion' => false
                ];
                break;
        }
        
        // Subir comprobante si existe
        $comprobantePath = null;
        if ($request->hasFile('comprobante')) {
            $comprobantePath = $request->file('comprobante')->store('comprobantes', 'public');
        }
        
        $pago = Pago::create([
            'deuda_id' => $deuda->id,
            'contrato_id' => $deuda->contrato_id,
            'monto' => $request->monto,
            'fecha_pago' => now(),
            'metodo_pago' => $request->tipo_pago,
            'numero_referencia' => $datosEspecificos['numero_referencia'] ?? null,
            'banco' => $datosEspecificos['banco'] ?? null,
            'codigo_qr' => $datosEspecificos['qr_code'] ?? null,
            'comprobante_path' => $comprobantePath,
            'observaciones' => $request->observaciones,
            'estado' => $datosEspecificos['requiere_verificacion'] ? 'pendiente' : 'verificado',
            'usuario_id' => auth()->id()
        ]);
        
        // Si no requiere verificación, marcar deuda como pagada
        if (!$datosEspecificos['requiere_verificacion']) {
            $deuda->update(['estado' => 'pagada']);
            
            $observacion = '';
            switch ($request->tipo_pago) {
                case 'efectivo':
                    $observacion = 'Pago en efectivo registrado';
                    break;
                case 'transferencia_bancaria':
                    $observacion = 'Pago por transferencia bancaria registrado - Banco: ' . ($request->banco ?? 'No especificado');
                    break;
                case 'qr':
                    $observacion = 'Pago por código QR registrado';
                    break;
            }
            
            HistorialDeuda::create([
                'deuda_id' => $deuda->id,
                'cliente_id' => $deuda->cliente_id,
                'accion' => 'pagada',
                'monto_anterior' => $deuda->monto,
                'monto_nuevo' => 0,
                'usuario_responsable' => auth()->user()->name ?? 'Sistema',
                'observaciones' => $observacion
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Pago procesado exitosamente',
            'pago_id' => $pago->id,
            'requiere_verificacion' => $datosEspecificos['requiere_verificacion'],
            'qr_code' => $datosEspecificos['qr_code'] ?? null
        ]);
        
        } catch (\Exception $e) {
            \Log::error('Error al procesar pago: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function verificar(Request $request, $id)
    {
        $pago = Pago::with('deuda')->findOrFail($id);
        
        if ($pago->estado !== 'pendiente') {
            return response()->json(['error' => 'El pago no está pendiente de verificación'], 400);
        }
        
        $request->validate([
            'accion' => 'required|in:aprobar,rechazar',
            'observaciones' => 'nullable|string'
        ]);
        
        if ($request->accion === 'aprobar') {
            $pago->update([
                'estado' => 'verificado',
                'fecha_verificacion' => now(),
                'verificado_por' => auth()->id()
            ]);
            
            // Marcar deuda como pagada
            $pago->deuda->update(['estado' => 'pagada']);
            
            HistorialDeuda::create([
                'deuda_id' => $pago->deuda_id,
                'cliente_id' => $pago->deuda->cliente_id,
                'accion' => 'pagada',
                'monto_anterior' => $pago->deuda->monto,
                'monto_nuevo' => 0,
                'usuario_responsable' => auth()->user()->name ?? 'Sistema',
                'observaciones' => 'Pago verificado y aprobado: ' . $request->observaciones
            ]);
            
            $message = 'Pago verificado y aprobado exitosamente';
            
        } else {
            $pago->update([
                'estado' => 'rechazado',
                'fecha_verificacion' => now(),
                'verificado_por' => auth()->id()
            ]);
            
            HistorialDeuda::create([
                'deuda_id' => $pago->deuda_id,
                'cliente_id' => $pago->deuda->cliente_id,
                'accion' => 'cancelada',
                'monto_anterior' => $pago->deuda->monto,
                'monto_nuevo' => $pago->deuda->monto,
                'usuario_responsable' => auth()->user()->name ?? 'Sistema',
                'observaciones' => 'Pago rechazado: ' . $request->observaciones
            ]);
            
            $message = 'Pago rechazado';
        }
        
        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }
    
    public function generarQRSINPE(Request $request, $deudaId)
    {
        $deuda = Deuda::with('cliente')->findOrFail($deudaId);
        
        $configuracionQR = ConfiguracionPago::where('tipo_pago', 'qr')->first();
        
        if (!$configuracionQR || !$configuracionQR->activo) {
            return response()->json(['error' => 'Método QR no disponible'], 400);
        }
        
        $config = $configuracionQR->configuracion;
        
        // Generar código QR para SINPE Móvil
        $qrData = [
            'amount' => $deuda->monto,
            'description' => $deuda->concepto,
            'phone' => $config['phone_number'] ?? '88888888',
            'merchant' => $config['merchant_name'] ?? 'Internet Services',
            'reference' => 'DEUDA-' . $deuda->id
        ];
        
        $qrString = "sinpe:" . json_encode($qrData);
        
        return response()->json([
            'success' => true,
            'qr_data' => $qrString,
            'amount' => $deuda->monto,
            'description' => $deuda->concepto,
            'phone' => $config['phone_number'] ?? '88888888',
            'expires_at' => now()->addMinutes($config['qr_timeout'] ?? 5)->toISOString()
        ]);
    }
    
    public function reportePagos()
    {
        // Estadísticas generales
        $totalPagos = Pago::count();
        $montoTotal = Pago::sum('monto');
        
        $estadisticas = [
            'total_pagos' => $totalPagos,
            'pagos_pendientes' => Pago::where('estado', 'pendiente')->count(),
            'pagos_verificados' => Pago::where('estado', 'verificado')->count(),
            'pagos_rechazados' => Pago::where('estado', 'rechazado')->count(),
            'monto_total' => $montoTotal,
            'monto_total_pagado' => Pago::where('estado', 'verificado')->sum('monto'),
            'monto_pendiente_verificacion' => Pago::where('estado', 'pendiente')->sum('monto')
        ];
        
        // Agrupación por método de pago
        $porMetodo = Pago::selectRaw('metodo_pago, COUNT(*) as cantidad, SUM(monto) as monto')
            ->groupBy('metodo_pago')
            ->get()
            ->map(function($item) use ($totalPagos, $montoTotal) {
                return [
                    'metodo' => $item->metodo_pago,
                    'cantidad' => $item->cantidad,
                    'monto' => $item->monto,
                    'porcentaje' => $montoTotal > 0 ? ($item->monto / $montoTotal) * 100 : 0
                ];
            })
            ->toArray();
        
        // Agrupación por estado
        $porEstado = Pago::selectRaw('estado, COUNT(*) as cantidad, SUM(monto) as monto')
            ->groupBy('estado')
            ->get()
            ->map(function($item) use ($totalPagos, $montoTotal) {
                return [
                    'estado' => $item->estado,
                    'cantidad' => $item->cantidad,
                    'monto' => $item->monto,
                    'porcentaje' => $totalPagos > 0 ? ($item->cantidad / $totalPagos) * 100 : 0
                ];
            })
            ->toArray();
        
        $estadisticas['por_metodo'] = $porMetodo;
        $estadisticas['por_estado'] = $porEstado;
        
        return view('pagos.reporte', compact('estadisticas'));
    }
    
    private function generarQRCode($deuda, $monto)
    {
        // Generar código QR único para el pago
        return 'QR-' . $deuda->id . '-' . time() . '-' . rand(1000, 9999);
    }
}

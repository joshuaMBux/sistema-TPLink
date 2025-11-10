<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deuda;
use App\Models\Contrato;
use App\Models\Cliente;
use App\Models\ConfiguracionPago;
use App\Models\Pago;
use App\Models\HistorialDeuda;

class DeudaController extends Controller
{
    public function index()
    {
        $deudas = Deuda::with(['cliente', 'contrato'])
            ->orderBy('fecha_vencimiento', 'asc')
            ->paginate(20);
        
        return view('deudas.index', compact('deudas'));
    }
    
    public function show($id)
    {
        try {
            $deuda = Deuda::with(['cliente', 'contrato', 'pagos', 'historial'])
                ->findOrFail($id);
            
            $configuracionesPago = ConfiguracionPago::where('activo', true)->get();
            
            // Si es una petición AJAX, devolver JSON
            if (request()->wantsJson()) {
                return response()->json([
                    'deuda' => [
                        'id' => $deuda->id,
                        'nombre_cliente' => $deuda->cliente ? ($deuda->cliente->nombre . ' ' . $deuda->cliente->apellido) : 'Cliente no encontrado',
                        'concepto' => $deuda->concepto,
                        'monto' => $deuda->monto,
                        'fecha_vencimiento' => $deuda->fecha_vencimiento->format('d/m/Y'),
                        'estado' => $deuda->estado
                    ]
                ]);
            }
            
            return view('deudas.show', compact('deuda', 'configuracionesPago'));
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json([
                    'error' => 'Error al obtener información de la deuda',
                    'message' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->route('deudas.index')
                ->with('error', 'Error al obtener información de la deuda: ' . $e->getMessage());
        }
    }
    
    public function create()
    {
        $contratos = Contrato::with('cliente')->where('estado', 'activo')->get();
        
        return view('deudas.create', compact('contratos'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'contrato_id' => 'required|exists:contratos,id',
            'concepto' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0',
            'fecha_vencimiento' => 'required|date',
            'tipo' => 'required|in:mensualidad,instalacion,reconexion,servicio_adicional,multa,otros'
        ]);
        
        $contrato = Contrato::findOrFail($request->contrato_id);
        
        $deuda = Deuda::create([
            'contrato_id' => $contrato->id,
            'cliente_id' => $contrato->cliente_id,
            'concepto' => $request->concepto,
            'monto' => $request->monto,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'estado' => 'pendiente',
            'tipo' => $request->tipo,
            'observaciones' => $request->observaciones
        ]);
        
        // Registrar en historial
        HistorialDeuda::create([
            'deuda_id' => $deuda->id,
            'cliente_id' => $contrato->cliente_id,
            'accion' => 'creada',
            'monto_nuevo' => $deuda->monto,
            'usuario_responsable' => auth()->user()->name ?? 'Sistema',
            'observaciones' => 'Deuda creada manualmente'
        ]);
        
        return redirect()->route('deudas.index')->with('success', 'Deuda creada exitosamente.');
    }
    
    public function pagarDeuda(Request $request, $id)
    {
        $deuda = Deuda::findOrFail($id);
        
        if ($deuda->estado !== 'pendiente') {
            return response()->json(['error' => 'La deuda no está en estado pendiente'], 400);
        }
        
        $request->validate([
            'tipo_pago' => 'required|in:efectivo,transferencia,qr',
            'monto' => 'required|numeric|min:0',
            'observaciones' => 'nullable|string'
        ]);
        
        $configuracionPago = ConfiguracionPago::where('metodo', $request->tipo_pago)->first();
        
        if (!$configuracionPago || !$configuracionPago->activo) {
            return response()->json(['error' => 'Método de pago no disponible'], 400);
        }
        
        $pago = Pago::create([
            'deuda_id' => $deuda->id,
            'contrato_id' => $deuda->contrato_id,
            'monto' => $request->monto,
            'fecha_pago' => now(),
            'tipo_pago' => $request->tipo_pago,
            'metodo_pago' => $request->tipo_pago,
            'observaciones' => $request->observaciones,
            'estado' => $request->tipo_pago == 'efectivo' ? 'verificado' : 'pendiente',
            'usuario_id' => auth()->id()
        ]);
        
        // Si no requiere verificación, marcar deuda como pagada
        if (!$configuracionPago->getConfiguracion('require_verification')) {
            $deuda->update(['estado' => 'pagada']);
            
            HistorialDeuda::create([
                'deuda_id' => $deuda->id,
                'cliente_id' => $deuda->cliente_id,
                'accion' => 'pagada',
                'monto_anterior' => $deuda->monto,
                'monto_nuevo' => $deuda->monto,
                'usuario_responsable' => auth()->user()->name ?? 'Sistema',
                'observaciones' => 'Pago registrado - ' . $request->tipo_pago
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Pago registrado exitosamente',
            'pago_id' => $pago->id,
            'requiere_verificacion' => $configuracionPago->getConfiguracion('require_verification')
        ]);
    }
    
    public function verificarPago(Request $request, $pagoId)
    {
        $pago = Pago::findOrFail($pagoId);
        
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
                'monto_nuevo' => $pago->deuda->monto,
                'usuario_responsable' => auth()->user()->name ?? 'Sistema',
                'observaciones' => 'Pago verificado y aprobado - ' . $request->observaciones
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
                'accion' => 'modificada',
                'usuario_responsable' => auth()->user()->name ?? 'Sistema',
                'observaciones' => 'Pago rechazado - ' . $request->observaciones
            ]);
            
            $message = 'Pago rechazado';
        }
        
        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }
    
    public function generarDeudasMensuales()
    {
        $contratos = Contrato::where('estado', 'activo')->with('cliente')->get();
        $deudasCreadas = 0;
        
        foreach ($contratos as $contrato) {
            // Verificar si ya tiene deuda del mes actual
            $deudaExistente = Deuda::where('contrato_id', $contrato->id)
                ->where('estado', 'pendiente')
                ->where('tipo', 'mensualidad')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->exists();
            
            if (!$deudaExistente) {
                $deuda = $contrato->generarDeudaMensual();
                if ($deuda) {
                    $deudasCreadas++;
                }
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => "Se generaron $deudasCreadas deudas mensuales",
            'deudas_creadas' => $deudasCreadas
        ]);
    }
    
    public function reporteDeudas()
    {
        $estadisticas = [
            'total_deudas' => Deuda::count(),
            'deudas_pendientes' => Deuda::where('estado', 'pendiente')->count(),
            'deudas_vencidas' => Deuda::where('estado', 'pendiente')
                ->where('fecha_vencimiento', '<', now())->count(),
            'monto_total_pendiente' => Deuda::where('estado', 'pendiente')->sum('monto'),
            'monto_total_vencido' => Deuda::where('estado', 'pendiente')
                ->where('fecha_vencimiento', '<', now())->sum('monto')
        ];
        
        $deudasPorTipo = Deuda::selectRaw('tipo, COUNT(*) as cantidad, SUM(monto) as monto_total')
            ->where('estado', 'pendiente')
            ->groupBy('tipo')
            ->get();
        
        return view('deudas.reporte', compact('estadisticas', 'deudasPorTipo'));
    }
}

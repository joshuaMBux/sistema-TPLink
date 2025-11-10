<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\Cliente;
use App\Models\PlanInternet;
use App\Models\Deuda;
use App\Models\HistorialDeuda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContratoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contratos = Contrato::with(['cliente', 'planInternet'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('contratos.index', compact('contratos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::all();
        $planes = PlanInternet::all();
        
        return view('contratos.create', compact('clientes', 'planes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'plan_internet_id' => 'required|exists:planes_internet,id',
            'fecha_inicio' => 'required|date',
            'mensualidad' => 'required|numeric|min:0',
            'dia_corte' => 'required|integer|min:1|max:31',
            'observaciones' => 'nullable|string'
        ]);

        // Generar número de contrato único
        $numero_contrato = 'CTR-' . date('Y') . '-' . str_pad(Contrato::count() + 1, 4, '0', STR_PAD_LEFT);
        
        // Calcular fecha próximo pago
        $fecha_inicio = new \DateTime($request->fecha_inicio);
        $fecha_proximo_pago = clone $fecha_inicio;
        $fecha_proximo_pago->modify("+1 month");
        $fecha_proximo_pago->setDate($fecha_proximo_pago->format('Y'), $fecha_proximo_pago->format('m'), $request->dia_corte);

        $contrato = Contrato::create([
            'cliente_id' => $request->cliente_id,
            'plan_internet_id' => $request->plan_internet_id,
            'numero_contrato' => $numero_contrato,
            'fecha_inicio' => $request->fecha_inicio,
            'mensualidad' => $request->mensualidad,
            'dia_corte' => $request->dia_corte,
            'fecha_proximo_pago' => $fecha_proximo_pago,
            'estado' => 'activo',
            'observaciones' => $request->observaciones
        ]);

        // Crear deuda automática por la primera mensualidad
        $deuda = Deuda::create([
            'contrato_id' => $contrato->id,
            'cliente_id' => $contrato->cliente_id,
            'concepto' => 'Primera Mensualidad - ' . $contrato->planInternet->nombre,
            'monto' => $contrato->mensualidad,
            'fecha_vencimiento' => $fecha_proximo_pago,
            'estado' => 'pendiente',
            'tipo' => 'mensualidad',
            'observaciones' => 'Deuda generada automáticamente al crear contrato'
        ]);

        // Registrar en historial
        HistorialDeuda::create([
            'deuda_id' => $deuda->id,
            'cliente_id' => $contrato->cliente_id,
            'accion' => 'creada',
            'monto_nuevo' => $deuda->monto,
            'usuario_responsable' => auth()->user()->name ?? 'Sistema',
            'observaciones' => 'Deuda creada automáticamente al activar contrato'
        ]);

        return redirect()->route('contratos.index')
            ->with('success', 'Contrato creado exitosamente. Se generó una deuda por la primera mensualidad.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Contrato $contrato)
    {
        $contrato->load(['cliente', 'planInternet', 'pagos']);
        return view('contratos.show', compact('contrato'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Contrato $contrato)
    {
        $clientes = Cliente::all();
        $planes = PlanInternet::all();
        
        return view('contratos.edit', compact('contrato', 'clientes', 'planes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contrato $contrato)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'plan_internet_id' => 'required|exists:planes_internet,id',
            'fecha_inicio' => 'required|date',
            'mensualidad' => 'required|numeric|min:0',
            'dia_corte' => 'required|integer|min:1|max:31',
            'estado' => 'required|in:activo,suspendido,terminado,pendiente',
            'observaciones' => 'nullable|string'
        ]);

        $contrato->update($request->all());

        return redirect()->route('contratos.index')
            ->with('success', 'Contrato actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contrato $contrato)
    {
        $contrato->delete();
        return redirect()->route('contratos.index')
            ->with('success', 'Contrato eliminado exitosamente.');
    }

    /**
     * Mostrar contratos en mora
     */
    public function mora()
    {
        $contratos = Contrato::with(['cliente', 'planInternet'])
            ->where('saldo_pendiente', '>', 0)
            ->where('fecha_proximo_pago', '<', now())
            ->orderBy('fecha_proximo_pago', 'asc')
            ->get();

        return view('contratos.mora', compact('contratos'));
    }

    /**
     * Generar cobranza mensual
     */
    public function generarCobranza()
    {
        $contratos = Contrato::where('estado', 'activo')
            ->whereDate('fecha_proximo_pago', '<=', now())
            ->get();

        $facturas_creadas = 0;
        
        foreach ($contratos as $contrato) {
            // Crear factura automática
            $factura = $contrato->facturas()->create([
                'cliente_id' => $contrato->cliente_id,
                'numero_factura' => 'FAC-' . date('Y') . '-' . str_pad(\App\Models\Factura::count() + 1, 6, '0', STR_PAD_LEFT),
                'fecha_emision' => now(),
                'fecha_vencimiento' => now()->addDays(15),
                'subtotal' => $contrato->mensualidad,
                'total' => $contrato->mensualidad,
                'estado' => 'pendiente',
                'observaciones' => 'Factura generada automáticamente - Mensualidad ' . now()->format('m/Y')
            ]);

            // Actualizar saldo pendiente del contrato
            $contrato->increment('saldo_pendiente', $contrato->mensualidad);
            
            // Actualizar fecha próximo pago
            $fecha_proximo_pago = new \DateTime($contrato->fecha_proximo_pago);
            $fecha_proximo_pago->modify("+1 month");
            $contrato->update(['fecha_proximo_pago' => $fecha_proximo_pago]);

            $facturas_creadas++;
        }

        return redirect()->route('contratos.index')
            ->with('success', "Se generaron {$facturas_creadas} facturas de cobranza mensual.");
    }
}

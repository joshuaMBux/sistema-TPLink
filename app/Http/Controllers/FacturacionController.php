<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\Pago;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class FacturacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Factura::with('cliente', 'pagos');
        
        // Filtrar por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        
        // Filtrar por fechas
        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_emision', '>=', $request->fecha_desde);
        }
        
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_emision', '<=', $request->fecha_hasta);
        }
        
        // Búsqueda
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('numero_factura', 'like', "%{$buscar}%")
                  ->orWhereHas('cliente', function($q) use ($buscar) {
                      $q->where('nombre', 'like', "%{$buscar}%")
                        ->orWhere('apellido', 'like', "%{$buscar}%");
                  });
            });
        }
        
        $facturas = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Estadísticas
        $totalFacturado = Factura::sum('total');
        $facturasPagadas = Factura::where('estado', 'pagada')->count();
        $facturasPendientes = Factura::where('estado', 'pendiente')->count();
        $facturasVencidas = Factura::where('estado', 'vencida')->count();
        
        return view('facturacion.index', compact(
            'facturas', 
            'totalFacturado', 
            'facturasPagadas', 
            'facturasPendientes', 
            'facturasVencidas'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::where('estado', true)->get();
        $numeroFactura = $this->generarNumeroFactura();
        
        return view('facturacion.create', compact('clientes', 'numeroFactura'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'numero_factura' => 'required|unique:facturas',
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_emision' => 'required|date',
            'fecha_vencimiento' => 'required|date|after:fecha_emision',
            'detalles' => 'required|array|min:1',
            'detalles.*.nombre_producto' => 'required|string|max:255',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.precio_unitario' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'impuesto' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $factura = Factura::create([
            'numero_factura' => $request->numero_factura,
            'cliente_id' => $request->cliente_id,
            'fecha_emision' => $request->fecha_emision,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'subtotal' => $request->subtotal,
            'descuento' => $request->descuento ?? 0,
            'impuesto' => $request->impuesto,
            'total' => $request->total,
            'estado' => 'pendiente',
            'observaciones' => $request->observaciones,
        ]);

        // Crear los detalles de la factura
        foreach ($request->detalles as $detalle) {
            $factura->detalles()->create([
                'nombre_producto' => $detalle['nombre_producto'],
                'descripcion' => $detalle['descripcion'] ?? '',
                'cantidad' => $detalle['cantidad'],
                'precio_unitario' => $detalle['precio_unitario'],
                'subtotal' => $detalle['subtotal'],
            ]);
        }

        return redirect()->route('facturacion.show', $factura->id)
                        ->with('success', 'Factura creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Factura $factura)
    {
        $factura->load('cliente', 'detalles', 'pagos.usuario');
        return view('facturacion.show', compact('factura'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Factura $factura)
    {
        if ($factura->estado === 'pagada') {
            return redirect()->route('facturacion.index')
                           ->with('error', 'No se puede editar una factura pagada.');
        }
        
        $clientes = Cliente::where('estado', true)->get();
        $factura->load('detalles');
        
        return view('facturacion.edit', compact('factura', 'clientes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Factura $factura)
    {
        if ($factura->estado === 'pagada') {
            return redirect()->route('facturacion.index')
                           ->with('error', 'No se puede editar una factura pagada.');
        }

        $validator = Validator::make($request->all(), [
            'cliente_id' => 'required|exists:clientes,id',
            'fecha_emision' => 'required|date',
            'fecha_vencimiento' => 'required|date|after:fecha_emision',
            'detalles' => 'required|array|min:1',
            'detalles.*.nombre_producto' => 'required|string|max:255',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.precio_unitario' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'impuesto' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $factura->update([
            'cliente_id' => $request->cliente_id,
            'fecha_emision' => $request->fecha_emision,
            'fecha_vencimiento' => $request->fecha_vencimiento,
            'subtotal' => $request->subtotal,
            'descuento' => $request->descuento ?? 0,
            'impuesto' => $request->impuesto,
            'total' => $request->total,
            'observaciones' => $request->observaciones,
        ]);

        // Actualizar los detalles de la factura
        $factura->detalles()->delete(); // Eliminar detalles existentes
        
        foreach ($request->detalles as $detalle) {
            $factura->detalles()->create([
                'nombre_producto' => $detalle['nombre_producto'],
                'descripcion' => $detalle['descripcion'] ?? '',
                'cantidad' => $detalle['cantidad'],
                'precio_unitario' => $detalle['precio_unitario'],
                'subtotal' => $detalle['subtotal'],
            ]);
        }

        return redirect()->route('facturacion.show', $factura->id)
                        ->with('success', 'Factura actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Factura $factura)
    {
        if ($factura->estado === 'pagada') {
            return redirect()->route('facturacion.index')
                           ->with('error', 'No se puede eliminar una factura pagada.');
        }

        $factura->detalles()->delete();
        $factura->delete();

        return redirect()->route('facturacion.index')
                        ->with('success', 'Factura eliminada exitosamente.');
    }

    /**
     * Show payment form
     */
    public function pagar(Factura $factura)
    {
        if ($factura->estado === 'pagada') {
            return redirect()->route('facturacion.show', $factura->id)
                           ->with('error', 'Esta factura ya está pagada.');
        }

        $factura->load('cliente', 'pagos');
        
        $totalPagado = $factura->pagos->sum('monto');
        $saldoPendiente = $factura->total - $totalPagado;
        
        return view('facturacion.pagar', compact('factura', 'totalPagado', 'saldoPendiente'));
    }

    /**
     * Process payment
     */
    public function procesarPago(Request $request, Factura $factura)
    {
        $saldoPendiente = $factura->total - $factura->pagos()->sum('monto');
        
        if ($saldoPendiente <= 0) {
            return redirect()->route('facturacion.show', $factura->id)
                           ->with('error', 'Esta factura ya está pagada.');
        }

        $validator = Validator::make($request->all(), [
            'monto' => 'required|numeric|min:0.01|max:' . $saldoPendiente,
            'fecha_pago' => 'required|date',
            'metodo_pago' => 'required|in:efectivo,transferencia,tarjeta,deposito',
            'numero_referencia' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $pago = Pago::create([
            'factura_id' => $factura->id,
            'monto' => $request->monto,
            'fecha_pago' => $request->fecha_pago,
            'metodo_pago' => $request->metodo_pago,
            'numero_referencia' => $request->numero_referencia,
            'observaciones' => $request->observaciones,
            'estado' => 'confirmado',
            'usuario_id' => Auth::id(),
        ]);

        // Verificar si la factura está completamente pagada
        $totalPagado = $factura->pagos()->sum('monto');
        if ($totalPagado >= $factura->total) {
            $factura->update(['estado' => 'pagada']);
        }

        return redirect()->route('facturacion.show', $factura->id)
                        ->with('success', 'Pago registrado exitosamente.');
    }

    /**
     * Generate invoice number
     */
    private function generarNumeroFactura()
    {
        $prefijo = 'F' . date('Y') . '-';
        $ultimaFactura = Factura::where('numero_factura', 'LIKE', $prefijo . '%')
                               ->orderBy('numero_factura', 'desc')
                               ->first();
        
        if ($ultimaFactura) {
            $ultimoNumero = (int) substr($ultimaFactura->numero_factura, strlen($prefijo));
            $nuevoNumero = $ultimoNumero + 1;
        } else {
            $nuevoNumero = 1;
        }
        
        return $prefijo . str_pad($nuevoNumero, 4, '0', STR_PAD_LEFT);
    }
}

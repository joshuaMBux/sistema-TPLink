<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Pago;
use App\Models\Deuda;
use App\Models\Cliente;
use App\Models\Contrato;
use App\Models\OtroIngreso;
use App\Models\ConfiguracionPago;

class FinanzasController extends Controller
{
    /**
     * Mostrar dashboard de finanzas
     */
    public function dashboard()
    {
        // Métricas principales
        $totalDeudas = Deuda::where('estado', 'pendiente')->sum('monto');
        $pagosMes = Pago::whereMonth('fecha_pago', now()->month)
                       ->whereYear('fecha_pago', now()->year)
                       ->sum('monto');
        $ingresosTotales = Pago::whereYear('fecha_pago', now()->year)->sum('monto');

        // Datos para gráficos (últimos 6 meses)
        $meses = [];
        $datosIngresos = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $meses[] = $fecha->format('M Y');
            $datosIngresos[] = Pago::whereMonth('fecha_pago', $fecha->month)
                                  ->whereYear('fecha_pago', $fecha->year)
                                  ->sum('monto');
        }

        // Métodos de pago
        $metodosPago = Pago::select('tipo_pago', \DB::raw('COUNT(*) as total'))
                          ->groupBy('tipo_pago')
                          ->get();
        
        $metodosPagoLabels = $metodosPago->pluck('tipo_pago');
        $metodosPagoData = $metodosPago->pluck('total');

        return view('finanzas.dashboard', compact(
            'totalDeudas', 'pagosMes', 'ingresosTotales',
            'meses', 'datosIngresos',
            'metodosPagoLabels', 'metodosPagoData'
        ));
    }

    /**
     * Obtener deuda pendiente de un cliente
     */
    public function obtenerDeudaCliente($id)
    {
        try {
            // Validar que el ID sea válido
            if (!$id || !is_numeric($id)) {
                return response()->json([
                    'error' => 'ID de cliente no válido',
                    'message' => 'El ID del cliente debe ser un número válido'
                ], 400);
            }
            
            // Buscar el cliente
            $cliente = Cliente::find($id);
            
            if (!$cliente) {
                return response()->json([
                    'error' => 'Cliente no encontrado',
                    'message' => 'No se encontró un cliente con el ID proporcionado'
                ], 404);
            }
            
            // Verificar si existe la tabla deudas
            if (!Schema::hasTable('deudas')) {
                return response()->json([
                    'error' => 'Tabla de deudas no existe',
                    'message' => 'La tabla de deudas no está configurada en la base de datos'
                ], 500);
            }
            
            // Calcular deuda total pendiente del cliente
            $deudaTotal = Deuda::where('cliente_id', $id)
                ->where('estado', 'pendiente')
                ->sum('monto') ?? 0;
            
            // Obtener deudas detalladas
            $deudasDetalle = Deuda::where('cliente_id', $id)
                ->where('estado', 'pendiente')
                ->select('id', 'concepto', 'monto', 'fecha_vencimiento')
                ->get();
            
            return response()->json([
                'success' => true,
                'cliente_id' => $id,
                'cliente_nombre' => $cliente->nombre . ' ' . $cliente->apellido,
                'deuda' => number_format($deudaTotal, 2),
                'deuda_raw' => $deudaTotal,
                'deudas_detalle' => $deudasDetalle,
                'total_deudas' => count($deudasDetalle)
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error en obtenerDeudaCliente: ' . $e->getMessage(), [
                'cliente_id' => $id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Error al obtener información de la deuda',
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ], 500);
        }
    }

    /**
     * Otros ingresos
     */
    public function otrosIngresos(Request $request)
    {
        $clientes = Cliente::all();
        
        // Cargar otros ingresos con filtros
        $query = OtroIngreso::with('cliente');
        
        // Filtrar por categoría
        if ($request->categoria && $request->categoria != 'todas') {
            $query->where('tipo_ingreso', $request->categoria);
        }
        
        // Filtrar por rango de fechas
        if ($request->fecha_desde) {
            $query->where('fecha_ingreso', '>=', $request->fecha_desde);
        }
        if ($request->fecha_hasta) {
            $query->where('fecha_ingreso', '<=', $request->fecha_hasta);
        }
        
        // Buscar por descripción o cliente
        if ($request->buscar) {
            $query->where(function($q) use ($request) {
                $q->where('concepto', 'like', '%' . $request->buscar . '%')
                  ->orWhere('descripcion', 'like', '%' . $request->buscar . '%')
                  ->orWhereHas('cliente', function($q2) use ($request) {
                      $q2->where('nombre', 'like', '%' . $request->buscar . '%')
                         ->orWhere('apellido', 'like', '%' . $request->buscar . '%');
                  });
            });
        }
        
        $ingresos = $query->orderBy('fecha_ingreso', 'desc')->paginate(15);
        
        // Calcular totales
        $totalMes = OtroIngreso::delMes()->sum('monto') ?? 0;
        $totalAnio = OtroIngreso::delAnio()->sum('monto') ?? 0;
        
        // Calcular promedio mensual del año actual (compatible con SQLite)
        $ingresosPorMes = OtroIngreso::delAnio()
            ->selectRaw('strftime("%m", fecha_ingreso) as mes, SUM(monto) as total')
            ->groupBy('mes')
            ->get();
        $promedioMensual = $ingresosPorMes->count() > 0 ? $ingresosPorMes->avg('total') : 0;
        
        return view('finanzas.otros-ingresos', compact(
            'clientes', 'ingresos', 'totalMes', 'totalAnio', 'promedioMensual'
        ));
    }

    /**
     * Guardar nuevo otro ingreso
     */
    public function storeOtroIngreso(Request $request)
    {
        $request->validate([
            'categoria' => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'monto' => 'required|numeric|min:0.01',
            'fecha' => 'required|date',
            'metodo_pago' => 'required|string',
            'cliente_id' => 'nullable|exists:clientes,id'
        ]);

        try {
            OtroIngreso::create([
                'tipo_ingreso' => $request->categoria,
                'concepto' => $request->descripcion,
                'descripcion' => $request->descripcion,
                'monto' => $request->monto,
                'fecha_ingreso' => $request->fecha,
                'metodo_pago' => $request->metodo_pago,
                'cliente_id' => $request->cliente_id,
                'estado' => 'confirmado',
                'usuario_registro' => auth()->user()->name ?? 'Sistema'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Ingreso registrado exitosamente'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al guardar otro ingreso: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar el ingreso: ' . $e->getMessage()
            ], 500);
        }
    }



    /**
     * Estadísticas
     */
    public function estadisticas(Request $request)
    {
        $periodo = $request->get('periodo', 'mes_actual');
        
        // Calcular fechas según el período
        switch ($periodo) {
            case 'trimestre':
                $fechaInicio = now()->subMonths(3);
                break;
            case 'semestre':
                $fechaInicio = now()->subMonths(6);
                break;
            case 'anio':
                $fechaInicio = now()->startOfYear();
                break;
            case 'personalizado':
                $fechaInicio = $request->fecha_desde ? \Carbon\Carbon::parse($request->fecha_desde) : now()->startOfMonth();
                $fechaFin = $request->fecha_hasta ? \Carbon\Carbon::parse($request->fecha_hasta) : now();
                break;
            default:
                $fechaInicio = now()->startOfMonth();
                $fechaFin = now()->endOfMonth();
        }
        
        if (!isset($fechaFin)) {
            $fechaFin = now();
        }

        // Métricas principales
        $ingresosPagos = Pago::whereBetween('fecha_pago', [$fechaInicio, $fechaFin])->sum('monto');
        $ingresosOtros = OtroIngreso::whereBetween('fecha_ingreso', [$fechaInicio, $fechaFin])
                                     ->where('estado', '!=', 'anulado')
                                     ->sum('monto');
        $ingresosTotales = $ingresosPagos + $ingresosOtros;
        
        $gastosTotales = 0; // Se implementará con modelo Gasto
        $utilidadNeta = $ingresosTotales - $gastosTotales;
        $margenPorcentaje = $ingresosTotales > 0 ? ($utilidadNeta / $ingresosTotales) * 100 : 0;

        // Datos para gráficos
        $evolucionMeses = [];
        $evolucionIngresos = [];
        $evolucionGastos = [];
        $evolucionUtilidad = [];

        // Top clientes
        $topClientes = Cliente::with(['contratos.deudas.pagos'])
                             ->get()
                             ->map(function ($cliente) use ($fechaInicio, $fechaFin) {
                                 $totalPagado = $cliente->contratos->flatMap->deudas->flatMap->pagos
                                               ->whereBetween('fecha_pago', [$fechaInicio, $fechaFin])
                                               ->sum('monto');
                                 return (object) [
                                     'nombre' => $cliente->nombre,
                                     'total_pagado' => $totalPagado,
                                     'ultima_fecha' => $cliente->contratos->flatMap->deudas->flatMap->pagos->max('fecha_pago')
                                 ];
                             })
                             ->sortByDesc('total_pagado')
                             ->take(10);

        // Deudas por antigüedad
        $deudasAntiguedad = [
            '0-30 días' => ['cantidad' => 0, 'monto' => 0],
            '31-60 días' => ['cantidad' => 0, 'monto' => 0],
            '61-90 días' => ['cantidad' => 0, 'monto' => 0],
            'Más de 90 días' => ['cantidad' => 0, 'monto' => 0],
        ];

        // Datos para otros gráficos (se completarán con más modelos)
        $distribucionIngresosLabels = ['Pagos Mensualidades', 'Otros Ingresos'];
        $distribucionIngresosData = [$ingresosPagos, $ingresosOtros];
        $gastosCategoriaLabels = [];
        $gastosCategoriaData = [];
        $metodosPagoLabels = [];
        $metodosPagoData = [];

        return view('finanzas.estadisticas', compact(
            'ingresosTotales', 'gastosTotales', 'utilidadNeta', 'margenPorcentaje',
            'evolucionMeses', 'evolucionIngresos', 'evolucionGastos', 'evolucionUtilidad',
            'distribucionIngresosLabels', 'distribucionIngresosData',
            'gastosCategoriaLabels', 'gastosCategoriaData',
            'metodosPagoLabels', 'metodosPagoData',
            'topClientes', 'deudasAntiguedad'
        ));
    }

    /**
     * Contabilidad
     */
    public function contabilidad()
    {
        // Datos de ejemplo para el balance y estado de resultados
        $efectivoCaja = 15000;
        $cuentasPorCobrar = Deuda::where('estado', 'pendiente')->sum('monto');
        $equipos = 50000;
        $totalActivos = $efectivoCaja + $cuentasPorCobrar + $equipos;
        
        $cuentasPorPagar = 8000;
        $prestamos = 25000;
        $totalPasivos = $cuentasPorPagar + $prestamos;
        
        $capitalSocial = 30000;
        $utilidadesRetenidas = $totalActivos - $totalPasivos - $capitalSocial;
        $totalPatrimonio = $capitalSocial + $utilidadesRetenidas;
        
        // Estado de resultados del mes actual
        $ingresosPagos = Pago::whereMonth('fecha_pago', now()->month)
                            ->whereYear('fecha_pago', now()->year)
                            ->sum('monto');
        $ingresosOtros = OtroIngreso::whereRaw("strftime('%m', fecha_ingreso) = ?", [now()->format('m')])
                                    ->whereRaw("strftime('%Y', fecha_ingreso) = ?", [now()->format('Y')])
                                    ->sum('monto');
        $totalIngresos = $ingresosPagos + $ingresosOtros;
        
        $gastosOperativos = 0;
        $gastosAdministrativos = 0;
        $gastosMantenimiento = 0;
        $totalGastos = $gastosOperativos + $gastosAdministrativos + $gastosMantenimiento;
        
        $utilidadNeta = $totalIngresos - $totalGastos;
        
        // Datos para gráficos de flujo de efectivo
        $mesesFlujo = [];
        $datosFlujoIngresos = [];
        $datosFlujoGastos = [];
        $datosFlujoNeto = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $fecha = now()->subMonths($i);
            $mesesFlujo[] = $fecha->format('M Y');
            
            $ingresosMesPagos = Pago::whereRaw("strftime('%m', fecha_pago) = ?", [$fecha->format('m')])
                                    ->whereRaw("strftime('%Y', fecha_pago) = ?", [$fecha->format('Y')])
                                    ->sum('monto');
            $ingresosMesOtros = OtroIngreso::whereRaw("strftime('%m', fecha_ingreso) = ?", [$fecha->format('m')])
                                           ->whereRaw("strftime('%Y', fecha_ingreso) = ?", [$fecha->format('Y')])
                                           ->sum('monto');
            
            $datosFlujoIngresos[] = $ingresosMesPagos + $ingresosMesOtros;
            $datosFlujoGastos[] = 0; // Se implementará con modelo Gasto
            $datosFlujoNeto[] = $ingresosMesPagos + $ingresosMesOtros;
        }
        
        return view('finanzas.contabilidad', compact(
            'efectivoCaja', 'cuentasPorCobrar', 'equipos', 'totalActivos',
            'cuentasPorPagar', 'prestamos', 'totalPasivos',
            'capitalSocial', 'utilidadesRetenidas', 'totalPatrimonio',
            'ingresosPagos', 'ingresosOtros', 'totalIngresos',
            'gastosOperativos', 'gastosAdministrativos', 'gastosMantenimiento', 'totalGastos',
            'utilidadNeta', 'mesesFlujo', 'datosFlujoIngresos', 'datosFlujoGastos', 'datosFlujoNeto'
        ));
    }

    /**
     * Formas de pago
     */
    public function formasPago()
    {
        // Estadísticas de uso de métodos de pago
        $estadisticas = [
            'efectivo' => [
                'cantidad' => Pago::where('metodo_pago', 'efectivo')->count(),
                'monto' => Pago::where('metodo_pago', 'efectivo')->sum('monto')
            ],
            'transferencia' => [
                'cantidad' => Pago::where('metodo_pago', 'transferencia_bancaria')->count(),
                'monto' => Pago::where('metodo_pago', 'transferencia_bancaria')->sum('monto')
            ],
            'tarjeta' => [
                'cantidad' => Pago::where('metodo_pago', 'tarjeta')->count(),
                'monto' => Pago::where('metodo_pago', 'tarjeta')->sum('monto')
            ],
            'otros' => [
                'cantidad' => Pago::whereNotIn('metodo_pago', ['efectivo', 'transferencia_bancaria', 'tarjeta'])->count(),
                'monto' => Pago::whereNotIn('metodo_pago', ['efectivo', 'transferencia_bancaria', 'tarjeta'])->sum('monto')
            ]
        ];
        
        // Cargar configuraciones de pago desde la base de datos
        $formasPagoDB = ConfiguracionPago::all();
        
        $formasPago = $formasPagoDB->map(function($config) {
            $configuracion = json_decode($config->configuracion, true) ?? [];
            return [
                'id' => $config->tipo_pago,
                'nombre' => $config->nombre,
                'icono' => $configuracion['icono'] ?? 'money-bill',
                'activo' => $config->activo,
                'cuenta' => $configuracion['cuenta'] ?? null,
                'observaciones' => $config->descripcion
            ];
        })->toArray();
        
        // Datos para gráficos
        $distribucionLabels = ['Efectivo', 'Transferencia', 'Tarjeta', 'Otros'];
        $distribucionData = [
            $estadisticas['efectivo']['cantidad'],
            $estadisticas['transferencia']['cantidad'],
            $estadisticas['tarjeta']['cantidad'],
            $estadisticas['otros']['cantidad']
        ];
        
        $participacionLabels = $distribucionLabels;
        $participacionData = [
            $estadisticas['efectivo']['monto'],
            $estadisticas['transferencia']['monto'],
            $estadisticas['tarjeta']['monto'],
            $estadisticas['otros']['monto']
        ];
        
        return view('finanzas.formas-pago', compact(
            'estadisticas', 'formasPago', 'distribucionLabels', 'distribucionData',
            'participacionLabels', 'participacionData'
        ));
    }

    /**
     * Guardar nueva forma de pago
     */
    public function guardarFormaPago(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'icono' => 'nullable|string|max:50',
            'cuenta' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
            'activo' => 'boolean'
        ]);

        // Crear slug del nombre para usar como tipo_pago
        $tipoPago = \Str::slug($request->nombre, '_');

        // Verificar que no exista
        $existe = ConfiguracionPago::where('tipo_pago', $tipoPago)->first();
        if ($existe) {
            return response()->json([
                'success' => false,
                'message' => 'Ya existe una forma de pago con ese nombre'
            ], 400);
        }

        $configuracionPago = ConfiguracionPago::create([
            'tipo_pago' => $tipoPago,
            'nombre' => $request->nombre,
            'descripcion' => $request->observaciones,
            'activo' => $request->activo ?? true,
            'requiere_verificacion' => true,
            'configuracion' => json_encode([
                'icono' => $request->icono ?? 'money-bill',
                'cuenta' => $request->cuenta
            ])
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Forma de pago creada exitosamente',
            'data' => $configuracionPago
        ]);
    }

    /**
     * Obtener detalles de forma de pago
     */
    public function obtenerFormaPago($id)
    {
        $configuracionPago = ConfiguracionPago::where('tipo_pago', $id)->firstOrFail();
        return response()->json($configuracionPago);
    }

    /**
     * Actualizar forma de pago
     */
    public function actualizarFormaPago(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'icono' => 'nullable|string|max:50',
            'cuenta' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
            'activo' => 'boolean'
        ]);

        $configuracionPago = ConfiguracionPago::where('tipo_pago', $id)->firstOrFail();

        $configuracion = json_decode($configuracionPago->configuracion, true) ?? [];
        $configuracion['icono'] = $request->icono ?? 'money-bill';
        $configuracion['cuenta'] = $request->cuenta;

        $configuracionPago->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->observaciones,
            'activo' => $request->activo ?? true,
            'configuracion' => json_encode($configuracion)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Forma de pago actualizada exitosamente',
            'data' => $configuracionPago
        ]);
    }

    /**
     * Toggle estado de forma de pago
     */
    public function toggleFormaPago($id)
    {
        $configuracionPago = ConfiguracionPago::where('tipo_pago', $id)->firstOrFail();
        
        $configuracionPago->update([
            'activo' => !$configuracionPago->activo
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Estado actualizado exitosamente',
            'activo' => $configuracionPago->activo
        ]);
    }

    /**
     * Eliminar forma de pago
     */
    public function eliminarFormaPago($id)
    {
        // No permitir eliminar formas de pago predeterminadas
        $predeterminados = ['efectivo', 'transferencia_bancaria', 'tarjeta', 'qr'];
        
        if (in_array($id, $predeterminados)) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar una forma de pago predeterminada'
            ], 400);
        }

        $configuracionPago = ConfiguracionPago::where('tipo_pago', $id)->firstOrFail();
        
        // Verificar si tiene pagos asociados
        $tienePagos = Pago::where('metodo_pago', $id)->exists();
        
        if ($tienePagos) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar porque tiene pagos asociados. Puede desactivarla en su lugar.'
            ], 400);
        }

        $configuracionPago->delete();

        return response()->json([
            'success' => true,
            'message' => 'Forma de pago eliminada exitosamente'
        ]);
    }

    /**
     * Lista de pagos
     */
    public function listaPagos(Request $request)
    {
        $query = Pago::with(['deuda.contrato.cliente']);
        
        // Aplicar filtros
        if ($request->fecha_desde) {
            $query->where('fecha_pago', '>=', $request->fecha_desde);
        }
        
        if ($request->fecha_hasta) {
            $query->where('fecha_pago', '<=', $request->fecha_hasta);
        }
        
        if ($request->cliente) {
            $query->whereHas('deuda.contrato.cliente', function($q) use ($request) {
                $q->where('id', $request->cliente);
            });
        }
        
        if ($request->tipo_pago) {
            $query->where('tipo_pago', $request->tipo_pago);
        }
        
        if ($request->estado) {
            $query->where('estado', $request->estado);
        }
        
        $pagos = $query->orderBy('fecha_pago', 'desc')->paginate(20);
        
        // Estadísticas de los pagos filtrados
        $totalFiltrado = $query->sum('monto');
        $cantidadPagos = $query->count();
        $promedioPago = $cantidadPagos > 0 ? $totalFiltrado / $cantidadPagos : 0;
        $ultimoPago = $query->max('fecha_pago');
        if ($ultimoPago) {
            $ultimoPago = \Carbon\Carbon::parse($ultimoPago);
        }
        
        $clientes = Cliente::all();
        
        return view('finanzas.lista-pagos', compact(
            'pagos', 'clientes', 'totalFiltrado', 'cantidadPagos', 
            'promedioPago', 'ultimoPago'
        ));
    }

    /**
     * Detalle de pago
     */
    public function detallePago($id)
    {
        try {
            $pago = Pago::with(['deuda.contrato.cliente', 'usuario'])->findOrFail($id);
            
            return view('finanzas.partials.detalle-pago', compact('pago'));
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Pago no encontrado',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Imprimir recibo de pago
     */
    public function imprimirRecibo($id)
    {
        try {
            $pago = Pago::with(['deuda.contrato.cliente', 'usuario'])->findOrFail($id);
            
            return view('finanzas.recibo-pago', compact('pago'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Pago no encontrado');
        }
    }

    /**
     * Exportar lista de pagos a Excel
     */
    public function exportarExcel(Request $request)
    {
        $query = Pago::with(['deuda.contrato.cliente']);
        
        // Aplicar los mismos filtros que en listaPagos
        if ($request->fecha_desde) {
            $query->where('fecha_pago', '>=', $request->fecha_desde);
        }
        
        if ($request->fecha_hasta) {
            $query->where('fecha_pago', '<=', $request->fecha_hasta);
        }
        
        if ($request->cliente) {
            $query->whereHas('deuda.contrato.cliente', function($q) use ($request) {
                $q->where('id', $request->cliente);
            });
        }
        
        if ($request->tipo_pago) {
            $query->where('metodo_pago', $request->tipo_pago);
        }
        
        if ($request->estado) {
            $query->where('estado', $request->estado);
        }
        
        $pagos = $query->orderBy('fecha_pago', 'desc')->get();
        
        // Generar CSV (compatible con Excel)
        $filename = 'pagos_' . date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];
        
        $callback = function() use ($pagos) {
            $file = fopen('php://output', 'w');
            
            // BOM para UTF-8 (para que Excel abra correctamente con acentos)
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Encabezados
            fputcsv($file, [
                'ID',
                'Fecha',
                'Cliente',
                'CI/NIT',
                'Contrato',
                'Concepto',
                'Monto (Bs)',
                'Método de Pago',
                'Estado',
                'Referencia',
                'Observaciones'
            ]);
            
            // Datos
            foreach ($pagos as $pago) {
                $cliente = $pago->deuda && $pago->deuda->contrato && $pago->deuda->contrato->cliente 
                    ? $pago->deuda->contrato->cliente 
                    : null;
                
                fputcsv($file, [
                    $pago->id,
                    $pago->fecha_pago->format('d/m/Y H:i'),
                    $cliente ? ($cliente->nombre . ' ' . $cliente->apellido) : 'N/A',
                    $cliente ? ($cliente->ci ?? 'N/A') : 'N/A',
                    $pago->deuda && $pago->deuda->contrato ? $pago->deuda->contrato->numero_contrato : 'N/A',
                    $pago->deuda ? $pago->deuda->concepto : 'N/A',
                    number_format($pago->monto, 2, '.', ''),
                    ucfirst($pago->metodo_pago ?? 'N/A'),
                    ucfirst($pago->estado),
                    $pago->numero_referencia ?? '',
                    $pago->observaciones ?? ''
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Exportar lista de pagos a PDF
     */
    public function exportarPDF(Request $request)
    {
        $query = Pago::with(['deuda.contrato.cliente']);
        
        // Aplicar los mismos filtros que en listaPagos
        if ($request->fecha_desde) {
            $query->where('fecha_pago', '>=', $request->fecha_desde);
        }
        
        if ($request->fecha_hasta) {
            $query->where('fecha_pago', '<=', $request->fecha_hasta);
        }
        
        if ($request->cliente) {
            $query->whereHas('deuda.contrato.cliente', function($q) use ($request) {
                $q->where('id', $request->cliente);
            });
        }
        
        if ($request->tipo_pago) {
            $query->where('metodo_pago', $request->tipo_pago);
        }
        
        if ($request->estado) {
            $query->where('estado', $request->estado);
        }
        
        $pagos = $query->orderBy('fecha_pago', 'desc')->get();
        $total = $pagos->sum('monto');
        
        return view('finanzas.pdf.lista-pagos', compact('pagos', 'total', 'request'));
    }

    /**
     * Registrar pagos desde Excel
     */
    public function registrarDesdeExcel()
    {
        // Historial de cargas previas (se implementará con modelo CargaArchivo)
        $historialCargas = collect([]); // Colección vacía con paginación
        $historialCargas = new \Illuminate\Pagination\LengthAwarePaginator(
            [],
            0,
            10,
            1,
            ['path' => request()->url(), 'pageName' => 'page']
        );
        
        return view('finanzas.registrar-excel', compact('historialCargas'));
    }

    /**
     * Descargar plantilla CSV para carga masiva de pagos
     */
    public function descargarPlantilla()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="plantilla_pagos.csv"',
        ];

        $contenido = "fecha_pago,cliente_id,monto,tipo_pago\n".
                     "01/12/2024,1,50.00,efectivo\n".
                     "02/12/2024,2,75.50,transferencia\n";

        return response($contenido, 200, $headers);
    }

    /**
     * Procesar archivo Excel/CSV de pagos (modo validación ligera)
     */
    public function procesarExcel(Request $request)
    {
        $request->validate([
            'archivo' => 'required|file',
        ]);

        $file = $request->file('archivo');
        $extension = strtolower($file->getClientOriginalExtension());

        // Por ahora procesamos solo CSV para mantener dependencias mínimas
        if (!in_array($extension, ['csv'])) {
            return response()->json([
                'success' => false,
                'message' => 'Por ahora solo se admite formato CSV (.csv). Convierte tu Excel a CSV e intenta nuevamente.'
            ], 422);
        }

        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo leer el archivo subido.'
            ], 422);
        }

        // Leer cabeceras
        $headers = fgetcsv($handle);
        $headers = array_map(function($h){ return strtolower(trim($h)); }, $headers ?: []);

        $requeridas = ['fecha_pago','cliente_id','monto','tipo_pago'];
        foreach ($requeridas as $req) {
            if (!in_array($req, $headers)) {
                fclose($handle);
                return response()->json([
                    'success' => false,
                    'message' => "Falta la columna requerida: $req"
                ], 422);
            }
        }

        $idx = array_flip($headers);
        $total = 0; $exitosos = 0; $errores = 0; $omitidos = 0;
        $detallesErrores = []; $detallesExitosos = [];

        $fila = 1; // considerando que ya leímos encabezado
        while (($row = fgetcsv($handle)) !== false) {
            $fila++;
            if (count($row) === 1 && trim($row[0]) === '') { continue; }

            $total++;
            $dato = [
                'fecha_pago' => $row[$idx['fecha_pago']] ?? null,
                'cliente_id' => $row[$idx['cliente_id']] ?? null,
                'monto' => $row[$idx['monto']] ?? null,
                'tipo_pago' => strtolower(trim($row[$idx['tipo_pago']] ?? '')),
            ];

            // Validaciones básicas
            $erroresFila = [];
            if (!$dato['fecha_pago']) { $erroresFila[] = 'fecha_pago requerido'; }
            if (!$dato['cliente_id']) { $erroresFila[] = 'cliente_id requerido'; }
            if (!is_numeric($dato['monto'])) { $erroresFila[] = 'monto inválido'; }
            if (!in_array($dato['tipo_pago'], ['efectivo','transferencia','tarjeta','qr'])) {
                $erroresFila[] = 'tipo_pago inválido';
            }

            if (!empty($erroresFila)) {
                $errores++;
                $detallesErrores[] = [
                    'fila' => $fila,
                    'datos' => $dato,
                    'error' => implode('; ', $erroresFila),
                ];
                continue;
            }

            // En esta implementación no persistimos en BD; solo simulamos éxito
            $exitosos++;
            $detallesExitosos[] = [
                'cliente' => $dato['cliente_id'],
                'fecha' => $dato['fecha_pago'],
                'monto' => (float)$dato['monto'],
                'tipo_pago' => $dato['tipo_pago'],
            ];
        }
        fclose($handle);

        return response()->json([
            'success' => true,
            'resultados' => [
                'total' => $total,
                'exitosos' => $exitosos,
                'omitidos' => $omitidos,
                'errores' => $errores,
                'detalles_errores' => $detallesErrores,
                'detalles_exitosos' => $detallesExitosos,
            ]
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\TicketSoporte;
use App\Models\Factura;
use App\Models\Pago;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        // Estadísticas generales
        $estadisticas = [
            'total_clientes' => Cliente::where('estado', true)->count(),
            'total_productos' => Producto::where('estado', true)->count(),
            'tickets_pendientes' => TicketSoporte::where('estado', 'pendiente')->count(),
            'facturas_pendientes' => Factura::where('estado', 'pendiente')->count(),
            'ingresos_mes' => Factura::where('estado', 'pagada')
                                    ->whereRaw('strftime("%m", fecha_pago) = ?', [now()->format('m')])
                                    ->sum('total'),
            'alertas_stock' => Producto::stockBajo()->count()
        ];

        // Tickets por estado
        $ticketsPorEstado = TicketSoporte::select('estado', DB::raw('count(*) as total'))
                                       ->groupBy('estado')
                                       ->pluck('total', 'estado')
                                       ->toArray();

        // Ventas mensuales (últimos 6 meses)
        $ventasMensuales = Factura::select(
                                DB::raw('strftime("%m", fecha_emision) as mes'),
                                DB::raw('strftime("%Y", fecha_emision) as año'),
                                DB::raw('SUM(total) as total')
                            )
                            ->where('estado', 'pagada')
                            ->where('fecha_emision', '>=', now()->subMonths(6))
                            ->groupBy('año', 'mes')
                            ->orderBy('año', 'desc')
                            ->orderBy('mes', 'desc')
                            ->get();

        // Productos con stock bajo
        $productosStockBajo = Producto::stockBajo()
                                    ->with('proveedor')
                                    ->take(10)
                                    ->get();

        // Tickets recientes
        $ticketsRecientes = TicketSoporte::with('cliente', 'tecnico')
                                       ->orderBy('created_at', 'desc')
                                       ->take(10)
                                       ->get();

        // Facturas vencidas
        $facturasVencidas = Factura::vencidas()
                                  ->with('cliente')
                                  ->take(10)
                                  ->get();

        // Clientes más activos
        $clientesActivos = Cliente::withCount('tickets')
                                ->withCount('facturas')
                                ->orderBy('tickets_count', 'desc')
                                ->take(10)
                                ->get();

        // Ingresos por día (último mes)
        $ingresosDiarios = Pago::select(
                                DB::raw('DATE(fecha_pago) as fecha'),
                                DB::raw('SUM(monto) as total')
                            )
                            ->where('estado', 'confirmado')
                            ->where('fecha_pago', '>=', now()->subDays(30))
                            ->groupBy('fecha')
                            ->orderBy('fecha', 'desc')
                            ->get();

        return view('dashboard.index', compact(
            'estadisticas',
            'ticketsPorEstado',
            'ventasMensuales',
            'productosStockBajo',
            'ticketsRecientes',
            'facturasVencidas',
            'clientesActivos',
            'ingresosDiarios'
        ));
    }

    /**
     * Get chart data for AJAX requests
     */
    public function chartData(Request $request)
    {
        $tipo = $request->get('tipo');
        
        switch ($tipo) {
            case 'tickets_estado':
                return response()->json(
                    TicketSoporte::select('estado', DB::raw('count(*) as total'))
                                ->groupBy('estado')
                                ->pluck('total', 'estado')
                );
                
            case 'ventas_mensuales':
                return response()->json(
                    Factura::select(
                        DB::raw('strftime("%m", fecha_emision) as mes'),
                        DB::raw('strftime("%Y", fecha_emision) as año'),
                        DB::raw('SUM(total) as total')
                    )
                    ->where('estado', 'pagada')
                    ->where('fecha_emision', '>=', now()->subMonths(12))
                    ->groupBy('año', 'mes')
                    ->orderBy('año', 'asc')
                    ->orderBy('mes', 'asc')
                    ->get()
                );
                
            case 'productos_categoria':
                return response()->json(
                    Producto::select('categoria', DB::raw('count(*) as total'))
                           ->groupBy('categoria')
                           ->pluck('total', 'categoria')
                );
                
            default:
                return response()->json(['error' => 'Tipo de gráfico no válido'], 400);
        }
    }

    /**
     * Get summary statistics
     */
    public function estadisticas()
    {
        $estadisticas = [
            'clientes' => [
                'total' => Cliente::count(),
                'activos' => Cliente::where('estado', true)->count(),
                'nuevos_mes' => Cliente::whereRaw('strftime("%m", fecha_registro) = ?', [now()->format('m')])->count()
            ],
            'productos' => [
                'total' => Producto::count(),
                'stock_bajo' => Producto::stockBajo()->count(),
                'valor_inventario' => Producto::sum(DB::raw('stock_actual * precio_compra'))
            ],
            'tickets' => [
                'total' => TicketSoporte::count(),
                'pendientes' => TicketSoporte::where('estado', 'pendiente')->count(),
                'resueltos_mes' => TicketSoporte::where('estado', 'resuelto')
                                                ->whereRaw('strftime("%m", fecha_resolucion) = ?', [now()->format('m')])
                                                ->count()
            ],
            'facturas' => [
                'total' => Factura::count(),
                'pendientes' => Factura::where('estado', 'pendiente')->count(),
                'vencidas' => Factura::vencidas()->count(),
                'ingresos_mes' => Factura::where('estado', 'pagada')
                                        ->whereRaw('strftime("%m", fecha_pago) = ?', [now()->format('m')])
                                        ->sum('total')
            ]
        ];

        return response()->json($estadisticas);
    }

    /**
     * Export dashboard data
     */
    public function exportar(Request $request)
    {
        $tipo = $request->get('tipo');
        
        switch ($tipo) {
            case 'resumen':
                return $this->exportarResumen();
            case 'tickets':
                return $this->exportarTickets();
            case 'facturas':
                return $this->exportarFacturas();
            default:
                return redirect()->back()->with('error', 'Tipo de exportación no válido');
        }
    }

    private function exportarResumen()
    {
        // Implementar exportación de resumen
        return response()->download(storage_path('app/exports/resumen_dashboard.pdf'));
    }

    private function exportarTickets()
    {
        // Implementar exportación de tickets
        return response()->download(storage_path('app/exports/tickets_resumen.pdf'));
    }

    private function exportarFacturas()
    {
        // Implementar exportación de facturas
        return response()->download(storage_path('app/exports/facturas_resumen.pdf'));
    }
}

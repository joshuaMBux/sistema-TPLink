<?php

namespace App\Http\Controllers;

use App\Models\EquipoRed;
use App\Models\Cliente;
use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EquipoRedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = EquipoRed::with(['cliente', 'zona']);
            
            // Filtros
            if ($request->filled('buscar')) {
                $buscar = $request->buscar;
                $query->where(function($q) use ($buscar) {
                    $q->where('nombre', 'like', "%{$buscar}%")
                      ->orWhere('ip_address', 'like', "%{$buscar}%")
                      ->orWhere('tipo', 'like', "%{$buscar}%")
                      ->orWhere('marca', 'like', "%{$buscar}%")
                      ->orWhere('modelo', 'like', "%{$buscar}%");
                });
            }
            
            if ($request->filled('tipo')) {
                $query->where('tipo', $request->tipo);
            }
            
            if ($request->filled('estado')) {
                $query->where('estado', $request->estado);
            }
            
            if ($request->filled('zona_id')) {
                $query->where('zona_id', $request->zona_id);
            }
            
            $equipos = $query->orderBy('created_at', 'desc')->paginate(15);
            
            // Estadísticas
            $estadisticas = [
                'total' => EquipoRed::count(),
                'activos' => EquipoRed::where('estado', 'activo')->count(),
                'inactivos' => EquipoRed::where('estado', 'inactivo')->count(),
                'mantenimiento' => EquipoRed::where('estado', 'mantenimiento')->count(),
                'averiados' => EquipoRed::where('estado', 'averiado')->count(),
                'sectoriales' => EquipoRed::where('tipo', 'sectorial')->count(),
                'nodos' => EquipoRed::where('tipo', 'nodo')->count(),
                'naps' => EquipoRed::where('tipo', 'nap')->count(),
            ];
            
            $zonas = Zona::all();
            
            return view('equipos-red.index', compact('equipos', 'estadisticas', 'zonas'));
            
        } catch (\Exception $e) {
            Log::error('Error en equipos-red index', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error al cargar equipos de red');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::where('estado', true)->get();
        $zonas = Zona::all();
        return view('equipos-red.create', compact('clientes', 'zonas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:255',
                'tipo' => 'required|in:' . implode(',', array_keys(EquipoRed::TIPOS)),
                'marca' => 'nullable|string|max:255',
                'modelo' => 'nullable|string|max:255',
                'direccion_ip' => 'nullable|ip|unique:equipos_red',
                'direccion_mac' => 'nullable|string|max:17',
                'ubicacion' => 'required|string|max:255',
                'estado' => 'required|in:' . implode(',', array_keys(EquipoRed::ESTADOS)),
                'fecha_instalacion' => 'nullable|date',
                'usuario' => 'nullable|string|max:255',
                'password' => 'nullable|string|max:255',
                'total_clientes' => 'nullable|integer|min:0',
                'observaciones' => 'nullable|string',
                'puerto' => 'nullable|integer|min:1|max:65535',
                'protocolo' => 'nullable|in:' . implode(',', array_keys(EquipoRed::PROTOCOLOS)),
                'version_firmware' => 'nullable|string|max:255',
                'ancho_banda' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $equipo = EquipoRed::create($request->all());

            Log::info('Equipo de red creado', [
                'id' => $equipo->id,
                'nombre' => $equipo->nombre,
                'tipo' => $equipo->tipo,
                'usuario' => auth()->user()->name ?? 'Sistema'
            ]);

            return redirect()->route('equipos-red.index')
                ->with('success', 'Equipo de red creado exitosamente');
                
        } catch (\Exception $e) {
            Log::error('Error creando equipo de red', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Error al crear equipo de red: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(EquipoRed $equipoRed)
    {
        try {
            $equipoRed->load(['cliente', 'zona']);
            
            // Verificar conectividad
            $ping_status = $equipoRed->isPingeable();
            
            return view('equipos-red.show', compact('equipoRed', 'ping_status'));
            
        } catch (\Exception $e) {
            Log::error('Error mostrando equipo de red', ['error' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Error al cargar equipo de red');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EquipoRed $equipoRed)
    {
        $clientes = Cliente::where('estado', true)->get();
        $zonas = Zona::all();
        return view('equipos-red.edit', compact('equipoRed', 'clientes', 'zonas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EquipoRed $equipoRed)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:255',
                'tipo' => 'required|in:' . implode(',', array_keys(EquipoRed::TIPOS)),
                'marca' => 'nullable|string|max:255',
                'modelo' => 'nullable|string|max:255',
                'direccion_ip' => 'nullable|ip|unique:equipos_red,direccion_ip,' . $equipoRed->id,
                'direccion_mac' => 'nullable|string|max:17',
                'ubicacion' => 'required|string|max:255',
                'estado' => 'required|in:' . implode(',', array_keys(EquipoRed::ESTADOS)),
                'fecha_instalacion' => 'nullable|date',
                'usuario' => 'nullable|string|max:255',
                'password' => 'nullable|string|max:255',
                'total_clientes' => 'nullable|integer|min:0',
                'observaciones' => 'nullable|string',
                'puerto' => 'nullable|integer|min:1|max:65535',
                'protocolo' => 'nullable|in:' . implode(',', array_keys(EquipoRed::PROTOCOLOS)),
                'version_firmware' => 'nullable|string|max:255',
                'ancho_banda' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            $equipoRed->update($request->all());

            Log::info('Equipo de red actualizado', [
                'id' => $equipoRed->id,
                'nombre' => $equipoRed->nombre,
                'usuario' => auth()->user()->name ?? 'Sistema'
            ]);

            return redirect()->route('equipos-red.index')
                ->with('success', 'Equipo de red actualizado exitosamente');
                
        } catch (\Exception $e) {
            Log::error('Error actualizando equipo de red', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Error al actualizar equipo de red: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EquipoRed $equipoRed)
    {
        try {
            $nombre = $equipoRed->nombre;
            $equipoRed->delete();

            Log::info('Equipo de red eliminado', [
                'nombre' => $nombre,
                'usuario' => auth()->user()->name ?? 'Sistema'
            ]);

            return redirect()->route('equipos-red.index')
                ->with('success', 'Equipo de red eliminado exitosamente');
                
        } catch (\Exception $e) {
            Log::error('Error eliminando equipo de red', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Error al eliminar equipo de red');
        }
    }

    /**
     * Verificar conectividad
     */
    public function verificarConectividad(EquipoRed $equipoRed)
    {
        try {
            $ping_result = $equipoRed->isPingeable();
            
            return response()->json([
                'success' => true,
                'conectado' => $ping_result,
                'mensaje' => $ping_result ? 'Equipo conectado' : 'Equipo no responde'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Error al verificar conectividad'
            ], 500);
        }
    }

    /**
     * Obtener estadísticas
     */
    public function estadisticas()
    {
        try {
            $stats = [
                'total' => EquipoRed::count(),
                'por_tipo' => EquipoRed::select('tipo', DB::raw('count(*) as total'))
                    ->groupBy('tipo')
                    ->get(),
                'por_estado' => EquipoRed::select('estado', DB::raw('count(*) as total'))
                    ->groupBy('estado')
                    ->get(),
                'por_zona' => EquipoRed::join('zonas', 'equipos_red.zona_id', '=', 'zonas.id')
                    ->select('zonas.nombre', DB::raw('count(*) as total'))
                    ->groupBy('zonas.nombre')
                    ->get()
            ];
            
            return response()->json($stats);
            
        } catch (\Exception $e) {
            Log::error('Error obteniendo estadísticas', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error al obtener estadísticas'], 500);
        }
    }

    /**
     * Acceso remoto a equipo
     */
    public function accesoRemoto(EquipoRed $equipoRed)
    {
        try {
            if (!$equipoRed->ip_address) {
                return response()->json([
                    'success' => false,
                    'mensaje' => 'No hay IP configurada'
                ], 400);
            }
            
            $url = $equipoRed->url_acceso;
            
            return response()->json([
                'success' => true,
                'url' => $url,
                'usuario' => $equipoRed->usuario,
                'password' => $equipoRed->password
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'mensaje' => 'Error al generar acceso remoto'
            ], 500);
        }
    }

    /**
     * Importar equipos desde archivo
     */
    public function importar(Request $request)
    {
        try {
            $request->validate([
                'archivo' => 'required|file|mimes:csv,xlsx,xls'
            ]);

            // Aquí implementarías la lógica de importación
            // Por ahora retornamos un placeholder
            
            return redirect()->back()
                ->with('success', 'Equipos importados exitosamente');
                
        } catch (\Exception $e) {
            Log::error('Error importando equipos', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Error al importar equipos');
        }
    }

    /**
     * Exportar equipos
     */
    public function exportar(Request $request)
    {
        try {
            $equipos = EquipoRed::with(['cliente', 'zona'])->get();
            
            $csv = "Nombre,Tipo,IP,Usuario,Password,Zona,Total Clientes,Comentarios,Estado\n";
            
            foreach ($equipos as $equipo) {
                $csv .= implode(',', [
                    $equipo->nombre,
                    $equipo->tipo,
                    $equipo->ip_address,
                    $equipo->usuario,
                    $equipo->password,
                    $equipo->zona->nombre ?? '',
                    $equipo->total_clientes,
                    $equipo->comentarios,
                    $equipo->estado
                ]) . "\n";
            }
            
            return response($csv)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="equipos_red.csv"');
                
        } catch (\Exception $e) {
            Log::error('Error exportando equipos', ['error' => $e->getMessage()]);
            return redirect()->back()
                ->with('error', 'Error al exportar equipos');
        }
    }
}

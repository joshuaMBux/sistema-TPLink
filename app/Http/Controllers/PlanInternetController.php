<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PlanInternet;

class PlanInternetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $planes = PlanInternet::orderBy('precio')->paginate(15);
            
            $estadisticas = [
                'total' => PlanInternet::count(),
                'activos' => PlanInternet::where('activo', true)->count(),
                'inactivos' => PlanInternet::where('activo', false)->count(),
                'precio_promedio' => round(PlanInternet::where('activo', true)->avg('precio') ?? 0, 2),
                'velocidad_promedio' => round(PlanInternet::where('activo', true)->avg('velocidad_bajada') ?? 0, 2),
                'clientes_activos' => PlanInternet::sum('activos') ?? 0
            ];

            return view('planes-internet.index', compact('planes', 'estadisticas'));
        } catch (\Exception $e) {
            return back()->with('error', 'Error al cargar los planes: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('planes-internet.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'velocidad_bajada' => 'required|numeric|min:0',
            'velocidad_subida' => 'required|numeric|min:0',
            'precio' => 'required|numeric|min:0',
            'instalacion' => 'nullable|numeric|min:0',
            'tipo' => 'required|in:residencial,empresarial,corporativo'
        ]);

        $descarga_subida = $request->velocidad_bajada . 'M/' . $request->velocidad_subida . 'M';

        PlanInternet::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'velocidad_bajada' => $request->velocidad_bajada,
            'velocidad_subida' => $request->velocidad_subida,
            'descarga_subida' => $descarga_subida,
            'precio' => $request->precio,
            'instalacion' => $request->instalacion ?? 0,
            'tipo' => $request->tipo,
            'activo' => true,
            'estado' => true,
            'activos' => 0
        ]);

        return redirect()->route('planes-internet.index')
                        ->with('success', 'Plan de internet creado exitosamente.');
    }

    public function show(PlanInternet $planInternet)
    {
        // Listado paginado de clientes asociados a este plan
        $clientes = \App\Models\Cliente::with('zona')
            ->where('plan_internet_id', $planInternet->id)
            ->orderBy('nombre')
            ->paginate(10);

        return view('planes-internet.show', compact('planInternet', 'clientes'));
    }

    public function edit(PlanInternet $planInternet)
    {
        return view('planes-internet.edit', compact('planInternet'));
    }

    public function update(Request $request, PlanInternet $planInternet)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'velocidad_bajada' => 'required|numeric|min:0',
            'velocidad_subida' => 'required|numeric|min:0',
            'precio' => 'required|numeric|min:0',
            'instalacion' => 'nullable|numeric|min:0',
            'tipo' => 'required|in:residencial,empresarial,corporativo'
        ]);

        $descarga_subida = $request->velocidad_bajada . 'M/' . $request->velocidad_subida . 'M';

        $planInternet->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'velocidad_bajada' => $request->velocidad_bajada,
            'velocidad_subida' => $request->velocidad_subida,
            'descarga_subida' => $descarga_subida,
            'precio' => $request->precio,
            'instalacion' => $request->instalacion ?? 0,
            'tipo' => $request->tipo
        ]);

        return redirect()->route('planes-internet.index')
                        ->with('success', 'Plan de internet actualizado exitosamente.');
    }

    public function destroy(PlanInternet $planInternet)
    {
        $planInternet->delete();
        return redirect()->route('planes-internet.index')
                        ->with('success', 'Plan de internet eliminado exitosamente.');
    }

    public function toggleStatus(PlanInternet $planInternet)
    {
        $planInternet->update([
            'activo' => !$planInternet->activo,
            'estado' => !$planInternet->activo
        ]);

        $status = $planInternet->activo ? 'activado' : 'desactivado';
        return redirect()->route('planes-internet.index')
                        ->with('success', "Plan {$status} exitosamente.");
    }
}

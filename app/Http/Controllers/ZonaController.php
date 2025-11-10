<?php

namespace App\Http\Controllers;

use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ZonaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $zonas = Zona::orderBy('nombre')->paginate(15);
        return view('zonas.index', compact('zonas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('zonas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'departamento' => 'required|string|max:255',
            'estado' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Zona::create($request->all());

        return redirect()->route('zonas.index')
                        ->with('success', 'Zona creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Zona $zona)
    {
        $zona->load('clientes');
        return view('zonas.show', compact('zona'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Zona $zona)
    {
        return view('zonas.edit', compact('zona'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Zona $zona)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'departamento' => 'required|string|max:255',
            'estado' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $zona->update($request->all());

        return redirect()->route('zonas.index')
                        ->with('success', 'Zona actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Zona $zona)
    {
        // Verificar si la zona tiene clientes asignados
        if ($zona->clientes()->count() > 0) {
            return redirect()->route('zonas.index')
                           ->with('error', 'No se puede eliminar la zona porque tiene clientes asignados.');
        }

        $zona->delete();
        return redirect()->route('zonas.index')
                        ->with('success', 'Zona eliminada exitosamente.');
    }

    /**
     * Search zonas.
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        
        $zonas = Zona::where('nombre', 'like', "%{$query}%")
                    ->orWhere('descripcion', 'like', "%{$query}%")
                    ->orWhere('departamento', 'like', "%{$query}%")
                    ->orderBy('nombre')
                    ->paginate(15);
        
        return view('zonas.index', compact('zonas'));
    }
}

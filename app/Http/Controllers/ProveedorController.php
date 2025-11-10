<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProveedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Proveedor::query();
        
        // Filtrar por estado
        if ($request->filled('estado')) {
            $query->where('activo', $request->estado);
        }
        
        // Filtrar por tipo
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }
        
        // Búsqueda
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('email', 'like', "%{$buscar}%")
                  ->orWhere('telefono', 'like', "%{$buscar}%")
                  ->orWhere('contacto_principal', 'like', "%{$buscar}%");
            });
        }
        
        $proveedores = $query->orderBy('nombre')->paginate(15);
        
        return view('proveedores.index', compact('proveedores'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('proveedores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'razon_social' => 'required|string|max:255',
            'nit' => 'required|string|unique:proveedores,nit',
            'telefono' => 'required|string|max:15',
            'email' => 'required|email|unique:proveedores,email',
            'direccion' => 'required|string',
            'ciudad' => 'required|string|max:100',
            'contacto_principal' => 'required|string|max:255',
            'tipo_proveedor' => 'required|in:equipos,servicios,consumibles',
            'pais' => 'nullable|string|max:100',
            'sitio_web' => 'nullable|url|max:255',
            'calificacion' => 'nullable|integer|min:1|max:5',
            'notas' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $proveedor = Proveedor::create([
            'nombre' => $request->nombre,
            'razon_social' => $request->razon_social,
            'nit' => $request->nit,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'direccion' => $request->direccion,
            'ciudad' => $request->ciudad,
            'contacto_principal' => $request->contacto_principal,
            'tipo_proveedor' => $request->tipo_proveedor,
            'pais' => $request->pais ?? 'Bolivia',
            'sitio_web' => $request->sitio_web,
            'calificacion' => $request->calificacion,
            'notas' => $request->notas,
            'fecha_registro' => now(),
            'estado' => $request->has('activo') ? true : false
        ]);

        return redirect()->route('proveedores.index')
                        ->with('success', 'Proveedor creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proveedor $proveedor)
    {
        // $proveedor->load('productos', 'compras'); // TODO: Implementar cuando existan estas relaciones
        return view('proveedores.show', compact('proveedor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.edit', compact('proveedor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Proveedor $proveedor)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'razon_social' => 'required|string|max:255',
            'nit' => 'required|string|unique:proveedores,nit,' . $proveedor->id,
            'telefono' => 'required|string|max:15',
            'email' => 'required|email|unique:proveedores,email,' . $proveedor->id,
            'direccion' => 'required|string',
            'ciudad' => 'required|string|max:100',
            'contacto_principal' => 'required|string|max:255',
            'tipo_proveedor' => 'required|in:equipos,servicios,consumibles'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $proveedor->update($request->all());

        return redirect()->route('proveedores.index')
                        ->with('success', 'Proveedor actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proveedor $proveedor)
    {
        $proveedor->update(['estado' => false]);
        
        return redirect()->route('proveedores.index')
                        ->with('success', 'Proveedor desactivado exitosamente.');
    }

    /**
     * Search providers
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        
        $proveedores = Proveedor::where('nombre', 'like', "%{$query}%")
                               ->orWhere('razon_social', 'like', "%{$query}%")
                               ->orWhere('nit', 'like', "%{$query}%")
                               ->orWhere('email', 'like', "%{$query}%")
                               ->with('productos', 'compras')
                               ->paginate(15);
        
        return view('proveedores.index', compact('proveedores'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::with(['facturas', 'tickets', 'zona', 'contratos'])
                          ->paginate(15);
        
        return view('clientes.index', compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $zonas = \App\Models\Zona::where('estado', true)->orderBy('nombre')->get();
        
        return view('clientes.create', compact('zonas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Log para debug
        \Log::info('Datos recibidos en cliente.store:', $request->all());
        
        try {
            // Validación de datos
            $request->validate([
                'nombre' => 'required|string|max:255',
                'apellido' => 'required|string|max:255',
                'email' => 'required|email|unique:clientes,email',
                'telefono' => 'required|string|max:15',
                'direccion' => 'required|string',
                'ciudad' => 'required|string|max:100',
                'departamento' => 'required|in:Santa Cruz,La Paz,Cochabamba,Oruro,Potosí,Tarija,Chuquisaca,Beni,Pando',
                'tipo_cliente' => 'required|in:individual,empresa',
                'documento_identidad' => 'required|string|unique:clientes,documento_identidad',
                'empresa' => 'nullable|string|max:255',
                'zona_id' => 'nullable|exists:zonas,id',
                'servicio' => 'nullable|string|max:255',
                'ip' => 'nullable|ip',
                'router' => 'nullable|string|max:255',
                'direccion_completa' => 'nullable|string',
                'fecha_registro' => 'required|date'
            ]);

            \Log::info('Validación pasada, creando cliente...');

            // Crear cliente
            $cliente = new Cliente();
            $cliente->nombre = $request->nombre;
            $cliente->apellido = $request->apellido;
            $cliente->email = $request->email;
            $cliente->telefono = $request->telefono;
            $cliente->direccion = $request->direccion;
            $cliente->ciudad = $request->ciudad;
            $cliente->departamento = $request->departamento;
            $cliente->tipo_cliente = $request->tipo_cliente;
            $cliente->documento_identidad = $request->documento_identidad;
            $cliente->empresa = $request->empresa;
            $cliente->zona_id = $request->zona_id;
            $cliente->servicio = $request->servicio;
            $cliente->ip = $request->ip;
            $cliente->router = $request->router;
            $cliente->direccion_completa = $request->direccion_completa;
            $cliente->fecha_registro = $request->fecha_registro;
            $cliente->estado = true;
            $cliente->save();

            \Log::info('Cliente creado exitosamente:', ['cliente_id' => $cliente->id]);

            return redirect()->route('clientes.index')
                            ->with('success', 'Cliente creado exitosamente.');
                            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Errores de validación en cliente.store:', $e->errors());
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            \Log::error('Error al crear cliente:', ['error' => $e->getMessage()]);
            return redirect()->back()
                           ->with('error', 'Error al crear el cliente: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        $cliente->load(['facturas', 'tickets', 'zona', 'contratos']);
        return view('clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        $zonas = \App\Models\Zona::where('estado', true)->orderBy('nombre')->get();
        
        return view('clientes.edit', compact('cliente', 'zonas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        // Validación
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email,' . $cliente->id,
            'telefono' => 'required|string|max:15',
            'direccion' => 'required|string',
            'ciudad' => 'required|string|max:100',
            'departamento' => 'required|in:Santa Cruz,La Paz,Cochabamba,Oruro,Potosí,Tarija,Chuquisaca,Beni,Pando',
            'tipo_cliente' => 'required|in:individual,empresa',
            'documento_identidad' => 'required|string|unique:clientes,documento_identidad,' . $cliente->id,
            'empresa' => 'nullable|string|max:255',
            'zona_id' => 'nullable|exists:zonas,id',
            'servicio' => 'nullable|string|max:255',
            'ip' => 'nullable|ip',
            'router' => 'nullable|string|max:255',
            'direccion_completa' => 'nullable|string',
            'fecha_registro' => 'required|date'
        ]);

        // Actualizar cliente
        $cliente->nombre = $request->nombre;
        $cliente->apellido = $request->apellido;
        $cliente->email = $request->email;
        $cliente->telefono = $request->telefono;
        $cliente->direccion = $request->direccion;
        $cliente->ciudad = $request->ciudad;
        $cliente->tipo_cliente = $request->tipo_cliente;
        $cliente->documento_identidad = $request->documento_identidad;
        $cliente->empresa = $request->empresa;
        $cliente->zona_id = $request->zona_id;
        $cliente->servicio = $request->servicio;
        $cliente->ip = $request->ip;
        $cliente->router = $request->router;
        $cliente->direccion_completa = $request->direccion_completa;
        $cliente->fecha_registro = $request->fecha_registro;
        if ($request->has('estado')) {
            $cliente->estado = $request->estado;
        }
        $cliente->save();

        return redirect()->route('clientes.index')
                        ->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        \Log::info('Intentando desactivar cliente:', ['cliente_id' => $cliente->id, 'nombre' => $cliente->nombre]);
        
        try {
            $cliente->update(['estado' => false]);
            
            \Log::info('Cliente desactivado exitosamente:', ['cliente_id' => $cliente->id]);
            
            return redirect()->route('clientes.index')
                            ->with('success', 'Cliente desactivado exitosamente.');
        } catch (\Exception $e) {
            \Log::error('Error al desactivar cliente:', ['error' => $e->getMessage(), 'cliente_id' => $cliente->id]);
            
            return redirect()->route('clientes.index')
                            ->with('error', 'Error al desactivar el cliente: ' . $e->getMessage());
        }
    }

    /**
     * Permanently delete the specified resource from storage.
     */
    public function forceDestroy(Cliente $cliente)
    {
        \Log::info('Intentando eliminar permanentemente cliente:', ['cliente_id' => $cliente->id, 'nombre' => $cliente->nombre]);
        
        try {
            // Verificar si el cliente tiene relaciones importantes
            $tieneFacturas = $cliente->facturas()->count() > 0;
            $tieneTickets = $cliente->tickets()->count() > 0;
            $tieneContratos = $cliente->contratos()->count() > 0;
            
            if ($tieneFacturas || $tieneTickets || $tieneContratos) {
                \Log::warning('Cliente tiene relaciones, no se puede eliminar:', [
                    'cliente_id' => $cliente->id,
                    'facturas' => $tieneFacturas,
                    'tickets' => $tieneTickets,
                    'contratos' => $tieneContratos
                ]);
                
                return redirect()->route('clientes.index')
                                ->with('error', 'No se puede eliminar el cliente porque tiene facturas, tickets o contratos asociados. Use la opción de desactivar.');
            }
            
            $nombreCliente = $cliente->nombre . ' ' . $cliente->apellido;
            $cliente->delete();
            
            \Log::info('Cliente eliminado permanentemente:', ['cliente_nombre' => $nombreCliente]);
            
            return redirect()->route('clientes.index')
                            ->with('success', "Cliente '{$nombreCliente}' eliminado permanentemente.");
        } catch (\Exception $e) {
            \Log::error('Error al eliminar permanentemente cliente:', ['error' => $e->getMessage(), 'cliente_id' => $cliente->id]);
            
            return redirect()->route('clientes.index')
                            ->with('error', 'Error al eliminar el cliente: ' . $e->getMessage());
        }
    }

    /**
     * Search clients
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        
        $clientes = Cliente::where('nombre', 'like', "%{$query}%")
                          ->orWhere('apellido', 'like', "%{$query}%")
                          ->orWhere('email', 'like', "%{$query}%")
                          ->orWhere('documento_identidad', 'like', "%{$query}%")
                          ->paginate(15);
        
        return view('clientes.index', compact('clientes'));
    }
}

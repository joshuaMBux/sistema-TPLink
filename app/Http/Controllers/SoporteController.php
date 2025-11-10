<?php

namespace App\Http\Controllers;

use App\Models\TicketSoporte;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class SoporteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $soportes = TicketSoporte::with('cliente', 'tecnico')
                              ->orderBy('created_at', 'desc')
                              ->paginate(15);
        
        $tecnicos = User::where('rol', 'tecnico')->get();
        
        $estadisticas = [
            'pendientes' => TicketSoporte::where('estado', 'pendiente')->count(),
            'en_proceso' => TicketSoporte::where('estado', 'en_proceso')->count(),
            'resueltos' => TicketSoporte::where('estado', 'resuelto')->count(),
            'criticos' => TicketSoporte::where('prioridad', 'critica')->count()
        ];
        
        return view('soporte.index', compact('soportes', 'tecnicos', 'estadisticas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::where('estado', true)->get();
        $tecnicos = User::where('rol', 'tecnico')->where('estado', true)->get();
        
        return view('soporte.create', compact('clientes', 'tecnicos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Log para debug
        \Log::info('Datos recibidos en soporte.store:', $request->all());
        
        $validator = Validator::make($request->all(), [
            'cliente_id' => 'required|exists:clientes,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'prioridad' => 'required|in:baja,media,alta,critica',
            'categoria' => 'required|string',
            'tecnico_id' => 'nullable|exists:users,id'
        ]);

        if ($validator->fails()) {
            \Log::error('Errores de validación en soporte.store:', $validator->errors()->toArray());
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            $ticket = TicketSoporte::create([
                'cliente_id' => $request->cliente_id,
                'tecnico_id' => $request->tecnico_id,
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'prioridad' => $request->prioridad,
                'categoria' => $request->categoria,
                'estado' => $request->tecnico_id ? 'asignado' : 'pendiente',
                'fecha_creacion' => now(),
                'fecha_asignacion' => $request->tecnico_id ? now() : null
            ]);
            
            \Log::info('Ticket creado exitosamente:', ['ticket_id' => $ticket->id]);
            
            return redirect()->route('soporte.index')
                            ->with('success', 'Ticket de soporte creado exitosamente.');
                            
        } catch (\Exception $e) {
            \Log::error('Error al crear ticket:', ['error' => $e->getMessage()]);
            return redirect()->back()
                           ->with('error', 'Error al crear el ticket: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TicketSoporte $soporte)
    {
        $soporte->load('cliente', 'tecnico');
        return view('soporte.show', compact('soporte'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TicketSoporte $soporte)
    {
        $clientes = Cliente::where('estado', true)->get();
        $tecnicos = User::where('rol', 'tecnico')->where('estado', true)->get();
        
        return view('soporte.edit', compact('soporte', 'clientes', 'tecnicos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TicketSoporte $soporte)
    {
        $validator = Validator::make($request->all(), [
            'cliente_id' => 'required|exists:clientes,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'prioridad' => 'required|in:baja,media,alta,critica',
            'categoria' => 'required|string',
            'tecnico_id' => 'nullable|exists:users,id',
            'estado' => 'required|in:pendiente,asignado,en_proceso,resuelto,cerrado'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $datosActualizacion = $request->all();

        // Si se asigna técnico por primera vez
        if ($request->tecnico_id && !$soporte->tecnico_id) {
            $datosActualizacion['fecha_asignacion'] = now();
            $datosActualizacion['estado'] = 'asignado';
        }

        // Si se resuelve el ticket
        if ($request->estado === 'resuelto' && $soporte->estado !== 'resuelto') {
            $datosActualizacion['fecha_resolucion'] = now();
        }

        $soporte->update($datosActualizacion);

        return redirect()->route('soporte.index')
                        ->with('success', 'Ticket actualizado exitosamente.');
    }

    /**
     * Assign ticket to technician
     */
    public function asignar(Request $request, TicketSoporte $soporte)
    {
        $validator = Validator::make($request->all(), [
            'tecnico_id' => 'required|exists:users,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator);
        }

        $soporte->update([
            'tecnico_id' => $request->tecnico_id,
            'estado' => 'asignado',
            'fecha_asignacion' => now()
        ]);

        return redirect()->route('soporte.show', $soporte)
                        ->with('success', 'Ticket asignado exitosamente.');
    }

    /**
     * Change ticket status
     */
    public function cambiarEstado(Request $request, TicketSoporte $soporte)
    {
        $validator = Validator::make($request->all(), [
            'estado' => 'required|in:pendiente,asignado,en_proceso,resuelto,cerrado',
            'observaciones' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator);
        }

        $datosActualizacion = [
            'estado' => $request->estado,
            'observaciones' => $request->observaciones
        ];

        if ($request->estado === 'resuelto') {
            $datosActualizacion['fecha_resolucion'] = now();
        }

        $soporte->update($datosActualizacion);

        return redirect()->route('soporte.show', $soporte)
                        ->with('success', 'Estado del ticket actualizado exitosamente.');
    }

    /**
     * Show tickets by technician
     */
    public function misTareas()
    {
        $soportes = TicketSoporte::where('tecnico_id', Auth::id())
                              ->with('cliente')
                              ->orderBy('prioridad', 'desc')
                              ->paginate(15);
        
        return view('soporte.mis-tareas', compact('soportes'));
    }

    /**
     * Search tickets
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        $estado = $request->get('estado');
        $prioridad = $request->get('prioridad');
        
        $tickets = TicketSoporte::with('cliente', 'tecnico')
                              ->where(function($q) use ($query) {
                                  if ($query) {
                                      $q->where('titulo', 'like', "%{$query}%")
                                        ->orWhere('descripcion', 'like', "%{$query}%")
                                        ->orWhereHas('cliente', function($c) use ($query) {
                                            $c->where('nombre', 'like', "%{$query}%")
                                              ->orWhere('apellido', 'like', "%{$query}%");
                                        });
                                  }
                              })
                              ->when($estado, function($q) use ($estado) {
                                  $q->where('estado', $estado);
                              })
                              ->when($prioridad, function($q) use ($prioridad) {
                                  $q->where('prioridad', $prioridad);
                              })
                              ->orderBy('created_at', 'desc')
                              ->paginate(15);
        
        $estadisticas = [
            'pendientes' => TicketSoporte::where('estado', 'pendiente')->count(),
            'en_proceso' => TicketSoporte::where('estado', 'en_proceso')->count(),
            'resueltos' => TicketSoporte::where('estado', 'resuelto')->count(),
            'criticos' => TicketSoporte::where('prioridad', 'critica')->count()
        ];
        
        return view('soporte.index', compact('tickets', 'estadisticas'));
    }

    /**
     * Remove the specified ticket from storage.
     */
    public function destroy(TicketSoporte $soporte)
    {
        try {
            $titulo = $soporte->titulo;
            $soporte->delete();
            
            return redirect()->route('soporte.index')
                            ->with('success', "Ticket '{$titulo}' eliminado exitosamente.");
        } catch (\Exception $e) {
            \Log::error('Error al eliminar ticket: ' . $e->getMessage());
            return redirect()->route('soporte.index')
                            ->with('error', 'Error al eliminar el ticket.');
        }
    }
}

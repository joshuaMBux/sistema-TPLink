<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Cliente;
use App\Models\Deuda;

class SimpleFinanzasController extends Controller
{
    public function obtenerDeudaCliente($id)
    {
        try {
            // Log para debug
            Log::info("Obteniendo deuda para cliente ID: {$id}");
            
            // Validar ID
            if (!$id || !is_numeric($id)) {
                Log::error("ID de cliente inválido: {$id}");
                return response()->json(['error' => 'ID inválido'], 400);
            }
            
            // Buscar cliente
            $cliente = Cliente::find($id);
            
            if (!$cliente) {
                Log::error("Cliente no encontrado con ID: {$id}");
                return response()->json(['error' => 'Cliente no encontrado'], 404);
            }
            
            Log::info("Cliente encontrado: {$cliente->nombre} {$cliente->apellido}");
            
            // Buscar deudas usando query builder para evitar problemas con el modelo
            $deudaTotal = \DB::table('deudas')
                ->where('cliente_id', $id)
                ->where('estado', 'pendiente')
                ->sum('monto') ?? 0;
            
            $deudas = \DB::table('deudas')
                ->where('cliente_id', $id)
                ->where('estado', 'pendiente')
                ->select('id', 'concepto', 'monto', 'fecha_vencimiento')
                ->get();
            
            Log::info("Deuda total encontrada: {$deudaTotal}");
            Log::info("Número de deudas: " . count($deudas));
            
            $response = [
                'success' => true,
                'cliente_id' => $id,
                'cliente_nombre' => $cliente->nombre . ' ' . $cliente->apellido,
                'deuda_total' => $deudaTotal,
                'deudas' => $deudas
            ];
            
            return response()->json($response);
            
        } catch (\Exception $e) {
            Log::error("Error en obtenerDeudaCliente: " . $e->getMessage());
            Log::error("Trace: " . $e->getTraceAsString());
            
            return response()->json([
                'error' => 'Error interno del servidor',
                'message' => $e->getMessage(),
                'debug' => config('app.debug') ? $e->getTraceAsString() : null
            ], 500);
        }
    }
}

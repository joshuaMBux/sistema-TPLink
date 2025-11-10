<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Deuda;
use App\Models\Cliente;

class SimplePagoController extends Controller
{
    public function procesarPago(Request $request)
    {
        try {
            Log::info('Iniciando procesamiento de pago', $request->all());
            
            // Validar datos
            $request->validate([
                'deuda_id' => 'required|integer',
                'tipo_pago' => 'required|string|in:efectivo,transferencia,qr',
                'monto' => 'required|numeric|min:0'
            ]);
            
            // Buscar la deuda
            $deuda = DB::table('deudas')->where('id', $request->deuda_id)->first();
            
            if (!$deuda) {
                return response()->json(['error' => 'Deuda no encontrada'], 404);
            }
            
            if ($deuda->estado !== 'pendiente') {
                return response()->json(['error' => 'La deuda no está pendiente'], 400);
            }
            
            // Registrar el pago
            $pagoId = DB::table('pagos')->insertGetId([
                'deuda_id' => $request->deuda_id,
                'monto' => $request->monto,
                'fecha_pago' => now(),
                'tipo_pago' => $request->tipo_pago,
                'metodo_pago' => $request->tipo_pago,
                'observaciones' => $request->observaciones ?? '',
                'estado' => $request->tipo_pago === 'efectivo' ? 'verificado' : 'pendiente',
                'usuario_id' => auth()->id() ?? 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // Si es pago en efectivo, marcar deuda como pagada
            if ($request->tipo_pago === 'efectivo') {
                DB::table('deudas')
                    ->where('id', $request->deuda_id)
                    ->update([
                        'estado' => 'pagada',
                        'updated_at' => now()
                    ]);
                
                // Registrar en historial
                DB::table('historial_deudas')->insert([
                    'deuda_id' => $request->deuda_id,
                    'accion' => 'pago',
                    'estado_anterior' => 'pendiente',
                    'estado_nuevo' => 'pagada',
                    'monto_anterior' => $deuda->monto,
                    'observaciones' => "Pago en efectivo - ID: {$pagoId}",
                    'usuario_id' => auth()->id() ?? 1,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            
            Log::info('Pago procesado exitosamente', ['pago_id' => $pagoId]);
            
            return response()->json([
                'success' => true,
                'message' => 'Pago registrado exitosamente',
                'pago_id' => $pagoId,
                'estado' => $request->tipo_pago === 'efectivo' ? 'Pagado' : 'Pendiente de verificación'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error al procesar pago: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Error al procesar el pago',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    
    public function configurarPagos()
    {
        try {
            // Insertar configuraciones básicas si no existen
            $configuraciones = [
                [
                    'metodo' => 'efectivo',
                    'nombre_metodo' => 'Efectivo',
                    'activo' => true,
                    'configuracion' => json_encode(['require_verification' => false]),
                    'instrucciones' => 'Pago en efectivo en nuestras oficinas'
                ],
                [
                    'metodo' => 'transferencia',
                    'nombre_metodo' => 'Transferencia Bancaria',
                    'activo' => true,
                    'configuracion' => json_encode(['require_verification' => true]),
                    'instrucciones' => 'Transferencia a cuenta bancaria'
                ],
                [
                    'metodo' => 'qr',
                    'nombre_metodo' => 'QR / SINPE Móvil',
                    'activo' => true,
                    'configuracion' => json_encode(['require_verification' => true]),
                    'instrucciones' => 'Pago mediante código QR'
                ]
            ];
            
            foreach ($configuraciones as $config) {
                DB::table('configuracion_pago')->updateOrInsert(
                    ['metodo' => $config['metodo']],
                    array_merge($config, [
                        'created_at' => now(),
                        'updated_at' => now()
                    ])
                );
            }
            
            return response()->json(['success' => true, 'message' => 'Configuraciones creadas']);
            
        } catch (\Exception $e) {
            Log::error('Error al configurar pagos: ' . $e->getMessage());
            return response()->json(['error' => 'Error al configurar pagos'], 500);
        }
    }
}

<?php

use Illuminate\Support\Facades\Route;

Route::get('/test-reporte-debug', function() {
    try {
        $controller = new \App\Http\Controllers\PagoController();
        $result = $controller->reportePagos();
        
        return response()->json([
            'status' => 'OK',
            'type' => get_class($result),
            'message' => 'Vista generada correctamente'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'ERROR',
            'message' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ], 500);
    }
});

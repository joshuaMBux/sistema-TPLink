<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class InventarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::with('proveedor')
                            ->paginate(15);
        
        $alertasStock = Producto::whereColumn('stock_actual', '<=', 'stock_minimo')->count();
        
        return view('inventario.index', compact('productos', 'alertasStock'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $proveedores = Proveedor::where('estado', true)->get();
        return view('inventario.create', compact('proveedores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'codigo' => 'required|string|unique:productos,codigo',
            'categoria' => 'required|string',
            'marca' => 'required|string',
            'modelo' => 'required|string',
            'precio_compra' => 'required|numeric|min:0',
            'precio_venta' => 'required|numeric|min:0',
            'stock_minimo' => 'required|integer|min:0',
            'stock_actual' => 'required|integer|min:0',
            'unidad_medida' => 'required|string',
            'proveedor_id' => 'required|exists:proveedores,id',
            'ubicacion' => 'required|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $producto = Producto::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'codigo' => $request->codigo,
            'categoria' => $request->categoria,
            'marca' => $request->marca,
            'modelo' => $request->modelo,
            'precio_compra' => $request->precio_compra,
            'precio_venta' => $request->precio_venta,
            'stock_minimo' => $request->stock_minimo,
            'stock_actual' => $request->stock_actual,
            'unidad_medida' => $request->unidad_medida,
            'proveedor_id' => $request->proveedor_id,
            'ubicacion' => $request->ubicacion,
            'fecha_registro' => now(),
            'estado' => true
        ]);

        // Registrar movimiento de inventario inicial
        MovimientoInventario::create([
            'producto_id' => $producto->id,
            'tipo_movimiento' => 'entrada',
            'cantidad' => $request->stock_actual,
            'costo_unitario' => $request->precio_compra,
            'total' => $request->stock_actual * $request->precio_compra,
            'fecha_movimiento' => now(),
            'usuario_id' => Auth::id(),
            'observaciones' => 'Stock inicial del producto'
        ]);

        return redirect()->route('inventario.index')
                        ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $producto = Producto::with('proveedor', 'movimientos.usuario')->findOrFail($id);
            return view('inventario.show', compact('producto'));
        } catch (\Exception $e) {
            return redirect()->route('inventario.index')
                           ->with('error', 'Producto no encontrado.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $producto = Producto::findOrFail($id);
            $proveedores = Proveedor::where('estado', true)->get();
            return view('inventario.edit', compact('producto', 'proveedores'));
        } catch (\Exception $e) {
            return redirect()->route('inventario.index')
                           ->with('error', 'Producto no encontrado.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $producto = Producto::findOrFail($id);
            
            $validator = Validator::make($request->all(), [
                'nombre' => 'required|string|max:255',
                'descripcion' => 'required|string',
                'codigo' => 'required|string|unique:productos,codigo,' . $producto->id,
                'categoria' => 'required|string',
                'marca' => 'required|string',
                'modelo' => 'required|string',
                'precio_compra' => 'required|numeric|min:0',
                'precio_venta' => 'required|numeric|min:0',
                'stock_minimo' => 'required|integer|min:0',
                'unidad_medida' => 'required|string',
                'proveedor_id' => 'required|exists:proveedores,id',
                'ubicacion' => 'required|string'
            ]);

            if ($validator->fails()) {
                return redirect()->back()
                               ->withErrors($validator)
                               ->withInput();
            }

            $producto->update($request->except('stock_actual'));

            return redirect()->route('inventario.index')
                            ->with('success', 'Producto actualizado exitosamente.');
        } catch (\Exception $e) {
            return redirect()->route('inventario.index')
                           ->with('error', 'Error al actualizar el producto.');
        }
    }

    /**
     * Adjust stock
     */
    public function ajustarStock(Request $request, Producto $producto)
    {
        $validator = Validator::make($request->all(), [
            'cantidad' => 'required|integer',
            'tipo_movimiento' => 'required|in:entrada,salida,ajuste',
            'observaciones' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $stockAnterior = $producto->stock_actual;
        $cantidad = $request->cantidad;
        $tipo = $request->tipo_movimiento;

        // Calcular nuevo stock
        if ($tipo === 'entrada' || $tipo === 'ajuste') {
            $nuevoStock = $stockAnterior + $cantidad;
        } else {
            $nuevoStock = $stockAnterior - $cantidad;
        }

        // Validar que el stock no sea negativo
        if ($nuevoStock < 0) {
            return redirect()->back()
                           ->with('error', 'El stock no puede ser negativo.');
        }

        // Actualizar stock
        $producto->update(['stock_actual' => $nuevoStock]);

        // Registrar movimiento
        MovimientoInventario::create([
            'producto_id' => $producto->id,
            'tipo_movimiento' => $tipo,
            'cantidad' => $cantidad,
            'costo_unitario' => $producto->precio_compra,
            'total' => $cantidad * $producto->precio_compra,
            'fecha_movimiento' => now(),
            'usuario_id' => Auth::id(),
            'observaciones' => $request->observaciones
        ]);

        return redirect()->route('inventario.show', $producto)
                        ->with('success', 'Stock ajustado exitosamente.');
    }

    /**
     * Show stock alerts
     */
    public function alertas()
    {
        $productosStockBajo = Producto::stockBajo()
                                    ->with('proveedor')
                                    ->get();
        
        return view('inventario.alertas', compact('productosStockBajo'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            \Log::info("Intentando eliminar producto ID: $id");
            
            $producto = Producto::findOrFail($id);
            \Log::info("Producto encontrado: " . $producto->nombre);
            
            // Verificar si el producto tiene movimientos
            $tieneMovimientos = $producto->movimientos()->count() > 0;
            \Log::info("Movimientos asociados: " . ($tieneMovimientos ? 'Sí' : 'No'));
            
            if ($tieneMovimientos) {
                \Log::warning("No se puede eliminar - tiene movimientos");
                return redirect()->route('inventario.index')
                               ->with('error', 'No se puede eliminar el producto porque tiene movimientos de inventario asociados. Use la opción "Desactivar" en su lugar.');
            }
            
            $producto->delete();
            \Log::info("Producto eliminado exitosamente");
            
            return redirect()->route('inventario.index')
                           ->with('success', 'Producto eliminado exitosamente.');
                           
        } catch (\Exception $e) {
            \Log::error("Error eliminando producto: " . $e->getMessage());
            return redirect()->route('inventario.index')
                           ->with('error', 'Error al eliminar el producto: ' . $e->getMessage());
        }
    }

    /**
     * Force delete - eliminar producto incluso con movimientos (solo para testing)
     */
    public function forceDestroy($id)
    {
        try {
            $producto = Producto::findOrFail($id);
            
            // Eliminar movimientos primero
            $producto->movimientos()->delete();
            
            // Luego eliminar producto
            $producto->delete();
            
            return redirect()->route('inventario.index')
                           ->with('success', 'Producto eliminado forzadamente (incluyendo movimientos).');
                           
        } catch (\Exception $e) {
            return redirect()->route('inventario.index')
                           ->with('error', 'Error al eliminar forzadamente: ' . $e->getMessage());
        }
    }

    /**
     * Search products
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        
        $productos = Producto::where('nombre', 'like', "%{$query}%")
                            ->orWhere('codigo', 'like', "%{$query}%")
                            ->orWhere('categoria', 'like', "%{$query}%")
                            ->orWhere('marca', 'like', "%{$query}%")
                            ->with('proveedor')
                            ->paginate(15);
        
        $alertasStock = Producto::stockBajo()->count();
        
        return view('inventario.index', compact('productos', 'alertasStock'));
    }
}

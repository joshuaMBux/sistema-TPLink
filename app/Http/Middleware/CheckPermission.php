<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        // Verificar si el usuario está autenticado
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No autenticado'
                ], 401);
            }
            return redirect()->route('login')->with('error', 'Debe iniciar sesión para acceder a esta página.');
        }

        $user = Auth::user();

        // Para el admin, permitir todo
        if ($user->rol === 'admin') {
            return $next($request);
        }

        // Verificar permisos básicos por rol
        if (!$this->hasSimplePermission($user, $permission)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tiene permisos para realizar esta acción',
                    'required_permission' => $permission
                ], 403);
            }
            return redirect()->back()->with('error', 'No tiene permisos para acceder a esta sección.');
        }

        return $next($request);
    }

    private function hasSimplePermission($user, string $permission): bool
    {
        // Usar el método hasPermission del modelo User
        return $user->hasPermission($permission);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminUserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        // Solo admin y gerente pueden ver la lista completa de usuarios
        if (!auth()->user()->hasAnyRole(['admin', 'gerente'])) {
            return redirect()->route('dashboard')
                ->with('error', 'No tiene permisos para acceder a la gestión de usuarios.');
        }

        $users = User::orderBy('created_at', 'desc')->get();
        $currentUser = auth()->user();
        
        return view('admin.usuarios', compact('users', 'currentUser'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        // Solo admin puede crear usuarios
        if (!auth()->user()->hasRole('admin')) {
            return redirect()->back()
                ->with('error', 'Solo los administradores pueden crear nuevos usuarios.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'rol' => 'required|string|in:admin,gerente,tecnico,vendedor,contador',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Error al crear el usuario: ' . $validator->errors()->first());
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'rol' => $request->rol,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'estado' => $request->boolean('estado', true),
                'email_verified_at' => $request->has('email_verified') && $request->boolean('email_verified') ? now() : null,
                'fecha_registro' => now(),
            ]);

            return redirect()->route('admin.usuarios')
                ->with('success', 'Usuario creado correctamente: ' . $user->name);

        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear el usuario: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        // Verificar que el usuario actual puede gestionar al usuario objetivo
        if (!auth()->user()->canManageUser($user)) {
            return redirect()->back()
                ->with('error', 'No tiene permisos para editar este usuario. Solo puede gestionar usuarios de menor jerarquía.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'rol' => 'required|string|in:admin,gerente,tecnico,vendedor,contador',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'estado' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Error al actualizar el usuario: ' . $validator->errors()->first());
        }

        try {
            // Solo admin puede cambiar roles a admin
            if ($request->rol === 'admin' && !auth()->user()->hasRole('admin')) {
                return redirect()->back()
                    ->with('error', 'Solo los administradores pueden asignar el rol de Administrador.');
            }

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'rol' => $request->rol,
                'telefono' => $request->telefono,
                'direccion' => $request->direccion,
                'estado' => $request->boolean('estado', $user->estado),
                'email_verified_at' => $request->has('email_verified') && $request->boolean('email_verified') ? now() : $user->email_verified_at,
            ]);

            if ($request->filled('password')) {
                $user->update(['password' => Hash::make($request->password)]);
            }

            return redirect()->route('admin.usuarios')
                ->with('success', 'Usuario actualizado correctamente: ' . $user->name);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar el usuario: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // No se puede eliminar a sí mismo
        if ($user->id === auth()->id()) {
            return redirect()->back()
                ->with('error', 'No puedes eliminar tu propio usuario');
        }

        // Verificar que el usuario actual puede gestionar al usuario objetivo
        if (!auth()->user()->canManageUser($user)) {
            return redirect()->back()
                ->with('error', 'No tiene permisos para eliminar este usuario. Solo puede gestionar usuarios de menor jerarquía.');
        }

        try {
            $userName = $user->name;
            $user->delete();

            return redirect()->route('admin.usuarios')
                ->with('success', 'Usuario eliminado correctamente: ' . $userName);

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el usuario: ' . $e->getMessage());
        }
    }

    /**
     * Update only the password of the specified user.
     */
    public function updatePassword(Request $request, User $user)
    {
        // Verificar permisos jerárquicos
        if (!auth()->user()->canManageUser($user)) {
            return redirect()->back()
                ->with('error', 'No tiene permisos para cambiar la contraseña de este usuario.');
        }

        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Error al actualizar la contraseña: ' . $validator->errors()->first());
        }

        try {
            // Gracias al cast 'hashed', podemos asignar directamente el valor plano
            $user->update(['password' => $request->password]);

            return redirect()->route('admin.usuarios')
                ->with('success', 'Contraseña actualizada correctamente para: ' . $user->name);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar la contraseña: ' . $e->getMessage());
        }
    }
}

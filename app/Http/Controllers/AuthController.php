<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        \Log::info('Login attempt for email: ' . $request->email);
        
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'El email es requerido',
            'email.email' => 'El email debe ser válido',
            'password.required' => 'La contraseña es requerida',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres'
        ]);

        if ($validator->fails()) {
            \Log::error('Login validation failed', $validator->errors()->toArray());
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput($request->only('email'));
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        // Verificar si el usuario existe
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            \Log::error('User not found: ' . $request->email);
            return redirect()->back()
                           ->withErrors(['email' => 'Usuario no encontrado'])
                           ->withInput($request->only('email'));
        }

        \Log::info('User found: ' . $user->email);
        
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            \Log::info('Login successful for: ' . $request->email);
            
            // Verificar si el usuario está activo
            if (!Auth::user()->estado) {
                Auth::logout();
                return redirect()->back()
                               ->with('error', 'Su cuenta está desactivada. Contacte al administrador.');
            }

            return redirect()->intended(route('dashboard'));
        }

        \Log::error('Login failed for: ' . $request->email);
        return redirect()->back()
                       ->with('error', 'Credenciales incorrectas')
                       ->withInput($request->only('email'));
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    /**
     * Show the registration form (only for admins)
     */
    public function showRegister()
    {
        // Solo permitir registro si el usuario actual es admin
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            return redirect()->route('dashboard')
                           ->with('error', 'No tienes permisos para registrar usuarios');
        }
        
        return view('auth.register');
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        // Solo permitir registro si el usuario actual es admin
        if (!Auth::check() || !Auth::user()->hasRole('admin')) {
            return redirect()->route('dashboard')
                           ->with('error', 'No tienes permisos para registrar usuarios');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'rol' => 'required|in:admin,gerente,tecnico,vendedor,contador',
            'telefono' => 'nullable|string|max:15',
            'direccion' => 'nullable|string'
        ], [
            'name.required' => 'El nombre es requerido',
            'email.required' => 'El email es requerido',
            'email.email' => 'El email debe ser válido',
            'email.unique' => 'Este email ya está registrado',
            'password.required' => 'La contraseña es requerida',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres',
            'password.confirmed' => 'La confirmación de contraseña no coincide',
            'rol.required' => 'El rol es requerido',
            'rol.in' => 'El rol seleccionado no es válido'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'estado' => true,
            'fecha_registro' => now()
        ]);

        return redirect()->route('configuracion.usuarios')
                       ->with('success', 'Usuario creado exitosamente');
    }

    /**
     * Show change password form
     */
    public function showChangePassword()
    {
        return view('auth.change-password');
    }

    /**
     * Handle change password request
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'La contraseña actual es requerida',
            'password.required' => 'La nueva contraseña es requerida',
            'password.min' => 'La nueva contraseña debe tener al menos 6 caracteres',
            'password.confirmed' => 'La confirmación de contraseña no coincide'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()
                           ->withInput()
                           ->with('error', 'La contraseña actual es incorrecta');
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('dashboard')
                       ->with('success', 'Contraseña actualizada exitosamente');
    }
}

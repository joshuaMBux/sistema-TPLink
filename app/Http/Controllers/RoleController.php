<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    /**
     * Display a listing of the roles.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Role::with('permissions');

        // Filtros
        if ($request->filled('active')) {
            $query->where('active', $request->boolean('active'));
        }

        if ($request->filled('is_system')) {
            $query->where('is_system', $request->boolean('is_system'));
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('display_name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $roles = $query->orderBy('level', 'desc')->paginate(20);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $roles
            ]);
        }

        return view('roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): View
    {
        $permissions = Permission::all()->groupBy('module');
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|integer|min:1|max:10',
            'active' => 'boolean',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        DB::beginTransaction();
        try {
            $role = Role::create([
                'name' => $request->name,
                'display_name' => $request->display_name,
                'description' => $request->description,
                'level' => $request->level,
                'is_system' => false,
                'active' => $request->boolean('active', true)
            ]);

            if ($request->has('permissions')) {
                $role->syncPermissions($request->permissions);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rol creado exitosamente',
                'data' => $role->load('permissions')
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el rol: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified role.
     */
    public function show(Role $role): View|JsonResponse
    {
        $role->load(['permissions', 'users']);

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => $role
            ]);
        }

        return view('roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role): View
    {
        $permissions = Permission::all()->groupBy('module');
        $role->load('permissions');
        
        return view('roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $role): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'level' => 'required|integer|min:1|max:10',
            'active' => 'boolean',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        // Verificar si es un rol de sistema
        if ($role->is_system && !auth()->user()->can('admin.system_roles')) {
            return response()->json([
                'success' => false,
                'message' => 'No tiene permisos para editar roles del sistema'
            ], 403);
        }

        DB::beginTransaction();
        try {
            $role->update($request->only([
                'name', 'display_name', 'description', 'level', 'active'
            ]));

            if ($request->has('permissions')) {
                $role->syncPermissions($request->permissions);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Rol actualizado exitosamente',
                'data' => $role->fresh()->load('permissions')
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el rol: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role): JsonResponse
    {
        // Verificar si es un rol de sistema
        if ($role->is_system) {
            return response()->json([
                'success' => false,
                'message' => 'No se pueden eliminar roles del sistema'
            ], 403);
        }

        // Verificar si tiene usuarios asignados
        if ($role->users()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar un rol que tiene usuarios asignados'
            ], 400);
        }

        $role->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rol eliminado exitosamente'
        ]);
    }

    /**
     * Get role permissions
     */
    public function permissions(Role $role): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $role->permissions
        ]);
    }

    /**
     * Update role permissions
     */
    public function updatePermissions(Request $request, Role $role): JsonResponse
    {
        $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,name'
        ]);

        $role->syncPermissions($request->permissions);

        return response()->json([
            'success' => true,
            'message' => 'Permisos actualizados exitosamente',
            'data' => $role->fresh()->load('permissions')
        ]);
    }

    /**
     * Get role users
     */
    public function users(Role $role): JsonResponse
    {
        $users = $role->users()->select('id', 'name', 'email', 'created_at')->get();

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Assign users to role
     */
    public function assignUsers(Request $request, Role $role): JsonResponse
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        User::whereIn('id', $request->user_ids)->update(['role_id' => $role->id]);

        return response()->json([
            'success' => true,
            'message' => 'Usuarios asignados exitosamente',
            'assigned_count' => count($request->user_ids)
        ]);
    }

    /**
     * Remove users from role
     */
    public function removeUsers(Request $request, Role $role): JsonResponse
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        User::whereIn('id', $request->user_ids)->update(['role_id' => null]);

        return response()->json([
            'success' => true,
            'message' => 'Usuarios removidos exitosamente',
            'removed_count' => count($request->user_ids)
        ]);
    }

    /**
     * Duplicate role
     */
    public function duplicate(Role $role): JsonResponse
    {
        $newRole = $role->replicate();
        $newRole->name = $role->name . '_copy';
        $newRole->display_name = $role->display_name . ' (Copia)';
        $newRole->is_system = false;
        $newRole->save();

        // Copiar permisos
        $permissions = $role->permissions->pluck('name')->toArray();
        $newRole->syncPermissions($permissions);

        return response()->json([
            'success' => true,
            'message' => 'Rol duplicado exitosamente',
            'data' => $newRole->load('permissions')
        ]);
    }

    /**
     * Toggle role status
     */
    public function toggleStatus(Role $role): JsonResponse
    {
        $role->update(['active' => !$role->active]);

        return response()->json([
            'success' => true,
            'message' => $role->active ? 'Rol activado' : 'Rol desactivado',
            'data' => $role
        ]);
    }

    /**
     * Get available permissions for role assignment
     */
    public function availablePermissions(): JsonResponse
    {
        $permissions = Permission::all()->groupBy('module');

        return response()->json([
            'success' => true,
            'data' => $permissions
        ]);
    }
}

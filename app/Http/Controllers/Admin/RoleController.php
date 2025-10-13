<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a paginated listing of roles with search functionality.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        // Query roles with search, user count, and permissions
        $roles = Role::withCount('users')
            ->with('permissions')
            ->when($search, function($query, $search) {
                return $query->where('name', 'like', "%{$search}%")
                    ->orWhereHas('permissions', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->orderBy('name')
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('admin.roles.index', compact('roles', 'search'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create()
    {
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        // Create the role
        $role = Role::create(['name' => $request->name, 'guard_name' => 'web']);

        // Sync permissions if provided
        if ($request->has('permissions')) {
            $permissions = Permission::whereIn('id', $request->permissions)->get();
            $role->syncPermissions($permissions);
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    /**
     * Display the specified role.
     */
    public function show(Role $role)
    {
        $role->load(['permissions', 'users']);
        return view('admin.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('id')->toArray();
        
        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified role in storage.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        // Update role name
        $role->update(['name' => $request->name]);

        // Sync permissions
        $permissions = $request->has('permissions') ? 
            Permission::whereIn('id', $request->permissions)->get() : [];
        $role->syncPermissions($permissions);

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role)
    {
        // Prevent deletion of default roles or roles with users
        if ($role->users_count > 0) {
            return redirect()->route('roles.index')
                ->with('error', 'Cannot delete role that has users assigned.');
        }

        $defaultRoles = ['admin', 'employee']; // Add other default roles if needed
        if (in_array($role->name, $defaultRoles)) {
            return redirect()->route('roles.index')
                ->with('error', 'Cannot delete default system roles.');
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }

    /**
     * Show role details with users and permissions.
     */
    public function details(Role $role)
    {
        $role->load(['permissions', 'users']);
        return view('admin.roles.details', compact('role'));
    }
}
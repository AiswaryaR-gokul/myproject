<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, create permissions if they don't exist
        $permissions = [
            'view employees',
            'edit employees',
            'view roles',
            'edit roles', 
            'view company',
            'edit company',
            'change password',
            // Remove 'import employees' since it doesn't exist
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate(['name' => $permissionName]);
        }

        // Roles - Updated with new roles
        $roles = [
            'admin', 
            'manager', 
            'employee',
            'hr',
            'supervisor',
            'accountant'
        ];

        // Create roles if not exists
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Get roles
        $admin = Role::where('name', 'admin')->first();
        $manager = Role::where('name', 'manager')->first();
        $employee = Role::where('name', 'employee')->first();
        $hr = Role::where('name', 'hr')->first();
        $supervisor = Role::where('name', 'supervisor')->first();
        $accountant = Role::where('name', 'accountant')->first();

        // All permissions
        $allPermissions = Permission::all();

        // Assign permissions to each role (using only existing permissions)
        $admin->syncPermissions($allPermissions); // Admin gets all permissions
        
        $manager->syncPermissions([
            'view employees',
            'edit employees',
            'view roles', 
            'edit roles',
            'view company',
            'edit company',
            // Remove 'import employees' - use existing permissions only
        ]);

        $hr->syncPermissions([
            'view employees',
            'edit employees', 
            // Remove 'import employees' - use existing permissions only
            'view company',
        ]);

        $supervisor->syncPermissions([
            'view employees',
            'edit employees', // Supervisors can edit their team
            'view company',
        ]);

        $accountant->syncPermissions([
            'view employees', // Accountants can view employee data
            'view company',
        ]);

        $employee->syncPermissions([
            'view employees',
            'view company', 
            'change password',
        ]);
    }
}
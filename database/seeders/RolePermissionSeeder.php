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
        // Roles
        $roles = ['admin', 'manager', 'employee'];

        // Create roles if not exists
        foreach ($roles as $roleName) {
            if (!Role::where('name', $roleName)->exists()) {
                Role::create(['name' => $roleName]);
            }
        }

        // Assign permissions
        $admin = Role::where('name', 'admin')->first();
        $manager = Role::where('name', 'manager')->first();
        $employee = Role::where('name', 'employee')->first();

        // All permissions
        $allPermissions = Permission::all();

        // Assign permissions
        $admin->syncPermissions($allPermissions); // Admin gets all permissions
        $manager->syncPermissions([
            'view employees',
            'edit employees',
            'view roles',
            'edit roles',
            'view company',
            'edit company',
        ]); // Manager can do most tasks
        $employee->syncPermissions([
            'view employees',
            'view company',
            'change password',
        ]); // Employee has limited permissions
    }
}

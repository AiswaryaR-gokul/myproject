<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Employee;
use App\Models\Company;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the existing company
        $company = Company::where('company_name', 'Hexcent Pvt Ltd')->first();

        if (!$company) {
            $this->command->info('Company "Hexcent Pvt Ltd" not found. Please create it first.');
            return;
        }

        // Create or update admin user
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
            ]
        );

        // Assign admin role via Spatie
        $adminUser->assignRole('admin');

        // Create or update employee record for admin
        Employee::updateOrCreate(
            ['user_id' => $adminUser->id],
            [
                'name' => $adminUser->name,
                'email' => $adminUser->email,
                'employee_code' => 'ADM001',
                'company_id' => $company->id,
                'address' => 'Eranakulam,Kerala,India', 
                'mobile_number' => '9876543210',   
                'status' => 1,
            ]
        );
    }
}

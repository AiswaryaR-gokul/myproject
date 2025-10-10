<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Employee;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EmployeesImport implements ToCollection, WithHeadingRow, WithValidation
{
    public function collection(Collection $rows)
    {
        \Log::info('=== IMPORT STARTED - PROCESSING ' . $rows->count() . ' ROWS ===');
        
        $successCount = 0;
        $errorCount = 0;

        foreach ($rows as $index => $row) {
            \Log::info("Processing row {$index}:", $row->toArray());
            
            try {
                // Convert row to array and validate required fields
                $rowArray = $row->toArray();
                
                if (empty($rowArray['name']) || empty($rowArray['email'])) {
                    \Log::warning('Skipping row - missing name or email:', $rowArray);
                    $errorCount++;
                    continue;
                }

                // SMART COMPANY LOOKUP: Handle both ID and Name
                if (is_numeric($rowArray['company_id'])) {
                    // Find by ID if numeric
                    $company = Company::find($rowArray['company_id']);
                    \Log::info('Looking up company by ID:', ['company_id' => $rowArray['company_id']]);
                } else {
                    // Find by name if string
                    $company = Company::where('company_name', $rowArray['company_id'])->first();
                    \Log::info('Looking up company by name:', ['company_name' => $rowArray['company_id']]);
                }
                
                if (!$company) {
                    \Log::error('Company not found:', ['company_input' => $rowArray['company_id']]);
                    $errorCount++;
                    continue;
                }

                \Log::info('Company found:', ['company_id' => $company->id, 'company_name' => $company->company_name]);

                // Use database transaction for each row individually
                DB::transaction(function () use ($rowArray, $company, &$successCount) {
                    // Check if user exists
                    $existingUser = User::where('email', $rowArray['email'])->first();
                    
                    if ($existingUser) {
                        \Log::info('Updating existing user:', ['user_id' => $existingUser->id]);
                        $existingUser->update(['name' => $rowArray['name']]);
                        $user = $existingUser;
                    } else {
                        \Log::info('Creating new user');
                        $user = User::create([
                            'name' => $rowArray['name'],
                            'email' => $rowArray['email'],
                            'password' => Hash::make('password123'),
                        ]);
                        \Log::info('User created:', ['user_id' => $user->id]);
                        
                        // Assign role
                        $user->assignRole($rowArray['role'] ?? 'employee');
                        \Log::info('Role assigned');
                    }

                    // Check if employee record exists
                    $existingEmployee = Employee::where('user_id', $user->id)->first();
                    
                    if ($existingEmployee) {
                        \Log::info('Updating existing employee');
                        $existingEmployee->update([
                            'company_id' => $company->id,
                            'address' => $rowArray['address'] ?? null,
                            'mobile_number' => $rowArray['mobile_number'] ?? null,
                            'landline_number' => $rowArray['landline_number'] ?? null,
                            'status' => 1,
                        ]);
                    } else {
                        \Log::info('Creating new employee record');
                        $employee = Employee::create([
                            'user_id' => $user->id,
                            'company_id' => $company->id,
                            'name' => $rowArray['name'],
                            'email' => $rowArray['email'],
                            'mobile_number' => $rowArray['mobile_number'] ?? null,
                            'landline_number' => $rowArray['landline_number'] ?? null,
                            'address' => $rowArray['address'] ?? null,
                            'status' => 1,
                        ]);
                        \Log::info('Employee created:', ['employee_id' => $employee->id]);
                    }

                    $successCount++;
                    \Log::info("=== ROW {$successCount} SUCCESSFULLY PROCESSED ===");
                });

            } catch (\Exception $e) {
                \Log::error('Error processing row:', [
                    'row_data' => $row->toArray(),
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                $errorCount++;
            }
        }

        \Log::info("=== IMPORT COMPLETED ===");
        \Log::info("Success: {$successCount}, Errors: {$errorCount}");
        
        // Store results in session to display to user
        session()->flash('import_result', [
            'success' => $successCount,
            'errors' => $errorCount
        ]);
    }

    /**
     * Validation rules for the import
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'mobile_number' => 'nullable|string',
            'company_id' => 'required|string',
            'role' => 'nullable|in:admin,manager,employee,hr,supervisor,accountant',
            'address' => 'nullable|string',
            'landline_number' => 'nullable|string',
            'status' => 'nullable|in:0,1',
        ];
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'name.required' => 'Name is required in the Excel file',
            'email.required' => 'Email is required in the Excel file',
            'email.email' => 'Must be a valid email address',
            'company_id.required' => 'Company Name is required in the Excel file',
            'role.in' => 'Role must be one of: admin, manager, employee, hr, supervisor, accountant',
        ];
    }
}
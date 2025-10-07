<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    // List all employees
    public function index()
    {
        $employees = Employee::with('company')->get();
        return view('admin.employees.index', compact('employees'));
    }

    // Show form to create a new employee
    public function create()
    {
        return view('admin.employees.create');
    }

    // Store a new employee and create linked user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile_number' => 'nullable|string|max:15',
            'company_id' => 'nullable|exists:companies,id',
            'address' => 'nullable|string',
            'employee_code' => 'nullable|string|max:50',
            'designation_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
            'doj' => 'nullable|date',
            'role' => 'nullable|in:admin,manager,employee',
        ]);

        // Create linked user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('defaultPassword123'), // default password
        ]);

        // Assign selected role via Spatie
        $user->assignRole($request->role ?? 'employee');

        // Create employee record
        Employee::create([
            'user_id' => $user->id,
            'company_id' => $request->company_id,
            'name' => $request->name,
            'email' => $request->email,
            'mobile_number' => $request->mobile_number,
            'landline_number' => $request->landline_number,
            'address' => $request->address,
            'employee_code' => $request->employee_code,
            'designation_id' => $request->designation_id,
            'department_id' => $request->department_id,
            'doj' => $request->doj,
            'status' => 1,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    // Show form to edit an employee
    public function edit(Employee $employee)
    {
        return view('admin.employees.edit', compact('employee'));
    }

    // Update an employee and linked user
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->user_id,
            'mobile_number' => 'nullable|string|max:15',
            'company_id' => 'nullable|exists:companies,id',
            'address' => 'nullable|string',
            'employee_code' => 'nullable|string|max:50',
            'designation_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
            'doj' => 'nullable|date',
            'status' => 'required|boolean',
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'nullable|in:admin,manager,employee',
        ]);

        // Prepare user update data
        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        // Update linked user
        $employee->user->update($updateData);

        // Sync role using Spatie
        $employee->user->syncRoles($request->role ?? $employee->user->getRoleNames()->first());

        // Update employee record
        $employee->update([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_number' => $request->mobile_number,
            'company_id' => $request->company_id,
            'address' => $request->address,
            'employee_code' => $request->employee_code,
            'designation_id' => $request->designation_id,
            'department_id' => $request->department_id,
            'doj' => $request->doj,
            'status' => $request->status,
        ]);

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    // Optional: Delete an employee and linked user
    public function destroy(Employee $employee)
    {
        $employee->user()->delete();
        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}

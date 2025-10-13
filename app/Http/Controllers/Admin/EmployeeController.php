<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\User;
use App\Imports\EmployeesImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

class EmployeeController extends Controller
{
    // List all employees
    public function index()
    {
        return view('admin.employees.index');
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
            'landline_number' => 'nullable|string|max:15',
            'company_id' => 'nullable|exists:companies,id',
            'address' => 'nullable|string',
            'employee_code' => 'nullable|string|max:50',
            'designation_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
            'doj' => 'nullable|date',
            'role' => 'nullable|in:admin,manager,employee,hr,supervisor,accountant',
        ]);

        // Create linked user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'),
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
            'landline_number' => 'nullable|string|max:15',
            'company_id' => 'nullable|exists:companies,id',
            'address' => 'nullable|string',
            'employee_code' => 'nullable|string|max:50',
            'designation_id' => 'nullable|integer',
            'department_id' => 'nullable|integer',
            'doj' => 'nullable|date',
            'status' => 'required|boolean',
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'nullable|in:admin,manager,employee,hr,supervisor,accountant',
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
            'landline_number' => $request->landline_number,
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

    // DataTable for employee listing
// DataTable for employee listing with enhanced columns
public function datatable(Request $request)
{
    $employees = Employee::with(['company', 'user.roles'])->select('employees.*');

    return DataTables::eloquent($employees)
        ->addColumn('user_email', function($employee) {
            return $employee->user->email ?? 'N/A';
        })
        ->addColumn('user_name', function($employee) {
            return $employee->user->name ?? 'N/A';
        })
        ->addColumn('role_name', function($employee) {
            return $employee->user->getRoleNames()->first() ?? 'N/A';
        })
        ->addColumn('department_name', function($employee) {
            // Safe check for department relationship
            return $employee->department->name ?? 'N/A';
        })
        ->addColumn('designation_name', function($employee) {
            // Safe check for designation relationship
            return $employee->designation->name ?? 'N/A';
        })
        ->addColumn('formatted_doj', function($employee) {
            return $employee->doj ? \Carbon\Carbon::parse($employee->doj)->format('M d, Y') : 'N/A';
        })
        ->addColumn('formatted_created_at', function($employee) {
            return $employee->created_at ? $employee->created_at->format('M d, Y h:i A') : 'N/A';
        })
        ->addColumn('full_address', function($employee) {
            $address = $employee->address;
            return $address ? (strlen($address) > 50 ? substr($address, 0, 50) . '...' : $address) : 'N/A';
        })
        ->addColumn('status_badge', function($employee) {
            return $employee->status ? 
                '<span class="badge badge-success">Active</span>' : 
                '<span class="badge badge-danger">Inactive</span>';
        })
        ->addColumn('action', function($employee) {
            return ''; // Handled in JavaScript for security
        })
        ->filterColumn('role_name', function($query, $keyword) {
            $query->whereHas('user.roles', function($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%");
            });
        })
        ->filterColumn('user_email', function($query, $keyword) {
            $query->whereHas('user', function($q) use ($keyword) {
                $q->where('email', 'like', "%{$keyword}%");
            });
        })
        ->filterColumn('department_name', function($query, $keyword) {
            // Only filter if department relationship exists
            if (method_exists($query->getModel(), 'department')) {
                $query->whereHas('department', function($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            }
        })
        ->filterColumn('designation_name', function($query, $keyword) {
            // Only filter if designation relationship exists
            if (method_exists($query->getModel(), 'designation')) {
                $query->whereHas('designation', function($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            }
        })
        ->rawColumns(['status_badge', 'action'])
        ->make(true);
}
    
    // Import employees from Excel
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new EmployeesImport, $request->file('file'));
            
            // Check if we have import results in session
            $importResult = session('import_result');
            
            if ($importResult) {
                $message = "Import completed! Success: {$importResult['success']}, Errors: {$importResult['errors']}";
                return redirect()->back()->with('success', $message);
            }
            
            return redirect()->back()->with('success', 'Employees imported successfully!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error importing employees: ' . $e->getMessage());
        }
    }
    

public function downloadPdf(Employee $employee)
{
    try {
        // Get the user associated with this employee
        $user = $employee->user;
        
        if (!$user) {
            return redirect()->back()->with('error', 'User not found for this employee.');
        }

        // Use the correct view path - admin.profile.pdf
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('admin.profile.pdf', [
            'employee' => $employee,
            'user' => $user
        ]);

        return $pdf->download($user->name . '_profile.pdf');

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error generating PDF: ' . $e->getMessage());
    }
}
}
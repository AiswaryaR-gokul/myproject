@extends('adminlte::page')

@section('title', 'Edit Employee')

@section('content_header')
    <h1>Edit Employee</h1>
@stop

@section('content')
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <input type="text" name="mobile_number" class="form-control" value="{{ old('mobile_number', $employee->mobile_number) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Landline Number</label>
                            <input type="text" name="landline_number" class="form-control" value="{{ old('landline_number', $employee->landline_number) }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address', $employee->address) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Company</label>
                            <select name="company_id" class="form-control">
                                <option value="">Select Company</option>
                                @foreach(\App\Models\Company::all() as $company)
                                    <option value="{{ $company->id }}" {{ old('company_id', $employee->company_id) == $company->id ? 'selected' : '' }}>
                                        {{ $company->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Employee Code</label>
                            <input type="text" name="employee_code" class="form-control" value="{{ old('employee_code', $employee->employee_code) }}">
                        </div>
                    </div>
                </div>

                {{-- REMOVED: designation_id and department_id fields --}}

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date of Joining</label>
                            <input type="date" name="doj" class="form-control" value="{{ old('doj', $employee->doj) }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ old('status', $employee->status) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $employee->status) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password">
                            <small class="form-text text-muted">Leave blank to keep current password</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Role *</label>
                    @php
                        $userRole = $employee->user->getRoleNames()->first() ?? 'employee';
                    @endphp
                    
    
    <select name="role" class="form-control" required>
        <option value="employee" {{ old('role', $userRole) == 'employee' ? 'selected' : '' }}>Employee</option>
        <option value="manager" {{ old('role', $userRole) == 'manager' ? 'selected' : '' }}>Manager</option>
        <option value="hr" {{ old('role', $userRole) == 'hr' ? 'selected' : '' }}>HR</option>
        <option value="supervisor" {{ old('role', $userRole) == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
        <option value="accountant" {{ old('role', $userRole) == 'accountant' ? 'selected' : '' }}>Accountant</option>
        <option value="admin" {{ old('role', $userRole) == 'admin' ? 'selected' : '' }}>Admin</option>
    </select>

                </div>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Update Employee</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@stop
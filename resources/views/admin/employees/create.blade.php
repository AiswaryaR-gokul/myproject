@extends('adminlte::page')

@section('title', 'Add Employee')

@section('content_header')
    <h1>Add Employee</h1>
@endsection

@section('content')
    @can('create employees')
        <form action="{{ route('employees.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}" placeholder="Enter address">
                @error('address')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Mobile</label>
                <input type="text" name="mobile_number" class="form-control">
            </div>

            <div class="form-group">
                <label>Company</label>
                <select name="company_id" class="form-control">
                    <option value="">Select Company</option>
                    @foreach(\App\Models\Company::all() as $company)
                        <option value="{{ $company->id }}">{{ $company->company_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" required>
                    <option value="employee" {{ old('role') == 'employee' ? 'selected' : '' }}>Employee</option>
                    <option value="manager"  {{ old('role') == 'manager'  ? 'selected' : '' }}>Manager</option>
                    <option value="admin"    {{ old('role') == 'admin'    ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="form-group">
                <label>Employee Code</label>
                <input type="text" name="employee_code" class="form-control" value="{{ old('employee_code') }}" placeholder="Enter employee code">
            </div>

            <button type="submit" class="btn btn-success mt-2">Save</button>
        </form>
    @else
        <div class="alert alert-danger">
            You do not have permission to access this page.
        </div>
    @endcan
@endsection

@extends('adminlte::page')

@section('title', 'Edit Employee')

@section('content_header')
    <h1>Edit Employee</h1>
@endsection

@section('content')
    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- This is required for PUT route -->

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
        </div>
        <div class="form-group">
    <label for="address">Address</label>
    <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $employee->address) }}" placeholder="Enter address">
    @error('address')
        <span class="text-danger">{{ $message }}</span>
    @enderror
</div>


        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $employee->email }}" required>
        </div>

        <div class="form-group">
            <label>Mobile</label>
            <input type="text" name="mobile_number" class="form-control" value="{{ $employee->mobile_number }}">
        </div>

        <div class="form-group">
            <label>Company</label>
            <select name="company_id" class="form-control">
                <option value="">Select Company</option>
                @foreach(\App\Models\Company::all() as $company)
                    <option value="{{ $company->id }}" {{ $employee->company_id == $company->id ? 'selected' : '' }}>
                        {{ $company->company_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="1" {{ $employee->status == 1 ? 'selected' : '' }}>Active</option>
        <option value="0" {{ $employee->status == 0 ? 'selected' : '' }}>Inactive</option>
    </select>
</div>
<div class="form-group">
    <label>New Password</label>
    <input type="password" name="password" class="form-control" placeholder="Enter new password">
</div>

<div class="form-group">
    <label>Confirm Password</label>
    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm new password">
</div>
<div class="form-group">
    <label>Role</label>
    <select name="role" class="form-control" required>
        @php
            $userRole = $employee->user->getRoleNames()->first() ?? 'employee';
        @endphp
        <option value="employee" {{ $userRole == 'employee' ? 'selected' : '' }}>Employee</option>
        <option value="manager"  {{ $userRole == 'manager'  ? 'selected' : '' }}>Manager</option>
        <option value="admin"    {{ $userRole == 'admin'    ? 'selected' : '' }}>Admin</option>
    </select>
</div>

        <div class="form-group">
            <label>Employee Code</label>
            <input type="text" name="employee_code" class="form-control" value="{{ $employee->employee_code }}">
        </div>
        



        <button type="submit" class="btn btn-success mt-2">Update</button>
    </form>
@endsection

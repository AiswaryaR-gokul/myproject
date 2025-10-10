@extends('adminlte::page')

@section('title', 'Add Employee')

@section('content_header')
    <h1>Add Employee</h1>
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

    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Email *</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <input type="text" name="mobile_number" class="form-control" value="{{ old('mobile_number') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Landline Number</label>
                            <input type="text" name="landline_number" class="form-control" value="{{ old('landline_number') }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Company</label>
                            <select name="company_id" class="form-control">
                                <option value="">Select Company</option>
                                @foreach(\App\Models\Company::all() as $company)
                                    <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->company_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Employee Code</label>
                            <input type="text" name="employee_code" class="form-control" value="{{ old('employee_code') }}">
                        </div>
                    </div>
                </div>

                {{-- REMOVED: designation_id and department_id fields --}}

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Date of Joining</label>
                            <input type="date" name="doj" class="form-control" value="{{ old('doj') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                          <label>Role *</label>
    <select name="role" class="form-control" required>
        <option value="employee" {{ old('role') == 'employee' ? 'selected' : '' }}>Employee</option>
        <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
        <option value="hr" {{ old('role') == 'hr' ? 'selected' : '' }}>HR</option>
        <option value="supervisor" {{ old('role') == 'supervisor' ? 'selected' : '' }}>Supervisor</option>
        <option value="accountant" {{ old('role') == 'accountant' ? 'selected' : '' }}>Accountant</option>
        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
    </select>
</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Create Employee</button>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@stop
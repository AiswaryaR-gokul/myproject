@extends('adminlte::page')

@section('title', 'Employees')

@section('content_header')
    <h1>Employees</h1>
@endsection

@section('content')
    <a href="{{ route('employees.create') }}" class="btn btn-primary mb-2">Add Employee</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Company</th>
                <th>Role</th> 
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->id }}</td>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->mobile_number }}</td>
                <td>{{ $employee->company?->company_name }}</td>
                <td>{{ $employee->user->getRoleNames()->first() ?? 'N/A' }}</td>

                <td>
                 @can('edit employees')
                    <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-sm btn-warning">Edit</a>
                 @endcan
                </td>
            </tr>
            @endforeach
        
        </tbody>
    </table>
    <div style="text-align:center;">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary mb-3">Back</a>
</div>
@endsection

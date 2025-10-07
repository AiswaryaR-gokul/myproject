@extends('adminlte::page')

@section('title', 'My Details')

@section('content_header')
    <h1>My Details</h1>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            <p><strong>Role:</strong> {{ auth()->user()->getRoleNames()->first() ?? 'N/A' }}</p>


         

            @if(auth()->user()->employee)
                <p><strong>Employee Code:</strong> {{ auth()->user()->employee->employee_code }}</p>
                <p><strong>Company:</strong> {{ auth()->user()->employee->company?->company_name ?? 'N/A' }}</p>
                
                <p><strong>Address:</strong> {{ auth()->user()->employee->address ?? 'N/A' }}</p>
                <p><strong>Mobile:</strong> {{ auth()->user()->employee->mobile_number ?? 'N/A' }}</p>

                <p><strong>Status:</strong> {{ auth()->user()->employee->status ? 'Active' : 'Inactive' }}</p>
            @else
            @endif
        </div>
    </div>
                    <p><a href="{{ route('dashboard') }}" class="btn btn-primary mb-3">Back</a></p>

@endsection

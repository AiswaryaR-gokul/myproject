@extends('adminlte::page')

@section('title', 'View Company')

@section('content_header')
<h1>Company Details</h1>
@endsection

@section('content')
@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <p><strong>Company Name:</strong> {{ $company->company_name }}</p>
        <p><strong>Code:</strong> {{ $company->code }}</p>
        <p><strong>Address:</strong> {{ $company->address }}</p>
        <p><strong>ZIP:</strong> {{ $company->zip }}</p>
        <p><strong>Mobile Number:</strong> {{ $company->mobile_number }}</p>
        <p><strong>Landline Number:</strong> {{ $company->landline_number }}</p>
        <p><strong>GST Number:</strong> {{ $company->gst_number }}</p>
        <p><strong>Email:</strong> {{ $company->email }}</p>
        <p><strong>Website:</strong> {{ $company->website }}</p>
        <p><strong>State:</strong> {{ $company->state?->name }}</p>
        <p><strong>Country:</strong> {{ $company->country?->name }}</p>
    </div>
    <div class="card-footer">
        <a href="{{ route('company.edit') }}" class="btn btn-primary">Edit Company</a>
    </div>
    

</div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary mb-3">Back</a>

@endsection

@extends('adminlte::page')

@section('title', 'My Details')

@section('content_header')
    <h1>My Details</h1>
@endsection

@section('content')

<!-- Buttons outside the card -->

    <div class="mb-3 d-flex justify-content-between">
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Back</a>
    <a href="{{ route('profile.download-pdf') }}" class="btn btn-danger" target="_blank">
        <i class="fas fa-file-pdf"></i> Download PDF
    </a>
</div>


<div class="card p-4 my-details-card">
    <div class="text-left mb-4">
        <!-- Form for uploading picture -->
        <form action="{{ route('profile.update-picture') }}" method="POST" enctype="multipart/form-data" id="profile-picture-form">
            @csrf
            <!-- Hidden file input -->
            <input type="file" name="profile_picture" id="profile_picture_input" accept="image/*" style="display:none;" onchange="document.getElementById('profile-picture-form').submit()">
            
            <!-- Profile picture -->
            <img 
                src="{{ auth()->user()->profile_picture ? asset('storage/' . auth()->user()->profile_picture) : asset('images/default-avatar.png') }}" 
                alt="Profile Picture" 
                class="img-fluid rounded-circle mb-3 profile-img"
                style="cursor:pointer;"
                onclick="document.getElementById('profile_picture_input').click()"
                title="Click to change profile picture"
            >
        </form>
    </div>

    <div class="details-list text-left">
        <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
        <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
        <p><strong>Role:</strong> {{ auth()->user()->getRoleNames()->first() ?? 'N/A' }}</p>

        @if(auth()->user()->employee)
            <p><strong>Employee Code:</strong> {{ auth()->user()->employee->employee_code }}</p>
            <p><strong>Company:</strong> {{ auth()->user()->employee->company?->company_name ?? 'N/A' }}</p>
            <p><strong>Address:</strong> {{ auth()->user()->employee->address ?? 'N/A' }}</p>
            <p><strong>Mobile:</strong> {{ auth()->user()->employee->mobile_number ?? 'N/A' }}</p>
            <p><strong>Status:</strong> {{ auth()->user()->employee->status ? 'Active' : 'Inactive' }}</p>
        @endif
    </div>
</div>

@endsection

@section('css')
<style>
    .profile-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
    }

    @media print {
        body * {
            visibility: hidden;
        }
        .my-details-card, .my-details-card * {
            visibility: visible;
        }
        .my-details-card {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            box-shadow: none;
            border: none;
        }
    }
</style>
@endsection

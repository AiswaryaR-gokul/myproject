@extends('adminlte::page')

@can('change password')
@section('title', 'Change Password')

@section('content_header')
    <h1>Change Password</h1>
@endsection

@section('content')
<form action="{{ route('profile.update-password') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Old Password</label>
        <input type="password" name="old_password" class="form-control" required>
    </div>
    <div class="form-group">
        <label>New Password</label>
        <input type="password" name="new_password" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Confirm New Password</label>
        <input type="password" name="new_password_confirmation" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success mt-2">Update Password</button>
</form>
@endsection
@endcan

@cannot('change password')
@section('content')
<div class="alert alert-danger">
    You do not have permission to change the password.
</div>
@endsection
@endcannot

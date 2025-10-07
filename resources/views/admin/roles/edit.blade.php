@extends('adminlte::page')

@section('title', 'Edit Role')

@section('content_header')
    <h1>Edit Role: {{ $role->name }}</h1>
@endsection

@section('content')
    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header bg-primary text-white">
                Permissions
            </div>
            <div class="card-body">
                @if($permissions->count())
                    <div class="row">
                        @foreach($permissions as $permission)
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input type="checkbox" 
                                           class="form-check-input" 
                                           id="perm_{{ $permission->id }}" 
                                           name="permissions[]" 
                                           value="{{ $permission->name }}"
                                           {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p>No permissions found.</p>
                @endif
            </div>
        </div>

        <button type="submit" class="btn btn-success mt-3">Save Permissions</button>
        <a href="{{ route('roles.index') }}" class="btn btn-secondary mt-3">Back to Roles</a>
    </form>
@endsection

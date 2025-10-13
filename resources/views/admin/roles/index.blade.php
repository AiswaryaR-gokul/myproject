@extends('adminlte::page')

@section('title', 'Roles Management')

@section('content_header')
    <h1>Roles Management</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card">
        <div class="card-header bg-primary text-white">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h3 class="card-title mb-0">Role List</h3>
                </div>
                <div class="col-md-6">
                    <!-- Search Form -->
                    <form action="{{ route('roles.index') }}" method="GET" class="float-right">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search roles or permissions..." 
                                   value="{{ request('search') }}"
                                   aria-label="Search roles">
                            <div class="input-group-append">
                                <button class="btn btn-light" type="submit" title="Search">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('roles.index') }}" class="btn btn-outline-light" title="Clear search">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if(request('search'))
                <div class="alert alert-info alert-dismissible fade show">
                    <i class="fas fa-info-circle"></i> 
                    Search results for: <strong>"{{ request('search') }}"</strong>
                    <a href="{{ route('roles.index') }}" class="float-right">Show all roles</a>
                </div>
            @endif

            @if($roles->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th width="8%">ID</th>
                                <th width="15%">Role Name</th>
                                <th>Permissions</th>
                                <th width="12%">Users Count</th>
                                <th width="10%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($roles as $role)
                                <tr>
                                    <td><strong>#{{ $role->id }}</strong></td>
                                    <td>
                                        <span class="badge badge-primary" style="font-size: 14px; padding: 6px 12px;">
                                            <i class="fas fa-user-tag mr-1"></i>{{ ucfirst($role->name) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($role->permissions->count() > 0)
                                            <div class="permission-badges">
                                                @foreach($role->permissions->take(4) as $permission)
                                                    <span class="badge badge-secondary mr-1 mb-1">
                                                        <i class="fas fa-key mr-1"></i>{{ $permission->name }}
                                                    </span>
                                                @endforeach
                                                @if($role->permissions->count() > 4)
                                                    <span class="badge badge-info">
                                                        +{{ $role->permissions->count() - 4 }} more
                                                    </span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-muted">
                                                <i class="fas fa-times-circle mr-1"></i>No permissions assigned
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-light border" style="font-size: 13px;">
                                            <i class="fas fa-users mr-1"></i>{{ $role->users_count }} users
                                        </span>
                                    </td>
                                    <td>
                                        @can('edit roles')
                                        <a href="{{ route('roles.edit', $role->id) }}" 
                                           class="btn btn-warning btn-sm" 
                                           title="Edit Permissions">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted">
                        Showing <strong>{{ $roles->firstItem() }}</strong> to 
                        <strong>{{ $roles->lastItem() }}</strong> of 
                        <strong>{{ $roles->total() }}</strong> roles
                    </div>
                    <div>
                        {{ $roles->appends(['search' => request('search')])->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-user-tag fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">
                        @if(request('search'))
                            No roles found for "{{ request('search') }}"
                        @else
                            No roles available
                        @endif
                    </h4>
                    @if(request('search'))
                        <a href="{{ route('roles.index') }}" class="btn btn-outline-primary mt-2">
                            <i class="fas fa-arrow-left"></i> Back to All Roles
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
@stop

@section('css')
    <style>
        .permission-badges {
            max-width: 400px;
        }
        .badge {
            font-size: 12px;
            padding: 5px 10px;
        }
        .table td {
            vertical-align: middle;
        }
        .input-group {
            max-width: 350px;
        }
        .card-header {
            padding: 1rem 1.25rem;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.075);
        }
    </style>
@stop

@section('js')
    <script>
        // Auto-hide alerts after 5 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);

            // Auto-focus on search input
            $('input[name="search"]').focus();
        });
    </script>
@stop
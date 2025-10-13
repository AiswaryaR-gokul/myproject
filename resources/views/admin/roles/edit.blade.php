@extends('adminlte::page')

@section('title', 'Edit Role')

@section('content_header')
    <h1>
        <i class="fas fa-user-tag text-primary"></i>
        Edit Role: <span class="text-primary">{{ ucfirst($role->name) }}</span>
    </h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> Please fix the following errors:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <form action="{{ route('roles.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-key mr-2"></i>Manage Permissions for "{{ ucfirst($role->name) }}" Role
                        </h3>
                    </div>
                    <div class="card-body">
                        <!-- Role Name Field -->
                        <div class="form-group row">
                            <label for="name" class="col-md-2 col-form-label">Role Name</label>
                            <div class="col-md-10">
                                <input type="text" 
                                       name="name" 
                                       id="name"
                                       class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $role->name) }}"
                                       placeholder="Enter role name"
                                       required>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        @if($permissions->count())
                            <div class="row">
                                @foreach($permissions as $permission)
                                    <div class="col-md-6 col-lg-4 mb-3">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" 
                                                   class="custom-control-input permission-checkbox" 
                                                   id="perm_{{ $permission->id }}" 
                                                   name="permissions[]" 
                                                   value="{{ $permission->id }}"
                                                   {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                            <label class="custom-control-label permission-label" for="perm_{{ $permission->id }}">
                                                <span class="permission-name">{{ $permission->name }}</span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Bulk Actions -->
                            <div class="border-top pt-3 mt-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="text-muted">
                                            <span id="selected-count">0</span> of {{ $permissions->count() }} permissions selected
                                        </span>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-outline-primary btn-sm" id="select-all">
                                            <i class="fas fa-check-square"></i> Select All
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" id="deselect-all">
                                            <i class="fas fa-square"></i> Deselect All
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-key fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No permissions available</h5>
                                <p class="text-muted">Please create permissions first to assign them to roles.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body text-center">
                        <button type="submit" class="btn btn-success btn-lg mb-2" id="save-btn">
                            <i class="fas fa-save mr-1"></i> Save Changes
                        </button>
                        <a href="{{ route('roles.index') }}" class="btn btn-outline-secondary btn-lg mb-2">
                            <i class="fas fa-arrow-left mr-1"></i> Back to Roles
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('css')
    <style>
        .permission-label {
            cursor: pointer;
            padding: 8px 12px;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            transition: all 0.2s;
            width: 100%;
            display: block;
        }

        .permission-label:hover {
            background-color: #f8f9fa;
            border-color: #007bff;
        }

        .custom-control-input:checked ~ .permission-label {
            background-color: #e7f3ff;
            border-color: #007bff;
            color: #0056b3;
        }

        .permission-name {
            font-weight: 500;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .btn-lg {
            padding: 8px 20px;
            margin: 0 5px;
        }

        hr {
            border-top: 1px solid #dee2e6;
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            // Update selected count
            function updateSelectedCount() {
                const selectedCount = $('.permission-checkbox:checked').length;
                $('#selected-count').text(selectedCount);
                
                // Update save button text
                if (selectedCount > 0) {
                    $('#save-btn').html('<i class="fas fa-save mr-1"></i> Save (' + selectedCount + ') Permissions');
                } else {
                    $('#save-btn').html('<i class="fas fa-save mr-1"></i> Save Changes');
                }
            }

            // Initial count
            updateSelectedCount();

            // Update count on checkbox change
            $('.permission-checkbox').change(function() {
                updateSelectedCount();
            });

            // Select all permissions
            $('#select-all').click(function() {
                $('.permission-checkbox').prop('checked', true);
                updateSelectedCount();
            });

            // Deselect all permissions
            $('#deselect-all').click(function() {
                $('.permission-checkbox').prop('checked', false);
                updateSelectedCount();
            });

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);

            // Form submission confirmation
            $('form').submit(function() {
                const selectedCount = $('.permission-checkbox:checked').length;
                if (selectedCount === 0) {
                    return confirm('You haven\'t selected any permissions. This will remove all permissions from this role. Continue?');
                }
                return true;
            });
        });
    </script>
@stop
@extends('adminlte::page')

@section('title', 'Employees')

@section('content_header')
    <h1>Employees</h1>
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

    <div class="row mb-3">
        <div class="col-md-6">
            <a href="{{ route('employees.create') }}" class="btn btn-primary">Add Employee</a>
            <a href="{{ route('profile.download-pdf') }}" class="btn btn-success ml-2">
                <i class="fas fa-download"></i> Download My Profile
            </a>
        </div>
        <div class="col-md-6 text-right">
            <!-- Column Toggle Button -->
            <div class="btn-group">
                <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-columns"></i> Columns
                </button>
                <div class="dropdown-menu dropdown-menu-right" id="column-toggle-menu">
                    <div class="dropdown-header">Show/Hide Columns</div>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item column-toggle" data-column="0" href="#"><input type="checkbox" checked> ID</a>
                    <a class="dropdown-item column-toggle" data-column="1" href="#"><input type="checkbox" checked> Name</a>
                    <a class="dropdown-item column-toggle" data-column="2" href="#"><input type="checkbox" checked> Email</a>
                    <a class="dropdown-item column-toggle" data-column="3" href="#"><input type="checkbox" checked> Mobile</a>
                    <a class="dropdown-item column-toggle" data-column="4" href="#"><input type="checkbox" checked> Emp Code</a>
                    <a class="dropdown-item column-toggle" data-column="5" href="#"><input type="checkbox" checked> Company</a>
                    <a class="dropdown-item column-toggle" data-column="6" href="#"><input type="checkbox" checked> Role</a>
                    <a class="dropdown-item column-toggle" data-column="7" href="#"><input type="checkbox" checked> Join Date</a>
                    <a class="dropdown-item column-toggle" data-column="8" href="#"><input type="checkbox" checked> Created At</a>
                    <a class="dropdown-item column-toggle" data-column="9" href="#"><input type="checkbox" checked> Address</a>
                    <a class="dropdown-item column-toggle" data-column="10" href="#"><input type="checkbox" checked> Status</a>
                    <a class="dropdown-item column-toggle" data-column="11" href="#"><input type="checkbox" checked> Actions</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#" id="show-all-columns"><i class="fas fa-eye"></i> Show All</a>
                    <a class="dropdown-item" href="#" id="hide-all-columns"><i class="fas fa-eye-slash"></i> Hide All</a>
                </div>
            </div>

            <button type="button" class="btn btn-info ml-2" data-toggle="modal" data-target="#importModal">
                Import Employees
            </button>
        </div>
    </div>

    <!-- Import Modal -->
    <div class="modal fade" id="importModal" tabindex="-1" role="dialog" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Employees from Excel</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{ route('employees.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="file">Choose Excel File</label>
                            <input type="file" name="file" class="form-control-file" accept=".xlsx,.xls,.csv" required>
                            <small class="form-text text-muted">
                                Supported formats: .xlsx, .xls, .csv
                            </small>
                        </div>
                        <div class="alert alert-info">
                            <strong>Excel Format Required:</strong><br>
                            - name (required)<br>
                            - email (required)<br>
                            - mobile_number (optional)<br>
                            - company_id (required - use Company Name like "Hexcent Pvt Ltd")<br>
                            - role (optional - admin, manager, employee)<br>
                            - address (optional)<br>
                            - landline_number (optional)<br>
                            - status (optional - 1 for active, 0 for inactive)
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table id="employees-table" class="table table-bordered table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Emp Code</th>
                        <th>Company</th>
                        <th>Role</th>
                        <th>Join Date</th>
                        <th>Created At</th>
                        <th>Address</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be loaded via AJAX -->
                </tbody>
            </table>
        </div>
    </div>

    <div style="text-align:center; margin-top: 20px;">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">Back to Dashboard</a>
    </div>
@stop

@section('css')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">
    <style>
        .dataTables_wrapper .dataTables_filter {
            float: right;
        }
        .dataTables_wrapper .dataTables_length {
            float: left;
        }
        .dataTables_wrapper .dataTables_paginate {
            float: right;
        }
        .column-toggle input[type="checkbox"] {
            margin-right: 8px;
        }
        .dropdown-menu {
            min-width: 200px;
        }
        .column-toggle {
            cursor: pointer;
        }
    </style>
@stop

@section('js')
    <!-- DataTables JavaScript -->
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#employees-table').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('employees.datatable') }}",
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'user_name', name: 'user_name' },
                    { data: 'user_email', name: 'user_email' },
                    { data: 'mobile_number', name: 'mobile_number' },
                    { data: 'employee_code', name: 'employee_code' },
                    { data: 'company.company_name', name: 'company.company_name' },
                    { data: 'role_name', name: 'role_name' },
                    { data: 'formatted_doj', name: 'formatted_doj' },
                    { data: 'formatted_created_at', name: 'formatted_created_at' },
                    { data: 'full_address', name: 'full_address' },
                    { data: 'status_badge', name: 'status_badge' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <div class="btn-group" role="group">
                                    @can('edit employees')
                                    <a href="/admin/employees/${row.id}/edit" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    @endcan
                                    <a href="/admin/employees/${row.id}/download" class="btn btn-sm btn-info" title="Download PDF">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            `;
                        }
                    }
                ],
                order: [[0, 'desc']],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search employees...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });

            // Column visibility functionality
            function updateColumnToggleMenu() {
                $('#column-toggle-menu .column-toggle').each(function() {
                    var columnIndex = $(this).data('column');
                    var checkbox = $(this).find('input[type="checkbox"]');
                    var column = table.column(columnIndex);
                    checkbox.prop('checked', column.visible());
                });
            }

            // Initialize column toggle menu
            updateColumnToggleMenu();

            // Toggle column visibility - FIXED VERSION
            $(document).on('click', '.column-toggle', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var columnIndex = $(this).data('column');
                var column = table.column(columnIndex);
                var isVisible = !column.visible();
                
                column.visible(isVisible);
                $(this).find('input[type="checkbox"]').prop('checked', isVisible);
            });

            // Prevent dropdown from closing when clicking checkboxes
            $(document).on('click', '.column-toggle input[type="checkbox"]', function(e) {
                e.stopPropagation();
                
                var columnIndex = $(this).closest('.column-toggle').data('column');
                var column = table.column(columnIndex);
                var isVisible = this.checked;
                
                column.visible(isVisible);
            });

            // Show all columns
            $('#show-all-columns').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                table.columns().visible(true);
                updateColumnToggleMenu();
            });

            // Hide all columns (except actions)
            $('#hide-all-columns').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                table.columns().visible(false);
                table.column(11).visible(true); // Keep actions column visible
                updateColumnToggleMenu();
            });

            // Save column visibility state in localStorage
            table.on('column-visibility.dt', function(e, settings, column, state) {
                localStorage.setItem('employeesTableColumns', JSON.stringify(table.columns().visible()));
            });

            // Load saved column visibility state
            var savedColumns = localStorage.getItem('employeesTableColumns');
            if (savedColumns) {
                var columns = JSON.parse(savedColumns);
                table.columns().visible(function(index) {
                    return columns[index] !== false;
                });
                updateColumnToggleMenu();
            }

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>
@stop
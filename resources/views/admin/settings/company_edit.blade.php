@extends('adminlte::page')

@section('title', 'Edit Company')

@section('content_header')
    <h1>Edit Company</h1>
@endsection

@section('content')
    @can('edit company')
        <form action="{{ route('company.update') }}" method="POST">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $company->company_name) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Code</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $company->code) }}">
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control" required>{{ old('address', $company->address) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>ZIP</label>
                        <input type="text" name="zip" class="form-control" value="{{ old('zip', $company->zip) }}">
                    </div>

                    <div class="form-group">
                        <label>Mobile Number</label>
                        <input type="text" name="mobile_number" class="form-control" value="{{ old('mobile_number', $company->mobile_number) }}">
                    </div>

                    <div class="form-group">
                        <label>Landline Number</label>
                        <input type="text" name="landline_number" class="form-control" value="{{ old('landline_number', $company->landline_number) }}">
                    </div>

                    <div class="form-group">
                        <label>GST Number</label>
                        <input type="text" name="gst_number" class="form-control" value="{{ old('gst_number', $company->gst_number) }}">
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $company->email) }}">
                    </div>

                    <div class="form-group">
                        <label>Website</label>
                        <input type="url" name="website" class="form-control" value="{{ old('website', $company->website) }}">
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Update Company</button>
                    <a href="{{ route('company.show') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    @else
        <p class="t alert alert-danger">You do not have permission access this page.</p>
    @endcan
@endsection

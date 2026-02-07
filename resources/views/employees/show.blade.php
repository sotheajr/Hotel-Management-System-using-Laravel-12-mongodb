@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title mt-5">Employee Details</h3>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        @if ($employee)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>First Name:</strong></label>
                                        <p>{{ $employee->first_name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Last Name:</strong></label>
                                        <p>{{ $employee->last_name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Username:</strong></label>
                                        <p>{{ $employee->username ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Email:</strong></label>
                                        <p>{{ $employee->email ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Phone:</strong></label>
                                        <p>{{ $employee->phone ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Role:</strong></label>
                                        <p>{{ $employee->role ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Join Date:</strong></label>
                                        <p>{{ $employee->join_date ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Salary:</strong></label>
                                        <p>${{ number_format($employee->salary ?? 0, 2) }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <a href="{{ route('employee.index') }}" class="btn btn-secondary">Back</a>
                                    <a href="{{ route('employee.edit', $employee->_id) }}" class="btn btn-primary">Edit</a>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-danger">Employee not found!</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

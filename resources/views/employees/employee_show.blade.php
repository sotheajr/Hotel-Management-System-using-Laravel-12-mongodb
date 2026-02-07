@extends('layouts.master')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white mt-3">
            <h3 class="mb-0 ml-5">Employee Details</h3>
        </div>
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    @if($employee->image)
                        <img src="{{ asset($employee->image) }}" class="img-fluid rounded shadow-sm" alt="Employee Image">
                    @else
                        <img src="https://via.placeholder.com/200" class="img-fluid rounded shadow-sm" alt="No Image">
                    @endif
                </div>
                <div class="col-md-8">
                    <table class="table table-borderless">
                        <tr>
                            <th>First Name:</th>
                            <td>{{ $employee->first_name }}</td>
                        </tr>
                        <tr>
                            <th>Last Name:</th>
                            <td>{{ $employee->last_name }}</td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td>{{ $employee->phone }}</td>
                        </tr>
                        <tr>
                            <th>Role:</th>
                            <td>{{ $employee->role }}</td>
                        </tr>
                        <tr>
                            <th>Salary:</th>
                            <td>${{ number_format($employee->salary, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Address:</th>
                            <td>{{ $employee->address }}</td>
                        </tr>
                    </table>
                    <a href="{{ route('employee.index') }}" class="btn btn-secondary mt-3">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

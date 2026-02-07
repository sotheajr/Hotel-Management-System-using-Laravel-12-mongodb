@extends('layouts.master')
@section('content')

<div class="page-wrapper">
<div class="content container-fluid">

<div class="page-header d-flex justify-content-between">
    <h3 class="mt-5">Employees</h3>
    <a href="{{ route('employee.create') }}" class="btn btn-primary mt-5">Add Employee</a>
</div>

{{-- SEARCH BOX --}}
<form method="GET" action="{{ route('employee.index') }}" class="mb-3">
    <input type="text" name="search"
           value="{{ request('search') }}"
           class="form-control"
           placeholder="Search by ID, Name, Phone, Role, Salary, Address">
</form>

<table class="table table-bordered">
<thead>
<tr>
    <th>Image</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Role</th>
    <th>Salary</th>
    <th>Address</th>
    <th>Action</th>
</tr>
</thead>
<tbody>
@forelse($employees as $emp)
<tr>
    <td>
    @if($emp->image && file_exists(public_path($emp->image)))
        <img src="{{ asset($emp->image) }}" class="img-fluid rounded" width="50" alt="{{ $emp->first_name }} {{ $emp->last_name }}">
    @else
        <img src="https://via.placeholder.com/50" class="img-fluid rounded" alt="No Image">
    @endif
</td>

    <td>{{ $emp->first_name }} {{ $emp->last_name }}</td>
    <td>{{ $emp->phone }}</td>
    <td>{{ $emp->role }}</td>
    <td>{{ $emp->salary }}</td>
    <td>{{ $emp->address }}</td>
    <td>
        <a href="{{ route('employee.show', $emp->_id) }}" class="btn btn-info btn-sm">View</a>
        <a href="{{ route('employee.edit',$emp->_id) }}" class="btn btn-sm btn-info">Edit</a>
        <a href="{{ route('employee.delete',$emp->_id) }}"
           onclick="return confirm('Delete?')"
           class="btn btn-sm btn-danger">Delete</a>
    </td>
</tr>
@empty
<tr><td colspan="7" class="text-center">No data</td></tr>
@endforelse
</tbody>
</table>

</div>
</div>
@endsection

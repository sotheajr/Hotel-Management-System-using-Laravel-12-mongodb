@extends('layouts.master')
@section('content')

<div class="page-wrapper">
<div class="content container-fluid">
<h3 class="mt-5">{{ isset($employee) ? 'Edit' : 'Add' }} Employee</h3>

<form method="POST"
      action="{{ isset($employee) ? route('employee.update',$employee->_id) : route('employee.store') }}"
      enctype="multipart/form-data">
@csrf
@if(isset($employee)) @method('PUT') @endif

<div class="row">
<div class="col-md-4"><input name="first_name" class="form-control" placeholder="First Name" value="{{ $employee->first_name ?? '' }}"></div>
<div class="col-md-4"><input name="last_name" class="form-control" placeholder="Last Name" value="{{ $employee->last_name ?? '' }}"></div>
<div class="col-md-4"><input name="phone" class="form-control" placeholder="Phone" value="{{ $employee->phone ?? '' }}"></div>

<div class="col-md-4 mt-2"><input name="salary" class="form-control" placeholder="Salary" value="{{ $employee->salary ?? '' }}"></div>

<div class="col-md-4 mt-2">
<select name="role" class="form-control">
<option value="">Select Role</option>
<option value="Admin" {{ ($employee->role ?? '')=='Admin'?'selected':'' }}>Admin</option>
<option value="Manager" {{ ($employee->role ?? '')=='Manager'?'selected':'' }}>Manager</option>
<option value="Staff" {{ ($employee->role ?? '')=='Staff'?'selected':'' }}>Staff</option>
</select>
</div>

<div class="col-md-4 mt-2">
<textarea name="address" class="form-control" placeholder="Address">{{ $employee->address ?? '' }}</textarea>
</div>

<div class="col-md-4 mt-2">
<input type="file" name="image" class="form-control">
@if(isset($employee->image))
<img src="{{ asset('upload/'.$employee->image) }}" width="70" class="mt-2">
@endif
</div>

<div class="col-md-12 mt-3">
<button class="btn btn-primary">{{ isset($employee)?'Update':'Save' }}</button>
</div>
</div>
</form>
</div>
</div>
@endsection

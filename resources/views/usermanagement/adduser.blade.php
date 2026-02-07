@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title mt-5">Add New User</h3>
                </div>
            </div>
        </div>

        {{-- Show errors --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users/add/new') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label>Full Name</label>
                    <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Email</label>
                    <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Phone Number</label>
                    <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number') }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Role (admin/user)</label>
                    <input type="text" class="form-control" name="role" value="{{ old('role') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Confirm Password</label>
                    <input type="password" class="form-control" name="password_confirmation" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label>Profile Image</label>
                    <input type="file" class="form-control" name="profile">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Create New User</button>
        </form>
    </div>
</div>
@endsection

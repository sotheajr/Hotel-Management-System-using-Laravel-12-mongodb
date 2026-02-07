@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="card-title float-left mt-5">All Users</h4>
                    <a href="{{ route('users/add/new') }}" class="btn btn-primary float-right mt-5">Add User</a> 
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card card-table">
                    <div class="card-body booking_card">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-center mb-0">
                                <thead>
                                    <tr>
                                        <th>User ID</th>
                                        <th>Profile</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone Number</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th>Modify</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <td>{{ $user->user_id }}</td>
                                        <td>
                                            <img src="{{ $user->profile_url }}" class="rounded-circle" style="width:40px;height:40px;">
                                        </td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone_number }}</td>
                                        <td>{{ $user->role ?? 'user' }}</td>
                                        <td><span class="badge badge-success">Active</span></td>
                                        <td>
                                            <a href="{{ route('users/add/edit', $user->_id) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="{{ route('users/delete', $user->_id) }}" class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

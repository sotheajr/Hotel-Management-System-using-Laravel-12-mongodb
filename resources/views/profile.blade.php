@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header mt-5 mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Profile</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Profile</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Profile Header -->
        <div class="profile-header mb-4">
            <div class="row align-items-center">
                <div class="col-auto profile-image">
                    <img class="rounded-circle" alt="User Image" 
                         src="{{ Auth::user()->profile ? asset(Auth::user()->profile) : asset('assets/img/profiles/avatar-01.jpg') }}" 
                         width="100">
                </div>
                <div class="col ml-md-n2 profile-user-info">
                    <h4 class="user-name mb-1">{{ Auth::user()->name }}</h4>
                    <h6 class="text-muted">
                        @if(Auth::user()->role === 'admin')
                            Administrator
                        @else
                            {{ ucfirst(Auth::user()->role ?? 'User') }}
                        @endif
                    </h6>
                    <p class="mt-1"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <p><strong>Phone:</strong> {{ Auth::user()->phone_number ?? 'N/A' }}</p>
                    <p><strong>Address:</strong> {{ Auth::user()->address ?? 'N/A' }}</p>
                </div>
                <div class="col-auto">
                    <a href="{{ route('users/add/edit', Auth::user()->_id) }}" class="btn btn-primary">
                        Edit Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="profile-menu mb-4">
            <ul class="nav nav-tabs nav-tabs-solid">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#password_tab">Change Password</a>
                </li>
            </ul>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Change Password -->
            <div class="tab-pane fade show active" id="password_tab">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Change Password</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('users/update') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Old Password</label>
                                <input type="password" name="old_password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

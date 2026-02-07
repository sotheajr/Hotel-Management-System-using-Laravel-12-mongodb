@extends('layouts.app')

@section('content')
<div class="main-wrapper login-body">
    <div class="login-wrapper">
        <div class="container">
            <div class="loginbox">
                <div class="login-left">
                    <img class="img-fluid"
                         src="{{ asset('assets/img/logo.jpg') }}"
                         style="border-radius:5px;">
                </div>

                <div class="login-right">
                    <div class="login-right-wrap">
                        <h1>Register</h1>

                        {{-- ERROR --}}
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST"
                              action="{{ route('register.store') }}"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <input type="text" name="name"
                                       class="form-control"
                                       placeholder="Full Name"
                                       value="{{ old('name') }}" required>
                            </div>

                            <div class="form-group">
                                <input type="email" name="email"
                                       class="form-control"
                                       placeholder="Email"
                                       value="{{ old('email') }}" required>
                            </div>

                            <div class="form-group">
                                <input type="text" name="phone_number"
                                       class="form-control"
                                       placeholder="Phone Number"
                                       value="{{ old('phone_number') }}" required>
                            </div>

                            <div class="form-group">
                                <input type="text" name="address"
                                       class="form-control"
                                       placeholder="Address"
                                       value="{{ old('address') }}" required>
                            </div>

                            <div class="form-group">
                                <input type="file" name="profile"
                                       class="form-control" required>
                            </div>
                                                           <div class="form-group">
                              <input type="text" name="role"
                                     class="form-control"
                                     placeholder="Role (admin or user)"
                                     value="{{ old('role', 'user') }}">
                          </div>
                            <div class="form-group">
                                <input type="password" name="password"
                                       class="form-control"
                                       placeholder="Password" required>
                            </div>

                            <div class="form-group">
                                <input type="password"
                                       name="password_confirmation"
                                       class="form-control"
                                       placeholder="Confirm Password" required>
                            </div>

                            <button class="btn btn-primary btn-block">
                                Register
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            Already have an account?
                            <a href="{{ route('login') }}">Login</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title mt-5">Edit User</h3>
                </div>
            </div>
        </div>

        <form action="{{ route('users/update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user->_id }}">

            <div class="row">
                <div class="col-lg-12">
                    <div class="row formtype">

                        <!-- Full Name -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ $user->name }}">
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $user->email }}">
                                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Phone Number -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror" value="{{ $user->phone_number }}">
                                @error('phone_number') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Role -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Role</label>
                                <input type="text" name="role_name" class="form-control @error('role_name') is-invalid @enderror" value="{{ $user->role }}">
                                <small class="form-text text-muted">Type exactly 'admin' for admin, else will be user</small>
                                @error('role_name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

        

                        <!-- Password -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                                @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror">
                                @error('password_confirmation') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Profile Image -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Profile Image</label>
                                <div class="custom-file mb-3">
                                    <input type="file" class="custom-file-input @error('profile') is-invalid @enderror" id="customFile" name="profile">
                                    <label class="custom-file-label" for="customFile">Choose file</label>
                                    @error('profile') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                @if($user->profile)
                                    <img src="{{ asset('assets/upload/users/profile/'.$user->profile) }}" alt="Profile" class="img-thumbnail mt-2" width="100">
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>

@section('script')
<script>
    // Show selected file name
    document.querySelectorAll('.custom-file-input').forEach((input) => {
        input.addEventListener('change', function(e){
            let fileName = e.target.files[0].name;
            e.target.nextElementSibling.innerText = fileName;
        });
    });
</script>
@endsection
@endsection

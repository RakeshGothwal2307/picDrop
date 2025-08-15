@extends('admin.auth.layout')
@section('title','Sign Up')
@section('content')
<div class="login-right">
    <div class="login-right-wrap">
        <h1>Sign Up</h1>
        <p class="account-subtitle">Enter details to create your account</p>

        <form id="signup" action="{{ route('admin.signup.post') }}" method="post">
            @csrf
            <div class="form-group">
                <label>First Name <span class="login-danger">*</span></label>
                <input type="text" class="form-control firstname @error('firstname') is-invalid @enderror" name="firstname" id="firstname" placeholder="Enter Your Firstname">
                <span class="profile-views"><i class="fas fa-user-circle"></i></span>
                @error('firstname')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <label>Last Name <span class="login-danger">*</span></label>
                <input type="text" class="form-control lastname @error('lastname') is-invalid @enderror" name="lastname" id="lastname" placeholder="Enter Your Lastname">
                <span class="profile-views"><i class="fas fa-user-circle"></i></span>
                @error('lastname')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <label>Email <span class="login-danger">*</span></label>
                <input type="email" class="form-control log @error('email') is-invalid @enderror" placeholder="Enter Your Email" name="email" id="email" value="{{ old('email') }}">
                <span class="profile-views"><i class="fas fa-envelope"></i></span>
                @error('email')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <label>Password <span class="login-danger">*</span></label>
                <input type="password" class="form-control pass-input log @error('password') is-invalid @enderror" name="password" id="password" placeholder="Enter Your Password">
                <span class="profile-views feather-eye toggle-password"></span>
                @error('password')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <label>Confirm Password <span class="login-danger">*</span></label>
                <input type="password" class="form-control pass-confirm log @error('password_confirmation') is-invalid @enderror" name="password_confirmation" id="confirm_password" placeholder="Enter Your Confirm Password">
                <span class="profile-views feather-eye reg-toggle-password"></span>
                @error('password_confirmation')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class=" dont-have">Already Registered? <a href="{{ route('admin.signin') }}">Sign In</a></div>
            <div class="form-group mb-0">
                <button class="btn btn-rounded btn-primary btn-block" type="submit">Sign Up</button>
            </div>
        </form>
    </div>
</div>
@endsection

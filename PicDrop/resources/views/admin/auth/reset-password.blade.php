@extends('admin.auth.layout')
@section('title','Reset Password')
@section('content')

<div class="login-right">
    <div class="login-right-wrap">
        <h1>Reset Password?</h1>
        <p class="account-subtitle">Let Us Help You</p>

        <form id="resetPassword" action="{{ route('admin.reset.password.post')}}" method="post">
            @csrf
            <input type="hidden" name="token" value="{{$token}}">
            <div class="form-group">
                <label>Email <span class="login-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Enter Email">
                <span class="profile-views"><i class="fas fa-envelope"></i></span>
                @error('email')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <label>Password <span class="login-danger">*</span></label>
                <input type="password" class="form-control pass-input log @error('password') is-invalid @enderror" name="password" id="newPassword" placeholder="Enter Your New Password">
                <span class="profile-views feather-eye toggle-password"></span>
                @error('password')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <label>Confirm Password <span class="login-danger">*</span></label>
                <input type="password" class="form-control pass-confirm log @error('password_confirmation') is-invalid @enderror" name="password_confirmation" placeholder="Enter Your Password Confirmation">
                <span class="profile-views feather-eye reg-toggle-password"></span>
                @error('password_confirmation')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group mb-0">
                <button class="btn btn-rounded btn-primary btn-block" type="submit">Reset Password</button>
            </div>
        </form>
    </div>
</div>
@endsection

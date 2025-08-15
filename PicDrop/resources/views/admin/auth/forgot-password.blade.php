@extends('admin.auth.layout')
@section('title','Forgot Password')
@section('content')
<div class="login-right">
    <div class="login-right-wrap">
        <h1>Forgot Password?</h1>
        <p class="account-subtitle">Let Us Help You</p>

        <form id="forgotPassword" action="{{ route('admin.forgot.password.post')}}" method="post">
            @csrf
            <div class="form-group">
                <label>Enter your registered email address <span class="login-danger">*</span></label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Enter Email">
                <span class="profile-views"><i class="fas fa-envelope"></i></span>
                @error('email')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <button class="btn btn-rounded btn-primary btn-block" type="submit">Reset My Password</button>
            </div>
            <div class="form-group mb-0">
                <a href="{{ route('admin.signin')}}" class="btn btn-rounded btn-primary primary-reset btn-block">Sign In</a>
            </div>
        </form>
    </div>
</div>
@endsection

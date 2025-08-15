@extends('admin.auth.layout')
@section('title','Sign In')
@section('content')
<div class="login-right">
    <div class="login-right-wrap">
        <h1>Welcome to {{$setting->web_name ?? 'Admin Panel'}}</h1>
        <p class="account-subtitle">Need an account? <a href="{{ route('admin.signup') }}">Sign Up</a></p>
        <h2>Sign in</h2>

        <form id="signin" action="{{ route('admin.signin.post') }}" method="post">
            @csrf
            <div class="form-group">
                <label>Email <span class="login-danger">*</span></label>
                <input type="email" class="form-control log @error('email') is-invalid @enderror" placeholder="Enter your email" name="email" id="email" @if (Cookie::has('admin_email')) value="{{ Cookie::get('admin_email') }}" @endif value="{{ old('email') }}">
                <span class="profile-views"><i class="fas fa-user-circle"></i></span>
                @error('email')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="form-group">
                <label>Password <span class="login-danger">*</span></label>
                <input type="password" class="form-control pass-input log @error('password') is-invalid @enderror" name="password" id="password" @if (Cookie::has('admin_pwd')) value="{{ Cookie::get('admin_pwd') }}" @endif placeholder="Password">
                <span class="profile-views feather-eye toggle-password"></span>
                @error('password')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                @enderror
            </div>
            <div class="forgotpass">
                <div class="remember-me">
                    <label class="custom_check mr-2 mb-0 d-inline-flex remember-me"> Remember me
                        <input type="checkbox" @if (Cookie::has('admin_email')) checked @endif id="remember_me" name="remember">
                        <span class="checkmark"></span>
                    </label>
                </div>
                <a href="{{ route('admin.forgot.password')}}">Forgot Password?</a>
            </div>
            <div class="form-group">
                <button class="btn btn-rounded btn-primary btn-block" type="submit">Sign In</button>
            </div>
        </form>
    </div>
</div>
@push('scripts')
<script>
    //------------ Error Remove --------------//
    $(document).on("input", ".log", function() {
        $(".login-error").remove();
    });

</script>
@endpush
@endsection

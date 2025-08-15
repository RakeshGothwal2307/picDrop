@extends('errors.layout')
@section('title','Not Found')
@section('content')
<div class="error-box">
    <h1>404</h1>
    <h3 class="h2 mb-3"><i class="fas fa-exclamation-triangle"></i> Oops! Page not found.</h3>
    <p class="h4 font-weight-normal">The page you're looking for doesn't exist or has been moved.</p>
    <a href="#" class="btn btn-primary">Back to Home</a>
</div>
@endsection

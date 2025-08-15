@extends('errors.layout')
@section('title','Too Many Requests')
@section('content')
<div class="error-box">
    <h1>429</h1>
    <h3 class="h2 mb-3"><i class="fas fa-tachometer-alt"></i> Slow down!</h3>
    <p class="h4 font-weight-normal">You’ve made too many requests in a short period. Please wait and try again.</p>
    <a href="#" class="btn btn-primary">Back to Home</a>
</div>
@endsection

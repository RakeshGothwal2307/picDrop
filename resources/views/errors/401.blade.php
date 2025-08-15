@extends('errors.layout')
@section('title','Unauthorized')
@section('content')
<div class="error-box">
    <h1>401</h1>
    <h3 class="h2 mb-3"><i class="fas fa-user-lock"></i> Unauthorized</h3>
    <p class="h4 font-weight-normal">You need to log in to access this page.</p>
    <a href="#" class="btn btn-primary">Back To Home</a>
</div>
@endsection

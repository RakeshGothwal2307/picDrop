<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title>{{$setting->web_name ?? 'Admin'}} - @yield('title', 'Sign In')</title>

    <link rel="icon" href="{{ $setting && $setting->favicon ? asset('storage/website/favicon/' . $setting->favicon) : asset('website/favicon/favicon.png') }}" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/notify/toastr.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/feather/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/icons/flags/flags.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/fontawesome/css/all.min.css') }}">

    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
</head>

<body>    
    <div class="main-wrapper login-body">

        @include('admin.partials.notification')

        <div class="login-wrapper">
            <div class="container">
                <div class="loginbox">
                    <div class="login-left">
                        <img class="img-fluid" src="{{ asset('admin/assets/img/pickup-drop.png')}}" alt="Logo">
                    </div>
                    @yield ("content")
                </div>
            </div>
        </div>
    </div>


    <script src="{{ asset('admin/assets/plugins/jquery/jquery.min.js')}}"></script>
    <script src="{{ asset('admin/assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('admin/assets/js/feather.min.js')}}"></script>
    <script src="{{ asset('admin/assets/plugins/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/notify/toastr.js') }}"></script>
    <script src="{{ asset('admin/assets/js/script.js')}}"></script>
    <script src="{{ asset('admin/assets/js/admin.js')}}"></script>
</body>

</html>

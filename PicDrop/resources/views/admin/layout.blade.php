<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <meta name="description" content="{{$setting->web_name ?? 'Admin'}} Dashboard">
    <title>{{$setting->web_name ?? 'Admin'}} - @yield('title', 'Dashboard')</title>
    <link rel="icon" type="image/x-icon" href="{{ $setting && $setting->favicon ? asset('storage/website/favicon/' . $setting->favicon) : asset('website/favicon/favicon.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;0,900;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/bootstrap/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/notify/toastr.css') }}">
    <link rel="stylesheet" href="{{ asset('/admin/assets/plugins/summernote/summernote-bs4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/feather/feather.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/icons/flags/flags.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/fontawesome/css/fontawesome.min.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/fontawesome/css/all.min.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/datatables/datatables.min.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/bootstrap-datetimepicker.min.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/assets/plugins/select2/css/select2.min.css')}}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css')}}">
    
</head>

<body>
    <div class="loader-overlay">
        <div class="loader-wrapper">
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
            <span class="dot"></span>
        </div>
    </div>

    <div class="main-wrapper">
        @php
        $admin = auth()->guard('admin')->user();
        @endphp


        @include('admin.partials.notification')

        @include('admin.partials.header')

        @include('admin.partials.sidebar')

        <div class="page-wrapper">
            <div class="content container-fluid">
                @yield ("content")
            </div>

            @include('admin.partials.footer')
        </div>
    </div>

    <script type="text/javascript">
        var base_url = "{{ url('') }}"
        var csrf_token = "{{ csrf_token() }}"

    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    {{-- <script src="{{ asset('admin/assets/plugins/jquery/jquery.min.js')}}"></script> --}}
    <script src="{{ asset('admin/assets/plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{ asset('admin/assets/js/feather.min.js')}}"></script>
    <script src="{{ asset('admin/assets/plugins/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('admin/assets/plugins/slimscroll/jquery.slimscroll.min.js')}}"></script>
    <script src="{{ asset('admin/assets/plugins/apexchart/apexcharts.min.js')}}"></script>
    <script src="{{ asset('admin/assets/plugins/apexchart/chart-data.js')}}"></script>
    <script src="{{ asset('admin/assets/plugins/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{ asset('admin/assets/plugins/datatables/datatables.min.js')}}"></script>
    <script src="{{ asset('admin/assets/plugins/select2/js/select2.min.js')}}"></script>
    <script src="{{ asset('admin/assets/plugins/moment/moment.min.js')}}"></script>
    <script src="{{ asset('admin/assets/js/bootstrap-datetimepicker.min.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('admin/assets/plugins/notify/toastr.js') }}"></script>
    <script src="{{ asset('/admin/assets/plugins/summernote/summernote-bs4.min.js') }}"></script>

    <script src="{{ asset('admin/assets/js/script.js')}}"></script>
    <script src="{{ asset('admin/assets/js/admin.js')}}"></script>
    @stack('scripts')

</body>

</html>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="empampom">
    <meta name="mobile-web-app-capable" content="yes">
    <title>{{ env('APP_NAME_PUBLIC_DISPLAY') }}</title>
    <link type="image/png" href="{{ asset(env('URL_LOGO') ?? 'images/logo/favicon.png') }}" rel="icon">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('custom/antrian.css') }}" rel="stylesheet">
    {{-- <link href="{{ asset('vendor/DataTables/Buttons-2.0.1/css/buttons.dataTables.min.css') }}" rel="stylesheet"> --}}
    <link href="{{ asset('vendor/select2/css/select2.min.css') }}" rel="stylesheet" />
    @stack('style')
</head>

<body class="container-fluid">
    @yield('content')
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/sweetalert2/sweetalert2.min.js') }}"></script>
    
    @if (session('status'))
        <script>
            Swal.fire({
                position: 'top',
                icon: "{{ session('status')[0] }}",
                title: "{{ session('status')[1] }}",
                showConfirmButton: false,
                timer: 2000
            })
        </script>
    @endif
    <script src="{{ asset('vendor/select2/js/select2.min.js') }}"></script>
    @stack('script')
</body>

</html>

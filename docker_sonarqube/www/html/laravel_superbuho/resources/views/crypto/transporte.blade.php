<!doctype html>
<html lang="es">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="images/favicon.ico" />
    <!-- Bootstrap CSS -->
    {{-- <link rel="stylesheet" href="{{ asset('eventosassets/bootstrap.min.css') }}"> --}}

</head>

<body id="bodyfachero">
        @yield('contenido')
        {{-- @include('sweetalert::alert', ['cdn' => "https://cdn.jsdelivr.net/npm/sweetalert2@9"]) --}}
        {{-- <script src="{{ asset('eventosassets/bootstrap.min.js') }}"></script> --}}
        <script src="{{ asset('js/app.js') }}"></script>
    @stack('scriptcito')
</body>

</html>
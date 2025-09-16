<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Saga App </title>
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico"/>
    <!-- BEGIN GLOBAL MANDATORY STYLES -->

    <!-- END GLOBAL MANDATORY STYLES -->

    <style>
    .content {
    position: fixed;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    color: #f1f1f1;
    width: 100%;
    height: 100%;
    }
    </style>
    </head>
    
    <body class="maintanence text-center" >

            <p class="text">¿Como te podemos ayudar?.</p>
            <a href="{{ route('login') }}" class="btn btn-info mt-4">Conectarse</a>
            <a href="{{ route('register') }}" class="btn btn-info mt-4">Registrarse</a>
    
    </body>
</html>

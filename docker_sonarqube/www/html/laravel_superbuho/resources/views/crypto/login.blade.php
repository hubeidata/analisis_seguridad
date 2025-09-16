<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="icon" href="{{ asset('assets/img/ic_icono.png') }}" >
	<link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
    <title>{{ config('app.name', 'Super-Buho') }}</title>
	<!-- meta     -->
    <meta http-equiv='cache-control' content='no-cache'>
    <meta http-equiv='expires' content='0'>
    <meta http-equiv='pragma' content='no-cache'>
  <!--     Fonts and icons     -->
  <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/latest/css/font-awesome.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/material-kit.css?v=2.0.7') }}" >
    <link rel="stylesheet" href="{{ asset('assets/demo/demo.css') }}" >
</head>
<body class="login-page sidebar-collapse">

			@yield('content')

	<script src="{{ asset('assets/js/core/jquery.min.js') }}" defer></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}" defer></script>
	<script src="{{ asset('assets/js/core/bootstrap-material-design.min.js') }}" defer></script>
	<script src="{{ asset('assets/js/plugins/moment.min.js') }}" defer></script>
	<script src="{{ asset('assets/js/plugins/bootstrap-datetimepicker.js') }}" defer></script>
	<script src="{{ asset('assets/js/plugins/nouislider.min.js') }}" defer></script>
	<script src="{{ asset('assets/js/material-kit.js?v=2.0.7') }}" defer></script>
	<script>
		$(document).ready(function() {
		  //init DateTimePickersa
		  materialKit.initFormExtendedDatetimepickers();
	
		  // Sliders Init
		  materialKit.initSliders();
		});
	
	
		function scrollToDownload() {
		  if ($('.section-download').length != 0) {
			$("html, body").animate({
			  scrollTop: $('.section-download').offset().top
			}, 1000);
		  }
		}
	  </script>
</body>    
</html>

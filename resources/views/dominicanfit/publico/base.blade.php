<!doctype html>
<html lang="es-DO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, interactive-widget=resizes-content">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') · DominicanFit</title>
    @yield('head')
    <link rel="icon" href="{{ asset('dominicanfit/acceso/marca.svg') }}">
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="dfp @yield('body-class')">
    @yield('content')
    @livewireScripts
</body>
</html>

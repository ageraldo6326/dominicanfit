<!doctype html>
<html lang="es-DO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, follow">
    <title>{{ $title ?? 'Iniciar sesión' }} · DominicanFit</title>
    <link rel="icon" href="{{ asset('dominicanfit/acceso/marca.svg') }}">
    @include('partials.adsense')
    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="dfp">
    {{ $slot }}
    @livewireScripts
</body>
</html>

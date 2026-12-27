<!doctype html>
<html lang="es-DO">
<head>
    @php($includeLivewire = trim($__env->yieldContent('include-livewire', 'true')) !== 'false')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, interactive-widget=resizes-content">
    @if ($includeLivewire)
        <meta name="csrf-token" content="{{ csrf_token() }}">
    @endif
    <title>@yield('title')</title>
    @yield('head')
    <link rel="icon" href="{{ asset('dominicanfit/acceso/marca.svg') }}">
    @include('partials.adsense')
    @vite('resources/css/app.css')
    @if ($includeLivewire)
        @livewireStyles
    @endif
</head>
<body class="dfp @yield('body-class')">
    @yield('content')
    @if ($includeLivewire)
        @livewireScripts
    @endif
</body>
</html>

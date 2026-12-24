@extends('dominicanfit.publico.base')
@section('include-livewire', 'false')
@section('title', 'Guías de ejercicio, alimentación y descanso | DominicanFit')
@section('body-class', 'dfp-guides')
@section('head')
    <meta name="description" content="Elige una guía para bajar de peso, ganar músculo, entrenar en casa o dormir mejor. Encuentra ejemplos prácticos con alimentos dominicanos.">
    <link rel="canonical" href="{{ route('guides.index') }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0A0F1B">
    <meta property="og:type" content="website"><meta property="og:locale" content="es_DO"><meta property="og:site_name" content="DominicanFit">
    <meta property="og:title" content="Guías de ejercicio, alimentación y descanso | DominicanFit"><meta property="og:description" content="Elige una guía para bajar de peso, ganar músculo, entrenar en casa o dormir mejor."><meta property="og:url" content="{{ route('guides.index') }}"><meta property="og:image" content="{{ asset('images/og/dominicanfit-og.png') }}">
    @php($breadcrumbs = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => route('home')], ['@type' => 'ListItem', 'position' => 2, 'name' => 'Guías', 'item' => route('guides.index')]]])
    <script type="application/ld+json">@json($breadcrumbs)</script>
@endsection
@section('content')
<div class="dfp-guides-shell">
    <header class="dfp-header"><div class="dfp-wrap dfp-landing-header">@include('dominicanfit.publico.marca')<nav class="dfp-nav items-center" aria-label="Navegación principal"><a href="{{ route('home') }}">Inicio</a><a href="{{ route('guides.index') }}" aria-current="page">Guías</a><a href="{{ route('home') }}#preguntas">Preguntas frecuentes</a></nav><div class="dfp-actions flex items-center"><a href="{{ route('login') }}" class="dfp-textlink">Iniciar sesión</a><a href="{{ route('register') }}" class="dfp-btn dfp-primary">Crear cuenta</a></div></div></header>
    <main class="dfp-wrap dfp-guides-main"><nav class="dfp-breadcrumbs" aria-label="Migas de pan"><a href="{{ route('home') }}">Inicio</a><span aria-hidden="true">→</span><span aria-current="page">Guías</span></nav><div class="dfp-guides-hero"><div class="dfp-label">Biblioteca DominicanFit</div><h1>Guías de fitness para empezar y progresar</h1><p>Respuestas prácticas, ejemplos dominicanos y límites claros. Lee primero; crear una cuenta es opcional.</p></div><div class="dfp-guide-groups">@foreach(collect($guides)->groupBy('category') as $category => $categoryGuides)<section aria-labelledby="category-{{ Str::slug($category) }}"><h2 id="category-{{ Str::slug($category) }}">{{ $category }}</h2><div class="dfp-guide-list">@foreach($categoryGuides as $guide)<a class="dfp-guide-card" href="{{ route('guides.show', $guide['slug']) }}"><span>{{ $category }}</span><h3>{{ $guide['h1'] }}</h3><p>{{ $guide['summary'] }}</p><b>Leer la guía</b></a>@endforeach</div></section>@endforeach</div></main>
    <footer class="dfp-footer"><div class="dfp-wrap flex items-center justify-between"><div><p class="dfp-footer-kicker">DominicanFit</p><p>Tu cuerpo, tu progreso.</p></div><div class="dfp-footer-links"><a href="{{ route('home') }}">Inicio</a><a href="{{ route('login') }}">Iniciar sesión</a><a href="{{ route('privacidad') }}">Privacidad</a></div></div></footer>
</div>
@endsection

@extends('dominicanfit.publico.base')
@section('title', 'Iniciar sesión')
@section('content')
<main class="dfp-login grid" id="acceso">
    <aside class="dfp-panel">
        @include('dominicanfit.publico.marca')
        <div class="dfp-tagline">Cada registro<br><em>cuenta.</em></div>
        <div class="dfp-scene">
            @include('dominicanfit.publico.figuras')
        </div>
    </aside>
    <div class="dfp-access flex items-center justify-center">
        <div class="dfp-inner">
            <div class="dfp-mini">@include('dominicanfit.publico.marca')</div>
            <a class="dfp-back inline-flex items-center gap-2" href="{{ url('/') }}"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left" aria-hidden="true"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg> Volver al inicio</a>
            <h1>Inicia sesión</h1>
            <p class="dfp-welcome">Accede a tu perfil y revisa tu progreso.</p>
            @include('dominicanfit.publico.formulario')
            @if(Route::has('register'))
                <p class="dfp-join">¿Aún no tienes cuenta? <a href="{{ route('register') }}" class="dfp-link">Crear cuenta</a></p>
            @endif
        </div>
    </div>
</main>
@endsection

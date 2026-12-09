@extends('dominicanfit.publico.base')
@section('title', 'Seguimiento de grasa corporal')
@section('content')
<div id="inicio">
<header class="dfp-header">
    <div class="dfp-wrap flex items-center justify-between">
        @include('dominicanfit.publico.marca')
        <nav class="dfp-nav items-center" aria-label="Navegación principal">
            <a href="#inicio" aria-current="page">Inicio</a>
            <a href="#como-funciona">Cómo funciona</a>
            <a href="#preguntas">Preguntas frecuentes</a>
        </nav>
        <div class="dfp-actions flex items-center">
            @auth
                <a class="dfp-btn dfp-primary" href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}">Ir a mi panel</a>
            @else
                <a href="{{ route('login') }}" class="dfp-textlink">Iniciar sesión</a>
                @if(Route::has('register'))
                    <a href="{{ route('register') }}" class="dfp-btn dfp-primary dfp-register">Crear cuenta</a>
                @endif
            @endauth
        </div>
    </div>
</header>
<main>
    <section class="dfp-hero" aria-labelledby="dfp-head">
        <div class="dfp-wrap dfp-grid">
            <div class="dfp-copy">
                <div class="dfp-label inline-flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-activity" aria-hidden="true"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"></path></svg> Composición corporal</div>
                <h1 id="dfp-head">Tu cuerpo,<br><em>tu progreso.</em></h1>
                <p>Registra tu porcentaje de grasa corporal y sigue tu evolución, desde casa o en el gimnasio.</p>
                <div class="dfp-buttons flex items-center">
                    @auth
                <a class="dfp-btn dfp-primary" href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}">Ir a mi panel</a>
            @else
                @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="dfp-btn dfp-primary">Crear mi cuenta</a>
                    @else
                        <a class="dfp-btn dfp-primary" href="{{ route('login') }}">Iniciar sesión</a>
                    @endif
            @endauth
                    <a class="dfp-btn dfp-outline" href="#como-funciona">Cómo funciona <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg></a>
                </div>
            </div>
            <figure class="dfp-art" aria-label="Ejemplo de seguimiento con datos ficticios">
                @include('dominicanfit.publico.figuras')
                @include('dominicanfit.publico.grafico')
                <div class="dfp-streak">
    <div class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true"><path d="M8 2v3"></path><path d="M16 2v3"></path><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M8 13h.01"></path><path d="M12 13h.01"></path><path d="M16 13h.01"></path><path d="M8 17h.01"></path><path d="M12 17h.01"></path><path d="M16 17h.01"></path></svg> Esta semana</div>
    <div class="dfp-week flex justify-between"><span>L<i><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg></i></span><span>M<i></i></span><span>X<i><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg></i></span><span>J<i></i></span><span>V<i><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg></i></span><span>S<i></i></span><span>D<i></i></span></div>
</div>
            </figure>
        </div>
    </section>
    <section class="dfp-wrap dfp-steps" id="como-funciona">
        <h2>Cómo funciona</h2>
        <ol class="grid">
            <li>
                <div class="dfp-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-user-round" aria-hidden="true"><path d="M17.925 20.056a6 6 0 0 0-11.851.001"></path><circle cx="12" cy="11" r="4"></circle><circle cx="12" cy="12" r="10"></circle></svg></div>
                <h3>Crea tu perfil</h3>
                <p>Indica tu estatura en pies y pulgadas y tu peso en libras. También puedes elegir el sistema métrico.</p>
            </li>
            <li>
                <div class="dfp-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scale" aria-hidden="true"><path d="M12 3v18"></path><path d="m19 8 3 8a5 5 0 0 1-6 0zV7"></path><path d="M3 7h1a17 17 0 0 0 8-2 17 17 0 0 0 8 2h1"></path><path d="m5 8 3 8a5 5 0 0 1-6 0zV7"></path><path d="M7 21h10"></path></svg></div>
                <h3>Registra tu medición</h3>
                <p>Guarda el porcentaje de la máquina del gimnasio o calcula una estimación con tu peso y los datos de tu perfil.</p>
            </li>
            <li>
                <div class="dfp-icon"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-spline" aria-hidden="true"><path d="M3 3v16a2 2 0 0 0 2 2h16"></path><path d="M7 16c.5-2 1.5-7 4-7 2 0 2 3 4 3 2.5 0 4.5-5 5-7"></path></svg></div>
                <h3>Sigue tu evolución</h3>
                <p>Consulta tus registros en el calendario y compara las mediciones del mismo método en la gráfica.</p>
            </li>
            
        </ol>
    </section>
    <section class="dfp-faq" id="preguntas">
        <div class="dfp-wrap grid">
            <h2>Preguntas frecuentes</h2>
            @livewire(\App\Livewire\DominicanFit\PreguntasPublicas::class)
        </div>
    </section>
</main>
<footer class="dfp-footer">
    <div class="dfp-wrap flex items-center justify-between">
        @include('dominicanfit.publico.marca')
        <a href="#inicio">Volver al inicio</a>
    </div>
</footer>
</div>
@endsection

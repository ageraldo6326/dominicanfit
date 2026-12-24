@extends('dominicanfit.publico.base')
@section('title', 'Rutinas de ejercicio y alimentación dominicana | DominicanFit')
@section('body-class', 'dfp-landing')
@section('head')
    <meta name="description" content="Organiza tus rutinas, explora menús con alimentos dominicanos y compara tus avances. Descubre cómo entrenar, comer mejor y cuidar tu descanso.">
    <link rel="canonical" href="{{ route('home') }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0A0F1B">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_DO">
    <meta property="og:site_name" content="DominicanFit">
    <meta property="og:title" content="Rutinas de ejercicio y alimentación dominicana | DominicanFit">
    <meta property="og:description" content="Organiza tus rutinas, explora menús con alimentos dominicanos y compara tus avances.">
    <meta property="og:url" content="{{ route('home') }}">
    <meta property="og:image" content="{{ asset('images/og/dominicanfit-og.png') }}">
    <meta property="og:image:width" content="1732">
    <meta property="og:image:height" content="908">
    <meta property="og:image:alt" content="DominicanFit: seguimiento de ejercicios, alimentación, sueño y composición corporal">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Rutinas de ejercicio y alimentación dominicana | DominicanFit">
    <meta name="twitter:description" content="Organiza tus rutinas, explora menús con alimentos dominicanos y compara tus avances.">
    <meta name="twitter:image" content="{{ asset('images/og/dominicanfit-og.png') }}">
    @php
        $structuredData = [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => 'DominicanFit',
            'url' => route('home'),
            'description' => 'Aplicación para llevar el control del acondicionamiento físico a través de ejercicios, alimentación, sueño y composición corporal.',
            'applicationCategory' => 'HealthApplication',
            'operatingSystem' => 'Web',
            'inLanguage' => 'es-DO',
        ];
    @endphp
    <script type="application/ld+json">
        @json($structuredData)
    </script>
@endsection
@section('content')
<div id="inicio" x-data="{ menuOpen: false, demo: 'rutinas' }" x-on:keydown.escape.window="menuOpen = false; $nextTick(() => $refs.menuButton.focus())" class="dfp-landing-shell">
<header class="dfp-header">
    <div class="dfp-wrap dfp-landing-header">
        @include('dominicanfit.publico.marca')
        <nav class="dfp-nav items-center" aria-label="Navegación principal">
            <a href="#inicio" aria-current="page">Inicio</a>
            <a href="#como-funciona">Cómo funciona</a>
            <a href="{{ route('guides.index') }}">Guías</a>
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
            <button type="button" class="dfp-menu-toggle" aria-label="Abrir menú" aria-controls="df-mobile-navigation" aria-expanded="false" x-bind:aria-expanded="menuOpen.toString()" x-on:click="menuOpen = !menuOpen" x-ref="menuButton">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
    <nav id="df-mobile-navigation" class="dfp-mobile-nav" aria-label="Navegación móvil" x-cloak x-show="menuOpen" x-transition.opacity x-on:click="menuOpen = false">
        <a href="#inicio">Inicio</a>
        <a href="#como-funciona">Cómo funciona</a>
        <a href="{{ route('guides.index') }}">Guías</a>
        <a href="#preguntas">Preguntas frecuentes</a>
        @guest
            <a href="{{ route('login') }}">Iniciar sesión</a>
        @endguest
    </nav>
</header>
<main>
    <section class="dfp-hero" aria-labelledby="dfp-head">
        <div class="dfp-wrap dfp-landing-hero">
            <figure class="dfp-art" aria-label="Atleta de demostración de DominicanFit">
                @include('dominicanfit.publico.figuras')
                <span class="dfp-art-label">Entrena con intención</span>
            </figure>
            <div class="dfp-copy">
                <div class="dfp-label">DominicanFit / acondicionamiento</div>
                <p class="dfp-hero-tagline">Tu cuerpo, tu progreso.</p>
                <h1 id="dfp-head">Rutinas de ejercicio y alimentación para tus metas</h1>
                <p>Organiza tus rutinas, disfruta un menú con sabor dominicano y sigue tu progreso en un solo lugar.</p>
                <div class="dfp-buttons flex items-center">
                    @auth
                <a class="dfp-btn dfp-primary" href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}">Ir a mi panel</a>
            @else
                @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="dfp-btn dfp-primary">Crear mi cuenta</a>
                    @else
                        <a class="dfp-btn dfp-login-button" href="{{ route('login') }}">Iniciar sesión</a>
                    @endif
            @endauth
                    <a class="dfp-btn dfp-outline" href="#como-funciona">Ver cómo funciona</a>
                </div>
                <a class="dfp-privacy-note" href="{{ route('privacidad') }}"><svg aria-hidden="true" viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="3"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"></path></svg><span>Tus datos son confidenciales</span></a>
            </div>
        </div>
    </section>
    <section class="dfp-guides-entry" aria-labelledby="guides-entry-title">
        <div class="dfp-wrap">
            <div class="dfp-section-heading"><div class="dfp-label">Orientación práctica</div><h2 id="guides-entry-title">¿Qué quieres lograr?</h2><p>Lee una guía completa sin registrarte y luego decide si quieres llevar tus propios registros en DominicanFit.</p></div>
            <div class="dfp-guide-links">
                <a href="{{ route('guides.show', 'como-bajar-de-peso') }}"><strong>Bajar de peso</strong><span>Hábitos, comidas y seguimiento sin promesas rápidas.</span></a>
                <a href="{{ route('guides.show', 'como-aumentar-masa-muscular') }}"><strong>Ganar músculo</strong><span>Fuerza, alimentación y descanso para empezar.</span></a>
                <a href="{{ route('guides.show', 'rutina-de-ejercicios-en-casa') }}"><strong>Entrenar en casa</strong><span>Rutinas accesibles con o sin equipo.</span></a>
                <a href="{{ route('guides.show', 'como-dormir-mejor') }}"><strong>Dormir mejor</strong><span>Una rutina nocturna y un registro de siete noches.</span></a>
            </div>
        </div>
    </section>
    <section class="dfp-demo" id="como-funciona" aria-labelledby="demo-title">
        <div class="dfp-wrap">
            <div class="dfp-section-heading"><div class="dfp-label">Una vista de tu proceso</div><h2 id="demo-title">Todo lo que necesitas para avanzar</h2><p>Explora una demostración con datos de ejemplo. Tus registros reales solo aparecen cuando creas tu cuenta.</p></div>
            <div class="dfp-demo-layout">
                <div class="dfp-demo-tabs" role="tablist" aria-label="Demostración de DominicanFit">
                    <button type="button" role="tab" aria-controls="df-demo-panel" x-bind:aria-selected="demo === 'rutinas'" x-on:click="demo = 'rutinas'" :class="{ 'is-active': demo === 'rutinas' }">Rutinas <span>Planifica tu semana</span></button>
                    <button type="button" role="tab" aria-controls="df-demo-panel" x-bind:aria-selected="demo === 'alimentacion'" x-on:click="demo = 'alimentacion'" :class="{ 'is-active': demo === 'alimentacion' }">Alimentación <span>Día 3 de ejemplo</span></button>
                    <button type="button" role="tab" aria-controls="df-demo-panel" x-bind:aria-selected="demo === 'progreso'" x-on:click="demo = 'progreso'" :class="{ 'is-active': demo === 'progreso' }">Progreso <span>Compara tus registros</span></button>
                </div>
                <div id="df-demo-panel" class="dfp-demo-panel" role="tabpanel" aria-live="polite">
                    <div x-show="demo === 'rutinas'" x-transition.opacity><div class="dfp-panel-kicker">Ejemplo de demostración</div><h3>Semana de fuerza y movilidad</h3><div class="dfp-week-grid"><span class="is-done">L <b>Fuerza</b></span><span> M <b>Descanso</b></span><span class="is-done">X <b>Tren superior</b></span><span> J <b>Descanso</b></span><span> V <b>Movilidad</b></span><span> S <b>Cardio</b></span><span> D <b>Descanso</b></span></div></div>
                    <div x-show="demo === 'alimentacion'" x-cloak x-transition.opacity><div class="dfp-panel-kicker">Ejemplo de demostración · Día 3</div><h3>Menú con sabor dominicano</h3><ul class="dfp-menu-list"><li><span>Desayuno</span><b>Avena con guineo y canela</b></li><li><span>Almuerzo</span><b>Pollo guisado, arroz y ensalada</b></li><li><span>Cena</span><b>Yuca hervida y huevos</b></li></ul></div>
                    <div x-show="demo === 'progreso'" x-cloak x-transition.opacity><div class="dfp-panel-kicker">Ejemplo de demostración</div><h3>Una lectura clara de tu evolución</h3><div class="dfp-progress-list"><div><span>09 dic 2026 · Máquina</span><b>25.0%</b></div><div><span>06 dic 2026 · Estimación</span><b>24.6%</b></div><div><span>Variación</span><strong>−0.4 pp</strong></div></div></div>
                </div>
            </div>
        </div>
    </section>
    <section class="dfp-pillars" aria-labelledby="pilares-title">
        <div class="dfp-wrap">
            <div class="dfp-pillars-intro">
                <div class="dfp-label inline-flex items-center gap-2">Tu bienestar, en contexto</div>
                <h2 id="pilares-title">Tres pilares para construir un progreso sostenible</h2>
                <p>El acondicionamiento físico no depende de una sola cifra. DominicanFit te ayuda a observar los hábitos que influyen en cómo te sientes y en cómo avanzas.</p>
            </div>
            <div class="dfp-pillar-grid">
                <article class="dfp-pillar">
                    <div class="dfp-pillar-number">01</div>
                    <h3>Ejercicios</h3>
                    <p>Organiza tus rutinas, registra tu actividad y crea constancia para mejorar tu fuerza, movilidad y condición física.</p>
                </article>
                <article class="dfp-pillar">
                    <div class="dfp-pillar-number">02</div>
                    <h3>Alimentación</h3>
                    <p>Observa tu alimentación como parte del proceso y toma decisiones más conscientes para acompañar tus objetivos.</p>
                </article>
                <article class="dfp-pillar">
                    <div class="dfp-pillar-number">03</div>
                    <h3>Sueño</h3>
                    <p>Presta atención a tu descanso: dormir mejor también forma parte de recuperarte y sostener tus hábitos saludables.</p>
                </article>
            </div>
        </div>
    </section>
    <section class="dfp-wrap dfp-steps">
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
        <div><p class="dfp-footer-kicker">DominicanFit</p><p>Tu cuerpo, tu progreso.</p></div>
        <div class="dfp-footer-links"><a href="#inicio">Volver al inicio</a><a href="{{ route('login') }}">Iniciar sesión</a><a href="{{ route('privacidad') }}">Privacidad</a></div>
    </div>
</footer>
</div>
@endsection

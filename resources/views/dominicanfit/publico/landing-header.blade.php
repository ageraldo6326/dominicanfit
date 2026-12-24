<header class="dfp-header">
    <div class="dfp-wrap dfp-landing-header">
        @include('dominicanfit.publico.marca')
        <nav class="dfp-nav items-center" aria-label="Navegación principal">
            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Inicio</a>
            <a href="{{ route('home') }}#como-funciona">Cómo funciona</a>
            <a href="{{ route('guides.index') }}" @if (request()->routeIs('guides.*')) aria-current="page" @endif>Guías</a>
            <a href="{{ route('home') }}#preguntas">Preguntas frecuentes</a>
        </nav>
        <div class="dfp-actions flex items-center">
            @auth
                <a class="dfp-btn dfp-primary" href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}">Ir a mi panel</a>
            @else
                <a href="{{ route('login') }}" class="dfp-textlink">Iniciar sesión</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="dfp-btn dfp-primary dfp-register">Crear cuenta</a>
                @endif
            @endauth
            <details class="dfp-menu-details">
                <summary class="dfp-menu-toggle" aria-label="Abrir menú">
                    <span></span><span></span><span></span>
                </summary>
                <nav class="dfp-mobile-nav" aria-label="Navegación móvil">
                    <a href="{{ route('home') }}">Inicio</a>
                    <a href="{{ route('home') }}#como-funciona">Cómo funciona</a>
                    <a href="{{ route('guides.index') }}">Guías</a>
                    <a href="{{ route('home') }}#preguntas">Preguntas frecuentes</a>
                    @guest
                        <a href="{{ route('login') }}">Iniciar sesión</a>
                    @endguest
                </nav>
            </details>
        </div>
    </div>
</header>

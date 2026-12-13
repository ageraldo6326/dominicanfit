@props(['registro' => false, 'privacidad' => null])
<div {{ $attributes->class(['dfa', 'register' => $registro, 'login' => !$registro]) }}>
    <header class="auth-bar">
        <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="brand" aria-label="DominicanFit, inicio">
            <img src="{{ asset('dominicanfit/acceso/marca.svg') }}" alt="" width="40" height="36">
            <span>Dominican<b>Fit</b></span>
        </a>
        <a class="back" href="{{ Route::has('home') ? route('home') : url('/') }}">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2h-5v-7h-4v7H5a2 2 0 0 1-2-2Z"/></svg>
            Volver al inicio
        </a>
    </header>
    <main class="auth-layout">
        <div class="auth-scene" aria-hidden="true">
            <img src="{{ asset('dominicanfit/acceso/atletas-ff.webp') }}" width="1254" height="1254" alt="">
            <div class="statement">
                @if ($registro)
                    Tu cuerpo,<br><b>tu progreso.</b>
                @else
                    Cada registro<br><b>cuenta.</b>
                @endif
            </div>
        </div>
        <div class="auth-body">
            <div class="auth-content">
                <div class="auth-top">
                    @if ($registro)
                        <h1>Crea tu <span>cuenta</span></h1>
                        <p>Completa tus datos y prepara tu perfil.</p>
                    @else
                        <h1>Inicia <span>sesión</span></h1>
                        <p>Accede a tus rutinas y revisa tu progreso.</p>
                    @endif
                </div>
                <div class="auth-fields">{{ $slot }}</div>
                @if ($registro && Route::has('login'))
                    <p class="auth-switch">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
                @elseif (!$registro && Route::has('register'))
                    <p class="auth-switch">¿Aún no tienes cuenta? <a href="{{ route('register') }}">Crear cuenta</a></p>
                @endif
                @if (!$registro && $privacidad)
                    <x-dominicanfit.enlace-privacidad-ff :url="$privacidad" />
                @endif
            </div>
        </div>
    </main>
</div>

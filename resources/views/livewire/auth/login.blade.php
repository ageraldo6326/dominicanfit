<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth-public')] class extends Component {
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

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
            <a class="dfp-back inline-flex items-center gap-2" href="{{ route('home') }}"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg> Volver al inicio</a>
            <h1>Inicia sesión</h1>
            <p class="dfp-welcome">Accede a tu perfil y revisa tu progreso.</p>
            @include('dominicanfit.publico.formulario-livewire')
            @if (Route::has('register'))
                <p class="dfp-join">¿Aún no tienes cuenta? <a href="{{ route('register') }}" class="dfp-link">Crear cuenta</a></p>
            @endif
        </div>
    </div>
</main>

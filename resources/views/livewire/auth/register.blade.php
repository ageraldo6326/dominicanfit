<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth-public')] class extends Component {
    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $registrationKey = 'registration:'.request()->ip();

        if (RateLimiter::tooManyAttempts($registrationKey, 10)) {
            $seconds = RateLimiter::availableIn($registrationKey);

            throw ValidationException::withMessages([
                'email' => "Has alcanzado el límite de registros. Intenta de nuevo en {$seconds} segundos.",
            ]);
        }

        $this->email = strtolower(trim($this->email));

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:40', 'unique:' . User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ], [
            'username.alpha_dash' => 'El nombre de usuario solo puede contener letras, números, guiones y guiones bajos.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = DB::transaction(function () use ($validated): User {
            $user = User::create([
                'name' => trim($validated['name']),
                'username' => trim($validated['username']),
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $user->profile()->create([
                'display_name' => trim($validated['name']),
            ]);

            return $user;
        });

        RateLimiter::hit($registrationKey, 3600);

        try {
            event(new Registered($user));
        } catch (TransportExceptionInterface $exception) {
            report($exception);
            Auth::login($user);
            Session::flash('verification-send-failed', 'Tu cuenta se creó, pero no pudimos enviar el correo. Intenta reenviarlo en unos minutos.');
            $this->redirect(route('verification.notice', absolute: false), navigate: true);

            return;
        }

        Auth::login($user);

        $this->redirect(route('verification.notice', absolute: false), navigate: true);
    }
}; ?>

<x-dominicanfit.acceso-ff :registro="true" :privacidad="Route::has('privacidad') ? route('privacidad') : null">
            <div class="auth-error" role="alert" x-cloak @if(!$errors->any()) hidden @endif>{{ $errors->first() }}</div>

            <form wire:submit="register" class="dfp-form">
                <div class="auth-group">
                    <h2 class="auth-sub">Datos de acceso</h2>
                    <div class="auth-field">
                            <label for="name">Nombre completo</label>
                            <div class="auth-box"><input wire:model="name" id="name" type="text" name="name" required autofocus autocomplete="name" placeholder="Tu nombre completo"></div>
                        </div>
                    <div class="auth-field">
                            <label for="username">Nombre de usuario</label>
                            <div class="auth-box"><input wire:model="username" id="username" type="text" name="username" required autocomplete="username" placeholder="tu_usuario"></div>
                        </div>
                    <div class="auth-field">
                        <label for="email">Correo electrónico</label>
                        <div class="auth-box"><input wire:model="email" id="email" type="email" name="email" required autocomplete="email" placeholder="tu@correo.com"></div>
                    </div>
                    <div class="auth-field">
                            <label for="password">Contraseña</label>
                            <div class="auth-box" x-data="{ visible: false }"><input wire:model="password" id="password" x-bind:type="visible ? 'text' : 'password'" name="password" required autocomplete="new-password" placeholder="Crea una contraseña"><x-dominicanfit.mostrar-clave-ff control="password" /></div>
                        </div>
                    <div class="auth-field">
                            <label for="password_confirmation">Confirmar contraseña</label>
                            <div class="auth-box" x-data="{ visible: false }"><input wire:model="password_confirmation" id="password_confirmation" x-bind:type="visible ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password" placeholder="Repite la contraseña"><x-dominicanfit.mostrar-clave-ff control="password_confirmation" etiqueta="Mostrar confirmación de contraseña" /></div>
                        </div>
                </div>

                <x-dominicanfit.enlace-privacidad-ff :url="Route::has('privacidad') ? route('privacidad') : null" />
                <button class="auth-primary" type="submit" wire:loading.attr="disabled" wire:target="register">Crear cuenta</button>
            </form>
</x-dominicanfit.acceso-ff>

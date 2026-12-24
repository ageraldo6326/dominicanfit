<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\QueryException;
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

    public bool $hasAttemptedSubmit = false;

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $this->hasAttemptedSubmit = true;
        $registrationKey = 'registration:'.request()->ip();

        if (RateLimiter::tooManyAttempts($registrationKey, 10)) {
            $seconds = RateLimiter::availableIn($registrationKey);

            throw ValidationException::withMessages([
                'registration' => "Has alcanzado el límite de registros. Intenta de nuevo en {$seconds} segundos.",
            ]);
        }

        $this->normalizeFields();

        try {
            $validated = $this->validate($this->registrationRules(), $this->validationMessages());
        } catch (ValidationException $exception) {
            $this->resetValidation();

            foreach ($exception->errors() as $field => $messages) {
                $this->addError($field, $messages[0]);
            }

            $this->dispatch('registration-validation-failed', field: array_key_first($exception->errors()));

            return;
        }

        $validated['password'] = Hash::make($validated['password']);

        try {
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
        } catch (QueryException $exception) {
            $field = $this->duplicateRegistrationField($exception);

            if ($field === null) {
                throw $exception;
            }

            $this->addError($field, $field === 'email'
                ? 'No pudimos registrar este correo.'
                : 'Ese nombre de usuario ya está en uso. Prueba con otro.');
            $this->dispatch('registration-validation-failed', field: $field);

            return;
        }

        RateLimiter::hit($registrationKey, 3600);

        try {
            event(new Registered($user));
        } catch (TransportExceptionInterface $exception) {
            report($exception);
            Auth::login($user);
            Session::flash('verification-send-failed', 'Tu cuenta ya está creada. No pudimos enviar el correo de verificación. Intenta reenviarlo en unos minutos.');
            $this->redirect(route('verification.notice', absolute: false), navigate: true);

            return;
        }

        Auth::login($user);

        $this->redirect(route('verification.notice', absolute: false), navigate: true);
    }

    /**
     * Validate a field after the user leaves it, without interrupting typing.
     */
    public function validateField(string $field): void
    {
        if (! array_key_exists($field, $this->registrationRules())) {
            return;
        }

        $this->normalizeField($field);

        if (! $this->hasAttemptedSubmit && blank($this->{$field})) {
            $this->resetValidation($field);

            return;
        }

        try {
            $this->validateOnly($field, $this->registrationRules(), $this->validationMessages());
        } catch (ValidationException $exception) {
            $this->resetValidation($field);
            $this->addError($field, $exception->errors()[$field][0]);

            return;
        }
    }

    /**
     * Recheck a field that was already submitted when its blurred value changes.
     */
    public function updated(string $property): void
    {
        if (! $this->hasAttemptedSubmit || ! array_key_exists($property, $this->registrationRules())) {
            return;
        }

        $this->validateField($property);

        if ($property === 'password' && filled($this->password_confirmation)) {
            $this->validateField('password_confirmation');
        }
    }

    public function passwordMinimum(): int
    {
        return (int) (Rules\Password::defaults()->appliedRules()['min'] ?? 8);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    protected function registrationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:40', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', Rules\Password::defaults()],
            'password_confirmation' => ['required', 'same:password'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationMessages(): array
    {
        return [
            'name.required' => 'Escribe tu nombre.',
            'name.max' => 'Usa como máximo 255 caracteres.',
            'username.required' => 'Elige un nombre de usuario.',
            'username.alpha_dash' => 'Usa solo letras, números, guiones y guiones bajos.',
            'username.min' => 'Usa al menos 3 caracteres.',
            'username.max' => 'Usa como máximo 40 caracteres.',
            'username.unique' => 'Ese nombre de usuario ya está en uso. Prueba con otro.',
            'email.required' => 'Escribe tu correo electrónico.',
            'email.email' => 'Revisa tu correo. Debe tener un formato como nombre@ejemplo.com.',
            'email.max' => 'Usa como máximo 255 caracteres.',
            'email.unique' => 'No pudimos registrar este correo.',
            'password.required' => 'Crea una contraseña.',
            'password.min' => 'Usa al menos :min caracteres.',
            'password_confirmation.required' => 'Vuelve a escribir tu contraseña.',
            'password_confirmation.same' => 'Las contraseñas no coinciden. Revisa la segunda.',
        ];
    }

    private function normalizeFields(): void
    {
        $this->name = trim($this->name);
        $this->username = trim($this->username);
        $this->email = strtolower(trim($this->email));
    }

    private function normalizeField(string $field): void
    {
        if ($field === 'name') {
            $this->name = trim($this->name);
        }

        if ($field === 'username') {
            $this->username = trim($this->username);
        }

        if ($field === 'email') {
            $this->email = strtolower(trim($this->email));
        }
    }

    private function duplicateRegistrationField(QueryException $exception): ?string
    {
        $message = $exception->getMessage();

        if (str_contains($message, 'users_email_unique') || str_contains($message, 'users.email')) {
            return 'email';
        }

        if (str_contains($message, 'users_username_unique') || str_contains($message, 'users.username')) {
            return 'username';
        }

        return null;
    }
}; ?>

<x-dominicanfit.acceso-ff :registro="true" :privacidad="Route::has('privacidad') ? route('privacidad') : null">
    <form wire:submit="register" class="dfp-form" novalidate x-on:registration-validation-failed.window="if ($event.detail.field) { $nextTick(() => document.getElementById($event.detail.field)?.focus()) }">
        <div class="auth-group">
            <h2 class="auth-sub">Datos de acceso</h2>

            <div class="auth-field">
                <label for="name">Nombre completo</label>
                <div class="auth-box">
                    <input wire:model.blur="name" id="name" type="text" name="name" autocomplete="name" autofocus placeholder="Tu nombre completo" @if($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif>
                </div>
                @if ($errors->has('name'))
                    <p id="name-error" class="field-error" role="alert">{{ $errors->first('name') }}</p>
                @endif
            </div>

            <div class="auth-field">
                <label for="username">Nombre de usuario</label>
                <div class="auth-box">
                    <input wire:model.blur="username" id="username" type="text" name="username" autocomplete="username" placeholder="tu_usuario" @if($errors->has('username')) aria-invalid="true" aria-describedby="username-error" @endif>
                </div>
                @if ($errors->has('username'))
                    <p id="username-error" class="field-error" role="alert">{{ $errors->first('username') }}</p>
                @endif
            </div>

            <div class="auth-field">
                <label for="email">Correo electrónico</label>
                <div class="auth-box">
                    <input wire:model.blur="email" id="email" type="email" name="email" autocomplete="email" placeholder="tu@correo.com" @if($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif>
                </div>
                @if ($errors->has('email'))
                    <p id="email-error" class="field-error" role="alert">
                        {{ $errors->first('email') }}
                        @if ($errors->first('email') === 'No pudimos registrar este correo.')
                            <span> Si ya tienes cuenta, <a href="{{ route('login') }}">inicia sesión</a> o <a href="{{ route('password.request') }}">recupera tu contraseña</a>.</span>
                        @endif
                    </p>
                @endif
            </div>

            <div class="auth-field">
                <label for="password">Contraseña</label>
                <p id="password-help" class="auth-field-help">Usa al menos {{ $this->passwordMinimum() }} caracteres.</p>
                <div class="auth-box" x-data="{ visible: false }">
                    <input wire:model.blur="password" id="password" x-bind:type="visible ? 'text' : 'password'" name="password" autocomplete="new-password" placeholder="Crea una contraseña" aria-describedby="password-help{{ $errors->has('password') ? ' password-error' : '' }}" @if($errors->has('password')) aria-invalid="true" @endif>
                    <x-dominicanfit.mostrar-clave-ff control="password" />
                </div>
                @if ($errors->has('password'))
                    <p id="password-error" class="field-error" role="alert">{{ $errors->first('password') }}</p>
                @endif
            </div>

            <div class="auth-field">
                <label for="password_confirmation">Confirmar contraseña</label>
                <div class="auth-box" x-data="{ visible: false }">
                    <input wire:model.blur="password_confirmation" id="password_confirmation" x-bind:type="visible ? 'text' : 'password'" name="password_confirmation" autocomplete="new-password" placeholder="Repite la contraseña" @if($errors->has('password_confirmation')) aria-invalid="true" aria-describedby="password-confirmation-error" @endif>
                    <x-dominicanfit.mostrar-clave-ff control="password_confirmation" etiqueta="Mostrar confirmación de contraseña" />
                </div>
                @if ($errors->has('password_confirmation'))
                    <p id="password-confirmation-error" class="field-error" role="alert">{{ $errors->first('password_confirmation') }}</p>
                @endif
            </div>
        </div>

        <x-dominicanfit.enlace-privacidad-ff :url="Route::has('privacidad') ? route('privacidad') : null" />
        @if ($errors->has('registration'))
            <div class="auth-error" role="alert">{{ $errors->first('registration') }}</div>
        @endif
        <button class="auth-primary" type="submit" wire:loading.attr="disabled" wire:target="register">
            <span wire:loading.remove wire:target="register">Crear cuenta</span>
            <span wire:loading wire:target="register">Creando cuenta…</span>
        </button>
    </form>
</x-dominicanfit.acceso-ff>

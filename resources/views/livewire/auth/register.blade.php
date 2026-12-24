<?php

use App\Models\User;
use App\Services\BodyFatCalculator;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth-public')] class extends Component {
    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $displayName = '';

    public ?string $birthDate = null;

    public ?string $sex = null;

    public string $weightUnit = 'lb';

    public string $heightFeet = '';

    public string $heightInches = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function selectSex(?string $sex): void
    {
        $this->sex = $this->sex === $sex ? null : $sex;
    }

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
            'displayName' => ['required', 'string', 'max:55'],
            'birthDate' => ['nullable', 'date', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
            'sex' => ['nullable', Rule::in(['M', 'F'])],
            'weightUnit' => ['required', Rule::in(['lb', 'kg'])],
            'heightFeet' => ['nullable', 'integer', 'min:0', 'max:8'],
            'heightInches' => ['nullable', 'integer', 'min:0', 'max:11'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        if ($validated['birthDate'] && Carbon::parse($validated['birthDate'])->age < 18) {
            $this->addError('birthDate', 'Debes tener al menos 18 años para estimar por peso.');

            return;
        }

        $heightCm = null;
        if ($validated['heightFeet'] !== '' || $validated['heightInches'] !== '') {
            $heightCm = app(BodyFatCalculator::class)->heightFromImperial(
                $validated['heightFeet'] ?: 0,
                $validated['heightInches'] ?: 0,
            );

            if ($heightCm < 100 || $heightCm > 250) {
                $this->addError('heightFeet', 'La estatura debe estar entre 100 y 250 cm.');

                return;
            }
        }

        $validated['password'] = Hash::make($validated['password']);

        $user = DB::transaction(function () use ($validated, $heightCm): User {
            $user = User::create([
                'name' => trim($validated['name']),
                'username' => trim($validated['username']),
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $user->profile()->create([
                'display_name' => trim($validated['displayName']),
                'birth_date' => $validated['birthDate'],
                'sex' => $validated['sex'],
                'height_cm' => $heightCm,
                'weight_unit' => $validated['weightUnit'],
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

                <div class="auth-group">
                    <h2 class="auth-sub">Datos de tu perfil</h2>
                    <div class="auth-field">
                        <label for="displayName">Nombre para mostrar</label>
                        <div class="auth-box"><input wire:model="displayName" id="displayName" type="text" name="displayName" required placeholder="Cómo quieres que te llamemos"></div>
                    </div>
                    <div class="auth-field">
                            <label for="birthDate">Fecha de nacimiento <span>(opcional)</span></label>
                            <div class="auth-box"><input wire:model="birthDate" id="birthDate" type="date" name="birthDate"></div>
                        </div>
                    <div class="auth-field">
                            <label for="weightUnit">Unidad de peso</label>
                            <div class="auth-box"><select wire:model="weightUnit" id="weightUnit" name="weightUnit"><option value="lb">Libras (lb)</option><option value="kg">Kilogramos (kg)</option></select></div>
                        </div>
                    </div>
                    <div class="auth-field">
                        <label>Sexo <span>(opcional)</span></label>
                        <div class="auth-choice-group">
                            <button type="button" wire:click="selectSex('M')" class="auth-choice {{ $sex === 'M' ? 'is-selected' : '' }}">Hombre</button>
                            <button type="button" wire:click="selectSex('F')" class="auth-choice {{ $sex === 'F' ? 'is-selected' : '' }}">Mujer</button>
                        </div>
                    </div>
                    <div class="auth-field">
                        <label>Estatura <span>(opcional)</span></label>
                        <div class="auth-height-grid">
                            <div class="auth-box"><input wire:model="heightFeet" type="number" min="0" max="8" name="heightFeet" placeholder="Pies"></div>
                            <div class="auth-box"><input wire:model="heightInches" type="number" min="0" max="11" name="heightInches" placeholder="Pulgadas"></div>
                        </div>
                    </div>
                </div>

                <x-dominicanfit.enlace-privacidad-ff :url="Route::has('privacidad') ? route('privacidad') : null" />
                <button class="auth-primary" type="submit" wire:loading.attr="disabled" wire:target="register">Crear cuenta</button>
            </form>
</x-dominicanfit.acceso-ff>

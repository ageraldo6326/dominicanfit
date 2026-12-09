<?php

use App\Models\User;
use App\Services\BodyFatCalculator;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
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

        event(new Registered($user));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<main class="dfp-login dfp-register grid" id="registro">
    <aside class="dfp-panel">
        @include('dominicanfit.publico.marca')
        <div class="dfp-tagline">Tu progreso<br><em>comienza.</em></div>
        <div class="dfp-scene">
            @include('dominicanfit.publico.figuras')
        </div>
    </aside>
    <div class="dfp-access flex items-center justify-center">
        <div class="dfp-inner">
            <div class="dfp-mini">@include('dominicanfit.publico.marca')</div>
            <a class="dfp-back inline-flex items-center gap-2" href="{{ route('home') }}"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path></svg> Volver al inicio</a>
            <h1>Crea tu cuenta</h1>
            <p class="dfp-welcome">Completa tus datos y deja listo tu perfil desde el primer día.</p>

            @if ($errors->any())
                <div class="dfp-error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form wire:submit="register" class="dfp-form">
                <div class="dfp-register-section">
                    <h2>Datos de acceso</h2>
                    <div class="dfp-register-grid">
                        <div class="dfp-field">
                            <label for="name">Nombre completo</label>
                            <div class="dfp-input flex items-center"><input wire:model="name" id="name" type="text" name="name" required autofocus autocomplete="name" placeholder="Tu nombre completo"></div>
                        </div>
                        <div class="dfp-field">
                            <label for="username">Nombre de usuario</label>
                            <div class="dfp-input flex items-center"><input wire:model="username" id="username" type="text" name="username" required autocomplete="username" placeholder="tu_usuario"></div>
                        </div>
                    </div>
                    <div class="dfp-field">
                        <label for="email">Correo electrónico</label>
                        <div class="dfp-input flex items-center"><input wire:model="email" id="email" type="email" name="email" required autocomplete="email" placeholder="tu@correo.com"></div>
                    </div>
                    <div class="dfp-register-grid">
                        <div class="dfp-field">
                            <label for="password">Contraseña</label>
                            <div class="dfp-input flex items-center"><input wire:model="password" id="password" type="password" name="password" required autocomplete="new-password" placeholder="Crea una contraseña"></div>
                        </div>
                        <div class="dfp-field">
                            <label for="password_confirmation">Confirmar contraseña</label>
                            <div class="dfp-input flex items-center"><input wire:model="password_confirmation" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repite la contraseña"></div>
                        </div>
                    </div>
                </div>

                <div class="dfp-register-section">
                    <h2>Datos de tu perfil</h2>
                    <div class="dfp-field">
                        <label for="displayName">Nombre para mostrar</label>
                        <div class="dfp-input flex items-center"><input wire:model="displayName" id="displayName" type="text" name="displayName" required placeholder="Cómo quieres que te llamemos"></div>
                    </div>
                    <div class="dfp-register-grid">
                        <div class="dfp-field">
                            <label for="birthDate">Fecha de nacimiento <span>(opcional)</span></label>
                            <div class="dfp-input flex items-center"><input wire:model="birthDate" id="birthDate" type="date" name="birthDate"></div>
                        </div>
                        <div class="dfp-field">
                            <label for="weightUnit">Unidad de peso</label>
                            <div class="dfp-input flex items-center"><select wire:model="weightUnit" id="weightUnit" name="weightUnit"><option value="lb">Libras (lb)</option><option value="kg">Kilogramos (kg)</option></select></div>
                        </div>
                    </div>
                    <div class="dfp-field">
                        <label>Sexo <span>(opcional)</span></label>
                        <div class="dfp-choice-group">
                            <button type="button" wire:click="selectSex('M')" class="dfp-choice {{ $sex === 'M' ? 'is-selected' : '' }}">Hombre</button>
                            <button type="button" wire:click="selectSex('F')" class="dfp-choice {{ $sex === 'F' ? 'is-selected' : '' }}">Mujer</button>
                        </div>
                    </div>
                    <div class="dfp-field">
                        <label>Estatura <span>(opcional)</span></label>
                        <div class="dfp-register-grid">
                            <div class="dfp-input flex items-center"><input wire:model="heightFeet" type="number" min="0" max="8" name="heightFeet" placeholder="Pies"></div>
                            <div class="dfp-input flex items-center"><input wire:model="heightInches" type="number" min="0" max="11" name="heightInches" placeholder="Pulgadas"></div>
                        </div>
                    </div>
                </div>

                <button class="dfp-btn dfp-primary w-full" type="submit">Crear cuenta</button>
            </form>
            <p class="dfp-join">¿Ya tienes una cuenta? <a href="{{ route('login') }}" class="dfp-link">Inicia sesión</a></p>
        </div>
    </div>
</main>

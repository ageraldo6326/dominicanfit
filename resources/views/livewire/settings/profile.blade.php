<?php

use App\Models\User;
use App\Services\BodyFatCalculator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.dominicanfit')] class extends Component
{
    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $displayName = '';

    public ?string $birthDate = null;

    public ?string $sex = null;

    public string $weightUnit = 'lb';

    public string $heightFeet = '';

    public string $heightInches = '';

    public string $currentPassword = '';

    public string $password = '';

    public string $passwordConfirmation = '';

    public function mount(): void
    {
        $user = Auth::user();
        $profile = $user->profile;

        $this->name = $user->name;
        $this->username = $user->username ?? '';
        $this->email = $user->email;
        $this->displayName = $profile?->display_name ?? $user->name;
        $this->birthDate = $profile?->birth_date?->format('Y-m-d');
        $this->sex = $profile?->sex;
        $this->weightUnit = $profile?->weight_unit ?? 'lb';
        $this->heightFeet = $profile?->height_cm ? (string) floor(((float) $profile->height_cm) / 2.54 / 12) : '';
        $this->heightInches = $profile?->height_cm ? (string) round(((float) $profile->height_cm / 2.54) - ((int) $this->heightFeet * 12)) : '';
    }

    public function selectSex(?string $sex): void
    {
        $this->sex = $this->sex === $sex ? null : $sex;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:40', Rule::unique(User::class)->ignore($user->id)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'displayName' => ['required', 'string', 'max:55'],
            'birthDate' => ['nullable', 'date', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
            'sex' => ['nullable', 'in:M,F'],
            'weightUnit' => ['required', 'in:lb,kg'],
            'heightFeet' => ['nullable', 'integer', 'min:0', 'max:8'],
            'heightInches' => ['nullable', 'integer', 'min:0', 'max:11'],
        ]);

        if ($validated['birthDate'] && Carbon::parse($validated['birthDate'])->age < 18) {
            $this->addError('birthDate', 'Debes tener al menos 18 años para estimar por peso.');

            return;
        }

        $heightCm = null;
        if ($validated['heightFeet'] !== '' || $validated['heightInches'] !== '') {
            $heightCm = app(BodyFatCalculator::class)->heightFromImperial($validated['heightFeet'] ?: 0, $validated['heightInches'] ?: 0);
            if ($heightCm < 100 || $heightCm > 250) {
                $this->addError('heightFeet', 'La estatura debe estar entre 100 y 250 cm.');

                return;
            }
        }

        $user->fill([
            'name' => trim($validated['name']),
            'username' => trim($validated['username']),
            'email' => $validated['email'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();
        $user->profile()->updateOrCreate([], [
            'display_name' => trim($validated['displayName']),
            'birth_date' => $validated['birthDate'],
            'sex' => $validated['sex'],
            'height_cm' => $heightCm,
            'weight_unit' => $validated['weightUnit'],
        ]);

        $this->dispatch('profile-updated', name: $user->name);
    }

    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'currentPassword' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed:passwordConfirmation'],
            ]);
        } catch (ValidationException $exception) {
            $this->reset('currentPassword', 'password', 'passwordConfirmation');

            throw $exception;
        }

        Auth::user()->update(['password' => Hash::make($validated['password'])]);
        $this->reset('currentPassword', 'password', 'passwordConfirmation');
        Session::flash('password-updated', 'Contraseña actualizada.');
    }
}; ?>

<div class="df-contenido grid gap-7 pb-8">
    <div>
        <p class="text-sm font-bold text-df-action">Mi cuenta</p>
        <h1 class="mt-1 text-3xl font-extrabold">Perfil</h1>
        <p class="mt-2 text-df-muted">Administra tus datos personales, físicos y de acceso.</p>
    </div>

    <section class="rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7">
        <h2 class="text-xl font-extrabold">Datos del usuario</h2>
        <form wire:submit="updateProfileInformation" class="mt-6 grid gap-5">
            <div class="grid gap-5 sm:grid-cols-2">
                <flux:input wire:model="name" label="Nombre completo" type="text" name="name" required autocomplete="name" />
                <flux:input wire:model="username" label="Nombre de usuario" type="text" name="username" required autocomplete="username" />
            </div>
            <flux:input wire:model="email" label="Correo electrónico" type="email" name="email" required autocomplete="email" />
            <flux:input wire:model="displayName" label="Nombre para mostrar" type="text" name="displayName" required />

            <div class="flex items-center gap-4">
                <flux:button variant="primary" type="submit">Guardar perfil</flux:button>
                <x-action-message class="me-3" on="profile-updated">Guardado.</x-action-message>
            </div>
        </form>
    </section>

    <section class="rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7">
        <h2 class="text-xl font-extrabold">Datos físicos</h2>
        <form wire:submit="updateProfileInformation" class="mt-6 grid gap-5">
            <fieldset>
                <legend class="text-sm font-bold">Sexo <span class="font-normal text-df-muted">(opcional)</span></legend>
                <div class="mt-2 grid grid-cols-2 gap-3">
                    <button type="button" wire:click="selectSex('M')" class="rounded-xl border-2 px-4 py-3 font-bold {{ $sex === 'M' ? 'border-df-action bg-df-lavender text-df-action' : 'border-df-border' }}">Hombre</button>
                    <button type="button" wire:click="selectSex('F')" class="rounded-xl border-2 px-4 py-3 font-bold {{ $sex === 'F' ? 'border-df-action bg-df-lavender text-df-action' : 'border-df-border' }}">Mujer</button>
                </div>
            </fieldset>
            <div class="grid gap-5 sm:grid-cols-2">
                <flux:input wire:model="birthDate" label="Fecha de nacimiento" type="date" name="birthDate" />
            </div>
            <div>
                <span class="text-sm font-bold">Estatura <span class="font-normal text-df-muted">(opcional)</span></span>
                <div class="mt-2 grid grid-cols-2 gap-3">
                    <flux:input wire:model="heightFeet" type="number" min="0" max="8" name="heightFeet" placeholder="Pies" />
                    <flux:input wire:model="heightInches" type="number" min="0" max="11" name="heightInches" placeholder="Pulgadas" />
                </div>
            </div>
            <flux:select wire:model="weightUnit" label="Unidad de peso" name="weightUnit">
                <flux:select.option value="lb">Libras (lb)</flux:select.option>
                <flux:select.option value="kg">Kilogramos (kg)</flux:select.option>
            </flux:select>
            <div><flux:button variant="primary" type="submit">Guardar datos físicos</flux:button></div>
        </form>
    </section>

    <section class="rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7">
        <h2 class="text-xl font-extrabold">Clave de acceso</h2>
        <form wire:submit="updatePassword" class="mt-6 grid gap-5">
            <flux:input wire:model="currentPassword" label="Clave actual" type="password" name="currentPassword" required autocomplete="current-password" />
            <flux:input wire:model="password" label="Nueva clave" type="password" name="password" required autocomplete="new-password" />
            <flux:input wire:model="passwordConfirmation" label="Confirmar nueva clave" type="password" name="passwordConfirmation" required autocomplete="new-password" />
            <div class="flex items-center gap-4">
                <flux:button variant="primary" type="submit">Actualizar clave</flux:button>
                @if (session('password-updated'))<span class="text-sm font-bold text-df-decrease">{{ session('password-updated') }}</span>@endif
            </div>
        </form>
    </section>
</div>

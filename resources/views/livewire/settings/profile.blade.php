<?php

use App\Models\User;
use App\Services\BodyFatCalculator;
use App\Services\ProfileAvatarProcessor;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Livewire\WithFileUploads;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

new #[Layout('layouts.dominicanfit')] class extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $displayName = '';

    public ?string $birthDate = null;

    public ?string $sex = null;

    public string $weightUnit = 'lb';

    public string $heightUnit = 'ft';

    public string $heightFeet = '';

    public string $heightInches = '';

    public string $heightCm = '';

    public ?string $heightCanonicalCm = null;

    public string $currentPassword = '';

    public string $password = '';

    public string $passwordConfirmation = '';

    public $avatar;

    public ?string $avatarPath = null;

    public int $avatarPositionX = 50;

    public int $avatarPositionY = 50;

    public function mount(): void
    {
        $user = Auth::user();
        $profile = $user->profile;

        $this->name = $user->name;
        $this->username = $user->username ?? '';
        $this->email = $user->email;
        $this->displayName = $profile?->display_name ?? $user->name;
        $this->avatarPath = $profile?->avatar_path;
        $this->avatarPositionX = $profile?->avatar_position_x ?? 50;
        $this->avatarPositionY = $profile?->avatar_position_y ?? 50;
        $this->birthDate = $profile?->birth_date?->format('Y-m-d');
        $this->sex = $profile?->sex;
        $this->weightUnit = $profile?->weight_unit ?? 'lb';
        $this->heightUnit = 'ft';
        $this->heightFeet = $profile?->height_cm ? (string) floor(((float) $profile->height_cm) / 2.54 / 12) : '';
        $this->heightInches = $profile?->height_cm ? (string) round(((float) $profile->height_cm / 2.54) - ((int) $this->heightFeet * 12)) : '';
        $this->heightCm = $profile?->height_cm ? number_format((float) $profile->height_cm, 2, '.', '') : '';
        $this->heightCanonicalCm = $this->heightCm !== '' ? $this->heightCm : null;
    }

    public function selectSex(?string $sex): void
    {
        $this->sex = $this->sex === $sex ? null : $sex;
    }

    public function updatedHeightUnit(string $unit): void
    {
        if ($unit === 'cm' && $this->heightCanonicalCm !== null) {
            $this->heightCm = $this->heightCanonicalCm;
        } elseif ($unit === 'cm' && ($this->heightFeet !== '' || $this->heightInches !== '')) {
            $this->heightCm = number_format(app(BodyFatCalculator::class)->heightFromImperial($this->heightFeet ?: 0, $this->heightInches ?: 0), 2, '.', '');
        }

        if ($unit === 'ft' && $this->heightCm !== '') {
            $this->heightCanonicalCm = $this->heightCm;
            $totalInches = (float) $this->heightCm / 2.54;
            $this->heightFeet = (string) floor($totalInches / 12);
            $this->heightInches = number_format($totalInches - ((int) $this->heightFeet * 12), 2, '.', '');
        }
    }

    public function updatedHeightFeet(): void
    {
        $this->heightCanonicalCm = null;
    }

    public function updatedHeightInches(): void
    {
        $this->heightCanonicalCm = null;
    }

    public function updatedHeightCm(string $value): void
    {
        $this->heightCanonicalCm = $value === '' ? null : $value;
    }

    public function updateProfilePhoto(): void
    {
        $validated = $this->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'dimensions:max_width=6000,max_height=6000', 'max:12288'],
            'avatarPositionX' => ['required', 'integer', 'min:0', 'max:100'],
            'avatarPositionY' => ['required', 'integer', 'min:0', 'max:100'],
        ], [
            'avatar.uploaded' => 'El servidor no pudo recibir la foto. Verifica que pese menos de 12 MB y que PHP tenga habilitada la carpeta temporal de subidas.',
            'avatar.max' => 'La foto no puede superar los 12 MB.',
            'avatar.image' => 'El archivo debe ser una imagen válida.',
            'avatar.mimes' => 'La foto debe estar en formato JPG, PNG o WebP.',
        ]);

        $user = Auth::user();
        $profile = $user->profile()->firstOrCreate([], [
            'display_name' => $user->name,
            'weight_unit' => 'lb',
        ]);
        $previousAvatarPath = $profile->avatar_path;
        $avatarPath = app(ProfileAvatarProcessor::class)->store($validated['avatar']);

        $profile->update([
            'avatar_path' => $avatarPath,
            'avatar_position_x' => $validated['avatarPositionX'],
            'avatar_position_y' => $validated['avatarPositionY'],
        ]);

        if ($previousAvatarPath) {
            Storage::disk('public')->delete($previousAvatarPath);
        }

        $this->avatarPath = $avatarPath;
        $this->reset('avatar');
        $this->dispatch('profile-photo-updated');
    }

    public function updateAvatarPosition(): void
    {
        $validated = $this->validate([
            'avatarPositionX' => ['required', 'integer', 'min:0', 'max:100'],
            'avatarPositionY' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $profile = Auth::user()->profile;

        if (! $profile?->avatar_path) {
            return;
        }

        $profile->update([
            'avatar_position_x' => $validated['avatarPositionX'],
            'avatar_position_y' => $validated['avatarPositionY'],
        ]);
        $this->dispatch('profile-photo-updated');
    }

    public function removeProfilePhoto(): void
    {
        $profile = Auth::user()->profile;

        if (! $profile?->avatar_path) {
            return;
        }

        Storage::disk('public')->delete($profile->avatar_path);
        $profile->update([
            'avatar_path' => null,
            'avatar_position_x' => 50,
            'avatar_position_y' => 50,
        ]);
        $this->avatarPath = null;
        $this->avatarPositionX = 50;
        $this->avatarPositionY = 50;
        $this->dispatch('profile-photo-updated');
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();
        $this->email = strtolower(trim($this->email));

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:40', Rule::unique(User::class)->ignore($user->id)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
            'displayName' => ['required', 'string', 'max:55'],
            'birthDate' => ['nullable', 'date', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
            'sex' => ['nullable', 'in:M,F'],
            'weightUnit' => ['required', 'in:lb,kg'],
            'heightUnit' => ['required', 'in:ft,cm'],
            'heightFeet' => ['nullable', 'integer', 'min:0', 'max:8'],
            'heightInches' => ['nullable', 'numeric', 'min:0', 'max:11'],
            'heightCm' => ['nullable', 'numeric', 'min:100', 'max:250'],
        ]);

        if ($validated['birthDate'] && Carbon::parse($validated['birthDate'])->age < 18) {
            $this->addError('birthDate', 'Debes tener al menos 18 años para estimar por peso.');

            return;
        }

        $heightCm = null;
        if ($validated['heightUnit'] === 'cm' && $validated['heightCm'] !== '') {
            $heightCm = round((float) $validated['heightCm'], 2);
        } elseif ($validated['heightFeet'] !== '' || $validated['heightInches'] !== '') {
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

        if ($user->wasChanged('email')) {
            try {
                $user->sendEmailVerificationNotification();
                Session::flash('status', 'verification-link-sent');
            } catch (TransportExceptionInterface $exception) {
                report($exception);
                Session::flash('verification-send-failed', 'Tu correo cambió, pero no pudimos enviar la verificación. Intenta reenviarla en unos minutos.');
            }
        }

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
        <p class="text-sm font-bold text-df-action">Mi ficha corporal</p>
        <h1 class="mt-1 text-3xl font-extrabold">Completa tu ficha</h1>
        <p class="mt-2 text-df-muted">Usa tus datos reales para personalizar tus estimaciones y tu progreso.</p>
    </div>

    <section class="order-2 rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7">
        <h2 class="text-xl font-extrabold">Datos del usuario</h2>
        <div class="mt-6 flex flex-col gap-5 rounded-2xl bg-df-background p-4 sm:flex-row sm:items-center">
            <div
                x-data="{
                    positionX: $wire.entangle('avatarPositionX'),
                    positionY: $wire.entangle('avatarPositionY'),
                    dragging: false,
                    startX: 0,
                    startY: 0,
                    startPositionX: 50,
                    startPositionY: 50,
                    beginDrag(event) {
                        this.dragging = true;
                        this.startX = event.clientX;
                        this.startY = event.clientY;
                        this.startPositionX = Number(this.positionX);
                        this.startPositionY = Number(this.positionY);
                        event.currentTarget.setPointerCapture?.(event.pointerId);
                    },
                    move(event) {
                        if (!this.dragging) {
                            return;
                        }

                        const bounds = event.currentTarget.getBoundingClientRect();
                        this.positionX = Math.max(0, Math.min(100, Math.round(this.startPositionX - ((event.clientX - this.startX) / bounds.width) * 100)));
                        this.positionY = Math.max(0, Math.min(100, Math.round(this.startPositionY - ((event.clientY - this.startY) / bounds.height) * 100)));
                    },
                    endDrag(event) {
                        this.dragging = false;
                        event.currentTarget.releasePointerCapture?.(event.pointerId);
                    }
                }"
                x-on:pointerdown="beginDrag($event)"
                x-on:pointermove="move($event)"
                x-on:pointerup="endDrag($event)"
                x-on:pointercancel="endDrag($event)"
                class="relative size-40 shrink-0 touch-none select-none overflow-hidden rounded-full bg-df-lavender text-2xl font-extrabold text-df-action sm:size-44 {{ $avatar || $avatarPath ? 'cursor-grab active:cursor-grabbing' : '' }}"
            >
                @if ($avatar)
                    <img src="{{ $avatar->temporaryUrl() }}" alt="Vista previa de tu foto de perfil" class="pointer-events-none size-full object-cover" style="object-position: {{ $avatarPositionX }}% {{ $avatarPositionY }}%" x-bind:style="'object-position: ' + positionX + '% ' + positionY + '%'">
                @elseif ($avatarPath)
                    <img src="{{ Storage::disk('public')->url($avatarPath) }}" alt="Foto de perfil" class="pointer-events-none size-full object-cover" style="object-position: {{ $avatarPositionX }}% {{ $avatarPositionY }}%" x-bind:style="'object-position: ' + positionX + '% ' + positionY + '%'">
                @else
                    {{ auth()->user()->initials() }}
                @endif
                @if ($avatar || $avatarPath)
                    <span x-show="!dragging" class="pointer-events-none absolute inset-x-2 bottom-2 rounded-full bg-black/60 px-2 py-1 text-center text-[10px] font-bold leading-tight text-white">Arrastra para ajustar</span>
                @endif
            </div>
            <div class="grid gap-2">
                <p class="font-bold">Foto de perfil <span class="font-normal text-df-muted">(opcional)</span></p>
                <p class="text-sm text-df-muted">JPG, PNG o WebP. Máximo 2 MB.</p>
                <div class="flex flex-wrap items-center gap-3">
                    <label for="avatar" class="inline-flex cursor-pointer items-center rounded-xl bg-df-action px-4 py-2 text-sm font-bold text-white transition hover:bg-df-action-hover">
                        Elegir fotografía
                        <input id="avatar" type="file" wire:model="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only">
                    </label>
                    @if ($avatarPath)
                        <button type="button" wire:click="removeProfilePhoto" class="text-sm font-bold text-df-muted hover:text-df-action">Usar avatar genérico</button>
                    @endif
                </div>
                @error('avatar')<span class="text-sm font-bold text-red-600">{{ $message }}</span>@enderror
                @if ($avatar)
                    <div class="flex items-center gap-3">
                        <flux:button variant="primary" type="button" wire:click="updateProfilePhoto">Guardar fotografía</flux:button>
                        <span wire:loading wire:target="avatar" class="text-sm text-df-muted">Cargando...</span>
                    </div>
                @endif
                @if ($avatar || $avatarPath)
                    <div class="mt-2 grid max-w-sm gap-3 rounded-xl border border-df-border bg-white p-3">
                        <p class="text-sm font-bold">Ajustar encuadre</p>
                        <p class="text-sm text-df-muted">Desliza la fotografía con el dedo para centrarla dentro del círculo.</p>
                        @if (! $avatar)
                            <flux:button variant="primary" type="button" wire:click="updateAvatarPosition">Guardar encuadre</flux:button>
                        @endif
                    </div>
                @endif
                <x-action-message class="text-sm" on="profile-photo-updated">Foto actualizada.</x-action-message>
            </div>
        </div>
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

    <section class="order-1 rounded-[22px] border-2 border-df-action/30 bg-df-background p-5 shadow-df-panel sm:p-7" aria-labelledby="body-card-title">
        <div class="flex items-center gap-4">
            <div class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-full bg-df-lavender text-xl font-extrabold text-df-action">
                @if ($avatarPath)
                    <img src="{{ Storage::disk('public')->url($avatarPath) }}" alt="" class="size-full object-cover" style="object-position: {{ $avatarPositionX }}% {{ $avatarPositionY }}%">
                @else
                    {{ auth()->user()->initials() }}
                @endif
            </div>
            <div>
                <p class="text-sm font-bold text-df-action">Mi ficha corporal</p>
                <h2 id="body-card-title" class="text-xl font-extrabold">Completa tus datos para estimar tu progreso</h2>
                <p class="mt-1 text-sm text-df-muted">Solo pedimos lo necesario para cada método de medición.</p>
            </div>
        </div>
        <form wire:submit="updateProfileInformation" class="mt-6 grid gap-5">
            <flux:input wire:model="displayName" label="Nombre visible" type="text" name="displayName" required />
            <fieldset>
                <legend class="text-sm font-bold">Para estimar por peso <span class="font-normal text-df-muted">(opcional)</span></legend>
                <div class="mt-2 grid grid-cols-2 gap-3">
                    <button type="button" wire:click="selectSex('M')" aria-pressed="{{ $sex === 'M' ? 'true' : 'false' }}" class="flex min-h-12 items-center justify-center gap-2 rounded-xl border-2 px-4 py-3 font-bold {{ $sex === 'M' ? 'border-df-action bg-df-lavender text-df-action' : 'border-df-border' }}"><img src="{{ asset('dominicanfit/perfil-hombre.webp') }}" alt="" class="size-8 object-contain">Hombre</button>
                    <button type="button" wire:click="selectSex('F')" aria-pressed="{{ $sex === 'F' ? 'true' : 'false' }}" class="flex min-h-12 items-center justify-center gap-2 rounded-xl border-2 px-4 py-3 font-bold {{ $sex === 'F' ? 'border-df-action bg-df-lavender text-df-action' : 'border-df-border' }}"><img src="{{ asset('dominicanfit/perfil-mujer.webp') }}" alt="" class="size-8 object-contain">Mujer</button>
                </div>
                @if ($sex)<button type="button" wire:click="selectSex(null)" class="mt-2 min-h-12 text-sm font-bold text-df-muted underline">Quitar selección</button>@endif
            </fieldset>
            <flux:input wire:model="birthDate" label="Fecha de nacimiento" type="date" name="birthDate" />
            <div>
                <div class="flex flex-wrap items-center justify-between gap-3"><span class="text-sm font-bold">Estatura <span class="font-normal text-df-muted">(opcional)</span></span><div class="flex rounded-xl border border-df-border p-1" role="group" aria-label="Unidad de estatura"><button type="button" wire:click="$set('heightUnit', 'ft')" class="min-h-12 rounded-lg px-3 text-sm font-bold {{ $heightUnit === 'ft' ? 'bg-df-lavender text-df-action' : 'text-df-muted' }}">Pies / pulg.</button><button type="button" wire:click="$set('heightUnit', 'cm')" class="min-h-12 rounded-lg px-3 text-sm font-bold {{ $heightUnit === 'cm' ? 'bg-df-lavender text-df-action' : 'text-df-muted' }}">cm</button></div></div>
                <div class="mt-2 grid grid-cols-2 gap-3">
                    @if ($heightUnit === 'ft')
                        <flux:input wire:model="heightFeet" type="number" min="0" max="8" name="heightFeet" placeholder="Pies" />
                        <flux:input wire:model="heightInches" type="number" min="0" max="11" step="0.01" name="heightInches" placeholder="Pulgadas" />
                    @else
                        <div class="col-span-2"><flux:input wire:model="heightCm" type="number" min="100" max="250" step="0.01" name="heightCm" placeholder="Centímetros" /></div>
                    @endif
                </div>
                @error('heightFeet')<p role="alert" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                @error('heightCm')<p role="alert" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
            </div>
            <flux:select wire:model="weightUnit" label="Unidad de peso" name="weightUnit">
                <flux:select.option value="lb">Libras (lb)</flux:select.option>
                <flux:select.option value="kg">Kilogramos (kg)</flux:select.option>
            </flux:select>
            <div><flux:button variant="primary" type="submit" class="min-h-14 w-full sm:w-auto">Guardar ficha</flux:button></div>
        </form>
    </section>

    <section class="order-3 rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7">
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

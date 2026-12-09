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

    public string $heightFeet = '';

    public string $heightInches = '';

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
        $this->heightFeet = $profile?->height_cm ? (string) floor(((float) $profile->height_cm) / 2.54 / 12) : '';
        $this->heightInches = $profile?->height_cm ? (string) round(((float) $profile->height_cm / 2.54) - ((int) $this->heightFeet * 12)) : '';
    }

    public function selectSex(?string $sex): void
    {
        $this->sex = $this->sex === $sex ? null : $sex;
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

<?php

use App\Models\Profile;
use App\Services\BodyFatCalculator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component
{
    public bool $open = false;

    public string $displayName = '';

    public ?string $birthDate = null;

    public ?string $sex = null;

    public string $weightUnit = 'lb';

    public string $heightFeet = '';

    public string $heightInches = '';

    public function mount(): void
    {
        $this->loadProfile();
    }

    #[On('open-profile')]
    public function open(): void
    {
        $this->loadProfile();
        $this->open = true;
    }

    public function close(): void
    {
        $this->open = false;
        $this->resetValidation();
    }

    public function selectSex(?string $sex): void
    {
        $this->sex = $this->sex === $sex ? null : $sex;
    }

    public function save(): void
    {
        $validated = $this->validate([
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

        $user = Auth::user();
        $profile = $user->profile()->firstOrNew();
        $profile->fill([
            'display_name' => trim($validated['displayName']),
            'birth_date' => $validated['birthDate'],
            'sex' => $validated['sex'],
            'height_cm' => $heightCm,
            'weight_unit' => $validated['weightUnit'],
        ]);
        $user->profile()->save($profile);
        $this->open = false;
        $this->dispatch('profile-saved');
    }

    private function loadProfile(): void
    {
        $profile = Auth::user()->profile;
        $this->displayName = $profile?->display_name ?? Auth::user()->name;
        $this->birthDate = $profile?->birth_date?->format('Y-m-d');
        $this->sex = $profile?->sex;
        $this->weightUnit = $profile?->weight_unit ?? 'lb';
        $this->heightFeet = $profile?->height_cm ? (string) floor(((float) $profile->height_cm) / 2.54 / 12) : '';
        $this->heightInches = $profile?->height_cm ? (string) round(((float) $profile->height_cm / 2.54) - ((int) $this->heightFeet * 12)) : '';
    }
}; ?>

<div>
    @if ($open)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-df-ink/30 p-0 sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="profile-title" wire:keydown.escape="close">
            <div class="max-h-[94vh] w-full max-w-[528px] overflow-y-auto rounded-t-[22px] bg-white p-6 shadow-2xl sm:rounded-[22px]" tabindex="-1">
                <div class="flex items-start justify-between gap-4">
                    <div><p class="text-sm font-bold text-df-action">Mi ficha</p><h2 id="profile-title" class="mt-1 text-2xl font-extrabold">Cuéntanos de ti</h2></div>
                    <button type="button" wire:click="close" class="rounded-full p-2 text-2xl text-df-muted hover:bg-df-background" aria-label="Cerrar">×</button>
                </div>
                <form wire:submit="save" class="mt-6 grid gap-5">
                    <div><label for="display-name" class="text-sm font-bold">Nombre para mostrar</label><input id="display-name" wire:model="displayName" class="mt-2 w-full rounded-xl border-df-border bg-df-background px-4 py-3" required>@error('displayName')<p role="alert" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                    <fieldset><legend class="text-sm font-bold">Sexo para la estimación <span class="font-normal text-df-muted">(opcional)</span></legend><div class="mt-2 grid grid-cols-2 gap-3"><button type="button" wire:click="selectSex('M')" class="rounded-xl border-2 px-4 py-3 font-bold {{ $sex === 'M' ? 'border-df-action bg-df-lavender text-df-action' : 'border-df-border' }}">Hombre</button><button type="button" wire:click="selectSex('F')" class="rounded-xl border-2 px-4 py-3 font-bold {{ $sex === 'F' ? 'border-df-action bg-df-lavender text-df-action' : 'border-df-border' }}">Mujer</button></div></fieldset>
                    <div><label for="birth-date" class="text-sm font-bold">Fecha de nacimiento</label><input id="birth-date" type="date" wire:model="birthDate" class="mt-2 w-full rounded-xl border-df-border bg-df-background px-4 py-3">@error('birthDate')<p role="alert" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                    <div><span class="text-sm font-bold">Estatura <span class="font-normal text-df-muted">(opcional)</span></span><div class="mt-2 grid grid-cols-2 gap-3"><input type="number" min="0" max="8" wire:model="heightFeet" class="rounded-xl border-df-border bg-df-background px-4 py-3" placeholder="Pies"><input type="number" min="0" max="11" wire:model="heightInches" class="rounded-xl border-df-border bg-df-background px-4 py-3" placeholder="Pulgadas"></div>@error('heightFeet')<p role="alert" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="weight-unit" class="text-sm font-bold">Unidad de peso</label><select id="weight-unit" wire:model="weightUnit" class="mt-2 w-full rounded-xl border-df-border bg-df-background px-4 py-3"><option value="lb">Libras (lb)</option><option value="kg">Kilogramos (kg)</option></select></div>
                    <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-df-action px-5 py-3 font-extrabold text-white hover:bg-df-action-hover disabled:opacity-60">Guardar ficha</button>
                </form>
            </div>
        </div>
    @endif
</div>

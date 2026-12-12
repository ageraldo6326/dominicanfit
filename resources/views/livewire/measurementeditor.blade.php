<?php

use App\Models\BodyFatMeasurement;
use App\Services\BodyFatCalculator;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component
{
    public bool $open = false;

    public string $method = 'gym';

    public string $measuredOn = '';

    public string $fatPercent = '';

    public string $weight = '';

    public string $weightUnit = 'lb';

    public ?float $preview = null;

    public ?array $previewCalculation = null;

    public ?int $editingId = null;

    public bool $awaitingProfile = false;

    public function mount(): void
    {
        $this->measuredOn = now()->toDateString();
    }

    #[On('open-measurement')]
    public function open(?string $date = null, ?string $method = null, ?int $measurementId = null): void
    {
        $this->resetValidation();
        $this->editingId = $measurementId;
        if ($measurementId) {
            $measurement = Auth::user()->bodyFatMeasurements()->findOrFail($measurementId);
            $this->authorize('view', $measurement);
            $this->method = $measurement->method;
            $this->measuredOn = $measurement->measured_on->toDateString();
            $this->fatPercent = (string) $measurement->fat_percent;
            $this->weight = (string) ($measurement->weight_value ?? '');
            $this->weightUnit = $measurement->weight_unit ?? 'lb';
            $this->previewCalculation = $measurement->method === 'weight' ? $measurement->calculation_snapshot : null;
        } else {
            $this->method = $method ?? 'gym';
            $this->measuredOn = $date ?? now()->toDateString();
            $this->fatPercent = '';
            $this->weight = '';
            $this->weightUnit = Auth::user()->profile?->weight_unit ?? 'lb';
            $this->previewCalculation = null;
        }
        $this->preview = null;
        if ($this->method === 'weight' && ! $this->hasCompleteProfile()) {
            $this->awaitingProfile = true;
            $this->dispatch('open-profile');

            return;
        }
        $this->awaitingProfile = false;
        if ($this->method === 'weight' && $this->previewCalculation) {
            $this->preview = $this->previewCalculation['fat_percent'] ?? null;
        }
        $this->open = true;
        $this->dispatch('measurement-opened');
    }

    #[On('profile-saved')]
    public function resumeAfterProfile(): void
    {
        if ($this->awaitingProfile) {
            $this->weightUnit = Auth::user()->profile?->weight_unit ?? 'lb';
            $this->awaitingProfile = false;
            $this->open = true;
        }
    }

    public function requestRemove(): void
    {
        $this->dispatch(
            'open-confirmation',
            action: 'delete-measurement',
            title: 'Eliminar evaluación',
            message: 'Esta evaluación se eliminará de tu historial y no podrás recuperarla.',
            confirmLabel: 'Eliminar',
        );
    }

    #[On('confirmation-confirmed')]
    public function handleConfirmation(string $action): void
    {
        if ($action === 'delete-measurement') {
            $this->remove();
        }
    }

    public function updatedWeight(): void
    {
        $this->refreshPreview();
    }

    public function updatedWeightUnit(): void
    {
        $this->refreshPreview();
    }

    public function updatedMethod(): void
    {
        $this->refreshPreview();
    }

    public function updatedMeasuredOn(): void
    {
        $this->refreshPreview();
    }

    public function close(): void
    {
        $this->dispatch('measurement-closed');
        $this->open = false;
        $this->editingId = null;
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate([
            'measuredOn' => ['required', 'date', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
            'method' => ['required', 'in:gym,weight'],
        ]);

        $date = CarbonImmutable::parse($this->measuredOn, config('app.timezone'));
        $user = Auth::user();
        $query = $user->bodyFatMeasurements()->whereDate('measured_on', $date)->where('method', $this->method);
        if ($this->editingId) {
            $query->whereKey('!=', $this->editingId);
        }
        if ($query->exists()) {
            $this->addError('measuredOn', 'Ya existe una medición de este método para ese día.');

            return;
        }

        $attributes = ['measured_on' => $date->toDateString(), 'method' => $this->method];
        if ($this->method === 'gym') {
            $normalizedFatPercent = str_replace(',', '.', trim($this->fatPercent));
            if (! preg_match('/^\d+(?:\.\d)?$/', $normalizedFatPercent) || (float) $normalizedFatPercent < 0.1 || (float) $normalizedFatPercent > 99.9) {
                $this->addError('fatPercent', 'Indica un porcentaje entre 0.1 y 99.9 con un decimal como máximo.');

                return;
            }
            $attributes['fat_percent'] = round((float) $normalizedFatPercent, 1, PHP_ROUND_HALF_UP);
            $this->validate(['weight' => ['required', 'numeric', 'between:20,400']]);
            $attributes['weight_value'] = (float) str_replace(',', '.', $this->weight);
            $attributes['weight_unit'] = $this->weightUnit;
            $attributes['calculation_snapshot'] = null;
        } else {
            $this->validate(['weight' => ['required', 'numeric', 'between:20,400']]);
            if (! $this->hasCompleteProfile()) {
                $this->addError('weight', 'Completa sexo, fecha de nacimiento y estatura en tu ficha para estimar por peso.');
                $this->open = false;
                $this->awaitingProfile = true;
                $this->dispatch('open-profile');

                return;
            }

            $calculation = app(BodyFatCalculator::class)->calculate(Auth::user()->profile, (float) str_replace(',', '.', $this->weight), $this->weightUnit, $date);
            $attributes['fat_percent'] = $calculation['fat_percent'];
            $attributes['weight_value'] = (float) str_replace(',', '.', $this->weight);
            $attributes['weight_unit'] = $this->weightUnit;
            $attributes['calculation_snapshot'] = $calculation;
            $this->previewCalculation = $calculation;
            $this->preview = $calculation['fat_percent'];
        }

        $measurement = $this->editingId ? $user->bodyFatMeasurements()->findOrFail($this->editingId) : new BodyFatMeasurement;
        if ($this->editingId) {
            $this->authorize('update', $measurement);
        } else {
            $this->authorize('create', BodyFatMeasurement::class);
        }
        $measurement->fill($attributes);
        $user->bodyFatMeasurements()->save($measurement);
        $this->close();
        $this->dispatch('measurement-changed');
    }

    public function remove(): void
    {
        abort_unless($this->editingId, 404);
        $measurement = Auth::user()->bodyFatMeasurements()->findOrFail($this->editingId);
        $this->authorize('delete', $measurement);
        $measurement->delete();
        $this->close();
        $this->dispatch('measurement-changed');
    }

    private function refreshPreview(): void
    {
        $this->preview = null;
        $this->previewCalculation = null;
        if ($this->method !== 'weight' || ! $this->weight || ! $this->hasCompleteProfile()) {
            return;
        }

        try {
            $calculation = app(BodyFatCalculator::class)->calculate(Auth::user()->profile, (float) str_replace(',', '.', $this->weight), $this->weightUnit, CarbonImmutable::parse($this->measuredOn ?: now()->toDateString()));
            $this->preview = $calculation['fat_percent'];
            $this->previewCalculation = $calculation;
        } catch (Throwable) {
            $this->preview = null;
        }
    }

    private function hasCompleteProfile(): bool
    {
        $profile = Auth::user()->profile;

        return (bool) ($profile?->sex && $profile?->birth_date && $profile?->height_cm);
    }
}; ?>

<div x-data="{ returnFocus: null }" x-on:measurement-opened.window="returnFocus = document.activeElement" x-on:measurement-closed.window="$nextTick(() => returnFocus?.focus())">
    <flux:modal name="measurement-editor" wire:model="open" focusable wire:close="close" scroll="body" class="w-full max-w-[528px] rounded-t-[22px] p-6 sm:rounded-[22px]">
                <div class="flex items-start justify-between"><div><p class="text-sm font-bold text-df-action">{{ $editingId ? 'Editar evaluación' : 'Nueva evaluación' }}</p><h2 id="measurement-title" class="mt-1 text-2xl font-extrabold">Composición corporal</h2></div><button type="button" wire:click="close" class="rounded-full p-2 text-2xl text-df-muted" aria-label="Cerrar">×</button></div>
                <form wire:submit="save" class="mt-6 grid max-h-[calc(100dvh-9rem)] gap-5 overflow-y-auto pr-1">
                    <div><label for="measurement-date" class="text-sm font-bold">Fecha</label><input id="measurement-date" type="date" wire:model.live="measuredOn" class="mt-2 w-full rounded-xl border-df-border bg-df-background px-4 py-3">@error('measuredOn')<p role="alert" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                    <fieldset><legend class="text-sm font-bold">Método</legend><div class="mt-2 grid grid-cols-2 gap-3"><button type="button" wire:click="$set('method', 'gym')" class="rounded-xl border-2 px-3 py-3 text-sm font-bold {{ $method === 'gym' ? 'border-df-action bg-df-lavender text-df-action' : 'border-df-border' }}">Máquina</button><button type="button" wire:click="$set('method', 'weight')" class="rounded-xl border-2 px-3 py-3 text-sm font-bold {{ $method === 'weight' ? 'border-df-action bg-df-lavender text-df-action' : 'border-df-border' }}">Por peso</button></div></fieldset>
                    @if ($method === 'gym')<div class="grid gap-4 sm:grid-cols-2"><div><label for="fat-percent" class="text-sm font-bold">Porcentaje de grasa</label><div class="mt-2 flex min-w-0 items-center gap-2"><input id="fat-percent" wire:model="fatPercent" inputmode="decimal" class="min-w-0 w-full rounded-xl border-df-border bg-df-background px-4 py-3" placeholder="23,4"><span class="shrink-0 text-xl font-extrabold">%</span></div>@error('fatPercent')<p role="alert" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div><div class="min-w-0"><label for="machine-weight" class="text-sm font-bold">Peso en la máquina</label><div class="mt-2 grid min-w-0 grid-cols-[minmax(0,1fr)_auto] gap-2"><input id="machine-weight" wire:model.live.debounce.400ms="weight" inputmode="decimal" class="min-w-0 w-full rounded-xl border-df-border bg-df-background px-4 py-3" placeholder="180"><select wire:model.live="weightUnit" class="w-auto max-w-full rounded-xl border-df-border bg-df-background px-3 py-3"><option value="lb">lb</option><option value="kg">kg</option></select></div>@error('weight')<p role="alert" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div></div>@else<div><label for="weight-value" class="text-sm font-bold">Peso corporal</label><div class="mt-2 grid min-w-0 grid-cols-[minmax(0,1fr)_auto] gap-2"><input id="weight-value" wire:model.live.debounce.400ms="weight" inputmode="decimal" class="min-w-0 w-full rounded-xl border-df-border bg-df-background px-4 py-3" placeholder="180"><select wire:model.live="weightUnit" class="w-auto max-w-full rounded-xl border-df-border bg-df-background px-3 py-3"><option value="lb">lb</option><option value="kg">kg</option></select></div>@error('weight')<p role="alert" class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror<div class="mt-4 rounded-xl bg-df-lavender p-4"><p class="text-sm font-bold text-df-muted">Estimación orientativa</p><p class="mt-1 text-3xl font-extrabold text-df-action">{{ $preview === null ? '—' : number_format($preview, 1, '.', '') . '%' }}</p><div class="mt-4 border-t border-df-action/15 pt-3"><p class="text-xs font-extrabold uppercase tracking-wide text-df-muted">Fórmula utilizada</p><p class="mt-1 text-sm font-bold text-df-ink">Deurenberg para adultos</p><p class="mt-1 text-xs leading-5 text-df-muted">Grasa = 1.20 × IMC + 0.23 × edad − 10.8 × sexo − 5.4</p><p class="mt-1 text-xs leading-5 text-df-muted">Sexo: 1 hombre · 0 mujer</p>@if ($previewCalculation)<p class="mt-2 text-xs text-df-muted">Datos usados: IMC {{ number_format((float) ($previewCalculation['bmi'] ?? 0), 1, '.', '') }} · {{ $previewCalculation['age'] ?? '—' }} años · {{ number_format((float) ($previewCalculation['height_cm'] ?? 0), 1, '.', '') }} cm</p><p class="mt-1 text-[11px] text-df-muted">Versión: {{ $previewCalculation['formula'] ?? 'deurenberg-1991-v1' }}</p>@endif</div></div></div>@endif
                    <button type="submit" wire:loading.attr="disabled" class="rounded-xl bg-df-action px-5 py-3 font-extrabold text-white hover:bg-df-action-hover disabled:opacity-60">{{ $editingId ? 'Guardar cambios' : 'Guardar evaluación' }}</button>
                    @if ($editingId)<button type="button" wire:click="requestRemove" class="min-h-12 text-sm font-bold text-red-600">Eliminar evaluación</button>@endif
                </form>
    </flux:modal>
</div>

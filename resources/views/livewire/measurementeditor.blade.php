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
    <flux:modal name="measurement-editor" data-df-editor-theme="futuristic" wire:model="open" focusable wire:close="close" scroll="body" class="df-measurement-modal w-full max-w-[528px] rounded-t-[22px] p-0 sm:rounded-[22px]">
        <div class="df-measurement-editor">
            <header class="flex items-start justify-between gap-4 border-b border-df-border px-5 py-5 sm:px-7">
                <div class="min-w-0">
                    <p class="text-sm font-extrabold text-df-action">{{ $editingId ? 'Editar evaluación' : 'Nueva evaluación' }}</p>
                    <h2 id="measurement-title" class="mt-1 text-2xl font-extrabold tracking-tight">Composición corporal</h2>
                    <p class="mt-1 text-sm text-df-muted">Registra una lectura y conserva su unidad original.</p>
                </div>
                <button type="button" wire:click="close" class="df-measurement-close min-h-12 min-w-12 rounded-full text-2xl leading-none text-df-muted" aria-label="Cerrar evaluación">×</button>
            </header>

            <form wire:submit="save" class="df-measurement-form grid max-h-[calc(100dvh-9rem)] gap-6 overflow-y-auto px-5 py-5 pb-7 sm:px-7">
                <div class="grid gap-2">
                    <label for="measurement-date" class="text-sm font-extrabold">Fecha de evaluación</label>
                    <input id="measurement-date" type="date" wire:model.live="measuredOn" autocomplete="off" class="df-measurement-control w-full rounded-xl border border-df-border bg-df-background px-4 py-3 text-base" @error('measuredOn') aria-describedby="measurement-date-error" @enderror>
                    @error('measuredOn')<p id="measurement-date-error" role="alert" class="text-sm font-bold text-red-400">{{ $message }}</p>@enderror
                </div>

                <fieldset class="grid gap-2">
                    <legend class="text-sm font-extrabold">Método de medición</legend>
                    <div class="grid grid-cols-2 gap-3" role="group" aria-label="Método de medición">
                        <button type="button" wire:click="$set('method', 'gym')" aria-pressed="{{ $method === 'gym' ? 'true' : 'false' }}" class="df-measurement-choice min-h-12 rounded-xl border-2 px-3 py-3 text-sm font-extrabold {{ $method === 'gym' ? 'is-selected border-df-lavender bg-df-lavender/15 text-df-lavender' : 'border-df-border text-df-muted' }}">Máquina</button>
                        <button type="button" wire:click="$set('method', 'weight')" aria-pressed="{{ $method === 'weight' ? 'true' : 'false' }}" class="df-measurement-choice min-h-12 rounded-xl border-2 px-3 py-3 text-sm font-extrabold {{ $method === 'weight' ? 'is-selected border-df-lavender bg-df-lavender/15 text-df-lavender' : 'border-df-border text-df-muted' }}">Por peso</button>
                    </div>
                </fieldset>

                @if ($method === 'gym')
                    <section class="grid gap-5" aria-labelledby="machine-data-title">
                        <div>
                            <p id="machine-data-title" class="text-sm font-extrabold text-df-muted">Lectura de máquina</p>
                            <p class="mt-1 text-sm text-df-muted">Escribe el porcentaje que indicó la máquina.</p>
                        </div>
                        <div class="grid gap-2">
                            <label for="fat-percent" class="text-sm font-extrabold">Grasa corporal</label>
                            <div class="df-measurement-primary-field flex min-w-0 items-center gap-2 rounded-2xl border-2 border-df-border bg-df-background px-4 py-3">
                                <input id="fat-percent" wire:model="fatPercent" inputmode="decimal" autocomplete="off" class="min-w-0 flex-1 bg-transparent text-4xl font-extrabold tabular-nums text-df-ink outline-none" placeholder="23,4" aria-label="Porcentaje de grasa corporal" @error('fatPercent') aria-describedby="fat-percent-error" @enderror>
                                <span class="shrink-0 text-2xl font-extrabold text-df-muted" aria-hidden="true">%</span>
                            </div>
                            @error('fatPercent')<p id="fat-percent-error" role="alert" class="text-sm font-bold text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div class="grid gap-2">
                            <label for="machine-weight" class="text-sm font-extrabold">Peso en la máquina <span class="font-normal text-df-muted">(opcional)</span></label>
                            <div class="grid min-w-0 grid-cols-[minmax(0,1fr)_auto] gap-2">
                                <input id="machine-weight" wire:model.live.debounce.400ms="weight" inputmode="decimal" autocomplete="off" class="df-measurement-control min-w-0 w-full rounded-xl border border-df-border bg-df-background px-4 py-3 text-base" placeholder="180" @error('weight') aria-describedby="machine-weight-error" @enderror>
                                <select wire:model.live="weightUnit" aria-label="Unidad del peso en máquina" class="df-measurement-control max-w-full rounded-xl border border-df-border bg-df-background px-3 py-3 text-base"><option value="lb">lb</option><option value="kg">kg</option></select>
                            </div>
                            @error('weight')<p id="machine-weight-error" role="alert" class="text-sm font-bold text-red-400">{{ $message }}</p>@enderror
                        </div>
                    </section>
                @else
                    <section class="grid gap-5" aria-labelledby="weight-data-title">
                        <div>
                            <p id="weight-data-title" class="text-sm font-extrabold text-df-muted">Estimación por peso</p>
                            <p class="mt-1 text-sm text-df-muted">Usa el peso de hoy para estimar tu composición corporal.</p>
                        </div>
                        <div class="grid gap-2">
                            <label for="weight-value" class="text-sm font-extrabold">Peso corporal</label>
                            <div class="df-measurement-primary-field grid min-w-0 grid-cols-[minmax(0,1fr)_auto] items-center gap-2 rounded-2xl border-2 border-df-border bg-df-background px-4 py-3">
                                <input id="weight-value" wire:model.live.debounce.400ms="weight" inputmode="decimal" autocomplete="off" class="min-w-0 w-full bg-transparent text-4xl font-extrabold tabular-nums text-df-ink outline-none" placeholder="180" aria-label="Peso corporal" @error('weight') aria-describedby="weight-value-error" @enderror>
                                <select wire:model.live="weightUnit" aria-label="Unidad del peso corporal" class="df-measurement-unit rounded-lg border border-df-border bg-df-surface px-3 py-2 text-base font-extrabold"><option value="lb">lb</option><option value="kg">kg</option></select>
                            </div>
                            @error('weight')<p id="weight-value-error" role="alert" class="text-sm font-bold text-red-400">{{ $message }}</p>@enderror
                        </div>
                        <div class="df-measurement-result border-t border-df-border pt-5" aria-live="polite">
                            <p class="text-sm font-extrabold text-df-muted">Grasa corporal estimada</p>
                            @if ($preview === null)
                                <p class="mt-2 text-sm text-df-muted">Completa un peso válido para ver la estimación.</p>
                            @else
                                <p class="mt-1 text-4xl font-extrabold tabular-nums text-df-ink">{{ number_format($preview, 1, '.', '') }}<span class="text-2xl text-df-muted">%</span></p>
                                <p class="mt-1 text-sm font-bold text-df-muted">Resultado orientativo calculado con tu ficha.</p>
                            @endif
                            <details class="mt-4 rounded-xl border border-df-border bg-df-background px-4 py-3">
                                <summary class="cursor-pointer text-sm font-extrabold text-df-lavender">Ver cálculo utilizado</summary>
                                <div class="mt-3 border-t border-df-border pt-3 text-sm leading-6 text-df-muted">
                                    <p class="font-bold text-df-ink">Deurenberg para adultos</p>
                                    <p>Grasa = 1.20 × IMC + 0.23 × edad − 10.8 × sexo − 5.4</p>
                                    <p>Sexo: 1 hombre · 0 mujer</p>
                                    @if ($previewCalculation)
                                        <p class="mt-2">Datos usados: IMC {{ number_format((float) ($previewCalculation['bmi'] ?? 0), 1, '.', '') }} · {{ $previewCalculation['age'] ?? '—' }} años · {{ number_format((float) ($previewCalculation['height_cm'] ?? 0), 1, '.', '') }} cm</p>
                                        <p class="text-xs">Versión: {{ $previewCalculation['formula'] ?? 'deurenberg-1991-v1' }}</p>
                                    @endif
                                </div>
                            </details>
                        </div>
                    </section>
                @endif

                <div class="grid gap-3 border-t border-df-border pt-5">
                    <button type="submit" wire:loading.attr="disabled" wire:target="save" class="df-measurement-submit min-h-14 w-full rounded-xl bg-df-action px-5 py-3 font-extrabold text-df-on-action transition-colors duration-150 hover:bg-df-action-hover disabled:cursor-wait disabled:opacity-60">{{ $editingId ? 'Guardar cambios' : 'Guardar evaluación' }}</button>
                    <span wire:loading wire:target="save" aria-live="polite" class="text-center text-sm font-bold text-df-muted">Guardando…</span>
                    <button type="button" wire:click="close" class="df-measurement-cancel min-h-12 w-full rounded-xl border-2 border-df-border px-4 py-3 text-sm font-extrabold text-df-ink transition-colors duration-150 hover:bg-df-background">Cancelar</button>
                    @if ($editingId)<button type="button" wire:click="requestRemove" class="min-h-12 text-sm font-extrabold text-red-400 underline decoration-red-400/50 underline-offset-4 hover:text-red-300">Eliminar evaluación</button>@endif
                </div>
            </form>
        </div>
    </flux:modal>
</div>

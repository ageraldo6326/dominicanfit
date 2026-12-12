<?php

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[Layout('layouts.dominicanfit')] class extends Component {
    public string $month;

    public function mount(): void
    {
        $this->month = now()->format('Y-m');
    }

    #[On('measurement-changed')]
    public function refreshCalendar(): void
    {
        unset($this->monthMeasurements);
    }

    #[Computed]
    public function monthMeasurements(): array
    {
        $start = CarbonImmutable::createFromFormat('Y-m-d', $this->month.'-01')->startOfMonth();
        return Auth::user()->bodyFatMeasurements()->whereBetween('measured_on', [$start, $start->endOfMonth()])->get()->groupBy(fn ($measurement) => $measurement->measured_on->day)->all();
    }

    public function previousMonth(): void
    {
        $this->month = CarbonImmutable::createFromFormat('Y-m-d', $this->month.'-01')->subMonth()->format('Y-m');
    }

    public function nextMonth(): void
    {
        $next = CarbonImmutable::createFromFormat('Y-m-d', $this->month.'-01')->addMonth();
        if ($next->startOfMonth()->lessThanOrEqualTo(today()->startOfMonth())) {
            $this->month = $next->format('Y-m');
        }
    }

    public function openDate(int $day): void
    {
        $date = CarbonImmutable::createFromFormat('Y-m-d', $this->month.'-'.str_pad((string) $day, 2, '0', STR_PAD_LEFT));
        if ($date->isFuture()) {
            return;
        }
        $measurements = $this->monthMeasurements[$day] ?? collect();
        if ($measurements->count() === 1) {
            $this->dispatch('open-measurement', measurementId: $measurements->first()->id);
            return;
        }
        $this->dispatch('open-measurement', date: $date->toDateString());
    }
}; ?>

<div>
    <div class="df-contenido grid gap-7"><div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-bold text-df-action">Mi progreso</p><h1 class="mt-1 text-3xl font-extrabold">Calendario</h1><p class="mt-2 text-df-muted">Toca un día para ver o registrar una evaluación.</p></div><button type="button" wire:click="$dispatch('open-measurement')" class="rounded-xl bg-df-action px-5 py-3 font-extrabold text-white">+ Nueva evaluación</button></div><section class="rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7"><div class="flex items-center justify-between"><button type="button" wire:click="previousMonth" class="rounded-lg p-2 text-xl text-df-muted hover:bg-df-background" aria-label="Mes anterior">‹</button><h2 class="text-lg font-extrabold">{{ CarbonImmutable::createFromFormat('Y-m', $month)->locale('es')->isoFormat('MMMM YYYY') }}</h2><button type="button" wire:click="nextMonth" class="rounded-lg p-2 text-xl text-df-muted hover:bg-df-background disabled:opacity-30" @disabled(CarbonImmutable::createFromFormat('Y-m', $month)->addMonth()->startOfMonth()->isFuture()) aria-label="Mes siguiente">›</button></div><div class="mt-6 grid grid-cols-7 gap-1 text-center text-xs font-extrabold text-df-muted">@foreach (['L','M','M','J','V','S','D'] as $weekday)<span class="py-2">{{ $weekday }}</span>@endforeach</div><div class="grid grid-cols-7 gap-1">@php $start = CarbonImmutable::createFromFormat('Y-m-d', $month.'-01'); $offset = $start->dayOfWeekIso - 1; $days = $start->daysInMonth; @endphp @for ($blank = 0; $blank < $offset; $blank++)<span></span>@endfor @for ($day = 1; $day <= $days; $day++)@php $date = $start->setDay($day); $dayMeasurements = $this->monthMeasurements[$day] ?? collect(); @endphp<button type="button" wire:click="openDate({{ $day }})" wire:key="day-{{ $month }}-{{ $day }}" @disabled($date->isFuture()) class="flex min-h-16 flex-col items-center justify-center rounded-xl text-sm font-bold hover:bg-df-lavender disabled:cursor-not-allowed disabled:text-df-border {{ $date->isToday() ? 'ring-2 ring-df-action' : '' }}"><span>{{ $day }}</span>@if ($dayMeasurements->count())<span class="mt-1 flex gap-1">@foreach ($dayMeasurements as $measurement)<i class="h-2 w-2 rounded-full {{ $measurement->method === 'gym' ? 'bg-df-gym' : 'bg-df-weight' }}"></i>@endforeach</span>@endif</button>@endfor</div><div class="mt-6 flex flex-wrap gap-5 text-xs font-bold text-df-muted"><span class="flex items-center gap-2"><i class="h-2 w-2 rounded-full bg-df-gym"></i>Máquina</span><span class="flex items-center gap-2"><i class="h-2 w-2 rounded-full bg-df-weight"></i>Por peso</span></div></section></div><livewire:profile-editor /><livewire:measurement-editor />
</div>

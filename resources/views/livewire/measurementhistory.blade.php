<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[Layout('layouts.dominicanfit')] class extends Component {
    #[On('measurement-changed')]
    public function refreshHistory(): void
    {
        unset($this->measurements);
    }

    #[Computed]
    public function measurements(): array
    {
        return Auth::user()->bodyFatMeasurements()->latest('measured_on')->latest('updated_at')->get()->all();
    }
}; ?>

<div>
    <div class="df-contenido grid gap-7"><div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-sm font-bold text-df-action">Mi progreso</p><h1 class="mt-1 text-3xl font-extrabold">Historial</h1><p class="mt-2 text-df-muted">Tus resultados más recientes, mezclados por fecha y con su procedencia.</p></div><button type="button" wire:click="$dispatch('open-measurement')" class="rounded-xl bg-df-action px-5 py-3 font-extrabold text-white">+ Nueva evaluación</button></div><section class="rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7"><div class="flex items-center justify-between gap-3"><h2 class="text-lg font-extrabold">Todas las evaluaciones</h2><div class="flex gap-4 text-xs font-bold text-df-muted"><span class="flex items-center gap-2"><i class="h-2 w-2 rounded-full bg-df-gym"></i>Máquina</span><span class="flex items-center gap-2"><i class="h-2 w-2 rounded-full bg-df-weight"></i>Por peso</span></div></div>@if ($this->measurements)<div class="mt-5 grid divide-y divide-df-border">@foreach ($this->measurements as $measurement)<button type="button" wire:click="$dispatch('open-measurement', { measurementId: {{ $measurement->id }} })" wire:key="history-{{ $measurement->id }}" class="flex items-center justify-between gap-4 py-4 text-left"><span class="flex items-center gap-3"><span class="flex h-10 w-10 items-center justify-center rounded-full {{ $measurement->method === 'gym' ? 'bg-violet-100 text-df-gym' : 'bg-teal-100 text-df-weight' }}">{{ $measurement->method === 'gym' ? 'M' : 'P' }}</span><span><span class="block font-extrabold">{{ $measurement->method_label }}</span><span class="text-sm text-df-muted">{{ $measurement->measured_on->isoFormat('D [de] MMMM [de] YYYY') }}</span></span></span><span class="text-xl font-extrabold">{{ number_format((float) $measurement->fat_percent, 1) }}%</span></button>@endforeach</div>@else<div class="py-14 text-center"><p class="font-extrabold">No hay evaluaciones todavía</p><p class="mt-2 text-sm text-df-muted">Registra una evaluación para verla aquí.</p></div>@endif</section></div><livewire:profile-editor /><livewire:measurement-editor />
</div>

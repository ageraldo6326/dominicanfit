<?php

use App\Models\BodyFatMeasurement;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Volt\Component;

new #[Layout('layouts.dominicanfit')] class extends Component
{
    public string $chartMetric = 'fat';

    public string $chartType = 'line';

    public int $period = 90;

    #[On('measurement-changed')]
    public function refreshMeasurements(): void
    {
        unset($this->latestMeasurement, $this->previousMeasurement, $this->chartMeasurements, $this->recentMeasurements);
    }

    #[On('profile-saved')]
    public function refreshProfile(): void
    {
        unset($this->latestMeasurement, $this->previousMeasurement, $this->chartMeasurements, $this->recentMeasurements);
    }

    #[Computed]
    public function latestMeasurement(): ?BodyFatMeasurement
    {
        return Auth::user()->bodyFatMeasurements()->latest('measured_on')->latest('updated_at')->first();
    }

    #[Computed]
    public function previousMeasurement(): ?BodyFatMeasurement
    {
        $latest = $this->latestMeasurement;

        return $latest ? Auth::user()->bodyFatMeasurements()->where(function ($query) use ($latest) {
            $query->where('measured_on', '<', $latest->measured_on)->orWhere(function ($query) use ($latest) {
                $query->whereDate('measured_on', $latest->measured_on)->where('id', '<', $latest->id);
            });
        })->latest('measured_on')->latest('updated_at')->first() : null;
    }

    #[Computed]
    public function chartMeasurements(): array
    {
        $from = CarbonImmutable::today()->subDays($this->period - 1);
        $query = Auth::user()->bodyFatMeasurements()->whereBetween('measured_on', [$from, CarbonImmutable::today()]);

        if ($this->chartMetric === 'weight') {
            $query->whereNotNull('weight_value');
        }

        return $query->orderBy('measured_on')->orderBy('id')->get()->all();
    }

    #[Computed]
    public function recentMeasurements(): array
    {
        $query = Auth::user()->bodyFatMeasurements();

        if ($this->chartMetric === 'weight') {
            $query->where('method', 'weight')->whereNotNull('weight_value');
        }

        return $query->latest('measured_on')->latest('updated_at')->limit(5)->get()->all();
    }

    public function setChartMetric(string $metric): void
    {
        if (! in_array($metric, ['fat', 'weight'], true)) {
            return;
        }

        $this->chartMetric = $metric;
        unset($this->recentMeasurements, $this->chartMeasurements);
    }

    public function setChartType(string $type): void
    {
        if (in_array($type, ['line', 'bar'], true)) {
            $this->chartType = $type;
        }
    }

    public function openMeasurement(): void
    {
        $this->dispatch('open-measurement');
    }
}; ?>

<div class="df-progreso-page">
    <div class="df-contenido grid gap-7">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold text-df-action">Mi progreso</p>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight md:text-4xl">Progreso</h1>
                <p class="mt-2 text-df-muted">{{ auth()->user()->profile?->display_name ? 'Hola, '.auth()->user()->profile->display_name : 'Datos de ejemplo' }}</p>
            </div>
        </div>

        @if (! $this->latestMeasurement)
            <div class="rounded-[22px] border border-df-border bg-white p-8 text-center shadow-df-panel">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-df-lavender text-3xl text-df-action">＋</div>
                <h2 class="mt-4 text-xl font-extrabold">Aún no tienes evaluaciones</h2>
                <p class="mx-auto mt-2 max-w-md text-df-muted">Registra tu primera evaluación para comenzar a ver tu evolución. Tus datos solo pertenecen a tu cuenta.</p>
                <button type="button" wire:click="openMeasurement" class="mt-5 rounded-xl bg-df-action px-5 py-3 font-extrabold text-white">Registrar primera evaluación</button>
            </div>
        @endif

        @php
            $chartMeasurements = $this->chartMeasurements;
            $chartValues = collect($chartMeasurements)->map(fn (BodyFatMeasurement $measurement): float => (float) ($chartMetric === 'weight' ? $measurement->weight_value : $measurement->fat_percent));
            $chartMinimum = $chartValues->isEmpty() ? 0 : floor($chartValues->min() - 1);
            $chartMaximum = $chartValues->isEmpty() ? 1 : ceil($chartValues->max() + 1);
            $chartRange = max($chartMaximum - $chartMinimum, 1);
            $chartPoints = $chartValues->map(function (float $value, int $index) use ($chartMeasurements, $chartMinimum, $chartRange): array {
                $x = count($chartMeasurements) === 1 ? 314 : 52 + ($index * 524 / (count($chartMeasurements) - 1));
                $y = 142 - (($value - $chartMinimum) / $chartRange * 118);

                return ['x' => $x, 'y' => $y, 'value' => $value, 'measurement' => $chartMeasurements[$index]];
            })->values();
            $chartPath = $chartPoints->map(fn (array $point, int $index): string => ($index === 0 ? 'M' : 'L').number_format($point['x'], 2, '.', '').' '.number_format($point['y'], 2, '.', ''))->implode(' ');
            $chartUnit = $chartMetric === 'weight' ? ($chartMeasurements[0]->weight_unit ?? auth()->user()->profile?->weight_unit ?? 'lb') : '%';
            $chartTitle = $chartMetric === 'weight' ? 'Peso corporal' : 'Grasa corporal';
            $barWidth = min(58, max(16, 480 / max(count($chartMeasurements), 1) - 8));
        @endphp

        <div class="df-progreso">
            <div class="grid gap-5">
                <section class="df-indicador relative isolate overflow-hidden rounded-[22px] p-6 shadow-df-panel sm:p-7">
                    <img src="{{ asset('dominicanfit/'.(auth()->user()->profile?->sex === 'F' ? 'perfil-mujer.webp' : 'perfil-hombre.webp')) }}" alt="" class="pointer-events-none absolute -right-[18%] -top-[5%] -z-10 h-[115%] w-auto max-w-none">
                    <p class="text-sm font-bold text-df-muted">Grasa corporal</p>
                    @if ($this->latestMeasurement)
                        <p class="mt-5 text-6xl font-extrabold tracking-tight">{{ number_format((float) $this->latestMeasurement->fat_percent, 1, '.', '') }}<span class="text-3xl">%</span></p>
                        <p class="mt-2 text-sm font-bold text-df-muted">{{ $this->latestMeasurement->method_label }} · {{ $this->latestMeasurement->measured_on->isoFormat('D MMM YYYY') }}</p>
                    @else
                        <p class="mt-5 text-6xl font-extrabold">—<span class="text-3xl">%</span></p>
                        <p class="mt-2 text-sm font-bold text-df-muted">Sin registros todavía</p>
                    @endif
                </section>
                <section class="rounded-[22px] border border-df-border bg-white p-6 shadow-df-panel">
                    <div class="flex items-center justify-between"><h2 class="text-lg font-extrabold">Calendario</h2><a href="{{ route('calendario') }}" wire:navigate class="text-sm font-bold text-df-action">Ver calendario</a></div>
                    <p class="mt-4 text-sm text-df-muted">Consulta tus evaluaciones por fecha y método.</p>
                </section>
            </div>

            <div class="grid gap-5">
                <section class="rounded-[22px] border border-df-border bg-white p-6 shadow-df-panel">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div><h2 class="text-lg font-extrabold">Evolución</h2><p class="mt-1 text-sm text-df-muted">Compara tus registros con claridad.</p></div>
                        <button type="button" wire:click="openMeasurement" class="min-h-14 rounded-xl bg-df-action px-4 py-3 text-sm font-extrabold text-df-on-action shadow-sm hover:bg-df-action-hover">+ Nueva evaluación</button>
                        <div class="flex gap-1 rounded-xl bg-df-background p-1" aria-label="Período del gráfico">
                            @foreach ([30 => '1M', 90 => '3M', 180 => '6M', 365 => '1A'] as $days => $label)
                                <button type="button" wire:click="$set('period', {{ $days }})" class="rounded-lg px-3 py-2 text-xs font-extrabold {{ $period === $days ? 'bg-white text-df-action shadow-sm' : 'text-df-muted' }}" aria-pressed="{{ $period === $days ? 'true' : 'false' }}">{{ $label }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        <div class="flex gap-1 rounded-xl bg-df-background p-1" aria-label="Métrica del gráfico">
                            <button type="button" wire:click="setChartMetric('fat')" class="flex-1 rounded-lg px-3 py-2 text-xs font-extrabold {{ $chartMetric === 'fat' ? 'bg-white text-df-action shadow-sm' : 'text-df-muted' }}" aria-pressed="{{ $chartMetric === 'fat' ? 'true' : 'false' }}">Grasa corporal</button>
                            <button type="button" wire:click="setChartMetric('weight')" class="flex-1 rounded-lg px-3 py-2 text-xs font-extrabold {{ $chartMetric === 'weight' ? 'bg-white text-df-weight shadow-sm' : 'text-df-muted' }}" aria-pressed="{{ $chartMetric === 'weight' ? 'true' : 'false' }}">Peso</button>
                        </div>
                        <div class="flex gap-1 rounded-xl bg-df-background p-1" aria-label="Tipo de gráfico">
                            <button type="button" wire:click="setChartType('line')" class="flex-1 rounded-lg px-3 py-2 text-xs font-extrabold {{ $chartType === 'line' ? 'bg-white text-df-action shadow-sm' : 'text-df-muted' }}" aria-pressed="{{ $chartType === 'line' ? 'true' : 'false' }}">Línea</button>
                            <button type="button" wire:click="setChartType('bar')" class="flex-1 rounded-lg px-3 py-2 text-xs font-extrabold {{ $chartType === 'bar' ? 'bg-white text-df-action shadow-sm' : 'text-df-muted' }}" aria-pressed="{{ $chartType === 'bar' ? 'true' : 'false' }}">Barras</button>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-3 text-sm font-bold text-df-muted">
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-df-gym"></span>Máquina</span>
                        <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-df-weight"></span>Por peso</span>
                        <span class="ml-auto text-df-muted">{{ $chartTitle }} · {{ $chartUnit }}</span>
                    </div>

                    <div wire:key="evolution-chart-{{ $chartMetric }}-{{ $chartType }}-{{ $period }}" class="mt-4 rounded-2xl bg-df-background p-3 sm:p-5">
                        @if ($chartPoints->isEmpty())
                            <div class="flex h-56 items-center justify-center text-center text-sm text-df-muted">No hay registros de {{ strtolower($chartTitle) }} para este período.</div>
                        @else
                            <svg viewBox="0 0 628 180" class="df-chart df-chart-{{ $chartMetric }} h-56 w-full overflow-visible" role="img" aria-label="Gráfico de {{ strtolower($chartTitle) }} en {{ $chartType === 'line' ? 'línea' : 'barras' }}">
                                <line x1="52" y1="24" x2="576" y2="24" stroke="#e7e8f0" stroke-dasharray="4 5" />
                                <line x1="52" y1="83" x2="576" y2="83" stroke="#e7e8f0" stroke-dasharray="4 5" />
                                <line x1="52" y1="142" x2="576" y2="142" stroke="#dfe1ec" />
                                <text class="df-chart-axis" x="0" y="30" font-size="17">{{ number_format($chartMaximum, 1) }}</text>
                                <text class="df-chart-axis" x="0" y="148" font-size="17">{{ number_format($chartMinimum, 1) }}</text>
                                @if ($chartType === 'bar')
                                    @foreach ($chartPoints as $index => $point)
                                        <rect x="{{ $point['x'] - $barWidth / 2 }}" y="{{ $point['y'] }}" width="{{ $barWidth }}" height="{{ 142 - $point['y'] }}" rx="6" fill="{{ $chartMetric === 'fat' && $point['measurement']->method === 'weight' ? 'var(--df-chart-weight-series)' : 'var(--df-chart-series)' }}" opacity=".88"><title>{{ $point['measurement']->measured_on->isoFormat('D MMM') }}: {{ number_format($point['value'], 1) }} {{ $chartUnit }} · {{ $point['measurement']->method_label }}</title></rect>
                                        @if (count($chartPoints) <= 12 || $index === 0 || $index === $chartPoints->count() - 1 || $index === (int) floor(($chartPoints->count() - 1) / 2))
                                            <text class="df-chart-label" x="{{ $point['x'] }}" y="{{ max(20, $point['y'] - 9) }}" text-anchor="middle" font-size="16" font-weight="700">{{ number_format($point['value'], 1) }} {{ $chartUnit }}</text>
                                        @endif
                                    @endforeach
                                @else
                                    <path d="{{ $chartPath }}" fill="none" stroke="var(--df-chart-series)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                    @foreach ($chartPoints as $index => $point)
                                        <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5" fill="var(--df-chart-point)" stroke="{{ $chartMetric === 'fat' && $point['measurement']->method === 'weight' ? 'var(--df-chart-weight-series)' : 'var(--df-chart-series)' }}" stroke-width="3"><title>{{ $point['measurement']->measured_on->isoFormat('D MMM') }}: {{ number_format($point['value'], 1) }} {{ $chartUnit }} · {{ $point['measurement']->method_label }}</title></circle>
                                        @if (count($chartPoints) <= 12 || $index === 0 || $index === $chartPoints->count() - 1 || $index === (int) floor(($chartPoints->count() - 1) / 2))
                                            <text class="df-chart-label" x="{{ $point['x'] }}" y="{{ max(20, $point['y'] - 12) }}" text-anchor="middle" font-size="16" font-weight="700">{{ number_format($point['value'], 1) }} {{ $chartUnit }}</text>
                                        @endif
                                    @endforeach
                                @endif
                                @foreach ($chartPoints as $index => $point)
                                    @if ($index === 0 || $index === $chartPoints->count() - 1 || ($chartPoints->count() > 2 && $index === (int) floor(($chartPoints->count() - 1) / 2)))
                                        <text class="df-chart-axis" x="{{ $point['x'] }}" y="170" text-anchor="middle" font-size="17">{{ $point['measurement']->measured_on->isoFormat('D MMM') }}</text>
                                    @endif
                                @endforeach
                            </svg>
                        @endif
                    </div>
                </section>

                <section class="rounded-[22px] border border-df-border bg-white p-6 shadow-df-panel">
                    <div class="flex items-center justify-between"><h2 class="text-lg font-extrabold">Últimas evaluaciones</h2><a href="{{ route('historial') }}" wire:navigate class="text-sm font-bold text-df-action">Ver historial</a></div>
                    @if ($this->recentMeasurements)
                        <div class="mt-4 grid divide-y divide-df-border">
                            @foreach ($this->recentMeasurements as $measurement)
                                <button type="button" wire:click="$dispatch('open-measurement', { measurementId: {{ $measurement->id }} })" wire:key="measurement-{{ $measurement->id }}" class="flex items-center justify-between gap-3 py-3 text-left"><span><span class="block text-sm font-extrabold">{{ $chartMetric === 'weight' ? 'Peso corporal' : $measurement->method_label }}</span><span class="text-xs text-df-muted">{{ $measurement->measured_on->isoFormat('D MMM YYYY') }}</span></span><span class="text-lg font-extrabold">{{ $chartMetric === 'weight' ? number_format((float) $measurement->weight_value, 1).' '.($measurement->weight_unit ?? 'lb') : number_format((float) $measurement->fat_percent, 1).'%' }}</span></button>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 text-sm text-df-muted">Tus evaluaciones aparecerán aquí.</p>
                    @endif
                </section>
            </div>
        </div>
    </div>
    <livewire:profileeditor />
    <livewire:measurementeditor />
</div>

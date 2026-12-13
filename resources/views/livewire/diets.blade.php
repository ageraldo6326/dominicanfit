<div class="df-diet-page mx-auto grid w-full max-w-6xl gap-6 px-4 pb-8 sm:px-6 lg:px-8">
    <header class="grid gap-4 sm:flex sm:items-end sm:justify-between">
        <div class="min-w-0">
            <p class="text-sm font-extrabold uppercase tracking-[.16em] text-df-action">Alimentación dominicana</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Mi dieta</h1>
            <p class="mt-2 max-w-2xl text-base leading-6 text-df-muted">Consulta lo que corresponde a tu ciclo y prepara el día con alimentos que consigues en República Dominicana.</p>
        </div>
        @if($goalCode && $plan)
            <div class="df-diet-goal-chip rounded-2xl border border-df-lavender/50 bg-df-surface px-4 py-3 sm:max-w-xs">
                <p class="text-xs font-extrabold uppercase tracking-[.14em] text-df-muted">Objetivo actual</p>
                <p class="mt-1 font-extrabold text-df-ink">{{ $plan['label'] }}</p>
            </div>
        @endif
    </header>

    @if(session('df_diet_saved'))
        <p role="status" class="df-diet-alert border border-df-action/40 bg-df-action/10 text-df-ink">{{ session('df_diet_saved') }}</p>
    @endif
    @if($errors->any())
        <div role="alert" class="df-diet-alert border border-rose-400/50 bg-rose-950/30 text-rose-100">
            @foreach($errors->all() as $message)<p>{{ $message }}</p>@endforeach
        </div>
    @endif

    <section class="df-diet-section grid gap-5" aria-labelledby="goal-title">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-extrabold text-df-action">Paso 1</p>
                <h2 id="goal-title" class="mt-1 text-2xl font-extrabold tracking-tight">{{ $goalCode ? 'Tu objetivo' : '¿Cuál es tu objetivo principal?' }}</h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-df-muted">Elige la prioridad que mejor representa lo que buscas. No se deduce de tus medidas ni de tu rutina.</p>
            </div>
            @if($goalCode)<span class="hidden rounded-full border border-df-lavender/60 px-3 py-2 text-xs font-extrabold text-df-lavender sm:inline-flex">Seleccionado</span>@endif
        </div>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3" role="group" aria-label="Objetivos disponibles">
            @foreach($options as $option)
                <button type="button" wire:click="chooseGoal('{{ $option['code'] }}')" wire:loading.attr="disabled" wire:target="chooseGoal('{{ $option['code'] }}')" aria-pressed="{{ $goalCode === $option['code'] ? 'true' : 'false' }}" class="df-diet-goal-option min-h-20 rounded-2xl border p-4 text-left transition duration-200 active:scale-[.99] {{ $goalCode === $option['code'] ? 'border-df-lavender bg-df-lavender/15 text-df-ink' : 'border-df-border bg-df-background text-df-ink hover:border-df-lavender/70' }}">
                    <span class="flex items-start justify-between gap-3"><span class="font-extrabold">{{ $option['label'] }}</span>@if($goalCode === $option['code'])<span class="text-df-lavender" aria-hidden="true">✓</span>@endif</span>
                    <span class="mt-2 block text-sm leading-5 text-df-muted">{{ $option['description'] }}</span>
                </button>
            @endforeach
        </div>
    </section>

    @if(! $routine)
        <section class="df-diet-section border-amber-300/50 bg-amber-950/25" aria-labelledby="routine-needed-title">
            <p class="text-sm font-extrabold uppercase tracking-[.12em] text-amber-200">Falta un vínculo</p>
            <h2 id="routine-needed-title" class="mt-1 text-xl font-extrabold">Asigna una rutina para iniciar tu dieta</h2>
            <p class="mt-2 text-sm leading-6 text-df-muted">La dieta necesita una fecha real de inicio. Primero configura al menos una sesión en Mis rutinas.</p>
            <a href="{{ route('routines.index') }}" class="df-diet-secondary-action mt-4 inline-flex min-h-12 items-center justify-center rounded-xl border border-df-lavender px-4 py-3 text-sm font-extrabold text-df-lavender" wire:navigate>Ir a Mis rutinas</a>
        </section>
    @else
        <section class="df-diet-program grid gap-3" aria-labelledby="program-title">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-extrabold text-df-action">Programa vinculado</p>
                    <h2 id="program-title" class="mt-1 text-xl font-extrabold">{{ $routine->name }}</h2>
                </div>
                <span class="rounded-full border px-3 py-2 text-xs font-extrabold {{ $programStatus === 'vigente' ? 'border-df-action/50 text-df-action' : 'border-df-border text-df-muted' }}">{{ ucfirst($programStatus) }}</span>
            </div>
            @if($startDate)
                <p class="text-sm text-df-muted">Inicio real: <strong class="text-df-ink">{{ date('d/m/Y', strtotime($startDate)) }}</strong></p>
            @else
                <div class="grid gap-2 sm:max-w-sm"><label for="diet-start-date" class="text-sm font-extrabold">¿Cuándo comenzó tu plan?</label><input id="diet-start-date" type="date" wire:model="startDate" class="df-diet-control min-h-12 rounded-xl border border-df-border bg-df-background px-4 py-3 text-base text-df-ink"></div>
            @endif
            @if($programStatus === 'programada' && $startDate)<p class="text-sm font-bold text-amber-200">Empieza el {{ date('d/m/Y', strtotime($startDate)) }}. Esta es una vista previa del Día 1.</p>@elseif($programStatus === 'finalizada')<p class="text-sm font-bold text-df-muted">El programa terminó. Puedes consultar su último ciclo sin modificarlo.</p>@endif
        </section>
    @endif

    @if($plan && $routine)
        @php($meals = ['breakfast' => 'Desayuno', 'lunch' => 'Almuerzo', 'snack' => 'Merienda opcional', 'dinner' => 'Cena'])
        <section class="df-diet-section grid gap-5" aria-labelledby="daily-diet-title">
            <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_minmax(20rem,25rem)] lg:items-end">
                <div>
                    <p class="text-sm font-extrabold uppercase tracking-[.14em] text-df-action">{{ $plan['label'] }}</p>
                    <h2 id="daily-diet-title" class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Día {{ $selectedDay }} de 7</h2>
                    <p class="mt-2 text-sm text-df-muted">{{ $selectedDate ? 'Consulta del '.$selectedDate : 'Consulta el ciclo de siete días' }} @if($selectedDay === $currentDay && $programStatus === 'vigente')<span class="font-extrabold text-df-action">· Hoy</span>@endif</p>
                </div>
                @if($selectedDay !== $currentDay && $programStatus === 'vigente')
                    <button type="button" wire:click="today" class="df-diet-secondary-action min-h-12 rounded-xl border border-df-lavender px-4 py-3 text-sm font-extrabold text-df-lavender">Volver a hoy</button>
                @endif
            </div>

            <div class="df-diet-day-picker grid grid-cols-4 gap-2 sm:grid-cols-7" role="tablist" aria-label="Días de la dieta">
                @for($dayNumber = 1; $dayNumber <= 7; $dayNumber++)
                    <button type="button" wire:click="selectDay({{ $dayNumber }})" aria-pressed="{{ $selectedDay === $dayNumber ? 'true' : 'false' }}" class="df-diet-day min-h-16 rounded-xl border px-2 py-3 text-center text-sm font-extrabold transition duration-200 {{ $selectedDay === $dayNumber ? 'border-df-lavender bg-df-lavender/15 text-df-lavender' : 'border-df-border bg-df-background text-df-muted hover:border-df-lavender/70' }}"><span class="block">Día {{ $dayNumber }}</span>@if($dayNumber === $currentDay && $programStatus === 'vigente')<span class="mt-1 block text-[11px] font-extrabold text-df-action">Hoy</span>@elseif($dayNumber < $currentDay && $programStatus === 'vigente')<span class="mt-1 block text-[11px] font-medium text-df-muted">Anterior</span>@else<span class="mt-1 block text-[11px] font-medium text-df-muted">{{ $programStatus === 'programada' ? 'Próximo' : 'Ciclo' }}</span>@endif</button>
                @endfor
            </div>

            @if($dailyEstimate['available'])
                <aside class="rounded-2xl border border-df-lavender/40 bg-df-lavender/10 p-4" aria-label="Referencia diaria de energía"><p class="font-extrabold text-df-ink">Referencia diaria aproximada: {{ number_format($dailyEstimate['minimum']) }}–{{ number_format($dailyEstimate['maximum']) }} kcal</p><p class="mt-1 text-sm leading-5 text-df-muted">Basada en tu último peso reportado ({{ number_format($dailyEstimate['weight_display'], 1) }} {{ $dailyEstimate['weight_unit'] }}, {{ date('d/m/Y', strtotime($dailyEstimate['measured_on'])) }}). No es una meta clínica.</p></aside>
            @else
                <p class="rounded-2xl border border-df-border bg-df-background p-4 text-sm leading-6 text-df-muted">{{ $dailyEstimate['basis'] }} Completa tu perfil y registra un peso si quieres consultar esta referencia.</p>
            @endif

            <div class="grid gap-0 divide-y divide-df-border" aria-label="Comidas del Día {{ $selectedDay }}">
                @foreach($meals as $mealType => $mealLabel)
                    @if(isset($day[$mealType]))
                        <article class="df-diet-meal grid gap-3 py-5 first:pt-1 last:pb-1">
                            <div class="flex items-start justify-between gap-4"><div><p class="text-xs font-extrabold uppercase tracking-[.14em] text-df-action">{{ $mealLabel }}</p><p class="mt-2 text-lg font-extrabold leading-7 text-df-ink">{{ $day[$mealType] }}</p></div><span class="shrink-0 rounded-full border border-df-border px-2 py-1 text-xs font-bold text-df-muted">{{ $mealCalories[$mealType]['label'] ?? 'Porción' }}</span></div>
                        </article>
                    @endif
                @endforeach
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <details class="df-diet-disclosure rounded-2xl border border-df-border bg-df-background p-4"><summary class="min-h-12 cursor-pointer py-3 font-extrabold">Cómo servir las comidas</summary><ul class="grid gap-3 border-t border-df-border pt-3 text-sm leading-6 text-df-muted">@foreach($guide as $line)<li>{{ $line }}</li>@endforeach</ul></details>
                <details class="df-diet-disclosure rounded-2xl border border-df-border bg-df-background p-4"><summary class="min-h-12 cursor-pointer py-3 font-extrabold">Opciones si no lo consigo</summary><div class="grid gap-3 border-t border-df-border pt-3 text-sm leading-6 text-df-muted">@foreach($swaps as $swap)<p><strong class="text-df-ink">{{ $swap['group'] }}:</strong> {{ $swap['text'] }}</p>@endforeach</div></details>
            </div>

            <aside class="rounded-2xl border border-amber-300/40 bg-amber-950/25 p-4 text-sm leading-6 text-amber-100"><strong class="text-amber-200">Aviso:</strong> {{ $notice }}</aside>
            <aside class="rounded-2xl border border-df-lavender/40 bg-df-lavender/10 p-4 text-sm leading-6 text-df-muted"><strong class="text-df-ink">Consejo para este objetivo:</strong> {{ $plan['tip'] }}</aside>

            @if($programStatus !== 'finalizada')
                <button type="button" wire:click="save" wire:loading.attr="disabled" wire:target="save" class="df-diet-primary min-h-14 rounded-xl bg-df-action px-5 py-4 text-base font-extrabold text-df-on-action transition duration-200 hover:bg-df-action-hover disabled:cursor-wait disabled:opacity-60"><span wire:loading.remove wire:target="save">{{ $current?->goal_code === $goalCode ? 'Guardar mi dieta' : 'Reemplazar mi dieta' }}</span><span wire:loading wire:target="save">Guardando…</span></button>
            @endif
        </section>
    @endif
</div>

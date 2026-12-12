<div class="df-contenido grid gap-6 pb-8">
    <div>
        <p class="text-sm font-bold text-df-action">Alimentación</p>
        <h1 class="mt-1 text-3xl font-extrabold">Mi dieta</h1>
        <p class="mt-2 text-df-muted">Una propuesta dominicana para acompañar tu programa.</p>
    </div>

    @if(session('df_diet_saved'))<p role="status" class="rounded-xl bg-teal-50 p-3 text-sm text-teal-900">{{ session('df_diet_saved') }}</p>@endif
    @if($errors->any())<div role="alert" class="rounded-xl bg-rose-50 p-3 text-sm text-rose-900">@foreach($errors->all() as $message)<p>{{ $message }}</p>@endforeach</div>@endif

    <section class="grid gap-4 rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7" aria-labelledby="goal-title">
        <div><h2 id="goal-title" class="text-xl font-extrabold">{{ $goalCode ? 'Tu objetivo' : '¿Cuál es tu objetivo principal?' }}</h2><p class="mt-1 text-sm text-df-muted">Elige la opción que mejor representa lo que buscas. No se deduce de tus medidas.</p></div>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($options as $option)
                <button type="button" wire:click="chooseGoal('{{ $option['code'] }}')" aria-pressed="{{ $goalCode === $option['code'] ? 'true' : 'false' }}" class="rounded-2xl border-2 p-4 text-left transition active:scale-[.98] {{ $goalCode === $option['code'] ? 'border-df-action bg-df-lavender' : 'border-df-border bg-white' }}">
                    <span class="font-extrabold">{{ $option['label'] }}</span><span class="mt-1 block text-sm text-df-muted">{{ $option['description'] }}</span>
                </button>
            @endforeach
        </div>
    </section>

    @if(! $routine)
        <section class="rounded-[22px] border border-amber-200 bg-amber-50 p-5 text-sm text-amber-950"><p class="font-extrabold">Asigna una rutina para vincular tu dieta.</p><a href="{{ route('routines.index') }}" class="mt-2 inline-block font-bold text-df-action" wire:navigate>Ir a Mis rutinas</a></section>
    @else
        <section class="grid gap-2 rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7"><p class="text-sm font-bold text-df-action">Programa vinculado</p><p class="font-extrabold">{{ $routine->name }}</p>@if($startDate)<p class="text-sm text-df-muted">Inició el {{ date('d/m/Y', strtotime($startDate)) }}</p>@else<div><label for="diet-start-date" class="text-sm font-bold">¿Cuándo comenzó tu plan de entrenamiento?</label><input id="diet-start-date" type="date" wire:model="startDate" class="mt-2 rounded-xl border-df-border bg-df-background px-4 py-3 text-base"></div>@endif @if($programStatus === 'programada' && $startDate)<p class="text-sm font-bold text-amber-700">Empieza el {{ date('d/m/Y', strtotime($startDate)) }}.</p>@elseif($programStatus === 'finalizada')<p class="text-sm font-bold text-slate-600">Este programa finalizó. Puedes consultar su último ciclo.</p>@endif</section>
    @endif

    @if($plan && $routine)
        <section class="grid gap-4 rounded-[22px] border border-df-border bg-white p-5 shadow-df-panel sm:p-7">
            <div class="flex flex-wrap items-end justify-between gap-3"><div><p class="text-sm font-bold text-df-action">{{ $plan['label'] }}</p><h2 class="text-2xl font-extrabold">Día {{ $selectedDay }} de 7 <span class="text-base text-df-muted">· {{ $selectedDate }}</span> @if($selectedDay === $currentDay && $programStatus === 'vigente')<span class="text-base text-df-action">· Hoy</span>@endif</h2></div>@if($selectedDay !== $currentDay)<button type="button" wire:click="today" class="rounded-xl bg-df-lavender px-3 py-2 text-sm font-bold text-df-action">Volver a hoy</button>@endif</div>
            <div class="grid grid-cols-4 gap-2 sm:grid-cols-7" role="tablist" aria-label="Días de la dieta">@for($dayNumber = 1; $dayNumber <= 7; $dayNumber++)<button type="button" wire:click="selectDay({{ $dayNumber }})" aria-pressed="{{ $selectedDay === $dayNumber ? 'true' : 'false' }}" class="rounded-xl border px-2 py-3 text-sm font-bold {{ $selectedDay === $dayNumber ? 'border-df-action bg-df-action text-white' : 'border-df-border bg-white text-df-ink' }}">Día {{ $dayNumber }} @if($dayNumber === $currentDay && $programStatus === 'vigente')<span class="block text-[10px] font-normal">Hoy</span>@endif</button>@endfor</div>
            @if($dailyEstimate['available'])<aside class="rounded-2xl bg-df-lavender p-4" aria-label="Estimación diaria de energía"><p class="font-extrabold">Referencia diaria aproximada: {{ number_format($dailyEstimate['minimum']) }}–{{ number_format($dailyEstimate['maximum']) }} kcal</p><p class="mt-1 text-sm text-df-muted">Calculada con tu último peso reportado ({{ number_format($dailyEstimate['weight_display'], 1) }} {{ $dailyEstimate['weight_unit'] }}, {{ date('d/m/Y', strtotime($dailyEstimate['measured_on'])) }}) y tu objetivo. No es una meta clínica.</p></aside>@else<p class="rounded-2xl bg-slate-100 p-4 text-sm text-df-muted">{{ $dailyEstimate['basis'] }} Puedes completar tu perfil y registrar un peso para ver una referencia diaria.</p>@endif
            <div class="grid gap-3 sm:grid-cols-2"><article class="rounded-2xl bg-df-background p-4"><p class="text-xs font-bold uppercase text-df-muted">Desayuno · {{ $mealCalories['breakfast']['label'] }}</p><p class="mt-2 font-bold">{{ $day['breakfast'] }}</p></article><article class="rounded-2xl bg-df-background p-4"><p class="text-xs font-bold uppercase text-df-muted">Almuerzo · {{ $mealCalories['lunch']['label'] }}</p><p class="mt-2 font-bold">{{ $day['lunch'] }}</p></article><article class="rounded-2xl bg-df-background p-4"><p class="text-xs font-bold uppercase text-df-muted">Merienda opcional · {{ $mealCalories['snack']['label'] }}</p><p class="mt-2 font-bold">{{ $day['snack'] }}</p></article><article class="rounded-2xl bg-df-background p-4"><p class="text-xs font-bold uppercase text-df-muted">Cena · {{ $mealCalories['dinner']['label'] }}</p><p class="mt-2 font-bold">{{ $day['dinner'] }}</p></article></div>
            <details class="rounded-2xl border border-df-border p-4"><summary class="cursor-pointer font-extrabold">Cómo servir las comidas</summary><ul class="mt-3 grid gap-2 text-sm text-df-muted">@foreach($guide as $line)<li>{{ $line }}</li>@endforeach</ul></details>
            <details class="rounded-2xl border border-df-border p-4"><summary class="cursor-pointer font-extrabold">Opciones si no lo consigo</summary><div class="mt-3 grid gap-3 text-sm">@foreach($swaps as $swap)<p><strong>{{ $swap['group'] }}:</strong> {{ $swap['text'] }}</p>@endforeach</div></details>
            <p class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-950"><strong>Aviso:</strong> {{ $notice }}</p>
            <p class="rounded-2xl bg-df-lavender p-4 text-sm"><strong>Consejo:</strong> {{ $plan['tip'] }}</p>
            @if($programStatus !== 'finalizada')<button type="button" wire:click="save" wire:loading.attr="disabled" class="rounded-xl bg-df-action px-5 py-3 font-extrabold text-white disabled:opacity-60">Guardar mi dieta</button>@endif
        </section>
    @endif

    @if($showGoalChange)<div class="fixed inset-0 z-40 grid place-items-center bg-slate-950/40 p-4"><div role="dialog" aria-modal="true" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl"><h2 class="text-xl font-extrabold">¿Reemplazar tu dieta?</h2><p class="mt-2 text-sm text-df-muted">Tu menú vigente se conservará como anterior y el inicio del programa no cambiará.</p><div class="mt-5 flex justify-end gap-3"><button type="button" wire:click="cancelGoalChange" class="rounded-xl px-4 py-2 font-bold text-df-muted">Cancelar</button><button type="button" wire:click="confirmGoalChange" class="rounded-xl bg-df-action px-4 py-2 font-bold text-white">Continuar</button></div></div></div>@endif
</div>

<div class="df-hoy-page w-full">
    <div class="df-contenido grid gap-6">
        <header class="flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.18em] text-df-action">Hoy</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Hola, {{ $displayName }}</h1>
                <p class="mt-2 text-sm text-df-muted">{{ Illuminate\Support\Str::ucfirst($today->locale('es')->isoFormat('dddd, D [de] MMMM')) }}</p>
            </div>
            <span class="hidden rounded-full border border-df-border px-3 py-1 text-xs font-bold text-df-muted sm:inline-flex">Zona horaria local</span>
        </header>

        @if ($profileIncomplete)
            <section class="rounded-[22px] border-2 border-df-action/30 bg-df-background p-5 shadow-df-panel sm:p-6" aria-labelledby="complete-profile-title">
                <p class="text-sm font-bold text-df-action">Un paso opcional</p>
                <h2 id="complete-profile-title" class="mt-1 text-xl font-extrabold">Completa tu perfil</h2>
                <p class="mt-1 max-w-2xl text-sm text-df-muted">Agrega tus datos físicos para personalizar tus rutinas y las estimaciones de progreso.</p>
                <a href="{{ route('settings.profile') }}" wire:navigate class="mt-4 inline-flex min-h-12 items-center justify-center rounded-xl bg-df-action px-5 py-3 font-extrabold text-df-on-action">Completar perfil</a>
            </section>
        @endif

        @if (! $routine && ! $usesWeeklyAssignments)
            <section class="rounded-[28px] border border-df-border bg-white p-6 shadow-df-panel sm:p-8">
                <p class="text-sm font-bold text-df-action">Tu siguiente paso</p>
                <h2 class="mt-2 text-2xl font-extrabold">Todavía no tienes un plan</h2>
                <p class="mt-2 max-w-xl text-df-muted">Crea o consulta una rutina para organizar tus entrenamientos y ver aquí el día que corresponde.</p>
                <a href="{{ route('routines.index') }}" wire:navigate class="mt-6 inline-flex min-h-12 items-center justify-center rounded-xl bg-df-action px-5 py-3 font-extrabold text-df-on-action">Ver mis rutinas</a>
            </section>
        @elseif ($state['status'] === 'unplanned')
            <section class="rounded-[28px] border border-df-border bg-white p-6 shadow-df-panel sm:p-8">
                <p class="text-sm font-bold text-df-action">{{ ucfirst($dayLabel) }} sin planificar</p>
                <h2 class="mt-2 text-2xl font-extrabold">Aún no has elegido una rutina o un descanso para hoy</h2>
                <a href="{{ route('routines.index') }}" wire:navigate class="mt-6 inline-flex min-h-12 items-center justify-center rounded-xl border border-df-action px-5 py-3 font-extrabold text-df-action">Ver mis rutinas</a>
            </section>
        @elseif ($explicitRest)
            <section class="rounded-[28px] border border-df-border bg-white p-6 shadow-df-panel sm:p-8">
                <p class="text-sm font-bold text-df-action">{{ ucfirst($dayLabel) }}</p>
                <h2 class="mt-2 text-2xl font-extrabold">Hoy toca descanso</h2>
                <p class="mt-2 text-df-muted">Marcaste el {{ strtolower($dayLabel) }} como día de descanso.</p>
                <a href="{{ route('routines.index') }}" wire:navigate class="mt-6 inline-flex min-h-12 items-center justify-center rounded-xl border border-df-action px-5 py-3 font-extrabold text-df-action">Ver plan semanal</a>
            </section>
        @elseif (! $state)
            <section class="rounded-[28px] border border-df-border bg-white p-6 shadow-df-panel sm:p-8">
                <p class="text-sm font-bold text-df-action">{{ $routine->name }}</p>
                <h2 class="mt-2 text-2xl font-extrabold">Rutina pendiente de fecha</h2>
                <p class="mt-2 text-df-muted">La rutina existe, pero todavía no tiene una fecha de inicio válida.</p>
                <a href="{{ route('routines.index') }}" wire:navigate class="mt-6 inline-flex min-h-12 items-center justify-center rounded-xl bg-df-action px-5 py-3 font-extrabold text-df-on-action">Ver rutina</a>
            </section>
        @elseif ($state['status'] === 'programada')
            <section class="rounded-[28px] border border-df-border bg-white p-6 shadow-df-panel sm:p-8">
                <p class="text-sm font-bold text-df-action">Próximamente</p>
                <h2 class="mt-2 text-2xl font-extrabold">Tu programa empieza el {{ $routine->start_date->locale('es')->isoFormat('D MMM[.] YYYY') }}</h2>
                <p class="mt-2 text-df-muted">Puedes consultar la rutina ahora y comenzar cuando llegue la fecha.</p>
                <a href="{{ route('routines.index') }}" wire:navigate class="mt-6 inline-flex min-h-12 items-center justify-center rounded-xl bg-df-action px-5 py-3 font-extrabold text-df-on-action">Ver rutina</a>
            </section>
        @elseif ($state['status'] === 'finalizada')
            <section class="rounded-[28px] border border-df-border bg-white p-6 shadow-df-panel sm:p-8">
                <p class="text-sm font-bold text-df-action">Programa finalizado</p>
                <h2 class="mt-2 text-2xl font-extrabold">Tu rutina necesita una nueva programación</h2>
                <p class="mt-2 text-df-muted">Conservamos tu historial para que puedas revisarlo desde rutinas.</p>
                <a href="{{ route('routines.index') }}" wire:navigate class="mt-6 inline-flex min-h-12 items-center justify-center rounded-xl bg-df-action px-5 py-3 font-extrabold text-df-on-action">Ver rutina</a>
            </section>
        @elseif ($state['status'] === 'inconsistent' || ! $day)
            <section class="rounded-[28px] border border-df-border bg-white p-6 shadow-df-panel sm:p-8">
                <p class="text-sm font-bold text-df-action">{{ ucfirst($dayLabel) }}</p>
                <h2 class="mt-2 text-2xl font-extrabold">No pudimos cargar la sesión de hoy</h2>
                <p class="mt-2 text-df-muted">Revisa tu plan semanal para confirmar la asignación de este día.</p>
                <a href="{{ route('routines.index') }}" wire:navigate class="mt-6 inline-flex min-h-12 items-center justify-center rounded-xl border border-df-action px-5 py-3 font-extrabold text-df-action">Ver rutina</a>
            </section>
        @elseif (! $day->is_rest && $day->exercises->isEmpty())
            <section class="rounded-[28px] border border-df-border bg-white p-6 shadow-df-panel sm:p-8">
                <p class="text-sm font-bold text-df-action">{{ ucfirst($dayLabel) }}</p>
                <h2 class="mt-2 text-2xl font-extrabold">Rutina sin ejercicios</h2>
                <p class="mt-2 text-df-muted">La rutina del {{ strtolower($dayLabel) }} todavía no tiene ejercicios.</p>
                <a href="{{ route('routines.index') }}" wire:navigate class="mt-6 inline-flex min-h-12 items-center justify-center rounded-xl border border-df-action px-5 py-3 font-extrabold text-df-action">Ver mis rutinas</a>
            </section>
        @elseif ($day->is_rest)
            <section class="rounded-[28px] border border-df-border bg-white p-6 shadow-df-panel sm:p-8">
                <p class="text-sm font-bold text-df-action">{{ ucfirst($dayLabel) }}</p>
                <h2 class="mt-2 text-2xl font-extrabold">Hoy toca descanso</h2>
                <p class="mt-2 text-df-muted">Marcaste el {{ strtolower($dayLabel) }} como día de descanso.</p>
                <a href="{{ route('routines.index') }}" wire:navigate class="mt-6 inline-flex min-h-12 items-center justify-center rounded-xl border border-df-action px-5 py-3 font-extrabold text-df-action">Ver rutina</a>
            </section>
        @else
            @php
                $firstExercise = $day?->exercises?->first();
                $sets = $firstExercise?->pivot?->sets;
                $reps = $firstExercise?->pivot?->reps;
                $repsMax = $firstExercise?->pivot?->reps_max;
                $firstPrescription = $sets && ($reps || $repsMax) ? $sets.' × '.($repsMax ? $reps.'–'.$repsMax : $reps) : ($firstExercise?->pivot?->seconds ? $firstExercise->pivot->seconds.' s' : null);
                $imagePath = public_path('dominicanfit/torso.webp');
            @endphp
            <section class="overflow-hidden rounded-[28px] border border-df-border bg-white shadow-df-panel">
                <div class="grid gap-0 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]">
                    <div class="relative flex min-h-[19rem] items-center justify-center overflow-hidden bg-df-background p-8 sm:min-h-[24rem]">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_40%,rgba(199,184,255,.25),transparent_58%)]" aria-hidden="true"></div>
                        @if (is_file($imagePath))
                            <img src="{{ asset('dominicanfit/torso.webp') }}" alt="" aria-hidden="true" class="relative max-h-[20rem] w-auto max-w-[78%] object-contain opacity-90 sm:max-h-[23rem]">
                        @else
                            <div class="relative flex h-48 w-48 items-center justify-center rounded-full border border-df-action/30 text-center text-sm font-bold text-df-muted">Imagen no disponible</div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-between gap-7 p-6 sm:p-8">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <p class="text-sm font-bold text-df-action">{{ $routine->name }}</p>
                                <span class="rounded-full bg-df-lavender px-3 py-1 text-xs font-extrabold text-df-action">{{ ucfirst($dayLabel) }}</span>
                            </div>
                            <h2 class="mt-4 text-3xl font-extrabold tracking-tight">{{ $day?->muscles ? implode(' y ', $day->muscles) : 'Entrenamiento de hoy' }}</h2>
                            <p class="mt-2 text-sm text-df-muted">{{ $day?->exercises?->count() ?? 0 }} ejercicios asignados</p>
                        </div>
                        @if ($firstExercise)
                            <div class="rounded-2xl border border-df-border bg-df-background p-4">
                                <p class="text-xs font-bold uppercase tracking-[0.16em] text-df-muted">Primer ejercicio</p>
                                <p class="mt-2 text-lg font-extrabold">{{ $firstExercise->name_es ?: $firstExercise->name_en }}</p>
                                @if ($firstPrescription)
                                    <p class="mt-1 text-sm font-bold text-df-action">{{ $firstPrescription }}</p>
                                @endif
                            </div>
                        @endif
                        <a href="{{ route('routines.index') }}" wire:navigate class="inline-flex min-h-14 items-center justify-center rounded-xl bg-df-action px-5 py-3 font-extrabold text-df-on-action">Ver rutina</a>
                    </div>
                </div>
            </section>
        @endif

        <nav class="grid grid-cols-2 gap-3 sm:grid-cols-4" aria-label="Accesos de DominicanFit">
            <a href="{{ route('progreso') }}" wire:navigate class="rounded-2xl border border-df-border bg-white p-4 text-sm font-extrabold text-df-action shadow-df-panel">Ver progreso</a>
            <a href="{{ route('calendario') }}" wire:navigate class="rounded-2xl border border-df-border bg-white p-4 text-sm font-extrabold text-df-action shadow-df-panel">Calendario</a>
            <a href="{{ route('historial') }}" wire:navigate class="rounded-2xl border border-df-border bg-white p-4 text-sm font-extrabold text-df-action shadow-df-panel">Historial</a>
            <a href="{{ route('diets.index') }}" wire:navigate class="rounded-2xl border border-df-border bg-white p-4 text-sm font-extrabold text-df-action shadow-df-panel">Mi dieta</a>
        </nav>
    </div>
</div>

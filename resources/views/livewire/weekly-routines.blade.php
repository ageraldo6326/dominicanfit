<div class="mx-auto w-full max-w-6xl space-y-5 px-4 py-6 text-[#191a30] sm:px-7">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight">Mis rutinas</h1>
            <p class="mt-1 text-slate-600">Organiza tu semana y reutiliza tus rutinas cuando quieras.</p>
        </div>
        <span class="rounded-full bg-violet-100 px-4 py-2 text-sm font-bold text-violet-800">{{ $saved->count() }} guardadas</span>
    </div>
    <nav class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-7" aria-label="Plan semanal">
        @foreach($days as $n => $dayName)
            @php($slot = $week->get($n))
            <button type="button" wire:key="weekday-{{ $n }}" wire:click="requestSelectDay({{ $n }})"
                aria-pressed="{{ $weekday === $n ? 'true' : 'false' }}"
                @class(['rounded-2xl border p-3 text-left transition focus-visible:ring-2',
                    'bg-[#6941e7] text-white border-transparent' => $weekday === $n,
                    'bg-white border-slate-200 hover:border-violet-400' => $weekday !== $n])>
                <span class="block font-bold">{{ $dayName }}</span>
                <span class="mt-1 block truncate text-sm">{{ !$slot ? 'Sin planificar' : ($slot->routine?->name ?? 'Descanso') }}</span>
            </button>
        @endforeach
    </nav>
    @if(session('df_routine_saved'))
        <p role="status" class="rounded-xl bg-teal-50 p-3 text-teal-900">{{ session('df_routine_saved') }}</p>
    @endif
    @if($dirty)
        <p role="status" class="rounded-xl bg-amber-50 p-3 text-amber-950">Borrador sin guardar. Tus cambios todavía no afectan la semana.</p>
    @endif
    @if($errors->any())
        <div role="alert" class="rounded-xl bg-rose-50 p-3 text-rose-900">
            @foreach($errors->all() as $message)<p>{{ $message }}</p>@endforeach
        </div>
    @endif
    <section class="rounded-[22px] border border-slate-200 bg-white p-5">
        <h2 class="text-xl font-extrabold">{{ $days[$weekday] }}</h2>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach(['new' => '+ Nueva rutina', 'rest' => 'Descanso'] + $saved->pluck('name','id')->all() as $key => $text)
                <button type="button" wire:key="routine-choice-{{ $key }}" wire:click="requestChoose('{{ $key }}')"
                    @class(['rounded-xl border px-4 py-2 text-sm font-bold',
                    'border-violet-400 bg-violet-50 text-violet-800' => (string) ($routineId ?? $mode) === (string) $key,
                    'border-slate-200' => (string) ($routineId ?? $mode) !== (string) $key])>{{ $text }}</button>
            @endforeach
        </div>
    </section>
    <div class="grid items-start gap-5 lg:grid-cols-2">
        <section class="min-w-0 space-y-4 rounded-[22px] border border-slate-200 bg-white p-5">
            @if($mode === 'rest')
                <h2 class="text-xl font-bold">Día de descanso</h2>
                <p>Las rutinas guardadas seguirán disponibles para otros días.</p>
            @else
                @if($mode === 'reuse')
                    <h2 class="break-words text-xl font-extrabold">{{ $name }}</h2>
                    <button type="button" class="mr-4 font-bold text-violet-700" wire:click="customize(false)">Editar original</button>
                @else
                    <label class="block font-bold">Nombre de la rutina
                        <input wire:model.live.debounce.250ms="name" maxlength="100" placeholder="Ej. Pecho y tríceps"
                            class="mt-2 w-full rounded-xl border border-slate-300 bg-white p-3 font-normal">
                    </label>
                @endif
                @if($routineId)
                    <button type="button" class="text-sm font-bold text-violet-700" wire:click="customize(true)">Crear una copia independiente</button>
                @endif
                @if($mode === 'edit')
                    <p class="rounded-xl bg-violet-50 p-3 text-sm text-violet-900">
                        Editar el original modifica todos sus días asignados.
                        {{ $week->where('routine_id', $routineId)->map(fn ($d) => $days[$d->weekday])->join(', ') }}
                    </p>
                @endif
                <ol class="divide-y divide-slate-100">
                @forelse($items as $i => $line)
                    <li wire:key="line-{{ $line['exercise_id'] }}-{{ $i }}" class="space-y-3 py-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-bold">{{ $i+1 }}. {{ $selected->get($line['exercise_id'])?->name_es ?? 'Ejercicio no disponible' }}</span>
                            @if($mode !== 'reuse')
                                <span class="flex items-center gap-1">
                                    <button type="button" class="p-2" aria-label="Subir ejercicio {{ $i+1 }}" wire:click="move({{ $i }}, -1)" @disabled($i === 0)>↑</button>
                                    <button type="button" class="p-2" aria-label="Bajar ejercicio {{ $i+1 }}" wire:click="move({{ $i }}, 1)" @disabled($loop->last)>↓</button>
                                    <button type="button" class="p-1 text-sm text-rose-700" wire:click="remove({{ $i }})">Quitar</button>
                                </span>
                            @endif
                        </div>
                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                        @foreach(['sets'=>'Series','reps'=>'Reps.','seconds'=>'Duración (s)','rest_seconds'=>'Pausa (s)'] as $key => $caption)
                            <label class="text-sm text-slate-600">{{ $caption }}
                                <input type="number" min="{{ $key === 'rest_seconds' ? 0 : 1 }}" step="1"
                                    class="mt-1 block w-full rounded-lg border border-slate-200 bg-white p-2 text-base"
                                    wire:model.live.debounce.250ms="items.{{ $i }}.{{ $key }}" @disabled($mode === 'reuse')>
                            </label>
                        @endforeach
                        </div>
                    </li>
                @empty
                    <li class="rounded-xl bg-slate-50 p-5 text-slate-600">Agrega tu primer ejercicio desde el catálogo.</li>
                @endforelse
                </ol>
                @if($mode !== 'reuse')
                    <p class="text-sm text-slate-600">Los valores son opcionales. Usa repeticiones o duración por ejercicio.</p>
                @endif
            @endif
            <button type="button" wire:click="save" wire:loading.attr="disabled" wire:target="save"
                class="w-full rounded-xl bg-[#6941e7] px-4 py-3 font-bold text-white hover:bg-violet-800 disabled:opacity-60">
                {{ match ($mode) { 'rest' => 'Guardar descanso', 'reuse' => 'Asignar al día', 'edit' => 'Guardar cambios', default => 'Guardar rutina y asignar' } }}
            </button>
            @if($dirty)
                <button type="button" wire:click="requestDiscard" class="text-sm text-slate-600">Descartar cambios</button>
            @endif
        </section>
        @if($results)
        <section class="min-w-0 space-y-4 rounded-[22px] border border-slate-200 bg-white p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-xl font-extrabold">Ejercicios · {{ $results->total() }}</h2>
                <button type="button" wire:click="clearFilters" class="text-sm font-bold text-violet-700">Limpiar filtros</button>
            </div>
            <input type="search" aria-label="Buscar ejercicio" placeholder="Buscar ejercicio" maxlength="100"
                class="w-full rounded-xl border border-slate-300 bg-white p-3" wire:model.live.debounce.350ms="search">
            @php($selectedBodyPart = $filters['body_part'] ?? '')
            <div class="grid gap-3 sm:grid-cols-2">
                <label class="min-w-0 text-sm font-semibold">{{ $titles['body_part'] }}
                    <select wire:model.live="filters.body_part" class="mt-1 block w-full rounded-xl border border-slate-200 bg-white p-2">
                        <option value="">Selecciona una zona</option>
                        @foreach($options['body_part'] as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                    </select>
                </label>
            </div>
            @if($selectedBodyPart && isset($muscleGuides[$selectedBodyPart]))
                <section class="rounded-xl border border-violet-100 bg-violet-50/60 p-3" aria-labelledby="muscle-guide-title">
                    <div class="mb-3">
                        <h3 id="muscle-guide-title" class="font-bold text-violet-950">Ubica el músculo que quieres trabajar</h3>
                        <p class="mt-1 text-xs text-violet-900">Usa la guía para reconocer el nombre y selecciónalo en el filtro “Músculo”.</p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach($muscleGuides[$selectedBodyPart] as $guide)
                            <figure class="overflow-hidden rounded-lg border border-violet-100 bg-white">
                                <img src="{{ asset('images/muscles-names/'.$guide['file']) }}" loading="lazy" alt="Guía de músculos: {{ $guide['title'] }}" class="h-auto max-h-72 w-full object-contain">
                                <figcaption class="p-2 text-center text-xs font-semibold text-slate-700">{{ $guide['title'] }}</figcaption>
                            </figure>
                        @endforeach
                    </div>
                </section>
            @endif
            <div class="grid gap-3 sm:grid-cols-2">
                <label class="min-w-0 text-sm font-semibold">{{ $titles['muscle'] }}
                    <select wire:model.live="filters.muscle" @disabled($selectedBodyPart === '') class="mt-1 block w-full rounded-xl border border-slate-200 bg-white p-2 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-500">
                        @if($selectedBodyPart === '')
                            <option value="">Primero selecciona una zona</option>
                        @else
                            <option value="">Todos los músculos de la zona</option>
                            @foreach($options['muscle'] as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                        @endif
                    </select>
                </label>
                @foreach(['equipment', 'difficulty', 'category', 'goals'] as $filter)
                    <label class="min-w-0 text-sm font-semibold">{{ $titles[$filter] }}
                        <select wire:model.live="filters.{{ $filter }}" class="mt-1 block w-full rounded-xl border border-slate-200 bg-white p-2">
                            <option value="">Todos</option>
                            @foreach($options[$filter] as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                        </select>
                    </label>
                @endforeach
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model.live="withoutExtra">Sin equipo adicional declarado</label>
            <div class="divide-y divide-slate-100">
            @forelse($results as $exercise)
                @php($inList = in_array($exercise->id, array_column($items, 'exercise_id')))
                @php($thumbnail = $exercise->thumbnail())
                @php($muscleIds = $exercise->primary_muscles ?: $exercise->secondary_muscles)
                @php($selectedMuscle = $filters['muscle'] ?? '')
                @php($selectedMuscleLabel = $muscles[$selectedMuscle] ?? null)
                @php($primaryMuscleLabel = collect($exercise->primary_muscles ?? [])->map(fn ($id) => $muscles[$id] ?? $id)->join(', ') ?: 'No especificado')
                @php($secondaryMuscleLabel = collect($exercise->secondary_muscles ?? [])->map(fn ($id) => $muscles[$id] ?? $id)->join(', ') ?: 'Ninguno')
                @php($equipmentLabel = $exercise->is_bodyweight ? 'Peso corporal' : ($tools[$exercise->equipment] ?? 'Otro equipo'))
                @php($muscleThumbnail = $exercise->muscleThumbnail($selectedMuscle !== '' ? $selectedMuscle : null))
                @php($additionalEquipmentLabel = collect($exercise->additional_required_equipment ?? [])->map(fn ($id) => $tools[$id] ?? $id)->join(', ') ?: 'Ninguno')
                <article class="py-4" wire:key="exercise-{{ $exercise->id }}">
                    <div class="flex items-start gap-3">
                        <button type="button" class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-100 text-center text-xs text-slate-500" wire:click="$set('detail', {{ $detail === $exercise->id ? 'null' : $exercise->id }})" aria-label="Ver detalles de {{ $exercise->name_es }}" aria-expanded="{{ $detail === $exercise->id ? 'true' : 'false' }}">
                            @if($thumbnail)
                                <img src="{{ $thumbnail }}" loading="lazy" alt="Ejercicio: {{ $exercise->name_es }}" class="h-full w-full object-contain">
                            @else
                                <span>Imagen no disponible</span>
                            @endif
                        </button>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-3">
                                <button type="button" class="min-w-0 text-left font-bold" wire:click="$set('detail', {{ $detail === $exercise->id ? 'null' : $exercise->id }})" aria-expanded="{{ $detail === $exercise->id ? 'true' : 'false' }}">
                                    {{ $exercise->name_es }}
                                </button>
                                <button type="button" class="shrink-0 rounded-xl bg-violet-50 px-3 py-2 text-sm font-bold text-violet-800 disabled:text-teal-700"
                                    wire:click="add({{ $exercise->id }})" @disabled($inList)>{{ $inList ? 'Agregado' : '+ Agregar' }}</button>
                            </div>
                            <div class="mt-2 grid gap-2 text-sm sm:grid-cols-2">
                                <div class="flex min-w-0 items-center gap-2 rounded-lg bg-slate-50 p-2">
                                    @if($muscleThumbnail)
                                        <img src="{{ $muscleThumbnail }}" loading="lazy" alt="" class="h-9 w-9 shrink-0 rounded-full border border-slate-200 bg-white object-cover">
                                    @endif
                                    <span class="min-w-0">
                                        <span class="block text-xs font-bold uppercase tracking-wide text-slate-500">Músculo trabajado</span>
                                        @if($selectedMuscleLabel)
                                            <span class="block truncate font-bold text-violet-800">Filtro: {{ $selectedMuscleLabel }}</span>
                                        @endif
                                        <span class="block text-slate-800">Principales: {{ $primaryMuscleLabel }}</span>
                                        <span class="block text-slate-600">Secundarios: {{ $secondaryMuscleLabel }}</span>
                                    </span>
                                </div>
                                <div class="rounded-lg bg-slate-50 p-2">
                                    <span class="block text-xs font-bold uppercase tracking-wide text-slate-500">Equipo principal</span>
                                    <span class="block text-slate-800">{{ $equipmentLabel }}</span>
                                </div>
                            </div>
                            <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-slate-600">
                                <span><span class="font-semibold text-slate-800">Dificultad:</span> {{ $options['difficulty'][$exercise->difficulty] }}</span>
                                <span aria-hidden="true">·</span>
                                <span><span class="font-semibold text-slate-800">Equipo adicional:</span> {{ $additionalEquipmentLabel }}</span>
                            </div>
                        </div>
                    </div>
                    @if($detail === $exercise->id)
                        <div class="mt-3 space-y-3 text-sm">
                            <div class="flex gap-2">
                            @forelse($exercise->illustrations() as $variant => $url)
                                <figure class="min-w-0 flex-1"><img src="{{ $url }}" loading="lazy" alt="{{ $exercise->name_es }}" class="max-h-44 w-full object-contain">
                                    <figcaption>{{ ['main'=>'Posición','start'=>'Inicio','peak'=>'Punto máximo'][$variant] }}</figcaption>
                                </figure>
                            @empty
                                <p class="text-slate-500">Ilustración no disponible.</p>
                            @endforelse
                            </div>
                            <p>{{ $exercise->description_es }}</p>
                            <ol class="list-decimal space-y-1 pl-5">@foreach($exercise->instructions_es as $step)<li>{{ $step }}</li>@endforeach</ol>
                        </div>
                    @endif
                </article>
            @empty
                <p class="py-6 text-slate-600">Sin coincidencias. Prueba otra combinación de filtros.</p>
            @endforelse
            </div>
            {{ $results->links() }}
            <p class="text-xs text-slate-500">Exercise data by RepDB (repdb.co)</p>
        </section>
        @endif
    </div>
</div>

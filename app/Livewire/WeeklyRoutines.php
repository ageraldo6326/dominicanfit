<?php

namespace App\Livewire;

use App\Actions\Routines\SaveRoutine;
use App\Models\RepdbExercise;
use App\Models\Routine;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dominicanfit')]
class WeeklyRoutines extends Component
{
    use WithPagination;

    #[Locked]
    public ?int $routineId = null;

    #[Locked]
    public ?int $routineVersion = null;

    public string $mode = 'new';

    public bool $dirty = false;

    public bool $showNameModal = false;

    public string $name = '';

    public string $startDate = '';

    public string $endDate = '';

    public bool $isActive = true;

    public int $selectedDay = 1;

    public array $routineDays = [];

    public string $musclesText = '';

    public string $search = '';

    public array $filters = [];

    public bool $withoutExtra = false;

    public ?int $detail = null;

    public ?int $viewingRoutineId = null;

    public int $viewingDay = 1;

    public int $viewingCalendarDay = 1;

    public ?int $pendingDay = null;

    public string $pendingAction = '';

    public ?int $pendingRoutineId = null;

    public function boot(): void
    {
        abort_unless(auth()->check(), 403);
    }

    public function mount(): void
    {
        $today = CarbonImmutable::now('America/Santo_Domingo');
        $this->startDate = $today->toDateString();
        $this->endDate = $today->addDays(29)->toDateString();
        $this->filters['difficulty'] = 'beginner';
        $this->initializeRoutineDays();

        $latestActiveRoutine = $this->mine()
            ->where('is_active', true)
            ->latest('created_at')
            ->first();

        if ($latestActiveRoutine) {
            $this->openRoutineForViewing($latestActiveRoutine);
        }
    }

    private function mine()
    {
        return auth()->user()->routines();
    }

    private function duration(): int
    {
        return max(1, min(366, CarbonImmutable::parse($this->startDate)->diffInDays(CarbonImmutable::parse($this->endDate)) + 1));
    }

    private function routineDayCount(): int
    {
        return 7;
    }

    private function initializeRoutineDays(array $existing = []): void
    {
        $byNumber = collect($existing)->keyBy('day_number');
        $this->routineDays = [];
        for ($dayNumber = 1; $dayNumber <= $this->routineDayCount(); $dayNumber++) {
            $day = $byNumber->get($dayNumber);
            $this->routineDays[] = [
                'day_number' => $dayNumber,
                'is_rest' => (bool) ($day['is_rest'] ?? true),
                'muscles' => $day['muscles'] ?? [],
                'items' => $day['items'] ?? [],
            ];
        }
        $this->selectedDay = min($this->selectedDay, $this->routineDayCount());
        $this->syncMusclesText();
    }

    private function loadRoutine(Routine $routine): void
    {
        $routine->load('days.exercises');
        $this->routineId = $routine->id;
        $this->routineVersion = $routine->version;
        $this->mode = 'edit';
        $this->name = $routine->name;
        $this->startDate = $routine->start_date?->toDateString() ?? CarbonImmutable::now()->toDateString();
        $this->endDate = $routine->end_date?->toDateString() ?? CarbonImmutable::parse($this->startDate)->addDays(max(0, $routine->days->count() - 1))->toDateString();
        $this->isActive = $routine->is_active;
        $this->selectedDay = 1;
        $this->initializeRoutineDays($routine->days->map(fn ($day): array => [
            'day_number' => $day->day_number,
            'is_rest' => $day->is_rest,
            'muscles' => $day->muscles ?? [],
            'items' => $day->exercises->map(fn ($exercise): array => [
                'exercise_id' => $exercise->id,
                'sets' => $exercise->pivot->sets,
                'reps' => $exercise->pivot->reps,
                'reps_max' => $exercise->pivot->reps_max,
                'seconds' => $exercise->pivot->seconds,
                'rest_seconds' => $exercise->pivot->rest_seconds,
            ])->values()->all(),
        ])->all());
        $this->resetValidation();
        $this->dirty = false;
        $this->viewingRoutineId = null;
        $this->viewingDay = 1;
        $this->viewingCalendarDay = 1;
        $this->showNameModal = false;
    }

    private function openRoutineForViewing(Routine $routine): void
    {
        $this->mode = 'view';
        $this->dirty = false;
        $this->name = $routine->name;
        $this->startDate = $routine->start_date?->toDateString() ?? '';
        $this->endDate = $routine->end_date?->toDateString() ?? '';
        $this->isActive = $routine->is_active;
        $this->viewingRoutineId = $routine->id;
        $this->viewingDay = 1;
        $this->viewingCalendarDay = 1;
        $this->showNameModal = false;
        $this->resetValidation();
    }

    public function newRoutine(): void
    {
        $today = CarbonImmutable::now('America/Santo_Domingo');
        $this->routineId = null;
        $this->routineVersion = null;
        $this->mode = 'new';
        $this->name = '';
        $this->showNameModal = false;
        $this->startDate = $today->toDateString();
        $this->endDate = $today->addDays(29)->toDateString();
        $this->isActive = true;
        $this->selectedDay = 1;
        $this->initializeRoutineDays();
        $this->dirty = true;
        $this->viewingRoutineId = null;
        $this->viewingDay = 1;
        $this->viewingCalendarDay = 1;
        $this->showNameModal = false;
    }

    public function requestSelectDay(int $day): void
    {
        if ($this->dirty && $day !== $this->selectedDay) {
            $this->pendingDay = $day;
            $this->pendingAction = 'day';
            $this->askToDiscard('Cambiar de día', 'Se perderán los cambios sin guardar de este día.');

            return;
        }

        $this->selectDay($day);
    }

    public function selectDay(int $day, bool $discard = false): void
    {
        abort_unless($day >= 1 && $day <= $this->routineDayCount(), 422);

        if (! $discard && $this->dirty && $day !== $this->selectedDay) {
            $this->pendingDay = $day;
            $this->pendingAction = 'day';
            $this->askToDiscard('Cambiar de día', 'Se perderán los cambios sin guardar de este día.');

            return;
        }

        $this->selectedDay = $day;
        $this->syncMusclesText();
        $this->detail = null;
    }

    public function updatedStartDate(): void
    {
        $this->resizeDays();
    }

    public function updatedEndDate(): void
    {
        $this->resizeDays();
    }

    private function resizeDays(): void
    {
        if (! strtotime($this->startDate) || ! strtotime($this->endDate) || $this->endDate < $this->startDate) {
            $this->dirty = true;

            return;
        }
        $this->initializeRoutineDays($this->routineDays);
        $this->dirty = true;
    }

    public function updatedMusclesText(string $value): void
    {
        $groupName = trim($value);
        $this->routineDays[$this->selectedDay - 1]['muscles'] = $groupName === '' ? [] : [$groupName];
        $this->dirty = true;
    }

    public function updatedName(): void
    {
        $this->dirty = true;
    }

    public function updatedRoutineDays(): void
    {
        $this->dirty = true;
    }

    private function syncMusclesText(): void
    {
        $this->musclesText = collect($this->routineDays[$this->selectedDay - 1]['muscles'] ?? [])->join(', ');
    }

    public function toggleRest(): void
    {
        $index = $this->selectedDay - 1;
        $this->routineDays[$index]['is_rest'] = ! $this->routineDays[$index]['is_rest'];
        if ($this->routineDays[$index]['is_rest']) {
            $this->routineDays[$index]['items'] = [];
        }
        $this->dirty = true;
    }

    public function add(int $id): void
    {
        $index = $this->selectedDay - 1;
        abort_unless(! $this->routineDays[$index]['is_rest'], 422);
        RepdbExercise::findOrFail($id);
        if (in_array($id, array_column($this->routineDays[$index]['items'], 'exercise_id'))) {
            return;
        }
        $this->routineDays[$index]['items'][] = ['exercise_id' => $id, 'sets' => 4, 'reps' => 8, 'reps_max' => 12, 'seconds' => null, 'rest_seconds' => null];
        $this->dirty = true;
    }

    public function remove(int $index): void
    {
        $dayIndex = $this->selectedDay - 1;
        abort_unless(isset($this->routineDays[$dayIndex]['items'][$index]), 422);
        array_splice($this->routineDays[$dayIndex]['items'], $index, 1);
        $this->dirty = true;
    }

    public function move(int $index, int $delta): void
    {
        $items = &$this->routineDays[$this->selectedDay - 1]['items'];
        $next = $index + $delta;
        if (abs($delta) === 1 && isset($items[$index], $items[$next])) {
            [$items[$index], $items[$next]] = [$items[$next], $items[$index]];
            $this->dirty = true;
        }
    }

    public function save(SaveRoutine $action): void
    {
        $namingModalWasOpen = $this->showNameModal;

        if ($this->mode === 'new' && trim($this->name) === '') {
            $this->showNameModal = true;

            return;
        }

        $routine = $action->handle(auth()->user(), [
            'routineId' => $this->routineId,
            'routineVersion' => $this->routineVersion,
            'name' => $this->name,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'isActive' => $this->isActive,
            'days' => $this->routineDays,
        ]);
        $this->loadRoutine($routine);
        session()->flash('df_routine_saved', 'Rutina guardada.');

        if ($namingModalWasOpen) {
            $this->dispatch('routine-name-saved');
        }
    }

    public function viewRoutine(int $routineId): void
    {
        if ($this->viewingRoutineId === $routineId) {
            $this->viewingRoutineId = null;

            return;
        }

        $this->openRoutineForViewing($this->mine()->findOrFail($routineId));
    }

    public function selectViewingDay(int $day): void
    {
        if ($day > $this->routineDayCount() && $this->viewingRoutineId !== null) {
            $maxCalendarDay = (int) $this->mine()
                ->findOrFail($this->viewingRoutineId)
                ->days()
                ->max('day_number');

            abort_unless($day <= $maxCalendarDay, 422);
        }

        $this->viewingCalendarDay = $day;

        if ($day > $this->routineDayCount()) {
            $day = (($day - 1) % $this->routineDayCount()) + 1;
        }

        abort_unless($day >= 1 && $day <= $this->routineDayCount(), 422);
        $this->viewingDay = $day;
    }

    public function editRoutine(int $routineId): void
    {
        $this->loadRoutine($this->mine()->findOrFail($routineId));
        $this->dirty = true;
    }

    public function requestDeleteRoutine(int $routineId): void
    {
        $routine = $this->mine()->findOrFail($routineId);
        $this->pendingDay = null;
        $this->pendingAction = 'delete';
        $this->pendingRoutineId = $routine->id;
        $this->askToDiscard('Eliminar rutina', "Se eliminará «{$routine->name}» y todos sus días y ejercicios.", 'Eliminar');
    }

    public function deleteRoutine(int $routineId): void
    {
        $routine = $this->mine()->findOrFail($routineId);
        Gate::forUser(auth()->user())->authorize('delete', $routine);
        $routine->delete();
        $this->pendingRoutineId = null;
        $this->viewingRoutineId = null;
        $this->newRoutine();
        $this->dirty = false;
        session()->flash('df_routine_saved', 'Rutina eliminada.');
    }

    public function requestDiscard(): void
    {
        $this->pendingAction = 'discard';
        $this->askToDiscard('Descartar cambios', 'Se perderá el borrador actual y se cargará el último estado guardado.');
    }

    #[On('confirmation-confirmed')]
    public function handleConfirmation(string $action): void
    {
        if ($action !== 'routine-discard') {
            return;
        }
        $day = $this->pendingDay;
        $routineId = $this->pendingRoutineId;
        $pendingAction = $this->pendingAction;
        $this->pendingDay = null;
        $this->pendingRoutineId = null;
        $this->pendingAction = '';

        if ($routineId !== null) {
            $this->deleteRoutine($routineId);
        } elseif ($day !== null) {
            $this->selectDay($day, true);
        } elseif ($pendingAction === 'discard' && $this->routineId !== null) {
            $this->loadRoutine($this->mine()->findOrFail($this->routineId));
        } elseif ($pendingAction === 'discard') {
            $this->newRoutine();
            $this->dirty = false;
        }
    }

    private function askToDiscard(string $title, string $message, string $confirmLabel = 'Continuar'): void
    {
        $this->dispatch('open-confirmation', action: 'routine-discard', title: $title, message: $message, confirmLabel: $confirmLabel);
    }

    public function clearFilters(): void
    {
        $this->reset('filters', 'search', 'withoutExtra', 'detail');
        $this->filters['difficulty'] = 'beginner';
        $this->resetPage();
    }

    private function muscleIdsForBodyPart(?string $bodyPart): array
    {
        if ($bodyPart === null || $bodyPart === '') {
            return [];
        }

        return config('df_routines.muscles_by_body_part.'.$bodyPart, []);
    }

    public function muscleImage(?string $muscle): ?string
    {
        if ($muscle === null || ! preg_match('/^[a-z0-9_-]+$/D', $muscle)) {
            return null;
        }

        $path = 'images/muscles/'.str_replace('_', '-', $muscle).'.webp';

        return is_file(public_path($path)) ? asset($path) : null;
    }

    public function updatedFiltersBodyPart(mixed $value): void
    {
        if (! in_array($this->filters['muscle'] ?? '', $this->muscleIdsForBodyPart(is_string($value) ? $value : ''), true)) {
            $this->filters['muscle'] = '';
        }

        $this->dirty = true;
        $this->resetPage();
    }

    public function render(): View
    {
        $meta = json_decode(DB::table('repdb_catalogs')->where('source', 'repdb-free')->value('metadata') ?? '{}', true);
        $labels = config('df_routines');
        $tools = collect($meta['equipment'] ?? [])->mapWithKeys(fn (mixed $row, string|int $key): array => [$key => is_array($row) ? ($row['name_es'] ?? $key) : $row])->sort()->all();
        $muscles = collect($meta['muscles'] ?? [])->mapWithKeys(fn (mixed $row, string|int $key): array => [$key => is_array($row) ? ($row['name_es'] ?? $key) : $row])->sort()->all();
        $muscles += [
            'pectoralis_major' => 'Pectoral Mayor',
            'serratus_anterior' => 'Serrato Anterior',
            'latissimus_dorsi' => 'Dorsal Ancho',
            'trapezius' => 'Trapecio',
            'rhomboids' => 'Romboides',
            'erector_spinae' => 'Erector Espinal',
            'infraspinatus_teres_minor' => 'Infraespinoso y redondo menor',
            'anterior_deltoid' => 'Deltoides Anterior',
            'lateral_deltoid' => 'Deltoides Lateral',
            'posterior_deltoid' => 'Deltoides Posterior',
            'rectus_abdominis' => 'Recto Abdominal',
            'transverse_abdominis' => 'Transverso Abdominal',
            'gluteus_maximus' => 'Glúteo Mayor',
            'gluteus_medius' => 'Glúteo Medio',
            'hip_flexors' => 'Flexores de Cadera',
            'tibialis_anterior' => 'Tibial Anterior',
            'biceps_brachii' => 'Bíceps',
            'triceps_brachii' => 'Tríceps',
            'forearm_flexors' => 'Flexores del Antebrazo',
            'forearm_extensors' => 'Extensores del Antebrazo',
        ];
        $options = $labels['filters'];
        $options['equipment'] = ['_body' => 'Peso corporal'] + $tools;
        $selectedBodyPart = $this->filters['body_part'] ?? '';
        $options['muscle'] = collect($this->muscleIdsForBodyPart($selectedBodyPart))->mapWithKeys(fn (string $muscle): array => [$muscle => $muscles[$muscle] ?? $muscle])->sort()->all();
        $query = RepdbExercise::query()->orderBy('name_es')->orderBy('id');
        if (trim($this->search) !== '') {
            $query->where('name_es', 'like', '%'.mb_substr(trim($this->search), 0, 100).'%');
        }
        foreach ($options as $key => $allowed) {
            $value = $this->filters[$key] ?? '';
            if (! is_string($value) || ! isset($allowed[$value])) {
                continue;
            }
            if ($key === 'muscle') {
                $query->whereJsonContains('primary_muscles', $value);
            } elseif ($key === 'goals') {
                $query->whereJsonContains('goals', $value);
            } elseif ($key === 'equipment' && $value === '_body') {
                $query->where('is_bodyweight', true);
            } else {
                $query->where($key, $value);
            }
        }
        if ($this->withoutExtra) {
            $query->whereJsonLength('additional_required_equipment', 0);
        }
        $currentItems = $this->routineDays[$this->selectedDay - 1]['items'] ?? [];
        $selected = RepdbExercise::whereIn('id', array_column($currentItems, 'exercise_id'))->get()->keyBy('id');
        $viewingRoutine = $this->viewingRoutineId ? $this->mine()->with('days.exercises')->find($this->viewingRoutineId) : null;

        return view('livewire.weekly-routines', [
            'options' => $options,
            'titles' => $labels['titles'],
            'tools' => $tools,
            'muscles' => $muscles,
            'selectedBodyPart' => $selectedBodyPart,
            'selected' => $selected,
            'muscleGuides' => $labels['muscle_guides'] ?? [],
            'saved' => $this->mine()->with('days')->orderByDesc('created_at')->get(['id', 'name', 'start_date', 'end_date', 'version', 'is_active']),
            'viewingRoutine' => $viewingRoutine,
            'results' => ! ($this->routineDays[$this->selectedDay - 1]['is_rest'] ?? false) ? $query->paginate(8) : null,
        ]);
    }
}

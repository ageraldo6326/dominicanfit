<?php

namespace App\Livewire;

use App\Actions\Routines\SaveRoutineDay;
use App\Models\RepdbExercise;
use App\Models\Routine;
use App\Models\RoutineWeekday;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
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
    public int $weekday = 1;

    #[Locked]
    public int $dayVersion = 0;

    #[Locked]
    public ?int $routineId = null;

    #[Locked]
    public ?int $routineVersion = null;

    #[Locked]
    public string $mode = 'new';

    #[Locked]
    public bool $dirty = false;

    public string $name = '';

    public array $items = [];

    public string $search = '';

    public array $filters = [];

    public bool $withoutExtra = false;

    public ?int $detail = null;

    public ?int $pendingDay = null;

    public ?string $pendingChoice = null;

    public string $pendingAction = '';

    public function boot(): void
    {
        abort_unless(auth()->check(), 403);
    }

    public function mount(): void
    {
        $this->selectDay(now('America/Santo_Domingo')->dayOfWeekIso);
    }

    private function mine()
    {
        return auth()->user()->routines();
    }

    private function loadDraft(?Routine $routine, string $mode): void
    {
        $this->resetValidation();
        $this->mode = $mode;
        $this->routineId = $routine?->id;
        $this->routineVersion = $routine?->version;
        $this->name = $routine?->name ?? '';
        $this->items = $routine ? $routine->exercises->map(fn ($e) => [
            'exercise_id' => $e->id, 'sets' => $e->pivot->sets, 'reps' => $e->pivot->reps,
            'seconds' => $e->pivot->seconds, 'rest_seconds' => $e->pivot->rest_seconds,
        ])->values()->all() : [];
        $this->detail = null;
        $this->dirty = false;
    }

    public function requestSelectDay(int $day): void
    {
        if ($this->dirty) {
            $this->pendingDay = $day;
            $this->pendingChoice = null;
            $this->askToDiscard('Cambiar de día', 'Tienes cambios sin guardar. Si continúas, se descartará este borrador.');

            return;
        }

        $this->selectDay($day, true);
    }

    public function selectDay(int $day, bool $discard = false): void
    {
        abort_unless($day >= 1 && $day <= 7, 422);
        if ($this->dirty && ! $discard) {
            $this->requestSelectDay($day);

            return;
        }
        $slot = RoutineWeekday::where('user_id', auth()->id())->where('weekday', (string) $day)->first();
        $this->weekday = $day;
        $this->dayVersion = $slot?->version ?? 0;
        $this->loadDraft($slot?->routine_id ? $this->mine()->findOrFail($slot->routine_id) : null,
            ! $slot ? 'new' : ($slot->routine_id ? 'edit' : 'rest'));
        $this->clearFilters();
    }

    public function requestChoose(string $choice): void
    {
        if ($this->dirty) {
            $this->pendingChoice = $choice;
            $this->pendingDay = null;
            $this->askToDiscard('Cambiar de selección', 'Tienes cambios sin guardar. Si continúas, se descartará este borrador.');

            return;
        }

        $this->choose($choice, true);
    }

    public function choose(string $choice, bool $discard = false): void
    {
        if ($this->dirty && ! $discard) {
            $this->requestChoose($choice);

            return;
        }
        if (in_array($choice, ['new', 'rest'], true)) {
            $this->loadDraft(null, $choice);
        } else {
            abort_unless(ctype_digit($choice), 422);
            $this->loadDraft($this->mine()->findOrFail((int) $choice), 'reuse');
        }
        $this->dirty = true;
    }

    public function requestDiscard(): void
    {
        $this->pendingDay = null;
        $this->pendingChoice = null;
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
        $choice = $this->pendingChoice;
        $pendingAction = $this->pendingAction;
        $this->pendingDay = null;
        $this->pendingChoice = null;
        $this->pendingAction = '';

        if ($day !== null) {
            $this->selectDay($day, true);
        } elseif ($choice !== null) {
            $this->choose($choice, true);
        } elseif ($pendingAction === 'discard') {
            $this->selectDay($this->weekday, true);
        }
    }

    private function askToDiscard(string $title, string $message): void
    {
        $this->dispatch('open-confirmation',
            action: 'routine-discard',
            title: $title,
            message: $message,
            confirmLabel: 'Descartar',
        );
    }

    public function customize(bool $copy = true): void
    {
        abort_unless($this->routineId !== null, 422);
        if ($copy) {
            $this->routineId = $this->routineVersion = null;
            $this->mode = 'new';
            $this->name = '';
        } else {
            $this->mode = 'edit';
        }
        $this->dirty = true;
    }

    public function updated(string $property): void
    {
        if (str_starts_with($property, 'items.') || $property === 'name') {
            $this->dirty = true;
        } else {
            $this->resetPage();
        }
    }

    public function updatedName(mixed $value): void
    {
        $this->dirty = true;
    }

    public function updatedItems(mixed $value): void
    {
        $this->dirty = true;
    }

    public function updatedFiltersBodyPart(mixed $value): void
    {
        $bodyPart = is_string($value) ? $value : '';
        $availableMuscles = $this->muscleIdsForBodyPart($bodyPart);

        if (! in_array($this->filters['muscle'] ?? '', $availableMuscles, true)) {
            $this->filters['muscle'] = '';
        }

        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset('filters', 'search', 'withoutExtra', 'detail');
        $this->resetPage();
    }

    private function muscleIdsForBodyPart(?string $bodyPart): array
    {
        if ($bodyPart === null || $bodyPart === '') {
            return [];
        }

        return RepdbExercise::query()
            ->where('body_part', $bodyPart)
            ->get(['primary_muscles', 'secondary_muscles'])
            ->flatMap(fn (RepdbExercise $exercise): array => [
                ...($exercise->primary_muscles ?? []),
                ...($exercise->secondary_muscles ?? []),
            ])
            ->filter(fn (mixed $muscle): bool => is_string($muscle) && $muscle !== '')
            ->unique()
            ->values()
            ->all();
    }

    public function add(int $id): void
    {
        abort_unless(in_array($this->mode, ['new', 'edit'], true), 422);
        RepdbExercise::findOrFail($id);
        if (in_array($id, array_column($this->items, 'exercise_id'))) {
            return;
        }
        $this->items[] = ['exercise_id' => $id, 'sets' => null, 'reps' => null, 'seconds' => null, 'rest_seconds' => null];
        $this->dirty = true;
    }

    public function remove(int $index): void
    {
        abort_unless(isset($this->items[$index]), 422);
        array_splice($this->items, $index, 1);
        $this->dirty = true;
    }

    public function move(int $index, int $delta): void
    {
        $next = $index + $delta;
        if (abs($delta) === 1 && isset($this->items[$index], $this->items[$next])) {
            [$this->items[$index], $this->items[$next]] = [$this->items[$next], $this->items[$index]];
            $this->dirty = true;
        }
    }

    public function save(SaveRoutineDay $action): void
    {
        $action->handle(auth()->user(), $this->only([
            'weekday', 'dayVersion', 'routineId', 'routineVersion', 'mode', 'name', 'items',
        ]));
        $this->selectDay($this->weekday);
        session()->flash('df_routine_saved', 'Día guardado.');
    }

    public function render(): View
    {
        $meta = json_decode(DB::table('repdb_catalogs')->where('source', 'repdb-free')->value('metadata') ?? '{}', true);
        $labels = config('df_routines');
        $tools = collect($meta['equipment'] ?? [])->mapWithKeys(fn (mixed $row, string|int $key): array => [$key => is_array($row) ? ($row['name_es'] ?? $key) : $row])->sort()->all();
        $muscles = collect($meta['muscles'] ?? [])->mapWithKeys(fn (mixed $row, string|int $key): array => [$key => is_array($row) ? ($row['name_es'] ?? $key) : $row])->sort()->all();
        $options = $labels['filters'];
        $options['equipment'] = ['_body' => 'Peso corporal'] + $tools;
        $selectedBodyPart = $this->filters['body_part'] ?? '';
        $availableMuscleIds = $this->muscleIdsForBodyPart($selectedBodyPart);
        $options['muscle'] = collect($availableMuscleIds)
            ->mapWithKeys(fn (string $muscle): array => [$muscle => $muscles[$muscle] ?? $muscle])
            ->sort()
            ->all();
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
                $query->where(fn ($q) => $q->whereJsonContains('primary_muscles', $value)
                    ->orWhereJsonContains('secondary_muscles', $value));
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
        $week = RoutineWeekday::where('user_id', auth()->id())->with('routine:id,name')->get()->keyBy('weekday');
        $selected = RepdbExercise::whereIn('id', array_column($this->items, 'exercise_id'))->get()->keyBy('id');

        return view('livewire.weekly-routines', [
            'days' => $labels['days'], 'week' => $week, 'options' => $options, 'titles' => $labels['titles'],
            'tools' => $tools, 'muscles' => $muscles, 'selected' => $selected,
            'muscleGuides' => $labels['muscle_guides'] ?? [],
            'saved' => $this->mine()->orderBy('name')->get(['id', 'name']),
            'results' => in_array($this->mode, ['new', 'edit'], true) ? $query->paginate(8) : null,
        ]);
    }
}

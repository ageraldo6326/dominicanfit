<?php

namespace App\Livewire;

use App\Actions\Diets\SaveDiet;
use App\Services\CalorieEstimator;
use App\Services\DietCatalog;
use App\Services\DietPlanner;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('layouts.dominicanfit')]
class Diets extends Component
{
    public ?string $goalCode = null;

    public ?string $startDate = null;

    public int $currentDay = 1;

    public int $selectedDay = 1;

    public string $programStatus = 'sin_programa';

    public bool $showGoalChange = false;

    public ?string $pendingGoalCode = null;

    public function mount(DietCatalog $catalog, DietPlanner $planner): void
    {
        $user = auth()->user();
        $current = $user->diets()->where('current_slot', 1)->latest('id')->first();
        $routine = $planner->activeRoutine($user);
        $this->goalCode = $current?->goal_code ?? $user->profile?->goal_code;
        $this->startDate = $routine?->start_date?->toDateString();

        if ($routine?->start_date) {
            $state = $planner->state($routine);
            $this->programStatus = $state['status'];
            $this->currentDay = $state['day'];
            $this->selectedDay = $this->currentDay;
        }

        if ($current && $this->goalCode !== null) {
            $catalog->plan($this->goalCode);
        }
    }

    public function chooseGoal(string $goalCode): void
    {
        if ($this->goalCode !== null && $this->goalCode !== $goalCode && auth()->user()->diets()->where('current_slot', 1)->exists()) {
            $this->pendingGoalCode = $goalCode;
            $option = app(DietCatalog::class)->plan($goalCode);
            $this->dispatch(
                'open-confirmation',
                action: 'diet-goal-change',
                title: 'Revisar nuevo objetivo',
                message: "Se preparará el menú «{$option['label']}» para que lo revises. Tu dieta actual seguirá vigente hasta que guardes el reemplazo.",
                confirmLabel: 'Revisar menú',
            );

            return;
        }

        $this->goalCode = $goalCode;
    }

    public function cancelGoalChange(): void
    {
        $this->pendingGoalCode = null;
        $this->showGoalChange = false;
    }

    public function confirmGoalChange(): void
    {
        $this->goalCode = $this->pendingGoalCode;
        $this->pendingGoalCode = null;
        $this->showGoalChange = false;
    }

    #[On('confirmation-confirmed')]
    public function handleConfirmation(string $action): void
    {
        if ($action === 'diet-goal-change') {
            $this->confirmGoalChange();
        }
    }

    public function save(SaveDiet $action): void
    {
        if ($this->goalCode === null) {
            throw ValidationException::withMessages(['goalCode' => 'Selecciona un objetivo para continuar.']);
        }

        $diet = $action->handle(auth()->user(), $this->goalCode, $this->startDate);
        $this->startDate = $diet->starts_on->toDateString();
        $this->refreshState();
        session()->flash('df_diet_saved', 'Tu dieta quedó guardada.');
    }

    public function selectDay(int $day): void
    {
        abort_unless($day >= 1 && $day <= 7, 422);
        $this->refreshState();
        $this->selectedDay = $day;
    }

    public function today(): void
    {
        $this->refreshState();
        $this->selectedDay = $this->currentDay;
    }

    private function refreshState(): void
    {
        $routine = app(DietPlanner::class)->activeRoutine(auth()->user());
        if (! $routine?->start_date) {
            return;
        }

        $state = app(DietPlanner::class)->state($routine, CarbonImmutable::now('America/Santo_Domingo')->startOfDay());
        $this->programStatus = $state['status'];
        $this->currentDay = $state['day'];
    }

    public function render(DietCatalog $catalog, CalorieEstimator $calorieEstimator): View
    {
        $user = auth()->user();
        $current = $user->diets()->where('current_slot', 1)->latest('id')->first();
        $catalogData = $catalog->all();
        $plan = $current?->snapshot['plan'] ?? ($this->goalCode ? $catalog->plan($this->goalCode) : null);
        $day = collect($plan['days'] ?? [])->firstWhere('day', $this->selectedDay);
        $routine = app(DietPlanner::class)->activeRoutine($user);
        $selectedDate = null;
        if ($routine?->start_date) {
            $state = app(DietPlanner::class)->state($routine);
            $selectedDate = $state['cycle_start']->addDays($this->selectedDay - 1)->format('d/m/Y');
        }
        $mealCalories = [];
        foreach (['breakfast', 'lunch', 'snack', 'dinner'] as $mealType) {
            if (isset($day[$mealType])) {
                $mealCalories[$mealType] = $calorieEstimator->meal($day[$mealType], $mealType);
            }
        }

        return view('livewire.diets', [
            'options' => $catalogData['plans'],
            'current' => $current,
            'plan' => $plan,
            'day' => $day,
            'notice' => $current?->snapshot['notice'] ?? $catalogData['notice'],
            'guide' => $current?->snapshot['guide'] ?? $catalogData['guide'],
            'swaps' => $current?->snapshot['swaps'] ?? $catalogData['swaps'],
            'routine' => $routine,
            'selectedDate' => $selectedDate,
            'dailyEstimate' => $calorieEstimator->daily($user, $this->goalCode ?? ''),
            'mealCalories' => $mealCalories,
        ]);
    }
}

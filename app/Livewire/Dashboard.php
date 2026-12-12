<?php

namespace App\Livewire;

use App\Services\DietPlanner;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dominicanfit')]
class Dashboard extends Component
{
    public function render(): View
    {
        $user = auth()->user();
        $planner = app(DietPlanner::class);
        $routine = $planner->activeRoutine($user);
        $today = CarbonImmutable::now('America/Santo_Domingo')->startOfDay();
        $state = $routine?->start_date ? $planner->state($routine, $today) : null;

        if ($routine) {
            $routine->load('days.exercises');
        }

        return view('livewire.dashboard', [
            'displayName' => $user->profile?->display_name ?: $user->name,
            'routine' => $routine,
            'state' => $state,
            'today' => $today,
            'day' => $routine && $state ? $routine->days->firstWhere('day_number', $state['day']) : null,
        ]);
    }
}

<?php

namespace App\Livewire;

use App\Services\DietPlanner;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dominicanfit')]
class Dashboard extends Component
{
    public function render(): View
    {
        $user = auth()->user();
        $profile = $user->profile;
        $planner = app(DietPlanner::class);
        $today = CarbonImmutable::now('America/Santo_Domingo')->startOfDay();
        $weekday = $today->dayOfWeekIso;
        $weekdayLabel = Str::ucfirst($today->locale('es')->isoFormat('dddd'));
        $weeklyAssignments = $user->routineWeekdays()->with('routine.days.exercises')->get();
        $usesWeeklyAssignments = $weeklyAssignments->isNotEmpty();
        $assignment = $weeklyAssignments->firstWhere('weekday', $weekday);
        $routine = $usesWeeklyAssignments ? $assignment?->routine : $planner->activeRoutine($user);
        $state = null;
        $day = null;
        $explicitRest = false;

        if ($usesWeeklyAssignments) {
            if (! $assignment) {
                $state = ['status' => 'unplanned'];
            } elseif (! $routine) {
                $state = ['status' => 'rest'];
                $explicitRest = true;
            } elseif (! $routine->is_active) {
                $state = ['status' => 'finalizada'];
            } elseif ($routine->start_date && $today->lt(CarbonImmutable::parse($routine->start_date, 'America/Santo_Domingo')->startOfDay())) {
                $state = ['status' => 'programada'];
            } elseif ($routine->end_date && $today->gt(CarbonImmutable::parse($routine->end_date, 'America/Santo_Domingo')->startOfDay())) {
                $state = ['status' => 'finalizada'];
            } else {
                $day = $routine->days->firstWhere('day_number', $weekday)
                    ?? $routine->days->firstWhere('is_rest', false);
                $state = ['status' => $day ? 'vigente' : 'inconsistent'];
            }
        } else {
            $state = $routine?->start_date ? $planner->state($routine, $today) : null;

            if ($routine) {
                $day = $routine->days->firstWhere('day_number', $state['day'] ?? null);
            }
        }

        if ($routine && ! $routine->relationLoaded('days')) {
            $routine->load('days.exercises');
        }

        return view('livewire.dashboard', [
            'displayName' => $user->profile?->display_name ?: $user->name,
            'routine' => $routine,
            'state' => $state,
            'today' => $today,
            'day' => $day,
            'dayLabel' => $weekdayLabel,
            'explicitRest' => $explicitRest,
            'usesWeeklyAssignments' => $usesWeeklyAssignments,
            'profileIncomplete' => $profile === null
                || $profile->birth_date === null
                || $profile->sex === null
                || $profile->height_cm === null,
        ]);
    }
}

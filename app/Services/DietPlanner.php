<?php

namespace App\Services;

use App\Models\Routine;
use App\Models\User;
use Carbon\CarbonImmutable;

class DietPlanner
{
    public function activeRoutine(User $user): ?Routine
    {
        return $user->routines()
            ->where('is_active', true)
            ->whereHas('days', fn ($query) => $query->where('is_rest', false))
            ->with('days')
            ->latest('id')
            ->first();
    }

    /**
     * @return array{status: string, day: int, cycle_start: CarbonImmutable, selected_date: CarbonImmutable}
     */
    public function state(Routine $routine, ?CarbonImmutable $today = null): array
    {
        $today ??= CarbonImmutable::now('America/Santo_Domingo')->startOfDay();
        $start = CarbonImmutable::parse($routine->start_date, 'America/Santo_Domingo')->startOfDay();

        if (! $routine->is_active) {
            return $this->stateFor('finalizada', 1, $start, $start);
        }
        if ($today->lt($start)) {
            return $this->stateFor('programada', 1, $start, $start);
        }
        if ($routine->end_date !== null && $today->gt(CarbonImmutable::parse($routine->end_date, 'America/Santo_Domingo')->startOfDay())) {
            $days = $start->diffInDays(CarbonImmutable::parse($routine->end_date, 'America/Santo_Domingo')->startOfDay());
            $day = 1 + ($days % 7);

            return $this->stateFor('finalizada', $day, $start->addDays(intdiv($days, 7) * 7), $start->addDays($days));
        }

        $days = $start->diffInDays($today);

        return $this->stateFor('vigente', 1 + ($days % 7), $start->addDays(intdiv($days, 7) * 7), $today);
    }

    /**
     * @return array{status: string, day: int, cycle_start: CarbonImmutable, selected_date: CarbonImmutable}
     */
    private function stateFor(string $status, int $day, CarbonImmutable $cycleStart, CarbonImmutable $selectedDate): array
    {
        return ['status' => $status, 'day' => $day, 'cycle_start' => $cycleStart, 'selected_date' => $selectedDate];
    }
}

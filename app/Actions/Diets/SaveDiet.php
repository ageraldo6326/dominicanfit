<?php

namespace App\Actions\Diets;

use App\Models\User;
use App\Models\UserDiet;
use App\Services\DietCatalog;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaveDiet
{
    public function __construct(private readonly DietCatalog $catalog) {}

    public function handle(User $user, string $goalCode, ?string $startDate = null): UserDiet
    {
        $validated = validator(
            ['goalCode' => $goalCode, 'startDate' => $startDate],
            ['goalCode' => ['required', 'string', Rule::in(['fat_loss', 'muscle_gain', 'recomposition', 'maintenance', 'performance'])], 'startDate' => ['nullable', 'date']],
        )->validate();
        $plan = $this->catalog->plan($validated['goalCode']);

        return DB::transaction(function () use ($user, $validated, $plan): UserDiet {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $routine = $lockedUser->routines()->where('is_active', true)->whereHas('days', fn ($query) => $query->where('is_rest', false))->latest('id')->lockForUpdate()->first();
            if (! $routine) {
                throw ValidationException::withMessages(['goalCode' => 'Asigna una rutina antes de guardar tu dieta.']);
            }

            if ($routine->start_date === null) {
                $routine->start_date = $validated['startDate'] ?? now('America/Santo_Domingo')->toDateString();
                $routine->save();
            }
            if ($routine->end_date !== null && $routine->end_date->lt($routine->start_date)) {
                throw ValidationException::withMessages(['startDate' => 'La fecha de inicio debe preceder al final de la rutina.']);
            }

            $current = $lockedUser->diets()->where('current_slot', 1)->lockForUpdate()->first();
            if ($current && $current->goal_code === $validated['goalCode'] && $current->starts_on->toDateString() === $routine->start_date->toDateString()) {
                return $current;
            }

            if ($current) {
                $current->update(['current_slot' => null, 'archived_at' => now()]);
            }

            $lockedUser->profile()->updateOrCreate([], ['display_name' => $lockedUser->name, 'goal_code' => $validated['goalCode']]);

            return $lockedUser->diets()->create([
                'starts_on' => $routine->start_date,
                'ends_on' => $routine->end_date,
                'goal_code' => $validated['goalCode'],
                'catalog_version' => $this->catalog->all()['version'],
                'snapshot' => ['plan' => $plan, 'notice' => $this->catalog->all()['notice'], 'guide' => $this->catalog->all()['guide'], 'swaps' => $this->catalog->all()['swaps']],
                'current_slot' => 1,
            ]);
        }, 3);
    }
}

<?php

namespace App\Actions\Routines;

use App\Models\Routine;
use App\Models\RoutineDay;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

final class SaveRoutine
{
    /**
     * Guarda un plan completo y sus días numerados en una transacción.
     */
    public function handle(User $user, array $data): Routine
    {
        $data['name'] = is_string($data['name'] ?? null) ? trim($data['name']) : $data['name'] ?? null;
        $validated = Validator::make($data, [
            'routineId' => 'nullable|integer|min:1',
            'routineVersion' => 'nullable|integer|min:1',
            'name' => ['required', 'string', 'max:100'],
            'startDate' => ['required', 'date'],
            'endDate' => ['required', 'date', 'after_or_equal:startDate'],
            'isActive' => ['required', 'boolean'],
            'days' => ['required', 'array', 'list', 'size:7'],
            'days.*' => ['required', 'array:day_number,is_rest,muscles,items'],
            'days.*.day_number' => ['required', 'integer', 'between:1,7', 'distinct'],
            'days.*.is_rest' => ['required', 'boolean'],
            'days.*.muscles' => ['nullable', 'array', 'max:3'],
            'days.*.muscles.*' => ['string', 'max:60', 'distinct'],
            'days.*.items' => ['array', 'max:100'],
            'days.*.items.*' => ['array:exercise_id,sets,reps,reps_max,seconds,rest_seconds'],
            'days.*.items.*.exercise_id' => ['required', 'integer', 'exists:repdb_exercises,id'],
            'days.*.items.*.sets' => ['nullable', 'integer', 'between:1,999'],
            'days.*.items.*.reps' => ['nullable', 'integer', 'between:1,9999'],
            'days.*.items.*.reps_max' => ['nullable', 'integer', 'between:1,9999'],
            'days.*.items.*.seconds' => ['nullable', 'integer', 'between:1,86400'],
            'days.*.items.*.rest_seconds' => ['nullable', 'integer', 'between:0,86400'],
        ], [
            'name.required' => 'Escribe el nombre de tu rutina.',
            'startDate.required' => 'Define la fecha de inicio.',
            'endDate.required' => 'Define la fecha final.',
        ])->validate();

        $duration = (int) now()->parse($validated['startDate'])->diffInDays(now()->parse($validated['endDate'])) + 1;
        if ($duration > 366) {
            throw ValidationException::withMessages(['endDate' => 'La rutina no puede durar más de 366 días.']);
        }
        $dayNumbers = collect($validated['days'])->pluck('day_number')->sort()->values()->all();
        $expectedDayNumbers = range(1, 7);
        if (array_diff($expectedDayNumbers, $dayNumbers) !== [] || array_diff($dayNumbers, $expectedDayNumbers) !== []) {
            throw ValidationException::withMessages(['days' => 'El plan debe incluir todos los días desde el Día 1 hasta el Día 7.']);
        }

        foreach ($validated['days'] as $dayIndex => $day) {
            if (! $day['is_rest'] && blank($day['items'] ?? [])) {
                throw ValidationException::withMessages(["days.{$dayIndex}.items" => "El Día {$day['day_number']} necesita ejercicios o debe marcarse como descanso."]);
            }
            $exerciseIds = collect($day['items'] ?? [])->pluck('exercise_id');
            if ($exerciseIds->count() !== $exerciseIds->unique()->count()) {
                throw ValidationException::withMessages(["days.{$dayIndex}.items" => 'No repitas un ejercicio dentro del mismo día.']);
            }
            if ($day['is_rest'] && filled($day['items'] ?? [])) {
                throw ValidationException::withMessages(["days.{$dayIndex}.items" => 'Un día de descanso no puede tener ejercicios.']);
            }
            foreach ($day['items'] ?? [] as $itemIndex => $item) {
                if (! filled($item['seconds'] ?? null)) {
                    $validated['days'][$dayIndex]['items'][$itemIndex]['sets'] ??= 4;
                    $validated['days'][$dayIndex]['items'][$itemIndex]['reps'] ??= 8;
                    $validated['days'][$dayIndex]['items'][$itemIndex]['reps_max'] ??= 12;
                    $item = $validated['days'][$dayIndex]['items'][$itemIndex];
                }
                if (filled($item['reps'] ?? null) && filled($item['reps_max'] ?? null) && $item['reps_max'] < $item['reps']) {
                    throw ValidationException::withMessages(["days.{$dayIndex}.items.{$itemIndex}.reps_max" => 'El máximo de repeticiones debe ser mayor o igual al mínimo.']);
                }
                if (filled($item['reps'] ?? null) && filled($item['seconds'] ?? null)) {
                    throw ValidationException::withMessages(["days.{$dayIndex}.items.{$itemIndex}.seconds" => 'Elige repeticiones o duración.']);
                }
            }
        }

        return DB::transaction(function () use ($user, $validated): Routine {
            User::whereKey($user->getKey())->lockForUpdate()->firstOrFail();
            $routine = isset($validated['routineId'])
                ? Routine::whereBelongsTo($user)->lockForUpdate()->findOrFail($validated['routineId'])
                : new Routine;

            if ($routine->exists) {
                Gate::forUser($user)->authorize('update', $routine);
                if ((int) $routine->version !== (int) ($validated['routineVersion'] ?? 0)) {
                    throw ValidationException::withMessages(['name' => 'La rutina cambió en otra pestaña. Recarga antes de guardar.']);
                }
            }

            $duplicate = Routine::whereBelongsTo($user)->where('name', $validated['name']);
            if ($routine->exists) {
                $duplicate->whereKeyNot($routine->getKey());
            }
            if ($duplicate->exists()) {
                throw ValidationException::withMessages(['name' => 'Ya tienes una rutina con ese nombre.']);
            }

            $routine->user_id = $user->getKey();
            $routine->name = $validated['name'];
            $routine->start_date = $validated['startDate'];
            $routine->end_date = $validated['endDate'];
            $routine->is_active = $validated['isActive'];
            $routine->version = (int) $routine->version + 1;
            $routine->save();

            if ($routine->is_active) {
                Routine::whereBelongsTo($user)
                    ->whereKeyNot($routine->getKey())
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            $routine->days()->delete();

            foreach ($validated['days'] as $dayData) {
                $day = RoutineDay::create([
                    'routine_id' => $routine->getKey(),
                    'day_number' => $dayData['day_number'],
                    'is_rest' => $dayData['is_rest'],
                    'muscles' => $dayData['muscles'] ?? [],
                    'version' => 1,
                ]);
                if ($day->is_rest) {
                    continue;
                }
                $rows = [];
                foreach ($dayData['items'] as $position => $item) {
                    $rows[] = [
                        'routine_day_id' => $day->getKey(),
                        'exercise_id' => $item['exercise_id'],
                        'position' => $position + 1,
                        'sets' => filled($item['sets'] ?? null) ? (int) $item['sets'] : null,
                        'reps' => filled($item['reps'] ?? null) ? (int) $item['reps'] : null,
                        'reps_max' => filled($item['reps_max'] ?? null) ? (int) $item['reps_max'] : null,
                        'seconds' => filled($item['seconds'] ?? null) ? (int) $item['seconds'] : null,
                        'rest_seconds' => filled($item['rest_seconds'] ?? null) ? (int) $item['rest_seconds'] : null,
                    ];
                }
                DB::table('routine_day_exercises')->insert($rows);
            }

            return $routine->fresh(['days.exercises']);
        }, 3);
    }
}

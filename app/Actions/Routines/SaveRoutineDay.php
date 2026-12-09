<?php

namespace App\Actions\Routines;

use App\Models\Routine;
use App\Models\RoutineWeekday;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

final class SaveRoutineDay
{
    /**
     * Guarda una rutina propiedad del usuario y su asignación semanal en una transacción.
     */
    public function handle(User $user, array $data): RoutineWeekday
    {
        $base = Validator::make($data, [
            'weekday' => 'required|integer|between:1,7',
            'dayVersion' => 'required|integer|min:0',
            'mode' => 'required|in:new,edit,reuse,rest',
            'routineId' => 'required_if:mode,edit,reuse|nullable|integer|min:1',
            'routineVersion' => 'required_if:mode,edit,reuse|nullable|integer|min:1',
        ])->validate();
        $mode = $base['mode'];
        $draft = null;
        if (in_array($mode, ['new', 'edit'], true)) {
            if (is_string($data['name'] ?? null)) {
                $data['name'] = trim($data['name']);
            }
            $draft = Validator::make($data, [
                'name' => ['required', 'string', 'max:100'],
                'items' => ['required', 'array', 'list', 'min:1', 'max:100'],
                'items.*' => ['array:exercise_id,sets,reps,seconds,rest_seconds'],
                'items.*.exercise_id' => 'required|integer|distinct|exists:repdb_exercises,id',
                'items.*.sets' => 'nullable|integer|between:1,999',
                'items.*.reps' => 'nullable|integer|between:1,9999',
                'items.*.seconds' => 'nullable|integer|between:1,86400',
                'items.*.rest_seconds' => 'nullable|integer|between:0,86400',
            ], [
                'items.required' => 'Agrega al menos un ejercicio.',
                'items.*.exercise_id.distinct' => 'El ejercicio ya está en esta rutina.',
                'name.required' => 'Escribe el nombre de tu rutina.',
            ])->validate();
            foreach ($draft['items'] as $index => $item) {
                if (filled($item['reps'] ?? null) && filled($item['seconds'] ?? null)) {
                    throw ValidationException::withMessages(["items.$index.seconds" => 'Elige repeticiones o duración.']);
                }
            }
        }

        return DB::transaction(function () use ($user, $base, $mode, $draft) {
            $uid = $user->getKey();
            User::whereKey($uid)->lockForUpdate()->firstOrFail();
            $day = RoutineWeekday::where('user_id', $uid)->where('weekday', (string) $base['weekday'])
                ->lockForUpdate()->first();
            if ((int) ($day?->version ?? 0) !== (int) $base['dayVersion']) {
                throw ValidationException::withMessages(['weekday' => 'El día cambió en otra pestaña. Recarga antes de guardar.']);
            }
            $routine = null;
            if (in_array($mode, ['edit', 'reuse'], true)) {
                $routine = Routine::where('user_id', $uid)->lockForUpdate()->findOrFail($base['routineId']);
                Gate::forUser($user)->authorize($mode === 'edit' ? 'update' : 'view', $routine);
                if ((int) $routine->version !== (int) $base['routineVersion']) {
                    throw ValidationException::withMessages(['name' => 'La rutina cambió en otra pestaña. Recarga antes de guardar.']);
                }
            }
            if ($draft !== null) {
                $duplicate = Routine::where('user_id', $uid)->where('name', $draft['name']);
                if ($routine) {
                    $duplicate->where('id', '<>', $routine->getKey());
                }
                if ($duplicate->exists()) {
                    throw ValidationException::withMessages(['name' => 'Ya tienes una rutina con ese nombre. Puedes reutilizarla.']);
                }
                $routine ??= new Routine;
                $routine->user_id = $uid;
                $routine->name = $draft['name'];
                $routine->version = (int) $routine->version + 1;
                $routine->save();
                // El borrado solo afecta a las líneas de la rutina editada dentro de esta transacción.
                DB::table('routine_exercises')->where('routine_id', $routine->getKey())->delete();
                $rows = [];
                foreach ($draft['items'] as $i => $item) {
                    $row = ['routine_id' => $routine->getKey(), 'exercise_id' => $item['exercise_id'], 'position' => $i + 1];
                    foreach (['sets', 'reps', 'seconds', 'rest_seconds'] as $field) {
                        $row[$field] = filled($item[$field] ?? null) ? (int) $item[$field] : null;
                    }
                    $rows[] = $row;
                }
                DB::table('routine_exercises')->insert($rows);
            }
            $day ??= new RoutineWeekday;
            $day->user_id = $uid;
            $day->weekday = (int) $base['weekday'];
            $day->routine_id = $routine?->getKey();
            $day->version = (int) $base['dayVersion'] + 1;
            $day->save();

            return $day;
        }, 3);
    }
}

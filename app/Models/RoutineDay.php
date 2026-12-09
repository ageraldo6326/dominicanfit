<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class RoutineDay extends Model
{
    protected $fillable = ['routine_id', 'day_number', 'is_rest', 'muscles', 'version'];

    protected function casts(): array
    {
        return ['day_number' => 'integer', 'is_rest' => 'boolean', 'muscles' => 'array', 'version' => 'integer'];
    }

    public function routine(): BelongsTo
    {
        return $this->belongsTo(Routine::class);
    }

    public function exercises(): BelongsToMany
    {
        return $this->belongsToMany(RepdbExercise::class, 'routine_day_exercises', 'routine_day_id', 'exercise_id', 'id', 'id')
            ->withPivot('position', 'sets', 'reps', 'reps_max', 'seconds', 'rest_seconds')
            ->orderByPivot('position');
    }
}

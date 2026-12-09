<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Routine extends Model
{
    protected $fillable = ['name'];

    protected function casts(): array
    {
        return ['version' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function exercises(): BelongsToMany
    {
        return $this->belongsToMany(RepdbExercise::class, 'routine_exercises', 'routine_id', 'exercise_id')
            ->withPivot('position', 'sets', 'reps', 'seconds', 'rest_seconds')
            ->orderByPivot('position');
    }

    public function weekdays(): HasMany
    {
        return $this->hasMany(RoutineWeekday::class);
    }
}

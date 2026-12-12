<?php

namespace App\Models;

use Database\Factories\ProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    /** @use HasFactory<ProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'display_name',
        'avatar_path',
        'avatar_position_x',
        'avatar_position_y',
        'birth_date',
        'sex',
        'height_cm',
        'weight_unit',
        'goal_code',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'height_cm' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

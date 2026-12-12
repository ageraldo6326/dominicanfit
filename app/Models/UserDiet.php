<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserDiet extends Model
{
    protected $fillable = [
        'user_id',
        'starts_on',
        'ends_on',
        'goal_code',
        'catalog_version',
        'snapshot',
        'current_slot',
        'archived_at',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'snapshot' => 'array',
            'archived_at' => 'datetime',
            'current_slot' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

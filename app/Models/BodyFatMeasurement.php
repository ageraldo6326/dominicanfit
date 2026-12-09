<?php

namespace App\Models;

use Database\Factories\BodyFatMeasurementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BodyFatMeasurement extends Model
{
    /** @use HasFactory<BodyFatMeasurementFactory> */
    use HasFactory;

    protected $fillable = ['measured_on', 'method', 'fat_percent', 'weight_value', 'weight_unit', 'calculation_snapshot'];

    protected function casts(): array
    {
        return ['measured_on' => 'date', 'fat_percent' => 'decimal:1', 'weight_value' => 'decimal:2', 'calculation_snapshot' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getMethodLabelAttribute(): string
    {
        return $this->method === 'gym' ? 'Máquina del gimnasio' : 'Estimación por peso';
    }
}

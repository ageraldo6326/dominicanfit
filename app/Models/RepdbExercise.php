<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RepdbExercise extends Model
{
    protected $hidden = ['source_data'];

    protected function casts(): array
    {
        return [
            'primary_muscles' => 'array',
            'secondary_muscles' => 'array',
            'goals' => 'array',
            'instructions_es' => 'array',
            'tips_es' => 'array',
            'images' => 'array',
            'additional_required_equipment' => 'array',
            'equipment_alternatives' => 'array',
            'is_bodyweight' => 'boolean',
            'is_unilateral' => 'boolean',
            'source_data' => 'array',
        ];
    }

    public function illustrations(): array
    {
        $alias = $this->source_data['image_alias'] ?? $this->repdb_id;
        if (! is_string($alias) || ! preg_match('/^[a-z0-9_-]+$/D', $alias)) {
            return [];
        }

        $files = [];
        foreach (array_intersect($this->images['flat'] ?? [], ['main', 'start', 'peak']) as $variant) {
            $path = "images/flat/{$alias}-{$variant}.webp";
            if (is_file(public_path($path))) {
                $files[$variant] = asset($path);
            }
        }

        return $files;
    }

    public function thumbnail(): ?string
    {
        $illustrations = $this->illustrations();

        foreach (['start', 'main', 'peak'] as $variant) {
            if (isset($illustrations[$variant])) {
                return $illustrations[$variant];
            }
        }

        return null;
    }

    public function muscleThumbnail(?string $preferredMuscle = null): ?string
    {
        $muscleIds = array_values(array_unique([
            ...($preferredMuscle !== null ? [$preferredMuscle] : []),
            ...($this->primary_muscles ?? []),
            ...($this->secondary_muscles ?? []),
        ]));

        foreach ($muscleIds as $muscleId) {
            if (! is_string($muscleId) || ! preg_match('/^[a-z0-9_]+$/D', $muscleId)) {
                continue;
            }

            $imageName = str_replace('_', '-', $muscleId);
            $path = "images/muscles/{$imageName}.webp";

            if (is_file(public_path($path))) {
                return asset($path);
            }
        }

        return null;
    }
}

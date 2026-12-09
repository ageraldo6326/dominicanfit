<?php

namespace App\Services;

use App\Models\Profile;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

class BodyFatCalculator
{
    public const FORMULA_VERSION = 'deurenberg-1991-v1';

    public function heightFromImperial(int|string $feet, int|string $inches): float
    {
        $feet = (int) $feet;
        $inches = (int) $inches;

        if ($feet < 0 || $inches < 0 || $inches >= 12) {
            throw ValidationException::withMessages(['height' => 'Indica una estatura válida en pies y pulgadas.']);
        }

        return round(($feet * 12 + $inches) * 2.54, 2);
    }

    public function weightToKg(float $weight, string $unit): float
    {
        return $unit === 'lb' ? $weight * 0.45359237 : $weight;
    }

    public function calculate(Profile $profile, float $weight, string $unit, CarbonImmutable $date): array
    {
        if (! $profile->sex || ! $profile->birth_date || ! $profile->height_cm) {
            throw ValidationException::withMessages(['weight' => 'Completa sexo, fecha de nacimiento y estatura para estimar.']);
        }

        $age = (int) $date->format('Y') - (int) $profile->birth_date->format('Y');
        if ($date->format('m-d') < $profile->birth_date->format('m-d')) {
            $age--;
        }
        $weightKg = $this->weightToKg($weight, $unit);
        $heightCm = (float) $profile->height_cm;
        $bmi = $weightKg / (($heightCm / 100) ** 2);

        if ($age < 18 || $age > 83 || $weightKg < 20 || $weightKg > 400 || $bmi < 13.9 || $bmi > 40.9) {
            throw ValidationException::withMessages(['weight' => 'El peso queda fuera de los límites de estimación del MVP.']);
        }

        $fatPercent = round(1.20 * $bmi + 0.23 * $age - 10.8 * ($profile->sex === 'M' ? 1 : 0) - 5.4, 1, PHP_ROUND_HALF_UP);

        if ($fatPercent <= 0 || $fatPercent >= 100) {
            throw ValidationException::withMessages(['weight' => 'No fue posible obtener un porcentaje válido.']);
        }

        return [
            'fat_percent' => $fatPercent,
            'weight_kg' => round($weightKg, 2),
            'height_cm' => $heightCm,
            'age' => $age,
            'sex' => $profile->sex,
            'bmi' => round($bmi, 2),
            'formula' => self::FORMULA_VERSION,
        ];
    }
}

<?php

namespace App\Services;

use App\Models\User;
use Carbon\CarbonImmutable;

class CalorieEstimator
{
    public function __construct(private readonly BodyFatCalculator $bodyFatCalculator) {}

    /**
     * @return array{available: bool, minimum: int|null, maximum: int|null, target: int|null, resting: int|null, weight_kg: float|null, weight_display: float|null, weight_unit: string|null, measured_on: string|null, basis: string}
     */
    public function daily(User $user, string $goalCode, ?CarbonImmutable $date = null): array
    {
        $date ??= CarbonImmutable::now('America/Santo_Domingo');
        $profile = $user->profile;
        $measurement = $user->bodyFatMeasurements()
            ->whereNotNull('weight_value')
            ->whereNotNull('weight_unit')
            ->latest('measured_on')
            ->latest('id')
            ->first();

        if (! $profile?->sex || ! $profile->birth_date || ! $profile->height_cm || ! $measurement?->weight_value || ! in_array($goalCode, ['fat_loss', 'muscle_gain', 'recomposition', 'maintenance', 'performance'], true)) {
            return [
                'available' => false,
                'minimum' => null,
                'maximum' => null,
                'target' => null,
                'resting' => null,
                'weight_kg' => null,
                'weight_display' => null,
                'weight_unit' => $this->displayWeightUnit($profile?->weight_unit),
                'measured_on' => $measurement?->measured_on?->toDateString(),
                'basis' => 'Faltan peso, sexo, fecha de nacimiento o estatura para estimar.',
            ];
        }

        $age = $profile->birth_date->diffInYears($date);
        if ($age < 18 || $age > 100) {
            return [
                'available' => false,
                'minimum' => null,
                'maximum' => null,
                'target' => null,
                'resting' => null,
                'weight_kg' => null,
                'weight_display' => null,
                'weight_unit' => $this->displayWeightUnit($profile->weight_unit),
                'measured_on' => $measurement->measured_on->toDateString(),
                'basis' => 'La estimación está disponible para adultos de 18 a 100 años.',
            ];
        }

        $weightKg = (float) $this->bodyFatCalculator->weightToKg((float) $measurement->weight_value, (string) $measurement->weight_unit);
        $resting = 10 * $weightKg + 6.25 * (float) $profile->height_cm - 5 * $age + ($profile->sex === 'M' ? 5 : -161);
        $activityFactor = [
            'fat_loss' => 1.45,
            'muscle_gain' => 1.50,
            'recomposition' => 1.45,
            'maintenance' => 1.45,
            'performance' => 1.55,
        ][$goalCode];
        $goalAdjustment = [
            'fat_loss' => -250,
            'muscle_gain' => 250,
            'recomposition' => 0,
            'maintenance' => 0,
            'performance' => 150,
        ][$goalCode];
        $target = $this->roundTo($resting * $activityFactor + $goalAdjustment, 100);
        $weightUnit = $this->displayWeightUnit($profile->weight_unit);
        $weightDisplay = $weightUnit === 'kg' ? $weightKg : $weightKg * 2.20462262;

        return [
            'available' => true,
            'minimum' => max(1200, $target - 100),
            'maximum' => $target + 100,
            'target' => $target,
            'resting' => $this->roundTo($resting, 50),
            'weight_kg' => round($weightKg, 1),
            'weight_display' => round($weightDisplay, 1),
            'weight_unit' => $weightUnit,
            'measured_on' => $measurement->measured_on->toDateString(),
            'basis' => 'Estimación orientativa con tu último peso reportado, perfil y objetivo; no es una prescripción clínica.',
        ];
    }

    /**
     * @return array{minimum: int, maximum: int, label: string}
     */
    public function meal(string $meal, string $mealType): array
    {
        $ranges = [
            'breakfast' => [350, 500],
            'lunch' => [550, 750],
            'snack' => [120, 250],
            'dinner' => [400, 600],
        ];
        $range = $ranges[$mealType] ?? $ranges['dinner'];
        $text = mb_strtolower($meal, 'UTF-8');
        $starches = ['mangú', 'yuca', 'yautía', 'batata', 'arroz', 'moro', 'locrio', 'sancocho', 'pasta', 'espagueti', 'casabe', 'arepa', 'pan', 'avena', 'plátano', 'guineíto'];
        $proteins = ['huevo', 'pollo', 'pescado', 'tilapia', 'dorado', 'sardina', 'res', 'cerdo', 'lenteja', 'habichuela', 'guandule', 'yogur', 'queso', 'leche'];
        $fats = ['aguacate', 'maní', 'mantequilla', 'semilla'];
        $vegetables = ['ensalada', 'repollo', 'pepino', 'tomate', 'tayota', 'zanahoria', 'espinaca', 'auyama', 'berenjena'];
        $range = $this->addIfPresent($range, $text, $starches, 50);
        $range = $this->addIfPresent($range, $text, $proteins, 35);
        $range = $this->addIfPresent($range, $text, $fats, 40);
        $range = $this->addIfPresent($range, $text, $vegetables, 15);

        return ['minimum' => $range[0], 'maximum' => $range[1], 'label' => '≈ '.$range[0].'–'.$range[1].' kcal por porción habitual'];
    }

    /**
     * @param  array{0: int, 1: int}  $range
     * @param  list<string>  $terms
     * @return array{0: int, 1: int}
     */
    private function addIfPresent(array $range, string $text, array $terms, int $amount): array
    {
        foreach ($terms as $term) {
            if (str_contains($text, $term)) {
                return [$this->roundTo($range[0] + $amount, 25), $this->roundTo($range[1] + $amount, 25)];
            }
        }

        return $range;
    }

    private function roundTo(float $value, int $increment): int
    {
        return (int) (round($value / $increment) * $increment);
    }

    private function displayWeightUnit(?string $profileUnit): string
    {
        return $profileUnit === 'kg' ? 'kg' : 'lb';
    }
}

<?php

namespace Database\Factories;

use App\Models\BodyFatMeasurement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BodyFatMeasurement>
 */
class BodyFatMeasurementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'measured_on' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'method' => 'gym',
            'fat_percent' => fake()->randomFloat(1, 10, 40),
            'weight_value' => null,
            'weight_unit' => null,
            'calculation_snapshot' => null,
        ];
    }
}

<?php

use App\Models\Profile;
use App\Services\BodyFatCalculator;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;

test('converts feet and inches without rounding twice', function () {
    $calculator = new BodyFatCalculator;

    expect($calculator->heightFromImperial(5, 5))->toBe(165.1)
        ->and($calculator->heightFromImperial(6, 0))->toBe(182.88);
});

test('calculates the reference male result from pounds', function () {
    $profile = new Profile(['birth_date' => '1986-01-15', 'sex' => 'M', 'height_cm' => 175]);
    $calculation = (new BodyFatCalculator)->calculate($profile, 180, 'lb', CarbonImmutable::parse('2026-12-08'));

    expect($calculation['fat_percent'])->toBe(25.0)
        ->and($calculation['age'])->toBe(40)
        ->and($calculation['formula'])->toBe(BodyFatCalculator::FORMULA_VERSION);
});

test('rejects estimation without a complete profile', function () {
    $profile = new Profile(['birth_date' => null, 'sex' => null, 'height_cm' => null]);

    expect(fn () => (new BodyFatCalculator)->calculate($profile, 180, 'lb', CarbonImmutable::parse('2026-12-08')))
        ->toThrow(ValidationException::class);
});

test('rejects invalid imperial inches', function () {
    expect(fn () => (new BodyFatCalculator)->heightFromImperial(5, 12))
        ->toThrow(ValidationException::class);
});

<?php

use App\Livewire\Diets;
use App\Models\Routine;
use App\Models\User;
use App\Services\CalorieEstimator;
use App\Services\DietCatalog;
use App\Services\DietPlanner;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function createRoutineForDiet(User $user, ?string $startDate = '2026-12-09', ?string $endDate = null): Routine
{
    $routine = $user->routines()->create(['name' => 'Plan de prueba']);
    $routine->forceFill([
        'start_date' => $startDate,
        'end_date' => $endDate,
        'is_active' => true,
        'version' => 1,
    ])->save();

    $routine->days()->createMany([
        ['day_number' => 1, 'is_rest' => false, 'muscles' => []],
        ['day_number' => 2, 'is_rest' => true, 'muscles' => []],
        ['day_number' => 3, 'is_rest' => true, 'muscles' => []],
        ['day_number' => 4, 'is_rest' => true, 'muscles' => []],
        ['day_number' => 5, 'is_rest' => true, 'muscles' => []],
        ['day_number' => 6, 'is_rest' => true, 'muscles' => []],
        ['day_number' => 7, 'is_rest' => true, 'muscles' => []],
    ]);

    return $routine;
}

it('requires an explicit goal before proposing a diet', function () {
    $user = User::factory()->create();
    createRoutineForDiet($user);

    Livewire::actingAs($user)->test(Diets::class)
        ->assertSet('goalCode', null)
        ->assertSee('¿Cuál es tu objetivo principal?')
        ->assertDontSee('Guardar mi dieta');
});

it('validates the local catalog as five plans and thirty five days', function () {
    $catalog = app(DietCatalog::class)->all();

    expect($catalog['plans'])->toHaveCount(5)
        ->and(collect($catalog['plans'])->sum(fn (array $plan): int => count($plan['days'])))->toBe(35)
        ->and(collect($catalog['plans'])->every(fn (array $plan): bool => collect($plan['days'])->pluck('day')->all() === range(1, 7)))->toBeTrue();
});

it('opens day three for a routine started on december ninth', function () {
    $user = User::factory()->create();
    $routine = createRoutineForDiet($user);
    $this->travelTo(CarbonImmutable::parse('2026-12-11 12:00:00', 'America/Santo_Domingo'));

    Livewire::actingAs($user)->test(Diets::class)
        ->set('goalCode', 'fat_loss')
        ->call('save')
        ->assertSet('currentDay', 3)
        ->assertSee('Día 3 de 7')
        ->assertSee('11/12/2026')
        ->assertSee('kcal');

    expect($routine->fresh()->start_date->toDateString())->toBe('2026-12-09');
});

it('persists the selected snapshot and does not create a second current diet on repeat save', function () {
    $user = User::factory()->create();
    createRoutineForDiet($user);
    $this->travelTo(CarbonImmutable::parse('2026-12-11 12:00:00', 'America/Santo_Domingo'));

    $component = Livewire::actingAs($user)->test(Diets::class)
        ->set('goalCode', 'maintenance')
        ->call('save');
    $component->call('save');

    expect($user->diets()->whereNotNull('current_slot')->count())->toBe(1);
    $this->assertDatabaseHas('user_diets', ['user_id' => $user->id, 'goal_code' => 'maintenance', 'current_slot' => 1]);
});

it('uses confirmation before previewing a replacement goal and keeps the current plan until save', function () {
    $user = User::factory()->create();
    createRoutineForDiet($user);

    $component = Livewire::actingAs($user)->test(Diets::class)
        ->set('goalCode', 'fat_loss')
        ->call('save')
        ->call('chooseGoal', 'muscle_gain')
        ->assertSet('goalCode', 'fat_loss')
        ->assertSet('pendingGoalCode', 'muscle_gain');

    $component->call('handleConfirmation', 'diet-goal-change')
        ->assertSet('goalCode', 'muscle_gain')
        ->assertSet('pendingGoalCode', null);

    expect($user->diets()->where('current_slot', 1)->firstOrFail()->goal_code)->toBe('fat_loss');
});

it('changes only the queried day and keeps the real current day', function () {
    $user = User::factory()->create();
    createRoutineForDiet($user);
    $this->travelTo(CarbonImmutable::parse('2026-12-11 12:00:00', 'America/Santo_Domingo'));

    Livewire::actingAs($user)->test(Diets::class)
        ->set('goalCode', 'fat_loss')
        ->call('save')
        ->call('selectDay', 6)
        ->assertSet('selectedDay', 6)
        ->assertSet('currentDay', 3);
});

it('does not expose another users diet', function () {
    $owner = User::factory()->create();
    createRoutineForDiet($owner);
    $this->travelTo(CarbonImmutable::parse('2026-12-11 12:00:00', 'America/Santo_Domingo'));
    Livewire::actingAs($owner)->test(Diets::class)->set('goalCode', 'performance')->call('save');

    $otherUser = User::factory()->create();

    Livewire::actingAs($otherUser)->test(Diets::class)
        ->assertSet('goalCode', null)
        ->assertDontSee('Batida de leche con mango');
});

it('counts civil Dominican dates across rest days and the seventh day cycle', function () {
    $routine = (new Routine)->forceFill(['start_date' => '2026-12-09', 'end_date' => null, 'is_active' => true]);
    $planner = app(DietPlanner::class);

    expect($planner->state($routine, CarbonImmutable::parse('2026-12-15', 'America/Santo_Domingo'))['day'])->toBe(7)
        ->and($planner->state($routine, CarbonImmutable::parse('2026-12-16', 'America/Santo_Domingo'))['day'])->toBe(1);
});

it('keeps a future routine on a day one preview and marks a finished routine read only', function () {
    $planner = app(DietPlanner::class);
    $future = (new Routine)->forceFill(['start_date' => '2026-12-09', 'end_date' => null, 'is_active' => true]);
    $finished = (new Routine)->forceFill(['start_date' => '2026-12-09', 'end_date' => '2026-12-16', 'is_active' => true]);

    expect($planner->state($future, CarbonImmutable::parse('2026-12-08', 'America/Santo_Domingo'))['status'])->toBe('programada')
        ->and($planner->state($finished, CarbonImmutable::parse('2026-12-17', 'America/Santo_Domingo'))['status'])->toBe('finalizada');
});

it('estimates a daily calorie range from the latest reported weight and goal', function () {
    $user = User::factory()->create();
    $user->profile()->create([
        'display_name' => $user->name,
        'birth_date' => '1991-01-01',
        'sex' => 'M',
        'height_cm' => 180,
        'weight_unit' => 'lb',
        'goal_code' => 'fat_loss',
    ]);
    $user->bodyFatMeasurements()->create([
        'measured_on' => '2026-12-10',
        'method' => 'gym',
        'fat_percent' => 20,
        'weight_value' => 176.37,
        'weight_unit' => 'lb',
    ]);

    $estimate = app(CalorieEstimator::class)->daily($user, 'fat_loss', CarbonImmutable::parse('2026-12-11', 'America/Santo_Domingo'));

    expect($estimate['available'])->toBeTrue()
        ->and($estimate['weight_kg'])->toBe(80.0)
        ->and($estimate['weight_display'])->toBe(176.4)
        ->and($estimate['weight_unit'])->toBe('lb')
        ->and($estimate['minimum'])->toBe(2200)
        ->and($estimate['maximum'])->toBe(2400);
});

it('provides an approximate calorie range for each meal portion', function () {
    $estimate = app(CalorieEstimator::class)->meal('Mangú con huevo hervido y cebolla salteada, con tomate', 'breakfast');

    expect($estimate['minimum'])->toBeLessThan($estimate['maximum'])
        ->and($estimate['label'])->toContain('kcal');
});

it('displays the latest weight in the profile preferred unit', function () {
    $user = User::factory()->create();
    $user->profile()->create([
        'display_name' => $user->name,
        'birth_date' => '1991-01-01',
        'sex' => 'M',
        'height_cm' => 180,
        'weight_unit' => 'kg',
        'goal_code' => 'maintenance',
    ]);
    $user->bodyFatMeasurements()->create([
        'measured_on' => '2026-12-10',
        'method' => 'gym',
        'fat_percent' => 20,
        'weight_value' => 80,
        'weight_unit' => 'kg',
    ]);

    $estimate = app(CalorieEstimator::class)->daily($user, 'maintenance', CarbonImmutable::parse('2026-12-11', 'America/Santo_Domingo'));

    expect($estimate['weight_display'])->toBe(80.0)
        ->and($estimate['weight_unit'])->toBe('kg');
});

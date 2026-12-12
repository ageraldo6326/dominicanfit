<?php

use App\Models\BodyFatMeasurement;
use App\Models\Profile;
use App\Models\User;
use Livewire\Livewire;

test('authenticated users can visit all DominicanFit pages', function () {
    $this->actingAs(User::factory()->create());

    $this->get('/resumen')->assertOk();
    $this->get('/calendario')->assertOk();
    $this->get('/historial')->assertOk();
});

test('the summary keeps one combined measurement timeline', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)->test('bodycomposition')
        ->assertSet('chartMetric', 'fat')
        ->assertSet('chartType', 'line')
        ->assertSee('evolution-chart-fat-line-90', false)
        ->call('setChartMetric', 'weight')
        ->assertSet('chartMetric', 'weight')
        ->assertSee('evolution-chart-weight-line-90', false)
        ->call('setChartType', 'bar')
        ->assertSet('chartType', 'bar')
        ->assertSee('evolution-chart-weight-bar-90', false)
        ->call('setChartMetric', 'invalid')
        ->assertSet('chartMetric', 'weight');
});

test('the new evaluation action opens the persistent Flux modal', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)->test('bodycomposition')
        ->assertSee('wire:click="openMeasurement"', false);

    Livewire::actingAs($user)->test('measurementeditor')
        ->call('open')
        ->assertSet('open', true)
        ->assertSee('data-flux-modal', false);
});

test('the recent measurements remain unified while the chart changes metric', function () {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['birth_date' => '1986-01-15', 'sex' => 'M', 'height_cm' => 175]);
    BodyFatMeasurement::factory()->for($user)->create([
        'method' => 'gym',
        'measured_on' => '2026-12-06',
        'fat_percent' => 30.0,
        'weight_value' => null,
        'weight_unit' => null,
    ]);
    BodyFatMeasurement::factory()->for($user)->create([
        'method' => 'weight',
        'measured_on' => '2026-12-07',
        'fat_percent' => 25.0,
        'weight_value' => 183.0,
        'weight_unit' => 'lb',
    ]);

    Livewire::actingAs($user)->test('bodycomposition')
        ->assertSee('Máquina del gimnasio')
        ->assertSee('Estimación por peso')
        ->call('setChartMetric', 'weight')
        ->assertSee('Peso corporal')
        ->assertSee('183.0 lb');
});

test('weight progress includes machine weights and the selected metric drives the card and series', function () {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['weight_unit' => 'lb']);
    BodyFatMeasurement::factory()->for($user)->create([
        'method' => 'gym',
        'measured_on' => '2026-10-09',
        'fat_percent' => 26.0,
        'weight_value' => 170.0,
        'weight_unit' => 'lb',
    ]);
    BodyFatMeasurement::factory()->for($user)->create([
        'method' => 'weight',
        'measured_on' => '2026-11-09',
        'fat_percent' => 24.0,
        'weight_value' => 168.0,
        'weight_unit' => 'lb',
    ]);
    BodyFatMeasurement::factory()->for($user)->create([
        'method' => 'gym',
        'measured_on' => '2026-12-09',
        'fat_percent' => 25.0,
        'weight_value' => 166.0,
        'weight_unit' => 'lb',
    ]);

    Livewire::actingAs($user)->test('bodycomposition')
        ->call('setChartMetric', 'weight')
        ->assertSee('166.0 lb')
        ->assertSee('170.0 lb')
        ->assertSee('168.0 lb')
        ->assertSee('Peso corporal · lb')
        ->call('setChartMetric', 'fat')
        ->assertSee('data-method="gym"', false)
        ->assertSee('data-method="weight"', false);
});

test('progress charts use a mobile geometry with effective readable SVG sizes', function () {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['weight_unit' => 'lb']);
    BodyFatMeasurement::factory()->for($user)->create([
        'method' => 'gym',
        'measured_on' => '2026-12-09',
        'fat_percent' => 25.0,
        'weight_value' => 166.0,
        'weight_unit' => 'lb',
    ]);

    Livewire::actingAs($user)->test('bodycomposition')
        ->assertSee('viewBox="0 0 260 240"', false)
        ->assertSee('preserveAspectRatio="xMidYMid meet"', false)
        ->assertSee('font-size="15"', false)
        ->assertSee('font-size="13"', false)
        ->assertSee('stroke-width="2.7"', false)
        ->assertSee('r="4.3"', false)
        ->call('setChartType', 'bar')
        ->assertSee('viewBox="0 0 260 240"', false);
});

test('the summary uses the profile sex to select its image', function () {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['sex' => 'F']);

    Livewire::actingAs($user)->test('bodycomposition')
        ->assertSee('perfil-mujer.webp')
        ->assertDontSee('perfil-hombre.webp');
});

test('a user can save a profile with default pounds', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)->test('profileeditor')
        ->set('displayName', '  Juan Fitness  ')
        ->call('save')
        ->assertHasNoErrors();

    expect($user->fresh()->profile->display_name)->toBe('Juan Fitness')
        ->and($user->fresh()->profile->weight_unit)->toBe('lb');
});

test('saving weight without a complete profile returns a validation error', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)->test('measurementeditor')
        ->set('method', 'weight')
        ->set('weight', '183')
        ->call('save')
        ->assertHasErrors('weight');

    expect($user->bodyFatMeasurements()->count())->toBe(0);
});

test('a user can save both measurement methods on the same day', function () {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['birth_date' => '1986-01-15', 'sex' => 'M', 'height_cm' => 175]);

    Livewire::actingAs($user)->test('measurementeditor')
        ->set('method', 'gym')
        ->set('measuredOn', '2026-12-08')
        ->set('fatPercent', '23,4')
        ->set('weight', '182')
        ->call('save')
        ->assertHasNoErrors();

    Livewire::actingAs($user)->test('measurementeditor')
        ->set('method', 'weight')
        ->set('measuredOn', '2026-12-08')
        ->set('weight', '180')
        ->set('fatPercent', '10')
        ->call('save')
        ->assertHasNoErrors();

    expect($user->bodyFatMeasurements()->count())->toBe(2)
        ->and((float) $user->bodyFatMeasurements()->where('method', 'gym')->first()->weight_value)->toBe(182.0)
        ->and((float) $user->bodyFatMeasurements()->where('method', 'weight')->first()->fat_percent)->toBe(25.0);
});

test('weight measurements show their formula when creating and editing', function () {
    $user = User::factory()->create();
    Profile::factory()->for($user)->create(['birth_date' => '1986-01-15', 'sex' => 'M', 'height_cm' => 175]);

    Livewire::actingAs($user)->test('measurementeditor')
        ->call('open', '2026-12-08', 'weight')
        ->assertSee('Deurenberg para adultos')
        ->assertSee('Grasa = 1.20 × IMC + 0.23 × edad − 10.8 × sexo − 5.4');

    $editor = Livewire::actingAs($user)->test('measurementeditor')
        ->set('method', 'weight')
        ->set('measuredOn', '2026-12-08')
        ->set('weight', '180')
        ->call('save')
        ->assertHasNoErrors();

    $measurement = $user->bodyFatMeasurements()->firstOrFail();

    expect($measurement->calculation_snapshot['formula'])->toBe('deurenberg-1991-v1');

    Livewire::actingAs($user)->test('measurementeditor')
        ->call('open', null, null, $measurement->id)
        ->assertSee('Deurenberg para adultos')
        ->assertSee('deurenberg-1991-v1');
});

test('a user can delete an existing measurement from the editor', function () {
    $user = User::factory()->create();
    $measurement = BodyFatMeasurement::factory()->for($user)->create();

    Livewire::actingAs($user)->test('measurementeditor')
        ->call('open', null, null, $measurement->id)
        ->call('remove');

    expect(BodyFatMeasurement::find($measurement->id))->toBeNull();
});

test('measurement records are isolated between users', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $measurement = BodyFatMeasurement::factory()->for($owner)->create();

    expect($other->can('view', $measurement))->toBeFalse()
        ->and($other->can('update', $measurement))->toBeFalse()
        ->and($other->can('delete', $measurement))->toBeFalse();
});

test('confirmation modal supports accepting and rejecting an action', function () {
    Livewire::test('confirmationmodal')
        ->call('open', 'delete-measurement', 'Eliminar medición', 'Esta acción no se puede deshacer.', 'Eliminar')
        ->assertSet('open', true)
        ->assertSee('Esta acción no se puede deshacer.')
        ->call('close')
        ->assertSet('open', false)
        ->call('open', 'delete-measurement', 'Eliminar medición', 'Esta acción no se puede deshacer.', 'Eliminar')
        ->call('confirm')
        ->assertSet('open', false)
        ->assertDispatched('confirmation-confirmed', action: 'delete-measurement');
});

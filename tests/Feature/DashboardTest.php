<?php

use App\Models\RepdbExercise;
use App\Models\User;
use Database\Seeders\RepdbCatalogSeeder;

test('guests are redirected to the login page', function () {
    $response = $this->get('/dashboard');
    $response->assertRedirect('/login');
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get('/dashboard');
    $response->assertStatus(200)->assertSeeText('Salir');
});

test('the dashboard shows the authenticated user’s current routine day', function () {
    $this->travelTo('2026-12-11 16:00:00');
    $user = User::factory()->create();
    $routine = $user->routines()->create(['name' => 'Espalda y bíceps']);
    $routine->forceFill([
        'start_date' => '2026-12-11',
        'end_date' => '2027-01-09',
        'is_active' => true,
    ])->save();
    $day = $routine->days()->create([
        'day_number' => 1,
        'is_rest' => false,
        'muscles' => ['Espalda', 'Bíceps'],
    ]);
    $this->seed(RepdbCatalogSeeder::class);
    $exercise = RepdbExercise::query()->firstOrFail();
    $day->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => 12]);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertOk()
        ->assertSeeText('Hoy')
        ->assertSeeText('Espalda y bíceps')
        ->assertSeeText('Día 1 de 7')
        ->assertSeeText('Primer ejercicio')
        ->assertSeeText('3 × 12')
        ->assertSee('data-df-theme="futuristic"', false);
});

test('the Futuristic Fitness theme is limited to Progreso and Hoy', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get('/progreso')
        ->assertOk()
        ->assertSee('data-df-theme="futuristic"', false);

    $this->get('/dashboard')
        ->assertOk()
        ->assertSee('data-df-theme="futuristic"', false);

    $this->get('/resumen')
        ->assertOk()
        ->assertDontSee('data-df-theme="futuristic"', false);
});

test('authenticated navigation exposes Hoy and keeps the active destination', function () {
    $user = User::factory()->create();

    $dashboard = $this->actingAs($user)->get('/dashboard');

    $dashboard->assertOk()
        ->assertSee('href="'.route('dashboard').'"', false)
        ->assertSee('href="'.route('progreso').'"', false)
        ->assertSee('href="'.route('routines.index').'"', false)
        ->assertSee('href="'.route('diets.index').'"', false)
        ->assertSee('href="'.route('settings.profile').'"', false)
        ->assertSeeInOrder(['Hoy', 'Progreso', 'Rutinas', 'Dieta', 'Perfil'])
        ->assertSee('aria-current="page"', false);

    $progress = $this->get('/progreso');

    $progress->assertOk()
        ->assertSee('aria-current="page"', false)
        ->assertSeeText('Progreso');
});

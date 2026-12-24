<?php

use App\Models\RepdbExercise;
use App\Models\User;
use Database\Seeders\RepdbCatalogSeeder;
use Illuminate\Support\Facades\DB;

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

test('the dashboard suggests completing an incomplete profile', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get('/dashboard')
        ->assertOk()
        ->assertSeeText('Completa tu perfil')
        ->assertSee('href="'.route('settings.profile').'"', false);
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
        ->assertDontSeeText('Día 1 de 7')
        ->assertSeeText('Viernes, 11 de diciembre')
        ->assertSeeText('Primer ejercicio')
        ->assertSeeText('3 × 12')
        ->assertSee('data-df-theme="futuristic"', false);
});

test('Hoy resolves the ISO weekday assignment without shifting it from the routine start date', function () {
    $this->travelTo('2026-12-11 16:00:00');
    $user = User::factory()->create();
    $routine = $user->routines()->create(['name' => 'Espalda del viernes']);
    $routine->forceFill([
        'start_date' => '2026-12-09',
        'end_date' => '2027-01-07',
        'is_active' => true,
    ])->save();
    $routine->days()->createMany([
        ['day_number' => 3, 'is_rest' => false, 'muscles' => ['Piernas']],
        ['day_number' => 5, 'is_rest' => false, 'muscles' => ['Espalda']],
    ]);
    $this->seed(RepdbCatalogSeeder::class);
    $exercise = RepdbExercise::query()->firstOrFail();
    $routine->days()->where('day_number', 5)->firstOrFail()->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => 10]);
    DB::table('routine_weekdays')->insert([
        'user_id' => $user->id,
        'weekday' => '5',
        'routine_id' => $routine->id,
        'version' => 1,
    ]);

    $this->actingAs($user)->get('/dashboard')
        ->assertOk()
        ->assertSeeText('Espalda')
        ->assertSeeText('Viernes, 11 de diciembre')
        ->assertDontSeeText('Día 3 de 7');
});

test('Hoy distinguishes an absent weekday assignment from an explicit rest assignment', function () {
    $this->travelTo('2026-12-11 16:00:00');
    $user = User::factory()->create();
    $routine = $user->routines()->create(['name' => 'Plan semanal']);
    $routine->forceFill([
        'start_date' => '2026-12-01',
        'end_date' => '2027-01-01',
        'is_active' => true,
    ])->save();

    DB::table('routine_weekdays')->insert([
        'user_id' => $user->id,
        'weekday' => '1',
        'routine_id' => $routine->id,
        'version' => 1,
    ]);

    $this->actingAs($user)->get('/dashboard')
        ->assertSeeText('Viernes sin planificar')
        ->assertSeeText('Aún no has elegido una rutina o un descanso para hoy');

    DB::table('routine_weekdays')->insert([
        'user_id' => $user->id,
        'weekday' => '5',
        'routine_id' => null,
        'version' => 1,
    ]);

    $this->get('/dashboard')
        ->assertSeeText('Hoy toca descanso')
        ->assertSeeText('Marcaste el viernes como día de descanso');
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

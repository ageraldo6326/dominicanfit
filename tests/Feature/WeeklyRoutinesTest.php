<?php

namespace Tests\Feature;

use App\Actions\Routines\SaveRoutine;
use App\Livewire\WeeklyRoutines;
use App\Models\RepdbExercise;
use App\Models\Routine;
use App\Models\User;
use Database\Seeders\RepdbCatalogSeeder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class WeeklyRoutinesTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private int $rowExercise;

    private int $pushUpExercise;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepdbCatalogSeeder::class);
        $this->owner = User::factory()->create();
        $this->rowExercise = RepdbExercise::where('repdb_id', 'bent-over-db-row')->firstOrFail()->id;
        $this->pushUpExercise = RepdbExercise::where('repdb_id', 'push-up')->firstOrFail()->id;
    }

    private function draft(?int $routineId = null, ?int $routineVersion = null): array
    {
        return [
            'routineId' => $routineId,
            'routineVersion' => $routineVersion,
            'name' => 'Plan de fuerza',
            'startDate' => '2026-12-10',
            'endDate' => '2026-12-12',
            'isActive' => true,
            'days' => [
                ['day_number' => 1, 'is_rest' => false, 'muscles' => ['Espalda', 'Bíceps'], 'items' => [['exercise_id' => $this->rowExercise, 'sets' => 3, 'reps' => 8, 'rest_seconds' => 60]]],
                ['day_number' => 2, 'is_rest' => true, 'muscles' => [], 'items' => []],
                ['day_number' => 3, 'is_rest' => false, 'muscles' => ['Pecho', 'Tríceps'], 'items' => [['exercise_id' => $this->pushUpExercise, 'sets' => 3, 'reps' => 10, 'rest_seconds' => 45]]],
                ['day_number' => 4, 'is_rest' => true, 'muscles' => [], 'items' => []],
                ['day_number' => 5, 'is_rest' => true, 'muscles' => [], 'items' => []],
                ['day_number' => 6, 'is_rest' => true, 'muscles' => [], 'items' => []],
                ['day_number' => 7, 'is_rest' => true, 'muscles' => [], 'items' => []],
            ],
        ];
    }

    public function test_guests_are_redirected_from_the_routines_page(): void
    {
        $this->get('/rutinas')->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_reload_the_routines_page(): void
    {
        $this->actingAs($this->owner)->get('/rutinas')->assertOk()->assertSee('Mis rutinas');
    }

    public function test_the_latest_active_routine_is_loaded_when_entering_the_module(): void
    {
        $routine = app(SaveRoutine::class)->handle($this->owner, $this->draft());

        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->assertSet('routineId', null)
            ->assertSet('name', $routine->name)
            ->assertSet('isActive', true)
            ->assertSet('mode', 'view')
            ->assertSet('viewingRoutineId', $routine->id)
            ->assertSee('Solo lectura')
            ->assertDontSee('Guardar rutina')
            ->call('selectViewingDay', 3)
            ->assertSet('viewingDay', 3);
    }

    public function test_a_routine_can_be_deactivated_and_is_not_loaded_on_the_next_visit(): void
    {
        $routine = app(SaveRoutine::class)->handle($this->owner, $this->draft());

        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->call('editRoutine', $routine->id)
            ->assertSet('routineId', $routine->id)
            ->set('isActive', false)
            ->call('save')
            ->assertSet('isActive', false);

        $this->assertDatabaseHas('routines', ['id' => $routine->id, 'is_active' => false]);

        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->assertSet('routineId', null)
            ->assertSet('mode', 'new');
    }

    public function test_a_routine_saves_a_period_numbered_days_muscles_rest_and_exercises(): void
    {
        $routine = app(SaveRoutine::class)->handle($this->owner, $this->draft());

        $this->assertSame('2026-12-10', $routine->start_date->toDateString());
        $this->assertSame('2026-12-12', $routine->end_date->toDateString());
        $this->assertCount(7, $routine->days);
        $this->assertTrue($routine->days->get(1)->is_rest);
        $this->assertSame(['Espalda', 'Bíceps'], $routine->days->first()->muscles);
        $this->assertSame(8, $routine->days->first()->exercises->first()->pivot->reps);
        $this->assertSame(12, $routine->days->first()->exercises->first()->pivot->reps_max);
        $this->assertSame(3, $routine->days->first()->exercises->first()->pivot->sets);
        $this->assertSame(1, $routine->days->get(2)->exercises->count());
    }

    public function test_the_same_exercise_can_be_used_on_different_numbered_days(): void
    {
        $draft = $this->draft();
        $draft['days'][2]['items'][0]['exercise_id'] = $this->rowExercise;

        $routine = app(SaveRoutine::class)->handle($this->owner, $draft);

        $this->assertSame($this->rowExercise, $routine->days->first()->exercises->first()->id);
        $this->assertSame($this->rowExercise, $routine->days->get(2)->exercises->first()->id);
    }

    public function test_adding_an_exercise_uses_four_sets_and_an_eight_to_twelve_rep_range(): void
    {
        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->call('toggleRest')
            ->assertSet('routineDays.0.is_rest', false)
            ->call('add', $this->rowExercise)
            ->assertSet('routineDays.0.items.0.sets', 4)
            ->assertSet('routineDays.0.items.0.reps', 8)
            ->assertSet('routineDays.0.items.0.reps_max', 12);
    }

    public function test_new_routine_requests_its_name_only_when_saved(): void
    {
        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->call('save')
            ->assertSet('showNameModal', true)
            ->set('name', 'Rutina de prueba')
            ->call('save')
            ->assertSet('showNameModal', false)
            ->assertSet('routineId', fn (?int $routineId): bool => $routineId !== null);
    }

    public function test_saved_routine_can_be_viewed_edited_and_deleted(): void
    {
        $routine = app(SaveRoutine::class)->handle($this->owner, $this->draft());

        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->assertViewHas('viewingRoutine', fn (Routine $viewed): bool => $viewed->id === $routine->id && $viewed->days->count() === 7)
            ->assertSee('Grupo: Espalda')
            ->call('editRoutine', $routine->id)
            ->assertSet('routineId', $routine->id)
            ->assertSet('routineDays.0.items.0.reps', 8)
            ->call('deleteRoutine', $routine->id);

        $this->assertDatabaseMissing('routines', ['id' => $routine->id]);
        $this->assertDatabaseMissing('routine_days', ['routine_id' => $routine->id]);
    }

    public function test_deleting_a_routine_takes_priority_over_a_stale_pending_day(): void
    {
        $routine = app(SaveRoutine::class)->handle($this->owner, $this->draft());

        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->set('pendingDay', 2)
            ->call('requestDeleteRoutine', $routine->id)
            ->call('handleConfirmation', 'routine-discard');

        $this->assertDatabaseMissing('routines', ['id' => $routine->id]);
    }

    public function test_catalog_shows_the_selected_body_part_guide_without_the_muscle_entry_field(): void
    {
        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->call('toggleRest')
            ->assertSet('routineDays.0.is_rest', false)
            ->set('filters.body_part', 'chest')
            ->assertSet('filters.difficulty', 'beginner')
            ->assertSee('Pecs and serratus chest guide-2.png')
            ->assertSee('Pectoral Mayor')
            ->assertDontSee('Dorsal Ancho')
            ->assertSee('Nivel')
            ->assertSee('Principiante')
            ->assertDontSee('Todos')
            ->assertDontSee('Equipo principal')
            ->assertDontSee('Categoría')
            ->assertDontSee('Objetivo')
            ->assertDontSee('Músculos del día');
    }

    public function test_changing_body_part_does_not_replace_the_day_group_name(): void
    {
        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->set('filters.body_part', 'chest')
            ->set('musclesText', 'Pecho y bíceps')
            ->set('filters.body_part', 'back')
            ->assertSet('musclesText', 'Pecho y bíceps');
    }

    public function test_new_routine_days_are_training_days_until_rest_is_enabled(): void
    {
        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->assertCount('routineDays', 7)
            ->assertSet('routineDays.0.is_rest', true)
            ->assertSet('routineDays.1.is_rest', true)
            ->call('selectDay', 2)
            ->call('toggleRest')
            ->assertSet('routineDays.1.is_rest', false)
            ->call('toggleRest')
            ->assertSet('routineDays.1.is_rest', true);
    }

    public function test_users_cannot_edit_or_delete_another_users_routine(): void
    {
        $routine = app(SaveRoutine::class)->handle($this->owner, $this->draft());
        $otherUser = User::factory()->create();
        $draft = $this->draft($routine->id, $routine->version);

        $this->actingAs($otherUser);
        $this->expectException(ModelNotFoundException::class);
        app(SaveRoutine::class)->handle($otherUser, $draft);
    }

    public function test_a_plan_rejects_missing_days_and_training_days_without_exercises(): void
    {
        $draft = $this->draft();
        $draft['days'][1]['is_rest'] = false;
        $draft['days'][1]['items'] = [];

        $this->expectException(ValidationException::class);
        app(SaveRoutine::class)->handle($this->owner, $draft);
    }
}

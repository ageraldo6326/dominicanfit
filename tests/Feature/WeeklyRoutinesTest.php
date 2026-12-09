<?php

namespace Tests\Feature;

use App\Actions\Routines\SaveRoutineDay;
use App\Livewire\WeeklyRoutines;
use App\Models\RepdbExercise;
use App\Models\Routine;
use App\Models\RoutineWeekday;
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

    private array $draft;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepdbCatalogSeeder::class);
        $this->owner = User::factory()->create();
        $this->draft = ['mode' => 'new', 'weekday' => 1, 'dayVersion' => 0, 'name' => 'Espalda',
            'items' => [['exercise_id' => RepdbExercise::where('repdb_id', 'bent-over-db-row')->firstOrFail()->id,
                'sets' => 3, 'reps' => 8, 'rest_seconds' => 0]]];
    }

    public function test_guests_are_redirected_from_the_routines_page(): void
    {
        $this->get('/rutinas')->assertRedirect(route('login'));
    }

    public function test_authenticated_users_can_reload_the_routines_page(): void
    {
        $this->actingAs($this->owner)
            ->get('/rutinas')
            ->assertOk()
            ->assertSee('Mis rutinas');
    }

    public function test_save_reuse_and_rest_leave_original_intact(): void
    {
        $save = app(SaveRoutineDay::class);
        $monday = $save->handle($this->owner, $this->draft);
        $save->handle($this->owner, ['weekday' => 4, 'mode' => 'reuse', 'dayVersion' => 0,
            'routineId' => $monday->routine_id, 'routineVersion' => 1]);
        $this->assertDatabaseCount('routines', 1);
        $this->assertDatabaseCount('routine_weekdays', 2);
        $save->handle($this->owner, ['weekday' => 4, 'mode' => 'rest', 'dayVersion' => 1]);
        $this->assertNull(RoutineWeekday::where('weekday', '4')->firstOrFail()->routine_id);
        $this->assertEquals(8, $monday->fresh()->routine->exercises->first()->pivot->reps);
        $this->assertEquals(0, $monday->fresh()->routine->exercises->first()->pivot->rest_seconds);
    }

    public function test_cannot_assign_another_users_routine(): void
    {
        $save = app(SaveRoutineDay::class);
        $slot = $save->handle($this->owner, $this->draft);
        $other = User::factory()->create();
        try {
            $save->handle($other, ['weekday' => 2, 'mode' => 'reuse', 'dayVersion' => 0,
                'routineId' => $slot->routine_id, 'routineVersion' => 1]);
            $this->fail('Se permitió el acceso entre usuarios.');
        } catch (ModelNotFoundException $e) {
            $this->assertDatabaseMissing('routine_weekdays', ['user_id' => $other->id]);
        }
    }

    public function test_stale_day_cannot_overwrite_a_newer_save(): void
    {
        $save = app(SaveRoutineDay::class);
        $save->handle($this->owner, $this->draft);
        $this->expectException(ValidationException::class);
        $save->handle($this->owner, ['weekday' => 1, 'dayVersion' => 0, 'mode' => 'rest']);
    }

    public function test_invalid_entries_do_not_create_partial_routines(): void
    {
        $save = app(SaveRoutineDay::class);
        $row = $this->draft['items'][0];
        foreach ([[], [$row, $row], [$row + ['seconds' => 30]], [['exercise_id' => -1]]] as $items) {
            try {
                $save->handle($this->owner, array_replace($this->draft, ['items' => $items]));
                $this->fail('Se aceptó un borrador inválido.');
            } catch (ValidationException $e) {
                $this->assertDatabaseCount('routines', 0);
                $this->assertDatabaseCount('routine_weekdays', 0);
            }
        }
    }

    public function test_filters_order_reload_and_copy(): void
    {
        $this->actingAs($this->owner);
        $row = $this->draft['items'][0]['exercise_id'];
        $push = RepdbExercise::where('repdb_id', 'push-up')->firstOrFail()->id;
        Livewire::test(WeeklyRoutines::class)->call('selectDay', 1)
            ->set('filters.equipment', 'dumbbell')->set('filters.body_part', 'back')
            ->assertViewHas('muscleGuides', fn (array $guides): bool => $guides['back'][0]['file'] === 'DominicanFit back muscle selector-5.png')
            ->assertViewHas('options', fn (array $options): bool => count($options['muscle']) > 0)
            ->assertViewHas('results', fn ($p) => $p->total() === 14)
            ->set('withoutExtra', true)->assertViewHas('results', fn ($p) => $p->total() === 11)
            ->set('name', 'Día A')->call('add', $row)->call('clearFilters')->call('add', $push)
            ->call('move', 1, -1)->call('save')->assertHasNoErrors();
        Livewire::test(WeeklyRoutines::class)->call('selectDay', 1)
            ->assertSet('name', 'Día A')->assertSet('items.0.exercise_id', $push)
            ->call('selectDay', 3)->call('choose', (string) Routine::firstOrFail()->id)
            ->call('customize', true)->set('name', 'Día B')->call('remove', 0)
            ->call('save')->assertHasNoErrors();
        $this->assertDatabaseCount('routines', 2);
        $this->assertSame(2, Routine::where('name', 'Día A')->firstOrFail()->exercises()->count());
    }

    public function test_muscle_filter_matches_primary_and_secondary_muscles(): void
    {
        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->set('filters.body_part', 'back')
            ->set('filters.muscle', 'erector_spinae')
            ->assertViewHas('results', fn ($p): bool => $p->total() > 0
                && $p->getCollection()->every(
                    fn (RepdbExercise $exercise): bool => in_array('erector_spinae', [
                        ...$exercise->primary_muscles,
                        ...$exercise->secondary_muscles,
                    ], true)
                ));
    }

    public function test_unsaved_changes_request_confirmation_before_changing_day(): void
    {
        Livewire::actingAs($this->owner)->test(WeeklyRoutines::class)
            ->set('name', 'Borrador')
            ->assertSet('dirty', true)
            ->call('requestSelectDay', 2)
            ->assertSet('weekday', 2)
            ->assertSet('name', 'Borrador')
            ->assertDispatched('open-confirmation', action: 'routine-discard')
            ->call('handleConfirmation', 'other-action')
            ->assertSet('name', 'Borrador');
    }
}

<?php

namespace Tests\Feature;

use App\Models\RepdbExercise;
use App\Models\User;
use Database\Seeders\RepdbCatalogSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class RepdbCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_repeats_without_changing_ids_or_losing_spanish_data(): void
    {
        $this->seed(RepdbCatalogSeeder::class);
        $ids = RepdbExercise::orderBy('id')->pluck('id', 'repdb_id')->all();

        $this->assertCount(708, $ids);

        $this->seed(RepdbCatalogSeeder::class);

        $this->assertSame($ids, RepdbExercise::orderBy('id')->pluck('id', 'repdb_id')->all());
        $this->assertDatabaseCount('repdb_catalogs', 1);
        $this->assertDatabaseCount('repdb_exercises', 708);
        $this->assertDatabaseCount('routines', 0);
        $this->assertSame(217, RepdbExercise::where('is_bodyweight', true)->count());
        $this->assertSame(88, RepdbExercise::where('equipment', 'dumbbell')->count());
        $this->assertSame(60, RepdbExercise::where('equipment', 'dumbbell')->whereJsonLength('additional_required_equipment', 0)->count());
        $this->assertSame(['start', 'peak'], RepdbExercise::findOrFail($ids['bent-over-db-row'])->images['flat']);
        $this->assertSame(['main'], RepdbExercise::findOrFail($ids['90-90-hold'])->images['flat']);
        $this->assertSame([], RepdbExercise::findOrFail($ids['savasana'])->primary_muscles);
    }

    public function test_routines_and_weekdays_are_owned_by_the_authenticated_user(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $routine = $owner->routines()->create(['name' => 'Piernas']);

        $this->assertTrue(Gate::forUser($owner)->allows('view', $routine));
        $this->assertFalse(Gate::forUser($otherUser)->allows('view', $routine));
        $this->assertTrue($owner->routines->contains($routine));
        $this->assertFalse($owner->routineWeekdays()->exists());
    }

    public function test_reimport_updates_catalog_content_without_breaking_existing_routine_links(): void
    {
        $this->seed(RepdbCatalogSeeder::class);
        $owner = User::factory()->create();
        $routine = $owner->routines()->create(['name' => 'Movilidad']);
        $exercise = RepdbExercise::where('repdb_id', 'savasana')->firstOrFail();
        $routine->exercises()->attach($exercise->id, ['position' => 1]);

        DB::table('repdb_exercises')->where('id', $exercise->id)->update(['name_es' => 'Nombre local']);
        $this->seed(RepdbCatalogSeeder::class);

        $this->assertDatabaseHas('repdb_exercises', [
            'id' => $exercise->id,
            'repdb_id' => 'savasana',
            'name_es' => 'Postura del Cadáver',
        ]);
        $this->assertDatabaseHas('routine_exercises', [
            'routine_id' => $routine->id,
            'exercise_id' => $exercise->id,
            'position' => 1,
        ]);
    }

    public function test_database_rejects_duplicate_routine_exercises(): void
    {
        $this->seed(RepdbCatalogSeeder::class);
        $owner = User::factory()->create();
        $routine = $owner->routines()->create(['name' => 'Fuerza']);
        $exercise = RepdbExercise::firstOrFail();

        $routine->exercises()->attach($exercise->id, ['position' => 1]);

        $this->expectException(QueryException::class);
        $routine->exercises()->attach($exercise->id, ['position' => 2]);
    }

    public function test_database_rejects_assigning_another_users_routine_to_a_weekday(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $routine = $owner->routines()->create(['name' => 'Fuerza']);

        $this->expectException(QueryException::class);
        DB::table('routine_weekdays')->insert([
            'user_id' => $otherUser->id,
            'weekday' => 1,
            'routine_id' => $routine->id,
            'version' => 1,
        ]);
    }
}

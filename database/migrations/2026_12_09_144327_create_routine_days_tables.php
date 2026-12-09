<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routine_days', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('routine_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('day_number');
            $table->boolean('is_rest')->default(false);
            $table->json('muscles')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['routine_id', 'day_number']);
        });

        Schema::create('routine_day_exercises', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('routine_day_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('repdb_exercises')->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->unsignedSmallInteger('sets')->nullable();
            $table->unsignedSmallInteger('reps')->nullable();
            $table->unsignedInteger('seconds')->nullable();
            $table->unsignedInteger('rest_seconds')->nullable();
            $table->unique(['routine_day_id', 'position']);
            $table->unique(['routine_day_id', 'exercise_id']);
        });

        foreach (DB::table('routines')->pluck('id') as $routineId) {
            $dayId = DB::table('routine_days')->insertGetId([
                'routine_id' => $routineId,
                'day_number' => 1,
                'is_rest' => false,
                'muscles' => json_encode([]),
                'version' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach (DB::table('routine_exercises')->where('routine_id', $routineId)->get() as $row) {
                DB::table('routine_day_exercises')->insert([
                    'routine_day_id' => $dayId,
                    'exercise_id' => $row->exercise_id,
                    'position' => $row->position,
                    'sets' => $row->sets,
                    'reps' => $row->reps,
                    'seconds' => $row->seconds,
                    'rest_seconds' => $row->rest_seconds,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('routine_day_exercises');
        Schema::dropIfExists('routine_days');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routines', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 100);
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['user_id', 'name']);
            $table->unique(['user_id', 'id']);
        });

        Schema::create('routine_exercises', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('routine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained('repdb_exercises')->restrictOnDelete();
            $table->unsignedSmallInteger('position');
            $table->unsignedSmallInteger('sets')->nullable();
            $table->unsignedSmallInteger('reps')->nullable();
            $table->unsignedInteger('seconds')->nullable();
            $table->unsignedInteger('rest_seconds')->nullable();
            $table->unique(['routine_id', 'position']);
            $table->unique(['routine_id', 'exercise_id']);
        });

        Schema::create('routine_weekdays', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('weekday', ['1', '2', '3', '4', '5', '6', '7']);
            $table->unsignedBigInteger('routine_id')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestamps();
            $table->unique(['user_id', 'weekday']);
            $table->foreign(['user_id', 'routine_id'], 'df_weekday_owner')
                ->references(['user_id', 'id'])->on('routines')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routine_weekdays');
        Schema::dropIfExists('routine_exercises');
        Schema::dropIfExists('routines');
    }
};

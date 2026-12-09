<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('routine_day_exercises', function (Blueprint $table): void {
            $table->unsignedSmallInteger('reps_max')->nullable()->after('reps');
        });
    }

    public function down(): void
    {
        Schema::table('routine_day_exercises', function (Blueprint $table): void {
            $table->dropColumn('reps_max');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repdb_catalogs', function (Blueprint $table): void {
            $table->id();
            $table->string('source', 64)->unique();
            $table->json('metadata');
            $table->timestamps();
        });

        Schema::create('repdb_exercises', function (Blueprint $table): void {
            $table->id();
            $table->string('repdb_id', 128)->unique();
            $table->string('name_es')->index();
            $table->text('description_es');
            foreach (['category', 'body_part', 'difficulty', 'force_type', 'mechanic'] as $field) {
                $table->string($field, 64)->index();
            }
            $table->string('equipment', 96)->nullable()->index();
            $table->boolean('is_bodyweight')->index();
            $table->boolean('is_unilateral');
            foreach (['goals', 'primary_muscles', 'secondary_muscles', 'instructions_es', 'tips_es',
                'additional_required_equipment', 'equipment_alternatives', 'images', 'source_data'] as $field) {
                $table->json($field);
            }
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repdb_exercises');
        Schema::dropIfExists('repdb_catalogs');
    }
};

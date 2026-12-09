<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('body_fat_measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('measured_on');
            $table->string('method', 10);
            $table->decimal('fat_percent', 4, 1);
            $table->decimal('weight_value', 6, 2)->nullable();
            $table->char('weight_unit', 2)->nullable();
            $table->json('calculation_snapshot')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'measured_on', 'method']);
            $table->index(['user_id', 'method', 'measured_on']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('body_fat_measurements');
    }
};

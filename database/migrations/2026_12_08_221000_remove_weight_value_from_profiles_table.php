<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('profiles', 'weight_value')) {
            Schema::table('profiles', function (Blueprint $table): void {
                $table->dropColumn('weight_value');
            });
        }
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table): void {
            $table->decimal('weight_value', 6, 2)->nullable()->after('height_cm');
        });
    }
};

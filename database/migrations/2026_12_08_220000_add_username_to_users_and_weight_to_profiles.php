<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 40)->nullable()->unique()->after('name');
        });

        DB::table('users')->orderBy('id')->eachById(function (object $user): void {
            $baseUsername = Str::slug(Str::before($user->email, '@')) ?: 'usuario';

            DB::table('users')
                ->where('id', $user->id)
                ->update(['username' => $baseUsername.'-'.$user->id]);
        });

        Schema::table('profiles', function (Blueprint $table): void {
            $table->decimal('weight_value', 6, 2)->nullable()->after('height_cm');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table): void {
            $table->dropColumn('weight_value');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique('users_username_unique');
            $table->dropColumn('username');
        });
    }
};

<?php

use App\Livewire\Dashboard;
use App\Livewire\Diets;
use App\Livewire\WeeklyRoutines;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('dominicanfit.publico.inicio');
})->name('home');

Route::view('privacidad', 'dominicanfit.publico.privacidad')->name('privacidad');

Route::get('dashboard', Dashboard::class)
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('progreso', 'bodycomposition')->name('progreso');
    Volt::route('resumen', 'bodycomposition')->name('resumen');
    Volt::route('calendario', 'measurementcalendar')->name('calendario');
    Volt::route('historial', 'measurementhistory')->name('historial');
    Route::get('rutinas', WeeklyRoutines::class)->name('routines.index');
    Route::get('mi-dieta', Diets::class)->name('diets.index');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

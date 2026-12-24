<?php

use App\Http\Controllers\PublicGuideController;
use App\Livewire\Dashboard;
use App\Livewire\Diets;
use App\Livewire\Sleep;
use App\Livewire\WeeklyRoutines;
use App\Support\DominicanFit\GuiaPublica;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('dominicanfit.publico.inicio');
})->name('home');

Route::view('privacidad', 'dominicanfit.publico.privacidad')->name('privacidad');

Route::get('guias', [PublicGuideController::class, 'index'])->name('guides.index');
Route::get('guias/{slug}', [PublicGuideController::class, 'show'])->name('guides.show');

$staticPublicMiddleware = [
    AddQueuedCookiesToResponse::class,
    EncryptCookies::class,
    ShareErrorsFromSession::class,
    StartSession::class,
    VerifyCsrfToken::class,
];

Route::get('sitemap.xml', function () {
    return response()->view('sitemap', [
        'urls' => collect([
            ['loc' => route('home')],
            ['loc' => route('privacidad')],
            ['loc' => route('guides.index')],
        ])->merge(collect(GuiaPublica::publicadas())->map(fn (array $guide): array => [
            'loc' => route('guides.show', $guide['slug']),
        ]))->values(),
    ])->header('Content-Type', 'application/xml; charset=UTF-8')
        ->header('Cache-Control', 'public, max-age=3600');
})->withoutMiddleware($staticPublicMiddleware)->name('sitemap');

Route::get('robots.txt', function () {
    return response("User-agent: *\nAllow: /\nDisallow: /dashboard\nDisallow: /progreso\nDisallow: /resumen\nDisallow: /calendario\nDisallow: /historial\nDisallow: /rutinas\nDisallow: /mi-dieta\nDisallow: /mi-descanso\nDisallow: /settings\nSitemap: ".rtrim(config('app.url'), '/')."/sitemap.xml\n", 200, [
        'Content-Type' => 'text/plain; charset=UTF-8',
    ])->header('Cache-Control', 'public, max-age=3600');
})->withoutMiddleware($staticPublicMiddleware)->name('robots');

Route::get('dashboard', Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('progreso', 'bodycomposition')->name('progreso');
    Volt::route('resumen', 'bodycomposition')->name('resumen');
    Volt::route('calendario', 'measurementcalendar')->name('calendario');
    Volt::route('historial', 'measurementhistory')->name('historial');
    Route::get('rutinas', WeeklyRoutines::class)->name('routines.index');
    Route::get('mi-dieta', Diets::class)->name('diets.index');
    Route::get('mi-descanso', Sleep::class)->name('sleep.index');
    Route::get('mi-descanso/marea-baja.mp3', function (Request $request) {
        $path = public_path('dominicanfit/sueno/marea-baja.mp3');
        abort_unless(is_file($path), 404);

        $size = filesize($path);
        $range = $request->header('Range');
        $start = 0;
        $end = $size - 1;

        if (is_string($range) && preg_match('/bytes=(\d*)-(\d*)/', $range, $matches) === 1) {
            if ($matches[1] === '') {
                $start = max(0, $size - (int) $matches[2]);
            } else {
                $start = (int) $matches[1];
                $end = $matches[2] === '' ? $end : (int) $matches[2];
            }
        }

        if ($start < 0 || $start >= $size || $end < $start) {
            abort(416, headers: ['Content-Range' => "bytes */{$size}"]);
        }
        $end = min($end, $size - 1);
        $length = $end - $start + 1;
        $handle = fopen($path, 'rb');
        fseek($handle, $start);
        $body = fread($handle, $length);
        fclose($handle);

        return response($body, $range ? 206 : 200, [
            'Accept-Ranges' => 'bytes',
            'Content-Length' => (string) $length,
            'Content-Range' => "bytes {$start}-{$end}/{$size}",
            'Content-Type' => 'audio/mpeg',
        ]);
    })->name('sleep.audio');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

<?php

namespace App\Http\Controllers;

use App\Support\DominicanFit\GuiaPublica;
use Illuminate\Http\Response;

class PublicGuideController extends Controller
{
    public function index(): Response
    {
        return response()->view('dominicanfit.guias.index', [
            'guides' => GuiaPublica::publicadas(),
        ])->header('Cache-Control', 'public, max-age=0, s-maxage=600, stale-while-revalidate=60');
    }

    public function show(string $slug): Response
    {
        $guide = GuiaPublica::buscar($slug);

        abort_unless($guide !== null && $guide['status'] === 'published', 404);

        return response()->view('dominicanfit.guias.show', [
            'guide' => $guide,
            'relatedGuides' => GuiaPublica::relacionadas($guide['related']),
        ])->header('Cache-Control', 'public, max-age=0, s-maxage=600, stale-while-revalidate=60');
    }
}

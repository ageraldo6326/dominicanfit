<?php

namespace App\Http\Controllers;

use App\Support\DominicanFit\GuiaPublica;
use Illuminate\Contracts\View\View;

class PublicGuideController extends Controller
{
    public function index(): View
    {
        return view('dominicanfit.guias.index', [
            'guides' => GuiaPublica::publicadas(),
        ]);
    }

    public function show(string $slug): View
    {
        $guide = GuiaPublica::buscar($slug);

        abort_unless($guide !== null && $guide['status'] === 'published', 404);

        return view('dominicanfit.guias.show', [
            'guide' => $guide,
            'relatedGuides' => GuiaPublica::relacionadas($guide['related']),
        ]);
    }
}

<?php

use App\Support\DominicanFit\GuiaPublica;

test('la portada y el indice exponen el nuevo recorrido editorial', function () {
    $this->withoutVite()->get(route('home'))
        ->assertOk()
        ->assertSeeText('Rutinas de ejercicio y alimentación para tus metas')
        ->assertSeeText('Tu cuerpo, tu progreso.')
        ->assertSee(route('guides.index'))
        ->assertSee(route('guides.show', 'como-bajar-de-peso'));

    $this->withoutVite()->get(route('guides.index'))
        ->assertOk()
        ->assertSeeText('Guías de fitness para empezar y progresar')
        ->assertSeeText('Bajar de peso')
        ->assertSeeText('Ganar músculo')
        ->assertSeeText('Entrenar en casa')
        ->assertSeeText('Dormir mejor');
});

test('cada guía publicada tiene html inicial, seo y schema', function () {
    foreach (GuiaPublica::publicadas() as $guide) {
        $response = $this->withoutVite()->get(route('guides.show', $guide['slug']));

        $response->assertOk()
            ->assertSeeText($guide['h1'])
            ->assertSee('name="description"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('application/ld+json', false)
            ->assertSee(route('guides.index'));

        expect(substr_count($response->getContent(), '<h1'))->toBe(1);
    }
});

test('los slugs desconocidos devuelven 404', function () {
    $this->withoutVite()->get('/guias/no-existe')->assertNotFound();
});

test('sitemap y robots solo anuncian urls publicas', function () {
    $sitemap = $this->withoutVite()->get(route('sitemap'));
    $sitemap->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    $sitemap->assertSee(route('home'))->assertSee(route('guides.index'))->assertSee(route('guides.show', 'como-dormir-mejor'));
    $sitemap->assertDontSee('/dashboard')->assertDontSee('/login');

    $this->get(route('robots'))
        ->assertOk()
        ->assertSee('Sitemap: '.rtrim(config('app.url'), '/').'/sitemap.xml')
        ->assertSee('Disallow: /dashboard');
});

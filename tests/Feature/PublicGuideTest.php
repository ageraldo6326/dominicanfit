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

test('el indice de guias declara sus migas en json ld', function () {
    $this->withoutVite()->get(route('guides.index'))
        ->assertOk()
        ->assertSee('application/ld+json', false)
        ->assertSee('BreadcrumbList', false)
        ->assertSee(route('guides.index'), false);
});

test('las guias publicas usan cache controlada y no crean cookies de sesion', function () {
    $response = $this->withoutVite()->get(route('guides.index'));

    $response->assertOk()->assertHeader('Cache-Control', 'max-age=0, public, s-maxage=600, stale-while-revalidate=60');
    expect($response->headers->has('Set-Cookie'))->toBeFalse();
});

test('las respuestas web incluyen cabeceras de seguridad', function () {
    $this->withoutVite()->get(route('home'))
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});

test('el host www redirige al host canonico', function () {
    $this->withoutVite()
        ->get('http://www.localhost/guias')
        ->assertRedirect('http://localhost/guias');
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

test('sitemap y robots usan cache publica sin cookies', function () {
    foreach ([route('sitemap'), route('robots')] as $url) {
        $response = $this->withoutVite()->get($url);

        $response->assertOk()->assertHeader('Cache-Control', 'max-age=3600, public');
        expect($response->headers->has('Set-Cookie'))->toBeFalse();
    }
});

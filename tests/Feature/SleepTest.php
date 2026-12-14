<?php

use App\Livewire\Sleep;
use App\Models\User;
use App\Support\DominicanFit\GuiaDescanso;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('keeps the sleep guide available without a routine or diet', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('sleep.index'))
        ->assertOk()
        ->assertSee('Mi descanso')
        ->assertSee('Para esta noche')
        ->assertSee('Cuándo buscar ayuda')
        ->assertSee('Marea baja')
        ->assertSee('tu menú');
});

it('renders all editorial sections and eleven sources', function () {
    $guide = app(GuiaDescanso::class)->cargar();
    $user = User::factory()->create();

    Livewire::actingAs($user)->test(Sleep::class)
        ->assertSee('Guía de sueño')
        ->assertSee('¿Cuánto necesito dormir?')
        ->assertSee('¿Qué puedo hacer desde que me levanto?')
        ->assertSee('Fuentes consultadas');

    expect($guide['guia']['pasos'])->toHaveCount(3)
        ->and($guide['guia']['temas'])->toHaveCount(8)
        ->and($guide['guia']['fuentes'])->toHaveCount(11);
});

it('opens an allowed topic and ignores invalid topic input', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('sleep.index', ['tema' => 'ejercicio']))
        ->assertOk()
        ->assertSee('id="ejercicio"', false)
        ->assertSee('Ver mis rutinas');

    $this->actingAs($user)->get(route('sleep.index', ['tema' => ['recuperacion']]))
        ->assertOk()
        ->assertSee('Guía de sueño');
});

it('links sleep back to the real routines and diet routes', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->get(route('sleep.index'))
        ->assertSee(route('routines.index'), false)
        ->assertSee(route('diets.index'), false);
});

it('keeps the sleep route private and exposes local media', function () {
    $this->get(route('sleep.index'))->assertRedirect();

    expect(is_file(public_path('dominicanfit/sueno/descanso-ff.webp')))->toBeTrue()
        ->and(is_file(public_path('dominicanfit/sueno/marea-baja.mp3')))->toBeTrue();
});

it('serves the sleep audio with byte ranges', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withHeaders(['Range' => 'bytes=0-1023'])
        ->get(route('sleep.audio'))
        ->assertStatus(206)
        ->assertHeader('Accept-Ranges', 'bytes')
        ->assertHeader('Content-Range', 'bytes 0-1023/3600954')
        ->assertHeader('Content-Length', '1024')
        ->assertHeader('Content-Type', 'audio/mpeg');
});

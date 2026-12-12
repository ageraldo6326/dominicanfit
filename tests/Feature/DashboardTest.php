<?php

use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get('/dashboard');
    $response->assertRedirect('/login');
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get('/dashboard');
    $response->assertStatus(200)->assertSeeText('Salir');
});

test('the Futuristic Fitness theme is limited to the Progreso pilot', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->get('/progreso')
        ->assertOk()
        ->assertSee('data-df-theme="futuristic"', false);

    $this->get('/resumen')
        ->assertOk()
        ->assertDontSee('data-df-theme="futuristic"', false);
});

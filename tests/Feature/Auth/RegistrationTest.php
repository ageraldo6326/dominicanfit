<?php

use App\Models\User;
use Livewire\Volt\Volt;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = Volt::test('auth.register')
        ->set('name', 'Test User')
        ->set('username', 'test_user')
        ->set('email', 'test@example.com')
        ->set('displayName', 'Test Fitness')
        ->set('birthDate', '1986-01-15')
        ->set('sex', 'M')
        ->set('weightUnit', 'kg')
        ->set('heightFeet', '5')
        ->set('heightInches', '10')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();

    $user = User::where('email', 'test@example.com')->firstOrFail();

    expect($user->profile->display_name)->toBe('Test Fitness')
        ->and($user->profile->sex)->toBe('M')
        ->and($user->profile->weight_unit)->toBe('kg')
        ->and((float) $user->profile->height_cm)->toBe(177.8);
});

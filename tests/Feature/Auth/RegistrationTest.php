<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Livewire\Volt\Volt;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    Notification::fake();

    $response = Volt::test('auth.register')
        ->set('name', 'Test User')
        ->set('username', 'test_user')
        ->set('email', 'test@example.com')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('verification.notice', absolute: false));

    $this->assertAuthenticated();

    $user = User::where('email', 'test@example.com')->firstOrFail();

    expect($user->email_verified_at)->toBeNull();

    Notification::assertSentTo($user, VerifyEmail::class);

    expect($user->profile->display_name)->toBe('Test User')
        ->and($user->profile->sex)->toBeNull()
        ->and($user->profile->height_cm)->toBeNull();
});

test('registration only renders the initial account fields', function () {
    $response = $this->get('/register');

    $response->assertOk()
        ->assertSee('Nombre completo')
        ->assertSee('Nombre de usuario')
        ->assertSee('Correo electrónico')
        ->assertSee('Confirmar contraseña')
        ->assertDontSee('Nombre para mostrar')
        ->assertDontSee('Fecha de nacimiento')
        ->assertDontSee('Unidad de peso')
        ->assertDontSee('Estatura');
});

test('registration normalizes the email before checking uniqueness', function () {
    Notification::fake();

    User::factory()->create(['email' => 'existing@example.com']);

    $response = Volt::test('auth.register')
        ->set('name', 'Test User')
        ->set('username', 'test_user')
        ->set('email', ' EXISTING@EXAMPLE.COM ')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register');

    $response->assertHasErrors(['email']);

    expect(User::where('email', 'existing@example.com')->count())->toBe(1);
    Notification::assertNothingSent();
});

test('registration shows a Spanish message for an invalid username format', function () {
    $response = Volt::test('auth.register')
        ->set('name', 'Test User')
        ->set('username', 'usuario invalido')
        ->set('email', 'test@example.com')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register');

    $response->assertHasErrors(['username' => 'alpha_dash']);
    expect($response->errors()->first('username'))->toBe('El nombre de usuario solo puede contener letras, números, guiones y guiones bajos.');
});

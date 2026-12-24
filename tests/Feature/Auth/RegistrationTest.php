<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Livewire\Volt\Volt;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200)
        ->assertSee('Usa al menos 8 caracteres.')
        ->assertSee('wire:model.blur="email"', false)
        ->assertSee('aria-describedby="password-help"', false)
        ->assertDontSee('aria-invalid="true"', false);
});

test('empty registration shows one Spanish instruction per required field', function () {
    $response = Volt::test('auth.register')->call('register');

    $response->assertHasErrors(['name', 'username', 'email', 'password', 'password_confirmation']);

    expect($response->errors()->first('name'))->toBe('Escribe tu nombre.')
        ->and($response->errors()->first('username'))->toBe('Elige un nombre de usuario.')
        ->and($response->errors()->first('email'))->toBe('Escribe tu correo electrónico.')
        ->and($response->errors()->first('password'))->toBe('Crea una contraseña.')
        ->and($response->errors()->first('password_confirmation'))->toBe('Vuelve a escribir tu contraseña.');
});

test('registration keeps valid fields and reports email and confirmation errors together', function () {
    $response = Volt::test('auth.register')
        ->set('name', 'Ana Pérez')
        ->set('username', 'ana_perez')
        ->set('email', 'ana@')
        ->set('password', 'password')
        ->set('password_confirmation', 'passworx')
        ->call('register');

    $response->assertHasErrors(['email', 'password_confirmation'])
        ->assertHasNoErrors('name', 'username', 'password');

    expect($response->errors()->first('email'))->toBe('Revisa tu correo. Debe tener un formato como nombre@ejemplo.com.')
        ->and($response->errors()->first('password_confirmation'))->toBe('Las contraseñas no coinciden. Revisa la segunda.');
});

test('registration shows the active minimum password policy', function () {
    $response = Volt::test('auth.register')
        ->set('name', 'Ana Pérez')
        ->set('username', 'ana_perez')
        ->set('email', 'ana@example.com')
        ->set('password', 'short')
        ->set('password_confirmation', 'short')
        ->call('register');

    $response->assertHasErrors(['password']);

    expect($response->errors()->first('password'))->toBe('Usa al menos 8 caracteres.');
});

test('registration validates a typed email when it loses focus', function () {
    $response = Volt::test('auth.register')
        ->set('email', 'ana@')
        ->call('validateField', 'email');

    $response->assertHasErrors(['email']);
    expect($response->errors()->first('email'))->toBe('Revisa tu correo. Debe tener un formato como nombre@ejemplo.com.');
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

    $response->assertHasErrors(['username']);
    expect($response->errors()->first('username'))->toBe('Usa solo letras, números, guiones y guiones bajos.');
});

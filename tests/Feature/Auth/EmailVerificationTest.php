<?php

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Livewire\Volt\Volt;

test('email verification screen can be rendered', function () {
    $user = User::factory()->unverified()->create();

    $response = $this->actingAs($user)->get('/verify-email');

    $response->assertStatus(200)
        ->assertSee('data-df-theme="futuristic"', false)
        ->assertSeeText('Revisa tu correo')
        ->assertSeeText('Reenviar correo')
        ->assertSeeText('Cerrar sesión')
        ->assertDontSeeText('Log out');
});

test('pending users can resend one verification email from the notice', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create();

    Volt::actingAs($user)->test('auth.verify-email')->call('sendVerification');

    Notification::assertSentTo($user, VerifyEmail::class);
});

test('verification email contains the DominicanFit subject and signed link', function () {
    Notification::fake();
    $user = User::factory()->unverified()->create(['name' => 'Ana <Atleta>']);

    Volt::actingAs($user)->test('auth.verify-email')->call('sendVerification');

    Notification::assertSentTo($user, VerifyEmail::class, function (VerifyEmail $notification) use ($user): bool {
        $mail = $notification->toMail($user);
        $rendered = $mail->render();

        expect($mail->subject)->toBe('Confirma tu correo y activa tu cuenta de DominicanFit')
            ->and(str_contains($rendered, 'Verificar mi correo'))->toBeTrue()
            ->and(str_contains($rendered, 'verify-email/'.$user->id.'/'))->toBeTrue()
            ->and(str_contains($rendered, '&lt;Atleta&gt;'))->toBeTrue();

        return true;
    });
});

test('verified middleware blocks unverified users from private modules', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('verification.notice'));
});

test('email can be verified', function () {
    $user = User::factory()->unverified()->create();

    Event::fake();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->email)]
    );

    $response = $this->actingAs($user)->get($verificationUrl);

    Event::assertDispatched(Verified::class);

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
    $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
});

test('email is not verified with invalid hash', function () {
    $user = User::factory()->unverified()->create();

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1('wrong-email')]
    );

    $response = $this->actingAs($user)->get($verificationUrl);

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
    $response->assertRedirect(route('verification.notice'));
    $this->get(route('verification.notice'))->assertSee('Este enlace venció o no es válido. Solicita uno nuevo.');
});

test('clicking a valid verification link twice preserves the original date', function () {
    $user = User::factory()->unverified()->create();
    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->email)]
    );

    $this->actingAs($user)->get($verificationUrl);
    $verifiedAt = $user->fresh()->email_verified_at;
    $response = $this->actingAs($user)->get($verificationUrl);

    expect($user->fresh()->email_verified_at->equalTo($verifiedAt))->toBeTrue();
    $response->assertRedirect(route('dashboard', absolute: false).'?verified=already');
});

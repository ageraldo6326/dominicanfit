<?php

use App\Models\User;
use App\Notifications\TestEmailNotification;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

test('test mail command sends a diagnostic email without creating an account', function () {
    NotificationFacade::fake();

    $this->artisan('mail:test', ['email' => 'cliente@example.com'])
        ->expectsOutputToContain('Correo de prueba enviado a cliente@example.com')
        ->assertSuccessful();

    NotificationFacade::assertSentOnDemand(
        TestEmailNotification::class,
        function (Notification $notification, array $channels, object $notifiable): bool {
            return $notifiable->routes['mail'] === 'cliente@example.com'
                && $channels === ['mail'];
        },
    );

    expect(User::query()->count())->toBe(0);
});

test('test mail command rejects an invalid email without sending', function () {
    NotificationFacade::fake();

    $this->artisan('mail:test', ['email' => 'no-es-un-correo'])
        ->expectsOutputToContain('El correo debe ser válido.')
        ->assertFailed();

    NotificationFacade::assertNothingSent();
});

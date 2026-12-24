<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void {}

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        VerifyEmail::toMailUsing(function (object $notifiable, string $url): MailMessage {
            $minutes = config('auth.verification.expire', 60);

            return (new MailMessage)
                ->subject('Confirma tu correo y activa tu cuenta de DominicanFit')
                ->greeting('¡Hola, '.$notifiable->name.'!')
                ->line('Gracias por registrarte en DominicanFit. Confirma tu correo para acceder a tus rutinas y llevar un registro de tu progreso.')
                ->action('Verificar mi correo', $url)
                ->line("Este enlace vence en {$minutes} minutos. Si el botón no funciona, copia y pega este enlace en tu navegador:")
                ->line($url)
                ->line('Si no creaste esta cuenta, puedes ignorar este mensaje.')
                ->salutation('Equipo de DominicanFit');
        });
    }
}

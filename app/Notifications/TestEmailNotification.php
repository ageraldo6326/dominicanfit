<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TestEmailNotification extends Notification
{
    use Queueable;

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Prueba de correo · DominicanFit')
            ->greeting('Correo de prueba')
            ->line('Este mensaje confirma que DominicanFit puede enviar correos usando el transporte configurado.')
            ->line('No se creó ninguna cuenta ni se modificó la base de datos.')
            ->line('Si recibes este mensaje, el transporte SMTP, el remitente y la recepción básica están funcionando.')
            ->salutation('Equipo de DominicanFit');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}

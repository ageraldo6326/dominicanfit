<?php

namespace App\Console\Commands;

use App\Notifications\TestEmailNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SendTestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'mail:test {email : Correo destinatario de la prueba}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envía un correo de diagnóstico sin crear una cuenta';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->error('El correo debe ser válido.');

            return self::FAILURE;
        }

        try {
            Notification::route('mail', $email)->notify(new TestEmailNotification);
        } catch (TransportExceptionInterface $exception) {
            report($exception);
            $this->error('No se pudo enviar el correo. Revisa la configuración SMTP y los logs.');

            return self::FAILURE;
        }

        $this->info("Correo de prueba enviado a {$email}");

        return self::SUCCESS;
    }
}

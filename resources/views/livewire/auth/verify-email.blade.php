<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

new #[Layout('components.layouts.auth')] class extends Component {
    public int $retryAfter = 0;

    public function mount(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        $this->retryAfter = RateLimiter::availableIn(
            'verification-minute:'.Auth::id().'|'.request()->ip(),
        );
    }

    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        $user = Auth::user();
        $minuteKey = 'verification-minute:'.$user->getAuthIdentifier().'|'.request()->ip();
        $hourKey = 'verification-hour:'.$user->getAuthIdentifier();

        if (RateLimiter::tooManyAttempts($minuteKey, 1)) {
            $seconds = RateLimiter::availableIn($minuteKey);

            throw ValidationException::withMessages([
                'email' => "Espera {$seconds} segundos antes de solicitar otro correo.",
            ]);
        }

        if (RateLimiter::tooManyAttempts($hourKey, 5)) {
            $seconds = RateLimiter::availableIn($hourKey);

            throw ValidationException::withMessages([
                'email' => "Has alcanzado el límite de reenvíos. Intenta de nuevo en {$seconds} segundos.",
            ]);
        }

        RateLimiter::hit($minuteKey, 60);
        RateLimiter::hit($hourKey, 3600);
        $this->retryAfter = 60;
        try {
            $user->sendEmailVerificationNotification();
        } catch (TransportExceptionInterface $exception) {
            report($exception);
            Session::flash('verification-send-failed', 'No pudimos enviar el correo. Intenta de nuevo en unos minutos.');

            return;
        }

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="mt-4 flex flex-col gap-6">
    <div class="text-center text-sm text-gray-600">
        <h1 class="text-xl font-bold text-gray-900">Revisa tu correo</h1>
        <p class="mt-2">Para activar tu cuenta de DominicanFit, abre el enlace que enviamos a <strong>{{ Auth::user()->email }}</strong>. Si no lo encuentras, revisa la carpeta de spam.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="font-medium text-center text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    @if (session('verification-error'))
        <div class="font-medium text-center text-sm text-red-600" role="alert">
            {{ session('verification-error') }}
        </div>
    @endif

    @if (session('verification-send-failed'))
        <div class="font-medium text-center text-sm text-red-600" role="alert">
            {{ session('verification-send-failed') }}
        </div>
    @endif

    <div class="flex flex-col items-center justify-between space-y-3">
        <flux:button wire:click="sendVerification" wire:loading.attr="disabled" wire:target="sendVerification" variant="primary" class="w-full">
            Reenviar correo
        </flux:button>
        @if ($retryAfter > 0)
            <p class="text-center text-xs text-gray-500">Puedes solicitar otro correo en {{ $retryAfter }} segundos.</p>
        @endif

        <button
            wire:click="logout"
            type="submit"
            class="rounded-md text-sm text-gray-600 underline hover:text-gray-900 focus:outline-hidden focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
        >
            {{ __('Log out') }}
        </button>
    </div>
</div>

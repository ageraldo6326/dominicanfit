<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

new #[Layout('components.layouts.auth-public')] class extends Component {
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

<div data-df-theme="futuristic" class="relative isolate flex min-h-screen items-center overflow-hidden bg-[#0A0F1B] px-4 py-8 text-[#F8FAFF] sm:px-6 lg:px-8">
    <div class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(circle_at_50%_8%,rgba(179,153,255,0.18),transparent_34%),linear-gradient(180deg,#0A0F1B_0%,#0F1625_100%)]"></div>

    <main class="mx-auto flex w-full max-w-md flex-col gap-6">
        <header class="flex items-center justify-between">
            <a href="{{ route('home') }}" class="inline-flex min-h-12 items-center gap-3 rounded-xl px-2 text-sm font-extrabold tracking-wide text-[#F8FAFF] transition hover:text-[#B399FF] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B399FF]" wire:navigate>
                <img src="{{ asset('dominicanfit/acceso/marca.svg') }}" alt="" class="h-9 w-auto" aria-hidden="true">
                <span>Dominican<span class="text-[#B399FF]">Fit</span></span>
            </a>
            <span class="rounded-full border border-[#B399FF]/25 bg-[#B399FF]/10 px-3 py-2 text-xs font-bold uppercase tracking-[0.16em] text-[#B399FF]">Cuenta</span>
        </header>

        <section class="rounded-[28px] border border-white/10 bg-[#151C2B]/95 p-5 shadow-[0_24px_80px_rgba(0,0,0,0.35)] sm:p-7">
            <div class="text-center">
                <div class="mx-auto flex size-16 items-center justify-center rounded-2xl border border-[#B399FF]/30 bg-[#B399FF]/10 text-[#B399FF]" aria-hidden="true">
                    <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75A2.25 2.25 0 0 1 6 4.5h12a2.25 2.25 0 0 1 2.25 2.25v10.5A2.25 2.25 0 0 1 18 19.5H6a2.25 2.25 0 0 1-2.25-2.25V6.75Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 6 6.21 5.107a2 2 0 0 0 2.58 0L19.5 6" />
                    </svg>
                </div>
                <p class="mt-6 text-xs font-extrabold uppercase tracking-[0.2em] text-[#B399FF]">Un último paso</p>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-[#F8FAFF]">Revisa tu correo</h1>
                <p class="mt-3 text-sm leading-6 text-[#ACB4C8]">Para activar tu cuenta de DominicanFit, abre el enlace que enviamos a tu correo. Si no lo encuentras, revisa la carpeta de spam.</p>
            </div>

            <div class="mt-6 rounded-2xl border border-white/10 bg-[#0A0F1B]/70 px-4 py-3 text-center">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#ACB4C8]">Enviado a</p>
                <p class="mt-1 break-all text-sm font-bold text-[#F8FAFF]">{{ Auth::user()->email }}</p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mt-4 rounded-2xl border border-[#CEFA1A]/30 bg-[#CEFA1A]/10 px-4 py-3 text-center text-sm font-semibold text-[#CEFA1A]" role="status">
                    Te enviamos un nuevo enlace de verificación.
                </div>
            @endif

            @if (session('verification-error'))
                <div class="mt-4 rounded-2xl border border-red-400/30 bg-red-400/10 px-4 py-3 text-center text-sm font-semibold text-red-200" role="alert">
                    {{ session('verification-error') }}
                </div>
            @endif

            @if (session('verification-send-failed'))
                <div class="mt-4 rounded-2xl border border-red-400/30 bg-red-400/10 px-4 py-3 text-center text-sm font-semibold text-red-200" role="alert">
                    {{ session('verification-send-failed') }}
                </div>
            @endif

            <div class="mt-6 flex flex-col items-center gap-3">
                <button type="button" wire:click="sendVerification" wire:loading.attr="disabled" wire:target="sendVerification" class="inline-flex min-h-14 w-full items-center justify-center rounded-2xl bg-[#CEFA1A] px-5 py-3 text-sm font-extrabold text-[#0A0F1B] transition hover:bg-[#DBFF5A] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#B399FF]/60 disabled:cursor-not-allowed disabled:opacity-60">
                    <span wire:loading.remove wire:target="sendVerification">Reenviar correo</span>
                    <span wire:loading wire:target="sendVerification">Enviando...</span>
                </button>
                @if ($retryAfter > 0)
                    <p class="text-center text-xs text-[#ACB4C8]">Puedes solicitar otro correo en {{ $retryAfter }} segundos.</p>
                @endif

                <button wire:click="logout" type="button" class="inline-flex min-h-12 items-center rounded-xl px-3 text-sm font-bold text-[#ACB4C8] underline decoration-[#B399FF]/60 underline-offset-4 transition hover:text-[#F8FAFF] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#B399FF]">
                    Cerrar sesión
                </button>
            </div>
        </section>

        <p class="text-center text-xs text-[#ACB4C8]/70">Tu cuenta, tu progreso, tu mejor versión.</p>
    </main>
</div>

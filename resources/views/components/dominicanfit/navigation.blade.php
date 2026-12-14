@php
    $isToday = request()->routeIs('dashboard');
    $isProgress = request()->routeIs('progreso', 'resumen', 'calendario', 'historial');
    $isRoutines = request()->routeIs('routines.index');
    $isDiet = request()->routeIs('diets.index');
    $isSleep = request()->routeIs('sleep.index');
    $isProfile = request()->routeIs('settings.profile');
@endphp

<nav class="hidden items-center gap-6 text-sm font-bold text-df-muted md:flex" aria-label="Navegación principal">
    <a href="{{ route('dashboard') }}" wire:navigate class="{{ $isToday ? 'text-df-action' : '' }}" @if ($isToday) aria-current="page" @endif>Hoy</a>
    <a href="{{ route('progreso') }}" wire:navigate class="{{ $isProgress ? 'text-df-action' : '' }}" @if ($isProgress) aria-current="page" @endif>Progreso</a>
    <a href="{{ route('routines.index') }}" wire:navigate class="{{ $isRoutines ? 'text-df-action' : '' }}" @if ($isRoutines) aria-current="page" @endif>Rutinas</a>
    <a href="{{ route('diets.index') }}" wire:navigate class="{{ $isDiet ? 'text-df-action' : '' }}" @if ($isDiet) aria-current="page" @endif>Dieta</a>
    <a href="{{ route('sleep.index') }}" wire:navigate class="{{ $isSleep ? 'text-df-action' : '' }}" @if ($isSleep) aria-current="page" @endif>Mi descanso</a>
    <a href="{{ route('settings.profile') }}" wire:navigate class="{{ $isProfile ? 'text-df-action' : '' }}" @if ($isProfile) aria-current="page" @endif>Perfil</a>
</nav>

<nav class="df-mobile-nav fixed inset-x-0 bottom-0 z-20 flex h-[calc(4rem+env(safe-area-inset-bottom))] items-start justify-around border-t border-df-border bg-white/95 px-1 pt-1 pb-[env(safe-area-inset-bottom)] shadow-[0_-8px_24px_rgba(11,16,48,.08)] backdrop-blur dark:border-zinc-800 dark:bg-zinc-900/95 md:hidden" aria-label="Navegación móvil">
    <a href="{{ route('dashboard') }}" wire:navigate class="{{ $isToday ? 'bg-df-lavender text-df-action' : 'text-df-muted' }} flex min-h-12 min-w-0 flex-1 touch-manipulation select-none flex-col items-center justify-center gap-0.5 rounded-xl text-[10px] font-extrabold leading-tight" @if ($isToday) aria-current="page" @endif>
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7"></path><path d="M5 9.5V21h14V9.5"></path><path d="M9 21v-6h6v6"></path></svg>
        <span>Hoy</span>
    </a>
    <a href="{{ route('progreso') }}" wire:navigate class="{{ $isProgress ? 'bg-df-lavender text-df-action' : 'text-df-muted' }} flex min-h-12 min-w-0 flex-1 touch-manipulation select-none flex-col items-center justify-center gap-0.5 rounded-xl text-[10px] font-extrabold leading-tight" @if ($isProgress) aria-current="page" @endif>
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19V5"></path><path d="M4 19h17"></path><path d="m7 15 4-4 3 2 5-6"></path></svg>
        <span>Progreso</span>
    </a>
    <a href="{{ route('routines.index') }}" wire:navigate class="{{ $isRoutines ? 'bg-df-lavender text-df-action' : 'text-df-muted' }} flex min-h-12 min-w-0 flex-1 touch-manipulation select-none flex-col items-center justify-center gap-0.5 rounded-xl text-[10px] font-extrabold leading-tight" @if ($isRoutines) aria-current="page" @endif>
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9v6"></path><path d="M18 9v6"></path><path d="M3 11h3v2H3z"></path><path d="M18 11h3v2h-3z"></path><path d="M6 12h12"></path><path d="M8 8v8"></path><path d="M16 8v8"></path></svg>
        <span>Rutinas</span>
    </a>
    <a href="{{ route('diets.index') }}" wire:navigate class="{{ $isDiet ? 'bg-df-lavender text-df-action' : 'text-df-muted' }} flex min-h-12 min-w-0 flex-1 touch-manipulation select-none flex-col items-center justify-center gap-0.5 rounded-xl text-[10px] font-extrabold leading-tight" @if ($isDiet) aria-current="page" @endif>
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 3v7"></path><path d="M4 3v4a3 3 0 0 0 6 0V3"></path><path d="M7 10v11"></path><path d="M17 3v18"></path><path d="M17 3c2 2 3 4 3 7h-3"></path></svg>
        <span>Dieta</span>
    </a>
    <a href="{{ route('sleep.index') }}" wire:navigate class="{{ $isSleep ? 'bg-df-lavender text-df-action' : 'text-df-muted' }} flex min-h-12 min-w-0 flex-1 touch-manipulation select-none flex-col items-center justify-center gap-0.5 rounded-xl text-[10px] font-extrabold leading-tight" @if ($isSleep) aria-current="page" @endif>
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 15.5A8 8 0 0 1 8.5 4 8 8 0 1 0 20 15.5Z"></path><path d="m16 5 .6 1.4L18 7l-1.4.6L16 9l-.6-1.4L14 7l1.4-.6L16 5Z"></path></svg>
        <span>Descanso</span>
    </a>
    <a href="{{ route('settings.profile') }}" wire:navigate class="{{ $isProfile ? 'bg-df-lavender text-df-action' : 'text-df-muted' }} flex min-h-12 min-w-0 flex-1 touch-manipulation select-none flex-col items-center justify-center gap-0.5 rounded-xl text-[10px] font-extrabold leading-tight" @if ($isProfile) aria-current="page" @endif>
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M4.5 21a7.5 7.5 0 0 1 15 0"></path></svg>
        <span>Perfil</span>
    </a>
</nav>

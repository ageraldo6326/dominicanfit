<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, interactive-widget=resizes-content">
    <title>DominicanFit</title>
    <link rel="icon" href="{{ asset('dominicanfit/acceso/marca.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @fluxAppearance
</head>
<body @if (request()->routeIs('progreso')) data-df-theme="futuristic" @endif class="min-h-screen bg-df-background font-df text-df-ink antialiased">
    <header class="sticky top-0 z-30 h-20 border-b border-df-border bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <div class="df-contenido flex h-full items-center justify-between gap-4">
            <a href="{{ route('progreso') }}" class="flex items-center gap-2 font-extrabold tracking-tight" wire:navigate>
                <img src="{{ asset('dominicanfit/marca.svg') }}" class="h-9 w-9" alt="">
                <span class="text-lg">Dominican<span class="text-df-action">Fit</span></span>
            </a>
            <nav class="hidden items-center gap-7 text-sm font-bold text-df-muted md:flex" aria-label="Navegación principal">
                <a href="{{ route('progreso') }}" class="{{ request()->routeIs('progreso', 'resumen', 'dashboard') ? 'text-df-action' : '' }}" wire:navigate>Progreso</a>
                <a href="{{ route('routines.index') }}" class="{{ request()->routeIs('routines.index') ? 'text-df-action' : '' }}" wire:navigate>Mis rutinas</a>
                <a href="{{ route('diets.index') }}" class="{{ request()->routeIs('diets.index') ? 'text-df-action' : '' }}" wire:navigate>Mi dieta</a>
                <a href="{{ route('settings.profile') }}" class="{{ request()->routeIs('settings.profile') ? 'text-df-action' : '' }}" wire:navigate>Perfil</a>
            </nav>
            <div class="flex items-center gap-3">
                <flux:button x-data x-on:click="$flux.dark = ! $flux.dark" icon="moon" variant="subtle" square aria-label="Cambiar modo oscuro" />
                <button type="button" wire:click="$dispatch('open-profile')" class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full bg-df-lavender text-sm font-extrabold text-df-action" aria-label="Abrir mi ficha">
                    @if (auth()->user()->profile?->avatar_path)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url(auth()->user()->profile->avatar_path) }}" alt="" class="size-full object-cover" style="object-position: {{ auth()->user()->profile->avatar_position_x ?? 50 }}% {{ auth()->user()->profile->avatar_position_y ?? 50 }}%">
                    @else
                        {{ auth()->user()->initials() }}
                    @endif
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-xl px-2 text-sm font-bold text-df-muted transition hover:bg-df-lavender hover:text-df-action sm:px-3" aria-label="Salir de la aplicación">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="m16 17 5-5-5-5"></path><path d="M21 12H9"></path></svg>
                        <span class="hidden sm:inline">Salir</span>
                    </button>
                </form>
            </div>
        </div>
    </header>
    <main class="flex justify-center py-8 pb-24 md:pb-10">{{ $slot }}</main>
    <livewire:confirmation-modal />
    <nav class="df-mobile-nav fixed inset-x-0 bottom-0 z-20 flex h-16 items-center justify-around border-t border-df-border bg-white dark:border-zinc-800 dark:bg-zinc-900 md:hidden" aria-label="Navegación móvil">
        <a href="{{ route('progreso') }}" wire:navigate class="{{ request()->routeIs('progreso') ? 'df-mobile-nav-link inline-flex flex-col items-center justify-center gap-0.5' : '' }} text-xs font-bold {{ request()->routeIs('progreso', 'resumen', 'dashboard') ? 'text-df-action' : 'text-df-muted' }}" @if (request()->routeIs('progreso')) aria-current="page" @endif>
            @if (request()->routeIs('progreso')) <flux:icon name="chart-bar" class="size-5" aria-hidden="true" /> @endif
            <span>Progreso</span>
        </a>
        <a href="{{ route('routines.index') }}" wire:navigate class="{{ request()->routeIs('progreso') ? 'df-mobile-nav-link inline-flex flex-col items-center justify-center gap-0.5' : '' }} text-xs font-bold {{ request()->routeIs('routines.index') ? 'text-df-action' : 'text-df-muted' }}">
            @if (request()->routeIs('progreso')) <flux:icon name="bars-3" class="size-5" aria-hidden="true" /> @endif
            <span>Rutinas</span>
        </a>
        <a href="{{ route('diets.index') }}" wire:navigate class="{{ request()->routeIs('progreso') ? 'df-mobile-nav-link inline-flex flex-col items-center justify-center gap-0.5' : '' }} text-xs font-bold {{ request()->routeIs('diets.index') ? 'text-df-action' : 'text-df-muted' }}">
            @if (request()->routeIs('progreso')) <flux:icon name="scale" class="size-5" aria-hidden="true" /> @endif
            <span>Dieta</span>
        </a>
        <a href="{{ route('settings.profile') }}" wire:navigate class="{{ request()->routeIs('progreso') ? 'df-mobile-nav-link inline-flex flex-col items-center justify-center gap-0.5' : '' }} text-xs font-bold {{ request()->routeIs('settings.profile') ? 'text-df-action' : 'text-df-muted' }}">
            @if (request()->routeIs('progreso')) <flux:icon name="user-circle" class="size-5" aria-hidden="true" /> @endif
            <span>Perfil</span>
        </a>
    </nav>
    @livewireScripts
    @fluxScripts
</body>
</html>

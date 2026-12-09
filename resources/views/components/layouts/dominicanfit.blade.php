<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'DominicanFit' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @fluxAppearance
</head>
<body class="min-h-screen bg-df-background font-df text-df-ink antialiased">
    <header class="sticky top-0 z-30 h-20 border-b border-df-border bg-white dark:border-zinc-800 dark:bg-zinc-900">
        <div class="df-contenido flex h-full items-center justify-between gap-4">
            <a href="{{ route('resumen') }}" class="flex items-center gap-2 font-extrabold tracking-tight" wire:navigate>
                <img src="{{ asset('dominicanfit/marca.svg') }}" class="h-9 w-9" alt="">
                <span class="text-lg">Dominican<span class="text-df-action">Fit</span></span>
            </a>
            <nav class="hidden items-center gap-7 text-sm font-bold text-df-muted md:flex" aria-label="Navegación principal">
                <a href="{{ route('resumen') }}" class="{{ request()->routeIs('resumen') ? 'text-df-action' : '' }}" wire:navigate>Resumen</a>
                <a href="{{ route('routines.index') }}" class="{{ request()->routeIs('routines.index') ? 'text-df-action' : '' }}" wire:navigate>Mis rutinas</a>
                <a href="{{ route('calendario') }}" class="{{ request()->routeIs('calendario') ? 'text-df-action' : '' }}" wire:navigate>Calendario</a>
                <a href="{{ route('historial') }}" class="{{ request()->routeIs('historial') ? 'text-df-action' : '' }}" wire:navigate>Historial</a>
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
    <main class="py-8 pb-24 md:pb-10">{{ $slot }}</main>
    <nav class="fixed inset-x-0 bottom-0 z-20 flex h-16 items-center justify-around border-t border-df-border bg-white md:hidden" aria-label="Navegación móvil">
        <a href="{{ route('resumen') }}" wire:navigate class="text-xs font-bold {{ request()->routeIs('resumen') ? 'text-df-action' : 'text-df-muted' }}">Resumen</a>
        <a href="{{ route('routines.index') }}" wire:navigate class="text-xs font-bold {{ request()->routeIs('routines.index') ? 'text-df-action' : 'text-df-muted' }}">Rutinas</a>
        <a href="{{ route('calendario') }}" wire:navigate class="text-xs font-bold {{ request()->routeIs('calendario') ? 'text-df-action' : 'text-df-muted' }}">Calendario</a>
        <a href="{{ route('historial') }}" wire:navigate class="text-xs font-bold {{ request()->routeIs('historial') ? 'text-df-action' : 'text-df-muted' }}">Historial</a>
        <a href="{{ route('settings.profile') }}" wire:navigate class="text-xs font-bold {{ request()->routeIs('settings.profile') ? 'text-df-action' : 'text-df-muted' }}">Perfil</a>
    </nav>
    @livewireScripts
    @fluxScripts
</body>
</html>

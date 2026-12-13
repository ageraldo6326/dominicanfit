<?php

use Livewire\Attributes\On;
use Livewire\Volt\Component;

new class extends Component
{
    public bool $open = false;

    public string $action = '';

    public string $title = '';

    public string $message = '';

    public string $confirmLabel = 'Confirmar';

    #[On('open-confirmation')]
    public function open(
        string $action,
        string $title,
        string $message,
        string $confirmLabel = 'Confirmar',
    ): void {
        $this->action = $action;
        $this->title = $title;
        $this->message = $message;
        $this->confirmLabel = $confirmLabel;
        $this->open = true;
        $this->dispatch('confirmation-opened');
    }

    public function close(): void
    {
        $this->dispatch('confirmation-closed');
        $this->resetState();
    }

    public function confirm(): void
    {
        $action = $this->action;
        $this->resetState();
        $this->dispatch('confirmation-confirmed', action: $action);
    }

    private function resetState(): void
    {
        $this->open = false;
        $this->action = '';
        $this->title = '';
        $this->message = '';
        $this->confirmLabel = 'Confirmar';
    }
}; ?>

<div x-data="{ returnFocus: null }" x-on:confirmation-opened.window="returnFocus = document.activeElement" x-on:confirmation-closed.window="$nextTick(() => returnFocus?.focus())">
    <flux:modal name="confirmation-modal" wire:model="open" focusable wire:close="close" class="w-full max-w-md rounded-[22px] p-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold text-df-action">Confirmar acción</p>
                        <h2 id="confirmation-title" class="mt-1 text-xl font-extrabold text-df-ink">{{ $title }}</h2>
                    </div>
                    <button type="button" wire:click="close" class="min-h-12 min-w-12 rounded-full p-2 text-2xl leading-none text-df-muted hover:bg-df-background" aria-label="Cerrar">×</button>
                </div>
                <p id="confirmation-message" class="mt-4 text-sm leading-6 text-df-muted">{{ $message }}</p>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <button type="button" wire:click="close" class="rounded-xl border-2 border-df-border px-4 py-3 text-sm font-extrabold text-df-ink hover:bg-df-background">Cancelar</button>
                    <button type="button" wire:click="confirm" wire:loading.attr="disabled" class="rounded-xl px-4 py-3 text-sm font-extrabold disabled:opacity-60 {{ $action === 'diet-goal-change' ? 'bg-df-lavender text-df-on-action hover:bg-df-lavender/80' : 'bg-red-600 text-white hover:bg-red-700' }}">{{ $confirmLabel }}</button>
                </div>
    </flux:modal>
</div>

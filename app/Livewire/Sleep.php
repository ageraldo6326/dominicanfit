<?php

namespace App\Livewire;

use App\Support\DominicanFit\GuiaDescanso;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use RuntimeException;

#[Layout('layouts.dominicanfit')]
class Sleep extends Component
{
    public ?string $topic = null;

    public bool $guideUnavailable = false;

    public function mount(GuiaDescanso $guide): void
    {
        try {
            $this->topic = $guide->cargar(request()->query('tema'), $this->hasCurrentDiet())['tema'];
        } catch (RuntimeException) {
            $this->guideUnavailable = true;
        }
    }

    public function render(GuiaDescanso $guide): View
    {
        try {
            $data = $guide->cargar($this->topic, $this->hasCurrentDiet());
        } catch (RuntimeException) {
            $this->guideUnavailable = true;
        }

        if ($this->guideUnavailable) {
            return view('livewire.sleep', [
                'guide' => null,
                'routinesUrl' => route('routines.index'),
                'dietUrl' => route('diets.index'),
                'audioUrl' => route('sleep.audio'),
            ]);
        }

        return view('livewire.sleep', [
            'guide' => $data['guia'],
            'routinesUrl' => route('routines.index'),
            'dietUrl' => route('diets.index'),
            'audioUrl' => route('sleep.audio'),
        ]);
    }

    private function hasCurrentDiet(): bool
    {
        return auth()->user()->diets()->where('current_slot', 1)->exists();
    }
}

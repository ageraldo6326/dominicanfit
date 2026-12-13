<?php

namespace App\Livewire\DominicanFit;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class PreguntasPublicas extends Component
{
    private const PREGUNTAS = [
        [
            '¿Necesito una máquina para empezar?',
            'Puedes empezar en casa con tu peso y los datos de tu perfil. Si ya tienes el porcentaje de una máquina, puedes registrarlo directamente.',
        ],
        [
            '¿Basta con saber mi peso?',
            'Para la estimación también necesitas tu estatura, edad y sexo. El resultado es orientativo y se identifica como una estimación en tu historial.',
        ],
        [
            '¿Puedo usar libras, pies y pulgadas?',
            'Sí. Son las unidades predeterminadas de DominicanFit. También puedes elegir kilogramos y centímetros en tu perfil.',
        ],
        [
            '¿Cómo comparo mis resultados?',
            'Selecciona un método para ver su evolución. Por ejemplo, pasar de 25.0 % a 24.6 % con el mismo método equivale a una reducción de 0.4 puntos porcentuales.',
        ],
        [
            '¿Puedo crear y ordenar mis rutinas?',
            'Sí. Puedes organizar tus días, elegir ejercicios del catálogo y ajustar el orden y la configuración de cada sesión desde Mis rutinas.',
        ],
        [
            '¿La alimentación incluye un plan dominicano?',
            'Mi dieta presenta opciones organizadas por día y objetivo, con platos y alternativas inspirados en la alimentación dominicana.',
        ],
    ];

    public ?int $abierta = null;

    public function alternar(int $indice): void
    {
        if (isset(self::PREGUNTAS[$indice])) {
            $this->abierta = $this->abierta === $indice ? null : $indice;
        }
    }

    public function render(): View
    {
        return view('dominicanfit.publico.preguntas', ['preguntas' => self::PREGUNTAS]);
    }
}

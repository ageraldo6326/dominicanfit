<div class="dfp-faq-list">
    @foreach($preguntas as $indice => [$titulo, $respuesta])
        <div wire:key="df-pregunta-{{ $indice }}">
            <h3>
                <button type="button" wire:click="alternar({{ $indice }})" class="flex w-full items-center justify-between" aria-expanded="{{ $abierta === $indice ? 'true' : 'false' }}" aria-controls="dfp-respuesta-{{ $indice }}">
                    {{ $titulo }} <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chevron-down" aria-hidden="true"><path d="m6 9 6 6 6-6"></path></svg>
                </button>
            </h3>
            <p id="dfp-respuesta-{{ $indice }}" @if($abierta !== $indice) hidden @endif>{{ $respuesta }}</p>
        </div>
    @endforeach
</div>

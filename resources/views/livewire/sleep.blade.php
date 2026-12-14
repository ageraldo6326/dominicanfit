@if (! $guide)
    <div class="df-s1 df-s1-shell"><div class="df-s1-error"><p class="df-s1-kicker">Mi descanso</p><h1>La guía de descanso no está disponible en este momento</h1><p>Puedes volver a tus rutinas o a tu dieta mientras la guía se recupera.</p><div class="df-s1-actions"><a href="{{ $routinesUrl }}" wire:navigate>Ver mis rutinas</a><a href="{{ $dietUrl }}" wire:navigate>Ver mi dieta</a></div><p class="df-s1-notice">Guía educativa para adultos. No sustituye una consulta médica.</p></div></div>
@else
    <x-dominicanfit.descanso-ff :guia="$guide" :tema="$topic" :rutinas-url="$routinesUrl" :dieta-url="$dietUrl" :audio-url="$audioUrl" />
@endif

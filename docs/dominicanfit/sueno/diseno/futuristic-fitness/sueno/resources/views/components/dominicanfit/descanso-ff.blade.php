@props(['guia', 'tema' => null, 'rutinasUrl' => null, 'dietaUrl' => null, 'audioUrl' => null, 'imagenUrl' => null])

{{-- El layout autenticado proporciona la marca y la navegación. --}}
<div class="df-s1" id="df-descanso">
    <nav aria-label="En esta guía">
        <a href="#guia-sueno">Guía de sueño</a>
        <a href="#consulta-sueno">Cuándo consultar</a>
        <a href="#fuentes-sueno">Fuentes</a>
    </nav>
    <div class="s1-hero">
        <div class="s1-art" x-data="{}">
            <img src="{{ $imagenUrl ?? asset('dominicanfit/sueno/descanso-ff.webp') }}"
                 alt="Un hombre y una mujer duermen sobre almohadas, representados en malla lavanda"
                 width="1536" height="1024" decoding="async"
                 x-init="if ($el.complete && !$el.naturalWidth) $el.parentElement.hidden = true"
                 x-on:error="$el.parentElement.hidden = true">
        </div>
        <div class="s1-copy">
            <div class="s1-tag">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 13.2A9.5 9.5 0 1 1 10.8 3 7.5 7.5 0 0 0 21 13.2ZM17 2v6M14 5h6"/></svg>
                Sueño y recuperación
            </div>
            <h1>{{ $guia['titulo'] }}</h1>
            <p>{{ $guia['intro'] }}</p>
            <div wire:ignore class="s1-player"
                 x-data="{
                    playing: false, started: false, ended: false, failed: false, seconds: 0,
                    format(n) { return Math.floor(n/60) + ':' + String(Math.floor(n%60)).padStart(2, '0') },
                    toggle() {
                        const a = this.$refs.pista
                        if (!a.paused) { a.pause(); return }
                        if (a.ended) a.currentTime = 0
                        a.play().catch(e => { if (e.name !== 'AbortError') this.failed = true })
                    }
                 }"
                 x-on:livewire:navigating.document="$refs.pista.pause()"
                 x-on:pagehide.window="$refs.pista.pause()">
                <div class="s1-track">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 11v3m4-8v13m4-16v19m4-14v9m4-12v15m4-11v7"/></svg>
                    <b>{{ $guia['audio']['titulo'] }}</b>
                    <span>Instrumental · {{ intdiv($guia['audio']['duracion_segundos'], 60) }} min</span>
                </div>
                <audio x-ref="pista" preload="metadata" controls
                       src="{{ $audioUrl ?? asset('dominicanfit/sueno/marea-baja.mp3') }}"
                       aria-label="{{ $guia['audio']['titulo'] }}"
                       x-init="failed = !!$el.error; $el.hidden = true"
                       x-on:play="playing = true; started = true; ended = false"
                       x-on:pause="playing = false"
                       x-on:ended="playing = false; ended = true"
                       x-on:timeupdate="seconds = Math.floor($el.currentTime)"
                       x-on:error="failed = true; playing = false"></audio>
                <button type="button" hidden x-bind:hidden="failed" x-on:click="toggle()">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path x-bind:d="playing ? 'M5 4H10V20H5ZM14 4H19V20H14Z' : 'M6 3L21 12 6 21Z'"/></svg>
                    <span x-text="playing ? 'Pausar música' : ended ? 'Volver a escuchar' : started ? 'Continuar música' : 'Reproducir música'">Reproducir música</span>
                </button>
                <div class="s1-seek" hidden x-bind:hidden="!started || failed">
                    <span x-text="format(seconds)"></span>
                    <input type="range" min="0" step="1" max="{{ $guia['audio']['duracion_segundos'] }}"
                           x-bind:value="seconds" x-bind:aria-valuetext="format(seconds)" aria-label="Posición de la pista"
                           x-on:input="$refs.pista.currentTime = Number($el.value)">
                    <span x-text="format({{ $guia['audio']['duracion_segundos'] }})"></span>
                </div>
                <p class="s1-note" x-show="!failed">{{ $guia['audio']['descripcion'] }}</p>
                <p class="s1-note" role="status" hidden x-bind:hidden="!failed">No se pudo cargar la pista. Puedes seguir la guía en silencio o elegir música que te relaje.</p>
            </div>
        </div>
    </div>
    <section>
        <h2>Para esta noche</h2>
        <ol class="s1-steps">
            @foreach ($guia['pasos'] as $paso)
                <li>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $paso['icono'] }}"/></svg>
                    <h3>{{ $paso['titulo'] }}</h3>
                    <p>{{ $paso['texto'] }}</p>
                </li>
            @endforeach
        </ol>
        <div class="s1-refs">Fuentes de la introducción y la rutina
            @foreach ($guia['refsInicio'] as $id)
                <a href="#fuente-s1-{{ $id }}">{{ $id }} · {{ $guia['indice'][$id]['entidad'] }}</a>
            @endforeach
        </div>
    </section>
    <section id="guia-sueno">
        <h2>Guía de sueño</h2>
        @foreach ($guia['temas'] as $item)
            <details id="{{ $item['id'] }}" @if ($tema === $item['id']) open @endif>
                <summary><svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $item['icono'] }}"/></svg>{{ $item['titulo'] }}</summary>
                <div class="s1-body">
                    @foreach ($item['parrafos'] as $parrafo)
                        <p>{{ $parrafo }}</p>
                    @endforeach
                    <p class="s1-action">{{ $item['accion'] }}</p>
                    @if ($item['id'] === 'ejercicio' && $rutinasUrl)
                        <a href="{{ $rutinasUrl }}">Ver mis rutinas</a>
                    @endif
                    @if ($item['id'] === 'alimentacion' && $dietaUrl)
                        <a href="{{ $dietaUrl }}">Ver mi dieta</a>
                    @endif
                    <div class="s1-refs">Fuentes
                        @foreach ($item['fuentes'] as $id)
                            <a href="#fuente-s1-{{ $id }}">{{ $id }} · {{ $guia['indice'][$id]['entidad'] }}</a>
                        @endforeach
                    </div>
                </div>
            </details>
        @endforeach
    </section>
    <section class="s1-help" id="consulta-sueno">
        <h2>{{ $guia['consulta']['titulo'] }}</h2>
        @foreach ($guia['consulta']['parrafos'] as $parrafo)
            <p>{{ $parrafo }}</p>
        @endforeach
        <div class="s1-refs">Fuentes
            @foreach ($guia['consulta']['fuentes'] as $id)
                <a href="#fuente-s1-{{ $id }}">{{ $id }} · {{ $guia['indice'][$id]['entidad'] }}</a>
            @endforeach
        </div>
    </section>
    <section id="fuentes-sueno">
        <h2>Fuentes consultadas</h2>
        <p class="s1-note">Consulta del {{ $guia['fecha_fuentes'] }} · Los enlaces se abren en otra pestaña.</p>
        <ol class="s1-sources">
            @foreach ($guia['fuentes'] as $fuente)
                <li id="fuente-s1-{{ $fuente['id'] }}">
                    <a rel="noopener noreferrer" target="_blank" href="{{ $fuente['url'] }}">
                        {{ $fuente['entidad'] }} · {{ $fuente['titulo'] }}{{ $fuente['idioma'] === 'en' ? ' (en inglés)' : '' }}
                    </a>
                </li>
            @endforeach
        </ol>
    </section>
    <p>{{ $guia['aviso'] }}</p>
    <a href="#df-descanso">Volver al inicio ↑</a>
</div>

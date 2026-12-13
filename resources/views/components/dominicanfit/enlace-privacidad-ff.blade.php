@props(['url' => null])
@if ($url)
    <div class="auth-privacy">
        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="Tus datos son confidenciales. Consultar privacidad en otra pestaña">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 2Q7 5 4 5v6q0 7 8 11 8-4 8-11V5q-3 0-8-3Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg>
            Tus datos son confidenciales
        </a>
    </div>
@endif

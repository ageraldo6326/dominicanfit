@props(['control', 'etiqueta' => 'Mostrar contraseña'])
{{-- Incluir en el mismo x-data="{ visible: false }" que el campo con x-bind:type. --}}
<button type="button" class="reveal" aria-controls="{{ $control }}" aria-label="{{ $etiqueta }}"
    aria-pressed="false" x-bind:aria-pressed="visible.toString()" x-on:click="visible = !visible">
    <svg aria-hidden="true" viewBox="0 0 24 24">
        <path d="M2 12Q12 -4 22 12 12 28 2 12Z"/>
        <circle cx="12" cy="12" r="3"/>
        <path x-show="visible" style="display:none" d="M3 3l18 18"/>
    </svg>
</button>

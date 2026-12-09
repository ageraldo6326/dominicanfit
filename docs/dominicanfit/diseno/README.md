# Uso de las ilustraciones y el tema

Desde la raíz de Laravel, una vez extraído el ZIP, ejecutar con Node.js.

```sh
node docs/dominicanfit/diseno/exportar-recursos.mjs public/dominicanfit
```

El script lee únicamente los recursos incrustados en el HTML de referencia. No necesita instalar paquetes. Si encuentra un archivo distinto con el mismo nombre se detiene antes de escribir. Sin argumento exporta a docs/dominicanfit/recursos para inspección.

| Recurso exportado | Dónde se usa |
|---|---|
| marca.svg | Isotipo de la cabecera, junto al nombre textual DominicanFit. |
| torso.webp | Fondo del indicador de grasa. Mantener proporción, recorte a la derecha y degradado lavanda. |
| perfil-hombre.webp y perfil-mujer.webp | Tarjetas del perfil y avatar circular. La vista femenina reutiliza su ilustración en el resumen. |
| manrope.woff2 y manrope-LICENSE.txt | Fuente variable local y licencia. Conservar ambas. |

## Integración en Blade, Livewire y Tailwind

Para Tailwind 4, integrar el contenido de tema.css en resources/css/dominicanfit.css e importarlo desde resources/css/app.css después de la importación de Tailwind y antes de las reglas de estilo. Reutilizar el Vite ya configurado. En Tailwind 3, trasladar las variables de @theme a theme.extend de la configuración instalada y conservar @font-face. No actualizar dependencias solo para usar la muestra.

Ejemplo de componente Blade de presentación para el indicador. El componente Livewire padre obtiene el porcentaje y lo actualiza cuando cambia el registro. Ver [la guía de Livewire](../LIVEWIRE.md). Los recursos decorativos se marcan con alt vacío porque el porcentaje y el método tienen representación textual.

```blade
<section class="relative isolate overflow-hidden rounded-df-panel bg-df-lavender p-7 font-df text-df-ink">
    <img src="{{ asset('dominicanfit/torso.webp') }}" alt=""
         class="pointer-events-none absolute -right-[15%] -top-[5%] -z-10 h-[119%] w-auto max-w-none">
    <h2 class="text-lg font-bold">Grasa corporal</h2>
    <p class="mt-4 text-6xl font-extrabold tracking-tight">
        {{ isset($percent) ? number_format($percent, 1, '.', '') : '—' }}<span class="text-3xl">%</span>
    </p>
</section>
```

La muestra ilustra el patrón de uso. Completar el indicador con cambio, fecha, procedencia y controles. Usar rutas acordes a la raíz pública real si Laravel corre en un subdirectorio. Las reglas precisas de presentación se pueden inspeccionar en la etiqueta style del HTML de referencia. No copiar selectores globales como .grid, .container o .table a la aplicación porque pueden entrar en conflicto con utilidades existentes.

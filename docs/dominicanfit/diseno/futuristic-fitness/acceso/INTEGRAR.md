# FF-06.2 · Integración de acceso y registro

Extrae el ZIP en la raíz del proyecto Laravel, junto a `artisan`. El ZIP ya contiene la ruta `docs/dominicanfit/diseno/futuristic-fitness/`. Evita crear otra carpeta con el nombre del ZIP. La extracción solo agrega material de diseño.

Desde la raíz, pide a Codex lo siguiente.

> Lee y ejecuta docs/dominicanfit/diseno/futuristic-fitness/PROMPT-FF-06.2-Acceso-Ajustado.md. Integra el inicio de sesión y el registro en las vistas activas. Protege los cambios locales y reporta las pruebas realizadas.

## Mapa de archivos

La carpeta de origen es `docs/dominicanfit/diseno/futuristic-fitness/acceso/`. El destino es la raíz de Laravel. Conserva las rutas relativas de esta lista en ambos lugares.

- `public/dominicanfit/acceso/atletas-ff.webp`
- `public/dominicanfit/acceso/marca.svg`
- `public/dominicanfit/acceso/manrope.woff2`
- `public/dominicanfit/acceso/manrope-LICENSE.txt`
- `resources/css/df-acceso-ff.css`
- `resources/views/components/dominicanfit/acceso-ff.blade.php`
- `resources/views/components/dominicanfit/enlace-privacidad-ff.blade.php`
- `resources/views/components/dominicanfit/mostrar-clave-ff.blade.php`

El logo, la fuente y su licencia proceden del paquete anterior DominicanFit-Laravel-Acceso. Si la aplicación tiene una identidad de marca actualizada, conserva la versión vigente.

## Copia asistida

Codex puede ejecutar estos comandos desde la raíz del proyecto. El primero muestra el diagnóstico sin escribir. El segundo copia únicamente los archivos ausentes. Si encuentra un destino diferente durante la revisión, cancela la copia completa. Los archivos idénticos se conservan.

```sh
node docs/dominicanfit/diseno/futuristic-fitness/acceso/instalar.mjs
node docs/dominicanfit/diseno/futuristic-fitness/acceso/instalar.mjs --aplicar
```

Si hay conflictos, compara las versiones y sigue el apartado 2 del prompt. Guarda el informe de archivos creados para una reversión selectiva. El script no cambia la configuración de Vite, las vistas activas, la autenticación ni la base de datos. Para completar el trabajo sigue las instrucciones del prompt. No sirvas docs desde el servidor web.

## Archivos

- El componente acceso-ff contiene cabecera, título, ilustración y un slot para el formulario real. Conservar un solo main y una única raíz Livewire. Si el layout ya tiene main, cambiar la etiqueta interna a div. Ajustar los componentes de marca y rutas a los existentes.
- Importar df-acceso-ff.css al final de las importaciones CSS de la aplicación. Verificar la ruta de Manrope y el logo en public/dominicanfit/acceso/. La ilustración nueva va en public/dominicanfit/acceso/atletas-ff.webp. No hace falta un CDN.
- En el formulario de registro, insertar el enlace de privacidad antes del botón cuando exista la ruta y no esté ya cubierto por otro enlace. Mantener intactos los consentimientos y su validación. Para el acceso, pasar la URL al componente principal.
- El control mostrar-clave-ff requiere Alpine ya cargado por la aplicación. Reutilizar el control existente si ya lo hay.

## Uso orientativo

En la vista actual se envuelve el formulario, conservando toda su implementación real. La variable de registro es falsa para login y verdadera para crear cuenta. Resuelve el nombre de la ruta de privacidad en el repositorio.

```blade
<x-dominicanfit.acceso-ff :registro="false" :privacidad="Route::has('privacidad') ? route('privacidad') : null">
    {{-- Mantener aquí el formulario de acceso que ya está operativo, sus mensajes y errores. --}}
</x-dominicanfit.acceso-ff>
```

```blade
<x-dominicanfit.acceso-ff :registro="true">
    {{-- Mantener el formulario de registro completo, incluso los datos de perfil fuera de la captura. --}}
</x-dominicanfit.acceso-ff>
```

El componente de privacidad se coloca dentro del registro con la URL resuelta por la aplicación.

```blade
<x-dominicanfit.enlace-privacidad-ff :url="Route::has('privacidad') ? route('privacidad') : null" />
```

En cada contraseña envolver el input real en un div con class="auth-box" y x-data="{ visible: false }". Mantener type="password" y añadir x-bind:type="visible ? 'text' : 'password'". Añadir dentro del mismo div el componente de visibilidad, pasando el id real del input como control. La confirmación tiene su propio estado. No duplicar campos.

```blade
<x-dominicanfit.mostrar-clave-ff control="dfp-password" etiqueta="Mostrar contraseña" />
```

## Correspondencia de clases

| Elemento | Clase |
|---|---|
| Sección del registro | auth-group |
| Título de sección | auth-sub |
| Grupo de etiqueta, control y error | auth-field |
| Contenedor de icono, campo y botón de visibilidad | auth-box |
| Mensaje asociado por aria-describedby | field-error |
| Estado general de error | auth-error |
| Recordarme y recuperación | auth-options |
| Botón de envío existente | auth-primary |

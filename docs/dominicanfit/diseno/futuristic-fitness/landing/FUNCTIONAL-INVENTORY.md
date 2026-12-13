# Inventario funcional · Portada pública FF-06.1

## Estado previo auditado

| Área | Contrato real | Implementación previa | Evidencia |
|---|---|---|---|
| Ruta pública | `GET /` con nombre `home` | `routes/web.php` renderiza `dominicanfit.publico.inicio` | `DominicanFitPublicoTest` |
| Acceso | Login, registro y recuperación vigentes | `route('login')`, `route('register')` y enlaces existentes | pruebas de `tests/Feature/Auth` |
| Sesión | Invitado ve CTA de registro; autenticado ve dashboard | Blade `@guest/@auth` | prueba HTTP de portada + rutas autenticadas |
| SEO | `lang="es-DO"`, canonical, descripción, OG, Twitter, JSON-LD y favicon | `inicio.blade.php` y `base.blade.php` | respuesta HTTP de `/` |
| FAQ | Livewire `PreguntasPublicas`, una pregunta abierta, cierre y cambio | `alternar(int $indice)` | prueba Livewire de preguntas |
| Recursos | Marca, Manrope, dos figuras WebP y OG local | `public/dominicanfit/acceso` y `public/images/og` | inventario de archivos |
| Vibe Coding previo | Portada UI-08, FAQ Livewire, tema y módulos FF-01–FF-05 | registrado en `TASKS.md` | diff inicial limpio |

## Estado posterior FF-06.1

- La ruta, autenticación, destinos y componente Livewire se conservan.
- La portada usa un tema aislado con `dfp-landing`; no cambia login, registro, recuperación ni layouts privados.
- La navegación móvil parte cerrada, expone `aria-expanded`/`aria-controls`, cierra con Escape y permite llegar a Inicio, Cómo funciona, FAQ y login.
- El hero conserva el H1 «Tu cuerpo, tu progreso.» y el CTA real de registro o dashboard.
- La demostración es local y no persistente: Rutinas (siete días con sesiones/descansos), Alimentación (menú de ejemplo del Día 3) y Progreso (registros comparables con método y porcentaje).
- Se mantienen las cuatro preguntas existentes y se incorporan preguntas sobre rutinas y dieta sin cambiar la lógica de apertura Livewire.
- El recurso `atleta.webp` y la carpeta local `landing/` mencionados por el prompt no existen en esta copia. Se reutilizan las figuras WebP existentes y se documenta la diferencia; no se creó un recurso gráfico inventado.

## Verificación y reversión

- Regresión focalizada: `vendor/bin/pest --compact tests/Feature/DominicanFitPublicoTest.php` — 5 pruebas, 30 aserciones.
- Suite completa: `php -d opcache.enable_cli=0 artisan test --compact` — 98 pruebas, 367 aserciones, correctas. La primera ejecución concurrente tuvo bloqueos transitorios de archivos compilados de Livewire en Windows; tras cerrar el servidor local se repitió correctamente.
- No se ejecutaron migraciones, cambios de datos, commit, push, despliegue ni FF-06.2.
- Respaldo previo verificable: `C:\Users\18297\AppData\Local\Temp\dominicanfit-ff061-backup-20261213` y `SHA256SUMS.csv` (hash del manifiesto `E9C9CC6E32FA38E697AF6F69A6CA92005671C4460574AAAD0FC6EFAC41FFDA01`).
- La reversión de esta fase consiste en restaurar desde ese respaldo los archivos objetivo y retirar este inventario; revisar el diff antes de hacerlo para preservar cambios posteriores.

## Pendientes visuales

El navegador IAB no estuvo disponible. Queda pendiente validar capturas, `getBoundingClientRect()`, estilos computados, `scrollWidth/clientWidth`, foco real, texto al 200 %, menú abierto y activación de las tres pestañas en 360×800, 390×844, 768×1024, 1363×936 y 1440×1000. La verificación en dispositivo físico también queda pendiente.

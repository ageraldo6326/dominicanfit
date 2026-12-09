# DominicanFit · Extensión de acceso del SDD v1.2

## Alcance y punto de partida

Implementa exclusivamente **UI-08, portada pública**, y **UI-09, inicio de sesión**. Trabaja desde la raíz del proyecto que contiene `artisan`. Lee `AGENTS.md` de la raíz y `docs/dominicanfit/AGENTS.md`, y consulta `SDD.md`, `LIVEWIRE.md` y `PLAN.md` de esa carpeta. Mantén los módulos internos y la documentación anterior. No reinicies el MVP.

Todas las fuentes de esta extensión están dentro de `docs/dominicanfit/acceso/`. El usuario ya completó la preparación al colocar esta carpeta en el proyecto. Haz tú los cambios necesarios en Laravel. No pidas que el usuario distribuya archivos, extraiga otro ZIP o edite rutas a mano.

Abre `docs/dominicanfit/acceso/referencia.html` como guía visual de las dos pantallas. El enlace «Iniciar sesión» muestra el formulario de muestra. Los datos son ficticios y los campos están desactivados solo en esta referencia. No la publiques, no la incrustes ni reutilices los enlaces simulados en producción.

## 1. Inspecciona el proyecto

Revisa el estado de Git, los manifiestos y sus versiones instaladas, `routes/web.php`, las rutas de autenticación, proveedores, componentes, layouts, la entrada de Vite y las pruebas. Ejecuta `php artisan route:list`. Identifica cómo se sirven GET / y GET /login, la acción de acceso, las rutas de registro, recuperación y el destino autenticado. Registra los dos identificadores en TASKS.md, respetando el contenido previo.

## 1.1. Integra los archivos desde esta carpeta

Usa las siguientes rutas de origen relativas a `docs/dominicanfit/acceso/`. Los destinos son relativos a la raíz de Laravel. Las plantillas de texto llevan el sufijo adicional `.stub`. Retira solo ese sufijo al generar los archivos de destino. Lee y adapta cada plantilla a las versiones y convenciones instaladas. Copia los recursos binarios sin cambiarlos. No muevas ni elimines los originales de docs.

| Origen | Destino de referencia |
|---|---|
| `plantillas/vistas/*.blade.php.stub` | `resources/views/dominicanfit/publico/*.blade.php` |
| `plantillas/estilos/df-publico.css.stub` | `resources/css/df-publico.css` |
| `plantillas/livewire/PreguntasPublicas.php.stub` | `app/Livewire/DominicanFit/PreguntasPublicas.php` |
| `plantillas/pruebas/DominicanFitPublicoTest.php.stub` | `tests/Feature/DominicanFitPublicoTest.php` |
| `recursos/` | `public/dominicanfit/acceso/` con las dos licencias |

Revisa primero las coincidencias con archivos existentes. Conserva las modificaciones locales y fusiona solo los cambios necesarios. Si ya existen recursos idénticos del SDD en otra ruta pública, puedes reutilizarlos ajustando las referencias de Blade y CSS. Selecciona únicamente el parcial de formulario compatible con la autenticación instalada según la sección 4. Evita duplicar vistas, rutas, componentes, estilos, autenticación y pruebas al repetir esta tarea. Las vistas de login y el layout sirven como base de integración si el proyecto ya tiene equivalentes.

La aplicación debe funcionar tras compilar sin leer archivos de `docs/` durante las peticiones. Usa Blade, Tailwind CSS, Livewire y Vite. Conserva PHP, Laravel y MySQL instalados. Mantén la tipografía Manrope, la paleta lavanda, las dos figuras, la gráfica y el calendario de muestra. Genera los recursos definitivos en los directorios normales de Laravel y deja intacta la carpeta de referencia.

## 2. Conecta la portada

Reemplaza la vista inicial predeterminada de Laravel en la ruta existente. Preserva su nombre, dominio y middleware. Si esa ruta es un controlador que ya decide el destino del usuario conectado, conserva esa decisión. Un ejemplo para una ruta pública llamada home es el siguiente.

```php
Route::view('/', 'dominicanfit.publico.inicio')->name('home');
```

No dupliques la ruta. Ajusta los dos enlaces «Ir a mi panel» en inicio.blade.php al destino autenticado real. Si la ficha inicial es obligatoria, utiliza el flujo que ya decide entre ficha y panel. El porcentaje, el gráfico y la semana de la portada son una ilustración estática. No consultes mediciones personales en la página pública.

El acordeón usa la clase `App\Livewire\DominicanFit\PreguntasPublicas` y una vista Blade. Prueba abrir, cambiar y cerrar la pregunta con el teclado. Comprueba que la instalación resuelva la clase y su alias en las solicitudes de actualización de Livewire. Si el proyecto usa descubrimiento personalizado, registra el componente según su configuración.

## 3. Aplica los estilos

Importa una sola vez la hoja de estilo al comienzo de `resources/css/app.css`, junto a las demás importaciones y tras Tailwind si este se importa con CSS.

```css
@import "./df-publico.css";
```

Conserva la configuración de Vite instalada y verifica que Tailwind escanee las nuevas vistas Blade. En `base.blade.php` ajusta la entrada de Vite solo si el proyecto utiliza otra. Evita cargar Livewire dos veces. Si el sistema ya tiene un layout público, reutilízalo manteniendo la clase `dfp` en el body de estas vistas, el idioma es-DO y los recursos del diseño. Conserva las directivas y demás cargas que el proyecto necesite. Fuerza un fondo claro en estas dos páginas si el layout anterior aplicaba un tema oscuro automático.

Los recursos locales, las licencias y Manrope están en `public/dominicanfit/acceso/`. La fuente utiliza una ruta desde la raíz web. Si la aplicación vive en un subdirectorio, ajusta esa URL para que se sirva desde la ubicación correcta. No se necesitan CDN ni nuevas dependencias para los iconos SVG.

## 4. Conecta el acceso existente

Selecciona una sola de las siguientes variantes según el proyecto. Conserva las acciones reales, validación, mensajes en español, protección contra intentos repetidos, opción de recordar, redirección al destino previsto, autenticación de dos factores y proveedores adicionales cuando existan. No crees un segundo flujo de autenticación. No agregues JavaScript manual.

### Login gestionado por un componente Livewire o Volt

Mantén la ruta, clase o bloque PHP, layout compatible y métodos existentes. Sustituye el contenido visual de su vista por el elemento raíz `<main>…</main>` de `login.blade.php`. Usa en ese contenido el siguiente parcial en lugar del formulario POST.

```blade
@include('dominicanfit.publico.formulario-livewire')
```

Ajusta `wire:submit="login"`, `wire:target`, `wire:model` y las claves de error a los nombres reales. Si el proyecto usa un objeto form, podrían ser `form.email`, `form.password` y `form.remember`. Comprueba que el layout tenga la clase dfp y no envuelva el diseño de dos columnas en una tarjeta angosta. Aplica el cambio solo al acceso. Preserva los métodos de autenticación originales y sus pruebas. No anides formularios.

### Login gestionado por Fortify o un controlador con POST

Conserva la autenticación del servidor y cambia únicamente la vista que devuelve GET /login. Si el proveedor ya configura Fortify, modifica la llamada de la vista de acceso dentro de boot. Usa su importación existente o el nombre completo.

```php
\Laravel\Fortify\Fortify::loginView(
    fn () => view('dominicanfit.publico.login')
);
```

Para un controlador convencional cambia la vista de su método de presentación a `view('dominicanfit.publico.login')`. Este diseño ya incluye `formulario.blade.php` con CSRF, estado de sesión y errores. Comprueba que login.store es el destino POST correcto o que POST comparte la URL de login. Adapta la acción si el servidor usa otro nombre. Conserva el identificador real de autenticación si difiere de email. El formulario POST se deja en manos de la autenticación instalada. La interacción de las preguntas sigue en Livewire.

### Registro y recuperación

Las vistas comprueban las rutas register y password.request. Adapta sus nombres si son distintos. Comprueba que el registro no aparezca cuando esté cerrado. No implementes páginas adicionales de registro, recuperación ni un nuevo sistema de usuarios. Si falta el mecanismo de autenticación, informa exactamente qué falta y completa las tareas visuales verificables. No publiques un formulario que envíe datos a una ruta inexistente.

## 5. Comprueba antes de terminar

- Compila con `npm run build`. Comprueba la carga de CSS, fuente, logo e imágenes. Ejecuta `php artisan view:cache` para detectar errores de Blade y luego `php artisan view:clear` en el entorno local.
- Ejecuta `php artisan test --filter=DominicanFitPublicoTest` y las pruebas de acceso existentes con una base de pruebas aislada. Ajusta las pruebas si el proyecto usa otra ruta de entrada o identificador de usuario. Verifica éxito, error, sesión recordada, redirección de usuario autenticado y segundo factor cuando corresponda.
- Compara la portada y el acceso con referencia.html a 390 × 844, 768 × 1024 y 1440 × 1000. Verifica navegación, foco, errores, zoom y ausencia de desplazamiento horizontal. El acceso móvil muestra primero el formulario. La referencia HTML usa controles de muestra y no autentica.
- Conserva el registro y la recuperación existentes. No alteres tablas ni ejecutes migraciones para este cambio visual. Registra los resultados y bloqueos en TASKS.md. Entrega las rutas locales, archivos modificados y verificaciones efectivamente realizadas.

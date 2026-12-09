# Cómo trabajar con Codex

Descomprime el ZIP en la raíz del proyecto, junto a `artisan`. Todo queda en `docs/dominicanfit/`. Si ya existe esa carpeta, compara primero los contenidos. El paquete no reemplaza la aplicación. Abre [el índice visual](referencia/index.html) desde el explorador de archivos.

## Primer mensaje para Codex

Copia este bloque en Codex con el repositorio Laravel abierto.

```text
Lee SDD.md, LIVEWIRE.md, PLAN.md y diseno/README.md dentro de docs/dominicanfit/. Usa referencia/index.html e interfaz.html como modelo visual local. El proyecto objetivo es Laravel Framework 12.76.0, PHP 8.2.12, MySQL, Blade, Livewire y Tailwind. Livewire es obligatorio para toda la interactividad. No implementes la interfaz con JavaScript puro, React o Inertia. No dupliques el estado de Livewire en el navegador. Inspecciona primero composer.json, composer.lock, package.json, Vite, rutas, autenticación, modelos, migraciones y pruebas existentes. Comunica cualquier incompatibilidad. Conserva los cambios locales y reutiliza las convenciones compatibles con Livewire.

Implementa exclusivamente la fase 1 descrita en PLAN.md. Reutiliza recursos, colores, tipografía e ilustraciones. No rediseñes la interfaz ni incorpores el HTML compilado a producción. Conserva el valor inicial en lb, pies y pulgadas. El perfil y las mediciones deben pertenecer al usuario autenticado. No uses credenciales ni datos del prototipo privado. No ejecutes migraciones destructivas ni modifiques producción. Entrega código, pruebas ejecutadas y pendientes, y una comparación de la ficha con UI-02 en móvil y escritorio.
```

## Fase 0 · Inspección incluida en el primer mensaje

Desde la raíz, Codex puede verificar el entorno con estos comandos de lectura.

```sh
php -v
php artisan --version
composer show laravel/framework
composer show livewire/livewire
composer check-platform-reqs
node -v
npm ls tailwindcss vite
```

Anotar el resultado real. Si falta Livewire, revisar primero `composer require livewire/livewire --dry-run`, comprobar el plan y agregar una versión compatible sin actualizar dependencias ajenas al alcance. Documentar la versión elegida. Laravel 12 admite PHP 8.2. El archivo de bloqueo y las extensiones del entorno determinan si todas las dependencias pueden instalarse. Confirmar que la conexión usada para pruebas está aislada de los datos reales.

## Fase 1 · Ficha del usuario y base visual

- [ ] Reutilizar la autenticación. Si falta, implementar una sesión de usuario mínima conforme a las convenciones del proyecto.
- [ ] Exportar los recursos como indica la guía de diseño. Incorporar el tema con Vite según la versión de Tailwind ya instalada.
- [ ] Implementar y probar ProfileEditor con Livewire y vistas Blade. Crear la ficha vinculada a la cuenta y los controles de UI-02, incluida su apertura desde el encabezado y la nueva medición.
- [ ] Comprobar alta solo con nombre, avatar, unidades por defecto, conversión reversible, perfil incompleto y aislamiento entre dos usuarios.
- [ ] Entregar el estado vacío UI-07 y una comparación visual en 390 px y 1440 px.

## Fase 2 · Alta y detalle de mediciones

```text
Implementa la fase 2 del SDD de DominicanFit con Livewire. Sigue LIVEWIRE.md y prueba el formulario con Livewire::test. Usa el mismo servicio PHP para el cálculo en vivo y al guardar. Reproduce UI-03 y UI-04. Crea las migraciones incrementales, validaciones, policies, servicio de cálculo en PHP y pruebas basadas en pruebas/casos.json. Comprueba que el servidor ignore un porcentaje manipulado al estimar. Prueba dos métodos el mismo día, duplicados, fechas anteriores, edición con confirmación de recálculo y eliminación. Conserva la unidad original y el aislamiento por usuario.
```

## Fase 3 · Resumen, evolución, calendario e historial

```text
Implementa UI-01, UI-05 y UI-06 con Livewire. Usa Blade para dibujar el SVG y Livewire para actualizar la serie, el calendario y los filtros sin recargar la página. Reproduce las vistas de referencia con componentes reutilizables y datos del usuario. Aplica RF-01 a RF-08. Comprueba el orden, los cambios en puntos porcentuales por método, los filtros, los estados vacíos y la actualización tras cada mutación. Los datos ficticios deben quedar separados del historial real.
```

## Fase 4 · Revisión final

```text
Contrasta la implementación con las siete escenas de docs/dominicanfit/referencia/index.html. Usa las mismas fechas y datos en pruebas. Revisa 390×844, 768×1024 y 1440×1000. Ejecuta la matriz de LIVEWIRE.md. Verifica que las acciones de usuario utilicen Livewire y que no haya lógica de interacción escrita en JavaScript puro. Ejecuta php artisan test sobre una base exclusiva de pruebas y npm run build. Corrige desviaciones y entrega una tabla con ID, resultado, evidencia y pendientes. No declares verificado lo que no pudiste ejecutar.
```

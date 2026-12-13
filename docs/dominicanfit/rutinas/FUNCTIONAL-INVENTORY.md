# Inventario funcional — Mis rutinas

## Alcance

Este inventario registra el comportamiento funcional observado antes de FF-04, el estado tras FF-04 y la recuperación FF-04.1. La evidencia principal es el código versionado y el historial de Git; los SDD sirven como contexto, pero no sustituyen las capacidades que existían en el código.

La auditoría no modifica rutas, contratos de datos, permisos, tablas ni imágenes privadas. La validación visual en navegador queda pendiente.

## Inventario comparativo

| ID | Funcionalidad anterior | Estado actual FF-04.1 | Componente / archivo | Evidencia y regresión cubierta | Recuperación / criticidad |
|---|---|---|---|---|---|
| RF-RUT-01 | Acceso autenticado al módulo y aislamiento por usuario. | Conservada | `WeeklyRoutines`, `WeeklyRoutinePolicy`, `weekly-routines.blade.php` | La página exige autenticación; las consultas usan `mine()` y hay prueba de aislamiento para editar y eliminar. | Mantener. Crítica por seguridad y propiedad de datos. |
| RF-RUT-02 | Cargar la rutina activa más reciente al entrar. | Conservada | `WeeklyRoutines::mount`, `loadRoutine` | La prueba de carga de rutina activa permanece verde. | Mantener. Alta. |
| RF-RUT-03 | Crear rutina nueva con siete días, fechas, nombre, actividad y grupo muscular. | Conservada | `newRoutine`, `save`, vista del editor | Pruebas de guardado, nombre diferido, días y grupo muscular. | Mantener. Alta. |
| RF-RUT-04 | Marcar un día como descanso o día de entrenamiento. | Conservada | `toggleRest`, `selectDay`, vista del editor | Se conserva la acción y la prueba de días de entrenamiento/descanso. | Mantener. Alta. |
| RF-RUT-05 | Seleccionar ejercicios desde el catálogo y quitarlos del día. | Conservada | `add`, `remove`, `RepdbExercise`, vista del catálogo | Se mantienen botón Agregar/Agregado, detalle, consulta RepDB y prueba de guardado. | Mantener. Alta. |
| RF-RUT-06 | Reordenar ejercicios con `move(index, delta)`. | Recuperada | `WeeklyRoutines::move`, `weekly-routines.blade.php` | `move()` existía en el componente y los controles históricos `wire:click="move(..., -1/1)"` estaban presentes en `4741fd0`, pero habían desaparecido de la vista posterior. FF-04.1 restituye subir/bajar, límites y `wire:key` estable. | Recuperada con controles táctiles de 48 px y botones primero/último deshabilitados. Crítica: altera el orden de ejecución. |
| RF-RUT-07 | Conservar configuración de cada ejercicio al reordenar y guardar. | Recuperada / parcialmente verificable | `move`, `save`, `SaveRoutine`, vista del editor | La nueva prueba configura series, repeticiones, máximo y descanso, reordena y comprueba persistencia. La prueba de integración cubre el contrato Livewire/acción; la verificación visual de interacción queda pendiente. | Mantener el array completo de cada ejercicio al mover. Crítica. |
| RF-RUT-08 | Editar series, repeticiones, máximo y descanso por ejercicio. | Conservada | `routineDays.*.items.*`, `save` | Los campos `wire:model.live` y las reglas de `SaveRoutine` siguen presentes. | Mantener. Alta. |
| RF-RUT-09 | Validar rutina, fechas, días y ejercicios antes de guardar. | Conservada | `SaveRoutine`, `save` | Permanecen las pruebas de rutina incompleta y días sin ejercicios. | Mantener. Crítica por integridad de datos. |
| RF-RUT-10 | Crear, abrir, editar, cancelar y eliminar planes guardados. | Conservada | `viewRoutine`, `editRoutine`, `requestDiscard`, `deleteRoutine` | La vista conserva las tres acciones; eliminación usa confirmación global y la prueba de CRUD permanece. | Mantener. Alta. |
| RF-RUT-11 | Confirmar eliminación y cancelar sin borrar. | Conservada | `confirmationmodal.blade.php`, `requestDeleteRoutine`, `handleConfirmation` | Se conserva el modal global y el contrato de eventos de confirmación; no se reemplazó por un modal local. | Mantener. Crítica. |
| RF-RUT-12 | Confirmar descarte al cancelar una edición/creación con cambios. | Conservada | `requestDiscard`, `handleConfirmation`, modal global | El estado `dirty` y la acción de descarte siguen conectados. | Mantener. Alta. |
| RF-RUT-13 | Navegar directamente al día anterior/siguiente junto al selector de siete días. | Recuperada | `selectDay`, `requestSelectDay`, vista del editor | Los botones históricos habían sido eliminados de la vista; FF-04.1 los restituye con deshabilitación en primer/último día. | Recuperada sin cambiar el número de programa. Alta. |
| RF-RUT-14 | Proteger cambios pendientes al cambiar de día. | Recuperada | `selectDay`, `pendingDay`, `handleConfirmation` | La prueba verifica que el día no cambia mientras hay borrador y que cambia tras confirmar descarte. | Recuperada reutilizando la confirmación existente. Crítica por pérdida de datos en edición. |
| RF-RUT-15 | Mantener separación entre día calendario y día semanal, incluyendo números heredados. | Conservada | `viewingCalendarDay`, normalización de días, `selectViewingDay` | La prueba de posiciones semanales heredadas permanece; no se modifica el contrato de datos. | Mantener. Alta. |
| RF-RUT-16 | Buscar ejercicios y filtrar por zona, equipo, categoría, objetivo, músculo, dificultad y equipo adicional. | Conservada | `filters`, `search`, `withoutExtra`, `render`, `clearFilters` | La consulta conserva todos los filtros y paginación; la prueba confirma valores y limpieza. | Mantener. Alta. |
| RF-RUT-17 | Seleccionar músculo y dificultad rápidamente mediante chips. | Recuperada | `weekly-routines.blade.php`, `filters.muscle/difficulty` | FF-04 había sustituido los chips por selects. FF-04.1 devuelve botones con `wire:set`, `aria-pressed` y el mismo estado de filtros. | Recuperada sin duplicar estado. Media-alta. |
| RF-RUT-18 | Mostrar guías de músculos según la zona corporal seleccionada. | Conservada / parcialmente verificable | `muscleGuides`, vista del catálogo | La vista conserva guías y texto alternativo; el lightbox se amplía también a sus imágenes. | Mantener. Media. |
| RF-RUT-19 | Mostrar la imagen del músculo seleccionado y limpiar selección incompatible al cambiar zona. | Conservada / parcialmente verificable | `muscleImage`, `updatedFiltersBodyPart` | Se conserva la limpieza de músculo y la tarjeta de imagen; la interacción visual requiere navegador. | Mantener. Media. |
| RF-RUT-20 | Ver detalle del ejercicio, miniatura, variantes, instrucciones y fuente RepDB. | Conservada | `detail`, `RepdbExercise`, vista del catálogo | Permanecen el detalle, `illustrations()`, descripción, instrucciones, fuente y fallback “Sin imagen”. | Mantener. Alta. |
| RF-RUT-21 | Ampliar imágenes de guías, músculo seleccionado, miniaturas y variantes. | Recuperada | Alpine en `weekly-routines.blade.php` | Antes el selector `[data-zoomable]` dejaba fuera guías y músculo seleccionado; FF-04.1 enlaza todas las imágenes del catálogo/detalle, añade Enter/Espacio, Escape y foco de cierre. | Recuperada; comprobar en navegador imagen faltante, dimensiones y foco real. Alta. |
| RF-RUT-22 | Cerrar lightbox con botón visible, clic exterior o Escape y devolver foco. | Recuperada / no verificable visualmente | Lightboxes de detalle y catálogo | Se conserva clic exterior y Escape; el botón tiene área mínima, safe area inline y retorno al elemento de origen. | Recuperada estáticamente. Pendiente prueba manual. Alta de accesibilidad. |
| RF-RUT-23 | Modal para nombrar rutina solo al guardar una rutina nueva. | Conservada | `showNameModal`, `save`, vista del modal | La prueba de guardado diferido permanece. | Mantener. Alta. |
| RF-RUT-24 | Foco automático, Escape, cancelar, retorno de foco y errores en modal de nombre. | Recuperada / parcialmente verificable | Modal de nombre en `weekly-routines.blade.php` | FF-04 había dejado `returnFocus` sin conexión y sin autofocus. FF-04.1 añade `x-ref`, `autofocus`, Escape y evento `routine-name-saved`; errores de validación siguen siendo renderizados por el componente. | Recuperada estáticamente; foco real pendiente de navegador. Alta. |
| RF-RUT-25 | Fallback de imagen y privacidad de recursos existentes. | Conservada | `RepdbExercise`, `thumbnail`, `illustrations`, Blade | No se cambiaron rutas ni generación de recursos; se mantiene “Sin imagen” y la fuente existente. | Mantener y revisar permisos si se cambia el proveedor. Alta. |
| RF-RUT-26 | Navegación y acciones táctiles adaptadas al diseño Futuristic Fitness. | Modificada de forma compatible | Vista y estilos existentes FF-04 | Se conserva el diseño FF-04; la recuperación añade controles sin eliminar paleta, estados de carga ni acciones principales. | Validar en 360×800, 390×844, 768×1024, 1363×936 y 1440×1000. Media hasta completar revisión visual. |

## Elementos revisados sin regresión confirmada

- `app/Models/RepdbExercise.php`: no presenta cambios funcionales frente al estado de referencia revisado; conserva filtros, miniaturas, ilustraciones e instrucciones.
- Componentes Livewire relacionados: `WeeklyRoutines` conserva las acciones CRUD, filtros, paginación, validación y autorización; no se creó una segunda fuente de estado.
- Vista parcial/modal global: la confirmación de eliminar y descartar continúa usando el contrato global existente.
- CSS: FF-04.1 no requiere eliminar ni reemplazar reglas globales; los controles recuperados usan clases del tema Futuristic Fitness y tamaño táctil mínimo.
- Pruebas: se agregaron regresiones enfocadas en reordenamiento, persistencia de configuración, navegación protegida, chips, lightbox y modal. Las pruebas previas del módulo permanecen.

## Riesgos y seguimiento

1. La auditoría estática no confirma el foco efectivo, el teclado virtual, el comportamiento de `MutationObserver`, el aspect ratio de imágenes ni el desbordamiento horizontal. Requiere navegador en las resoluciones indicadas.
2. Debe verificarse manualmente que las imágenes privadas o servidas por rutas existentes mantienen exactamente sus permisos; FF-04.1 no altera esas rutas.
3. Si futuras refactorizaciones cambian la vista, deben conservar `move()`, `selectDay()`, `pendingDay`, todos los campos de `filters`, los hooks del lightbox y el contrato del modal de nombre.


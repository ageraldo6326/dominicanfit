# DominicanFit · FF-04 · Mis rutinas

**Alcance** · Refactorización visual de Mis rutinas, editor semanal, zonas musculares, catálogo y ficha de ejercicios. Implementar sobre las funciones instaladas. Progreso, Hoy y Perfil se comprueban como consumidores. Mi dieta se aborda en FF-05.

> **Obligatorio · Futuristic Fitness.** Rediseñar la distribución, la jerarquía, los controles y los estados de interacción. Un cambio de colores aislado deja la fase incompleta. La primera vista debe responder qué toca, qué día se está viendo y cuál es la acción disponible.

## 1. Contrato visual

| Papel | Color |
|---|---|
| Fondo y texto sobre lima | #0A0F1B |
| Superficie | #151C2B |
| Texto principal | #F8FAFF |
| Texto auxiliar | #ACB4C8 |
| Selección, foco y enlaces secundarios | #B399FF |
| Única acción principal del contexto activo | #CEFA1A |

Reutilizar los tokens del proyecto, Manrope local y los estados semánticos de error y eliminación. Aplicar el tema en diálogos y paneles abiertos fuera de la vista. Acotar el cambio al módulo. Cabecera de 28–32 px, cuerpo de 16 px, ayudas de 14 px, áreas táctiles mínimas de 48 × 48 px y acción principal de al menos 56 px de alto. Márgenes de 16–24 px. Respetar texto ampliado, foco visible, áreas seguras y movimiento reducido.

## 2. Composición e interacción

### R01 · Semana y sesión

- Mostrar «Mis rutinas», el día consultado y un selector de lunes a domingo. Distinguir hoy mediante texto o marca y la selección mediante contorno lavanda y estado accesible. Seleccionar otro día solo modifica la consulta. Incluir «Volver a hoy» cuando corresponda.
- A 360 px, siete objetivos de 48 px más dos márgenes de 16 px exceden el ancho. Dar al selector una franja propia de borde a borde con siete columnas iguales sin huecos. Si el texto ampliado impide el ajuste, permitir dos filas en orden natural. Evitar recortes y desplazamiento lateral de la página.
- Para una sesión asignada, integrar nombre, zona confirmada, conteo real y primer ejercicio. La malla anatómica lavanda puede ocupar un lateral si se corresponde con el grupo trabajado. Omitirla si interfiere con la lectura o la zona es incierta.
- Usar la fecha local de America/Santo_Domingo, la vigencia del programa y la asignación semanal real. Contrastar con Hoy. No mostrar el contador del ciclo alimentario. No inferir sesiones completadas por fecha transcurrida.

| Situación | Presentación y acción existente que debe quedar visible |
|---|---|
| Sin fila semanal y plan activo | Día sin planificar. Permitir asignar rutina o marcar descanso. |
| Fila con routine_id nulo, según R1 | Descanso explícito. Permitir cambiar la planificación. |
| Rutina asignada sin ejercicios | Nombre y estado vacío. Ofrecer agregar ejercicio si se permite. |
| Rutina con ejercicios | Lista ordenada y acceso a ver o editar según permisos. |
| Sin programa, futuro o finalizado | Estado y fechas disponibles. Respetar las acciones permitidas por la aplicación. |

### R02 · Lista y edición

- Usar una lista continua con posición, miniatura autorizada, nombre y configuración real. Mostrar series, repeticiones o duración y pausas según los campos disponibles. Evitar una tarjeta por métrica.
- Agrupar edición, quitar y reordenar en cada ejercicio. Conservar una alternativa accesible al arrastre. Mantener la posición de lectura y el foco después de actualizar Livewire.
- En edición priorizar «Guardar cambios». Conservar agregar, copiar, reutilizar y cancelar. Si la rutina se comparte, identificar los días afectados y conservar el flujo de copia independiente. Proteger cambios sin guardar antes de navegar o cambiar de día. Respetar los conflictos de edición.

### R03 · Catálogo, zonas y ficha

- Priorizar buscador y resultados. En móvil concentrar filtros en un panel accesible con resumen de filtros activos y opción de limpiar. Mantener zona, músculo, equipo, dificultad, objetivo y categoría cuando estén instalados. Conservar búsqueda y posición al volver del detalle.
- Permitir seleccionar por nombre además de la imagen anatómica. Mostrar selección con texto y marca, sin depender solo del color. Al abrir un ejercicio, conservar instrucciones, equipos, variantes start, peak y main disponibles, y crédito RepDB.
- Conservar las rutas privadas y permisos de las imágenes. Si alguna falla, mostrar una alternativa textual y permitir continuar. No publicar el catálogo ni mover recursos privados. Evitar botones de animación o entrenamiento sin un flujo operativo.
- En escritorio aprovechar dos columnas para lista y detalle si hay espacio. No duplicar componentes Livewire ni perder la selección al cambiar el ancho.

## 3. Integración y pruebas

Leer los AGENTS.md aplicables, TASKS.md, el SDD de rutinas, DESIGN-SYSTEM.md y SDD-UI-REDESIGN.md. Inspeccionar las rutas, versiones y cambios locales, incluidos los preparados. Mantener Laravel, Blade, Livewire, Flux, Tailwind y Vite instalados. Reutilizar servicios y confirmación global. Sin migraciones, paquetes nuevos, cambios de negocio, commit, push ni despliegue. No sobrescribir modificaciones locales.

| ID | Verificación exigida |
|---|---|
| R04 | Inicio de programa en miércoles. El viernes se consulta la rutina del viernes. Visitar otro día y regresar a Hoy no cambia su asignación. Comprobar domingo y lunes. |
| R05 | Probar los estados de R01. Abrir una fecha sin asignación no escribe ni convierte el día en descanso. |
| R06 | Agregar, configurar, ordenar, quitar, guardar y recargar. Verificar orden y valores. Cancelar cambios y cambiar de día con un borrador. |
| R07 | Editar una rutina compartida y crear una copia. Comprobar que solo cambian las asignaciones elegidas. |
| R08 | Combinar filtros, abrir detalle, volver, limpiar y probar búsqueda vacía e imagen ausente. Verificar aislamiento entre dos cuentas e imágenes privadas. |
| R09 | Verificar que editar ejercicios no reinicia el ciclo de Mi dieta. Mantener las reglas de cierre del programa ya instaladas. |

Antes de pruebas con escritura, comprobar que la conexión efectiva apunta a una base de pruebas aislada. Usar datos sintéticos. Comparar capturas antes y después a 360 × 800 y 390 × 844, y comprobar 768 × 1024 y 1363 × 936. Medir controles con getBoundingClientRect(), colores con getComputedStyle() y desbordamiento con scrollWidth y clientWidth. Probar teclado, foco, ampliación al 200 % y último ejercicio sobre la navegación fija.

Ejecutar pruebas aplicables de Laravel, Pint en modo de comprobación, npm run build y git diff --check. Registrar en TASKS.md los archivos, verificaciones y pendientes de FF-04. Si falta navegador, dejar la aceptación visual pendiente. Sugerir un commit sin ejecutarlo.

## Prompt para Codex

```text
Lee SDD-FF-04-Rutinas.md y los documentos de referencia indicados. Implementa
FF-04 completa en el proyecto Laravel. Refactoriza la experiencia móvil de
Mis rutinas, el editor semanal, el catálogo, las zonas musculares y la ficha
de ejercicio con la paleta obligatoria Futuristic Fitness. Conserva la lógica,
los cambios locales y la privacidad de RepDB. Ejecuta las pruebas del SDD,
entrega evidencia antes y después y actualiza TASKS.md. No repitas FF-03
ni inicies FF-05. Sin migraciones, commit, push ni despliegue.
```

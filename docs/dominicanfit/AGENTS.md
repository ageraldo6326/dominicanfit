# DominicanFit · Instrucciones para Codex

Estas instrucciones aplican al proyecto Laravel desde la raíz que contiene `artisan` y `composer.json`. Comunícate en español. Respeta el alcance solicitado en cada mensaje.

## Cómo interpretar la solicitud

- **«Ejecuta el SDD» o «Implementa el MVP»** significa implementar las fases 0 a 4 en orden. Inspecciona el proyecto, crea o actualiza `TASKS.md` en la raíz, escribe código, verifica los resultados y continúa hasta completar el MVP. No te detengas después del plan ni al terminar la primera fase.
- **«Continúa el SDD»** significa revisar el progreso registrado y el código real, retomar la primera tarea incompleta y seguir hasta terminar el alcance pendiente.
- Si se solicita una sola fase, corrección o revisión, limita el trabajo a ese alcance. Una pregunta sobre el proyecto no inicia una implementación.
- Los mensajes de ejemplo por fase de `PLAN.md` son opcionales. La frase «exclusivamente la fase 1» de un ejemplo anterior solo aplica cuando el usuario solicita esa fase.

## Documentación del proyecto

Para implementar el MVP, lee los siguientes archivos relativos a la raíz.

| Archivo                                                                                  | Uso                                                                                                             |
| ---------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------- |
| `docs/dominicanfit/SDD.md`                                                               | Alcance, reglas RF-01 a RF-08, datos y criterios de aceptación.                                                 |
| `docs/dominicanfit/LIVEWIRE.md`                                                          | Componentes, interacción y pruebas LW-01 a LW-08.                                                               |
| `docs/dominicanfit/PLAN.md`                                                              | Orden de las fases y entregables.                                                                               |
| `docs/dominicanfit/diseno/README.md` y `docs/dominicanfit/diseno/tema.css`               | Recursos gráficos, Manrope, colores y medidas.                                                                  |
| `docs/dominicanfit/referencia/index.html` y `docs/dominicanfit/referencia/interfaz.html` | Referencia visual local de UI-01 a UI-07. Inspecciona las pantallas renderizadas cuando dispongas de navegador. |
| `docs/dominicanfit/pruebas/casos.json`                                                   | Datos y resultados esperados de las pruebas de cálculo.                                                         |

Si falta un archivo, localízalo antes de asumir que no existe. Informa qué parte no se puede verificar y continúa con lo que sí esté definido. Usa el SDD para la lógica y las referencias para el diseño. Conserva las decisiones explícitas posteriores del usuario.

## Arquitectura y experiencia

- Laravel Framework 12.76.0, PHP 8.2.12, MySQL, Blade, Livewire, Tailwind CSS y Vite. Verifica las versiones reales en los manifiestos y archivos de bloqueo. Respeta la versión compatible de Livewire instalada. Evita actualizaciones ajenas al trabajo.
- Implementa la interacción con Livewire. Usa sus acciones, propiedades, validación y eventos para diálogos, formularios, filtros, gráfico, calendario e historial. Renderiza el SVG con Blade. Evita lógica paralela en JavaScript puro, React o Inertia.
- La referencia HTML funciona con datos ficticios. No la incrustes en producción ni copies su almacenamiento simulado. Reutiliza los recursos con `node docs/dominicanfit/diseno/exportar-recursos.mjs public/dominicanfit` si aún no están presentes. Este comando solo prepara recursos de diseño.
- Mantén el diseño aprobado, las ilustraciones, la jerarquía visual, el espacio entre elementos y la navegación móvil. No rediseñes salvo que el usuario lo solicite.
- Usa español dominicano y la zona `America/Santo_Domingo`. Por defecto, peso en libras y estatura en pies y pulgadas. Permite kg y cm. Respeta la unidad guardada y evita alterar la altura por redondeos.
- Permite registrar el porcentaje de máquina con una ficha básica. Para estimar por peso usa el mismo servicio PHP de cálculo en la vista previa y al guardar. Valida siempre en el servidor. Compara mediciones del mismo método en puntos porcentuales.
- Autentica y autoriza cada operación por usuario. Aplica Policies, relaciones Eloquent y validación Livewire. Una medición por usuario, fecha y método. Protege esa regla con un índice único de MySQL.
- Las confirmaciones y notificaciones de acciones deben usar una interfaz Livewire/Blade accesible y consistente, con modal explícito para aceptar o rechazar. No usar `window.confirm`, `window.alert`, `prompt` ni `wire:confirm` en la aplicación. Reutilizar el componente global de confirmación antes de crear otro diálogo.
- This is a mobile first app, so it must look and be handle as a native mobile app, menu, simplicity, friendly, very close to the look and feel of a mobile app.
- Es importante que la sensacion del usuario sea que esta en una aplicacion mobil, ya que esta app sera usada principalmente mediante celular, que sea simple, amigable, de facil uso, usando componentes UI proximos a los que se usan en una aplicacion nativa de aplicaciones nativas para celulares.
- siempre sugiere un mensaje para los commits de los cambios

## Ejecución y continuidad

1. Inspecciona los cambios locales, dependencias, rutas, autenticación, modelos, migraciones y pruebas. Reutiliza el trabajo existente. Conserva los cambios del usuario.
2. Al iniciar el SDD, crea `TASKS.md` si falta. Si existe, respeta su contenido y contrástalo con el repositorio. Registra por fase las tareas, IDs del SDD, estado, pruebas, bloqueos y siguiente paso. Evita duplicados y no marques como verificado lo que no se ha probado.
3. Implementa la ficha y la base visual, después las mediciones, luego el resumen, la evolución, el calendario y el historial. Completa la revisión final. Actualiza `TASKS.md` conforme avances. No pidas confirmación entre fases ya solicitadas.
4. Usa migraciones incrementales. No borres tablas, restablezcas bases reales, expongas secretos ni modifiques producción como parte de esta ejecución. Antes de pruebas que escriban o reinicien datos, verifica que la conexión efectiva apunta a una base exclusiva de pruebas. Si no está aislada, omite esas pruebas hasta corregirlo y continúa con verificaciones independientes.
5. Ejecuta las pruebas pertinentes por fase. Para el MVP completo, ejecuta `php artisan test` con la base aislada y `npm run build`. Valida los dos métodos, los límites de cálculo, el aislamiento entre cuentas y los cambios de estado de Livewire. Compara UI-01 a UI-07 a 390×844, 768×1024 y 1440×1000 cuando sea posible.
6. Corrige fallos dentro del alcance y repite las verificaciones afectadas. Cierra con un resumen de cambios, pruebas ejecutadas y resultados, diferencias visuales, pendientes y bloqueos concretos. Distingue las pruebas del prototipo de las de Laravel.

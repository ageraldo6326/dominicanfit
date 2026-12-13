# DominicanFit · FF-02.2 y FF-03.1

Implementa en el repositorio Laravel las dos tareas en este orden. Primero corrige el día y el estado de entrenamiento de Hoy. Después adapta la ficha corporal de Perfil, primera pantalla de FF-03. Ejecuta ambas en la misma sesión. Responde en español. Deja el resto de FF-03 y el rediseño de Mis rutinas y Mi dieta para sus fases.

## Punto de partida

- Lee los AGENTS.md aplicables, TASKS.md, los SDD de rutinas y dieta, UI-02, RF-01, RF-02, RF-07, LW-01 y LW-03, y la carpeta docs/dominicanfit/diseno/futuristic-fitness/. Comprueba rutas, modelos, servicios, componentes y pruebas reales. Revisa git status, diff y diff --cached. Conserva cambios locales, incluso los que no constan en TASKS.md.
- Usa PHP, Blade, Livewire o Volt, Flux, Tailwind y Vite instalados. Reutiliza controles, fuentes, imágenes y confirmaciones. Conserva autenticación, Policies, consultas por usuario, enlaces, permisos de imágenes, conversiones, validaciones y persistencia. Sin paquetes nuevos, estado duplicado en JavaScript, migraciones, modificaciones de datos reales, commit, push ni despliegue.
- Mantén la navegación de FF-02.1 y la geometría responsive de Progreso. El informe anterior dejó pendiente la verificación en navegador. No rehagas el gráfico en esta ejecución. Si observas un fallo independiente, regístralo por separado.
- Si se incluye DominicanFit-Hoy-y-Ficha.html, úsalo como referencia de composición. Sus datos ficticios, selector de casos, navegación de demostración y código JavaScript son exclusivos de la maqueta. En la aplicación conserva los flujos existentes.

## FF-02.2 · Hoy debe coincidir con Mis rutinas

La captura del viernes 11 de diciembre de 2026 decía «Día 3 de 7» y «Hoy toca descanso» porque no había ejercicios. La captura no identifica la asignación guardada. Reproduce el caso con datos sintéticos. Rastrea por separado el origen del rótulo, la selección del día y la condición que decide descanso. Si la consulta ya elige viernes, conserva la consulta y corrige únicamente el aspecto que falla.

1. Resuelve una sola fecha civil en America/Santo_Domingo por actualización con el reloj comprobable del proyecto. Respeta inicio y fin reales del programa y su inclusividad. Reutiliza el cálculo semanal de Mis rutinas. En R1 el día ISO va de lunes 1 a domingo 7. Verifica el formato persistido antes de usarlo. Si se confirma, usa dayOfWeekIso o equivalente. Un inicio en miércoles no desplaza las asignaciones.
2. En la cabecera muestra la fecha local una sola vez, por ejemplo «Viernes, 11 de diciembre». Elimina el contador «Día N de 7» del entrenamiento, incluso en descanso. No lo reemplaces por «Día 5 de 7». Conserva el ciclo de dieta y su fecha de inicio compartida donde corresponda. Un viernes puede ser el día 3 de dieta y seguir usando la rutina del viernes.
3. Comprueba primero la existencia y vigencia del plan según el dominio instalado. Después consulta la asignación del usuario para el día. Revisa la migración de routine_weekdays y sus relaciones. Evita perder la diferencia entre fila ausente y fila cuyo routine_id es NULL al proyectar un valor, usar una unión interna o consultar solo la relación routine. No escribas filas al visitar Hoy.

| Estado real | Contenido y acción |
|---|---|
| Sin plan configurado | «Todavía no tienes un plan». Acceso a Mis rutinas para configurarlo. Usa el criterio de plan del proyecto. |
| Futuro o finalizado | Indica la vigencia y la fecha disponible. Permite consultar el plan. |
| Plan activo, sin fila del día | «Viernes sin planificar». «Aún no has elegido una rutina o un descanso para hoy». Acción «Planificar viernes» si existe ese flujo o «Ver mis rutinas». |
| Fila del día con routine_id nulo, según R1 | «Hoy toca descanso». «Marcaste el viernes como día de descanso». Acceso al plan semanal. |
| Asignación válida con ejercicios | Nombre real, cantidad real y primer ejercicio según posición. «Ver rutina» abre la sesión del viernes, incluso después de haber consultado otro día. |
| Rutina válida sin ejercicios, si se admite | «Rutina sin ejercicios». Permite revisarla o editarla según permisos. No la conviertas en descanso. |
| Referencia inaccesible o inconsistente | Falla de forma segura, sin mostrar datos de otra cuenta ni afirmar descanso. No intentes reparar datos desde la vista. |

Adapta el nombre del día en los textos. No deduzcas descanso de una colección vacía. Una consulta manual de otro día en Mis rutinas no debe cambiar Hoy. Conserva el mecanismo existente de selección al navegar, el aviso de cambios pendientes y la autorización del destino. Recalcula al volver a Hoy o refrescar Livewire tras un cambio de fecha o edición. No agregues rediseños de FF-04 o FF-05.

### Regresiones de días

Usa el reloj simulado del proyecto y restáuralo en cada prueba. La siguiente matriz es de prueba y no debe llegar al código de producción.

| ID | Preparación | Resultado exigido |
|---|---|---|
| D01 | Inicio miércoles 09/12/2026. Asigna piernas al miércoles y espalda al viernes 11. | El viernes aparece espalda. El enlace abre viernes. Si D1 está activo, la dieta sigue en día 3. |
| D02 | Con plan activo, elimina solo la asignación del viernes en la prueba. | Viernes sin planificar. Visitar Hoy no crea filas. |
| D03 | Mismo viernes con fila y FK nula. | Descanso explícito. Al reasignar una rutina y volver aparece la sesión. |
| D04 | Viernes con rutina vacía si el modelo lo admite. | Rutina sin ejercicios. Ningún descanso implícito. |
| D05 | Domingo 13 y lunes 14 con rutinas diferentes. Prueba el 14/12/2026 a las 03:59:59 UTC y a las 04:00:00 UTC. | Se pasa de domingo 7 a lunes 1 con su respectiva asignación. |
| D06 | Plan inexistente, futuro, en fecha de inicio y finalizado. | Vigencia correcta sin inventar sesiones ni descansos. |
| D07 | Dos usuarios con asignaciones distintas el mismo viernes. Cambia el día consultado manualmente. | Cada inicio conserva su propio viernes. Los enlaces y acciones impiden acceso cruzado. |
| D08 | Si existe D1, inicio 09/12 y consulta 15/12 y 16/12. | Dieta pasa del día 7 al 1. Rutinas mantiene martes y miércoles respectivamente. |

## FF-03.1 · Mi ficha corporal dentro de Perfil

Localiza el editor de la ficha y los lugares desde los que se abre. Mantén su modalidad actual y sus rutas. La ficha corporal es distinta de los ajustes de cuenta, contraseña y seguridad. Respeta los campos adicionales incorporados después del MVP. No reproduzcas reglas históricas que contradigan mejoras vigentes.

- Encabezado «Mi ficha corporal», avatar o iniciales y una orientación breve sobre qué hace falta para cada método. En el flujo de primera medición, prioriza completar el paso actual.
- Nombre visible y unidad de peso lb/kg al principio. Permite guardar la ficha básica con el nombre y los valores por defecto de la aplicación. Respeta la unidad guardada. Conserva el peso opcional registrado desde Máquina.
- Agrupa sexo, fecha de nacimiento y estatura bajo «Para estimar por peso». Explica qué falta cuando corresponda. Mantén la selección Hombre/Mujer con los retratos locales, marca visible y opción de quitar selección que restaure las iniciales. No infieras datos ni completes campos opcionales con ejemplos.
- Conserva pies y pulgadas y la alternativa cm. Usa dos campos flexibles si caben. Al cambiar de unidad sin editar la estatura conserva el valor canónico original. Valida en servidor y muestra errores junto al campo. Mantén las estimaciones históricas intactas.
- Un solo botón principal «Guardar ficha». Cancelar o cerrar conserva la política de descarte y no escribe. Al guardar actualiza nombre y avatar y retoma la medición pendiente con su fecha, método y valores. Evita envíos dobles. En errores mantén datos y enfoca el primer campo inválido.
- Manrope local, fondo #0A0F1B, superficies #151C2B, texto #F8FAFF y #ACB4C8, foco y selección #B399FF y acción principal #CEFA1A con texto oscuro. Aprovecha separadores y espacios en un solo formulario. Evita tarjetas anidadas. Usa controles táctiles de 48 px y botón principal de 56 px como mínimo. Respeta contraste, movimiento reducido, teclado, foco visible y área segura inferior.
- En móvil aprovecha el ancho, sin desbordamiento con texto ampliado. Si es diálogo, usa una sola zona de desplazamiento, cierre accesible, foco contenido y retorno al activador. En escritorio conserva el límite de 528 px del diálogo si sigue vigente. No tapes campos con el pie ni dupliques la navegación.

### Regresiones de ficha

- F01. Primera ficha con nombre únicamente, unidad lb por defecto, guardar y usar Máquina. Verifica también un usuario existente en kg.
- F02. Selecciona cada retrato, quita la selección, guarda y reabre. Verifica iniciales y cambios de cabecera sin recarga completa.
- F03. Con 175.00 cm guardados, alterna tres veces a pies/pulgadas y cm sin editar. Cambia solo el nombre y comprueba 175.00 cm persistidos. Con entrada nueva de 5 pies y 5 pulgadas comprueba 165.10 cm.
- F04. Desde Por peso con ficha incompleta, completa la ficha y regresa al mismo borrador. Repite cancelando. No se crea una medición al guardar la ficha.
- F05. Comprueba entradas inválidas, límites vigentes, doble envío, cierre, teclado, actualización del avatar y acceso cruzado denegado. Verifica que editar la ficha no modifica el historial.

## Evidencia y entrega

Prueba con datos sintéticos solo tras verificar una conexión efectiva de pruebas aislada. Reutiliza las pruebas existentes y añade las regresiones aplicables. Ejecuta php artisan test, Pint en modo de comprobación para PHP afectado, npm run build y git diff --check. Si un paso está bloqueado continúa los independientes.

En navegador verifica 360 × 800, 390 × 844 y escritorio. Revisa el viernes en los tres estados principales y la ficha básica, completa y con errores. Comprueba con getBoundingClientRect() el tamaño de controles y la posición de la acción final después de desplazar. Compara scrollWidth y clientWidth, revisa foco, ampliación y teclado virtual cuando sea posible. No atribuyas a un dispositivo físico los resultados de emulación.

Si Progreso está accesible, documenta aparte la verificación pendiente en ambos móviles, líneas y barras para peso y grasa. Mide los rectángulos de etiquetas y su intersección, especialmente el primer valor y el eje vertical. Para textos SVG usa font-size computado multiplicado por la escala vertical de getScreenCTM(), no la altura del recuadro de glifos como tamaño de fuente. Comprueba valores de 14 px en negrita, fechas y ejes de al menos 12 px, leyenda de 13 px, línea de 2.5 px, puntos de 8 px y trazado del 70–80 % sobre unos 240 px. Si no hay navegador operativo, deja constancia de la verificación pendiente.

Actualiza TASKS.md por separado para FF-02.2 y FF-03.1. Entrega causa demostrada, archivos afectados, resultados por ID, evidencia visual disponible, limitaciones y dos mensajes de commit sugeridos. No declares completada toda FF-03.

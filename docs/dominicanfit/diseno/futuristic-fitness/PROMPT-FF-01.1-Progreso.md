# DominicanFit · FF-01.1 · Correcciones de Progreso

Implementa exclusivamente FF-01.1 sobre la versión actual de `/progreso`. Responde en español. Empieza por el modal de evaluación, corrige la coherencia de las métricas y después el gráfico. Comprueba cada cambio y detente antes de FF-02.

## 1. Qué conservar

**Decisión de Ángel.** Las mejoras realizadas mediante *vibe coding* son parte de la versión vigente, incluidas las que se hicieron después del SDD y las que aún no están documentadas. Conserva su comportamiento, sus campos y sus datos. Un desacuerdo con un SDD anterior no constituye por sí mismo un defecto. La única excepción son las correcciones de presentación e interacción solicitadas en esta actualización.

- Mantén el peso registrado desde «Máquina», su selector lb/kg, las validaciones actuales y la edición y lectura de los valores ya guardados. Conserva también «Por peso», su vista previa y los cálculos vigentes. Si una versión antigua indica que el peso de máquina debe ser nulo, no restaures esa restricción.
- Conserva los cambios locales, incluidos los que aún no tengan commit. No restaures plantillas, modelos o estilos desde el SDD, las maquetas ni versiones anteriores de Git. No sobrescribas archivos completos para corregir un detalle.
- Usa los documentos para comprender el proyecto. Ante una diferencia con el código vigente, registra la diferencia en la sección FF-01.1 de `TASKS.md`. Si resolver una ambigüedad exige cambiar una regla de negocio, conserva la regla actual, explica el caso y continúa con las correcciones independientes.
- Mantén rutas, autenticación, autorizaciones, propiedad por cuenta, cálculo de composición, conversiones, precisión almacenada, fechas, límites y tratamiento actual de duplicados. No alteres el esquema, migres datos, borres registros ni recalcules mediciones históricas.
- Conserva el tema Futuristic Fitness acotado a Progreso. Preserva los cambios previos en navegación, avatares, filtros, línea y barras. Quedan fuera «Hoy», el rediseño de otros módulos y la consolidación de layouts.

## 2. Antes de editar

1. Lee los dos `AGENTS.md`, el de la raíz y el de `docs/dominicanfit/`, además de `TASKS.md`. En `docs/dominicanfit/diseno/futuristic-fitness/` revisa `DESIGN-SYSTEM.md`, `SDD-UI-REDESIGN.md` y `PROMPT-FF-01-Progreso.md` si está disponible. Esta actualización permite ajustar el trazado, la escala de barras y la selección de datos para presentación en los casos descritos.
2. Inspecciona `git status --short`, los cambios preparados y sin preparar y las versiones instaladas. Identifica la vista efectiva de Progreso, el componente que prepara sus series, el formulario de medición y los consumidores compartidos. Localiza `bodycomposition.blade.php`, `measurementeditor.blade.php`, `confirmationmodal.blade.php` y `resources/css/app.css` o sus equivalentes reales. No presupongas que debas modificar todos.
3. Antes de cambiar consultas, sigue un mismo registro desde su origen hasta la tarjeta, el gráfico, la lista y el detalle. Comprueba si el peso de máquina y el de una estimación se almacenan en campos o relaciones diferentes. Identifica filtros por método, valores nulos, límites, conversiones, fechas y claves de Livewire. Registra la causa comprobada de cada defecto y diferencia los hallazgos del navegador de las hipótesis.
4. Obtén una referencia antes de modificar la vista, con datos ficticios en un entorno aislado. Si una comprobación no está disponible, continúa con las demás e indica el límite en la entrega.

## 3. Prioridad 1 · Modal «Nueva evaluación»

### M1 · Campo de peso y unidad

En escritorio a 1363 × 936 px, al elegir «Máquina», el extremo derecho del selector de unidad quedó unos 41 px fuera del panel. En «Por peso» el control permaneció dentro.

- Reutiliza el patrón de entrada y unidad que funciona en «Por peso» cuando sea compatible. Mantén el selector visible, editable y dentro del margen interior del formulario en ambos métodos.
- Dimensiona la fila según el ancho disponible dentro del panel. Una opción es una cuadrícula con `minmax(0, 1fr) auto`, `min-width: 0` en las celdas y ancho fluido del campo. Si no caben porcentaje y peso en paralelo, apílalos. Conserva unida la pareja peso/unidad.
- Evita ocultar el defecto con recorte, reducir la tipografía o desplazar el selector fuera del área táctil. Comprueba valores largos, decimales, errores y texto ampliado.
- Mantén el título, cierre y acción de guardar accesibles con el teclado virtual abierto. Permite desplazamiento interno vertical en pantallas bajas y respeta las áreas seguras.

**Aceptación.** La fila no desborda el panel ni se superpone al símbolo de porcentaje. Peso y unidad son utilizables en alta y edición. La comprobación debe medir los límites del panel visible y del selector, no los del fondo que ocupa toda la pantalla.

### M2 · Teclado, validación y cierre

Al abrir el editor, el foco permaneció en «Nueva evaluación». Al presionar Tab pasó a «1M» detrás del modal. Al cerrar se perdió el foco del activador.

- Tras montar el diálogo, mueve el foco al título accesible o al primer control adecuado. Mantén Tab y Mayús+Tab dentro del diálogo activo. Impide que el fondo reciba clics, foco o desplazamiento accidental.
- Reutiliza las capacidades accesibles de los componentes instalados y el modal global de confirmación. Conserva Livewire como responsable del estado. Evita crear un segundo controlador de formularios o incorporar dependencias.
- El cierre explícito y Escape deben seguir la política actual de descarte. Si existe una confirmación secundaria, el foco se limita al diálogo superior y vuelve al editor al cancelar. Al cerrar el editor, devuelve el foco al botón que lo abrió o a un control lógico si ese botón desapareció.
- Al cambiar de método o ante un error, conserva los campos aplicables, su unidad y la posibilidad de corregirlos. Anuncia los errores y enfoca el primero cuando corresponda. Bloquea envíos repetidos mientras se procesa la acción. Cancelar no escribe. Conserva el flujo de confirmación y la autorización del servidor.

## 4. Prioridad 2 · Consistencia de las métricas

En la revisión, al elegir «Peso» el gráfico mostraba tres fechas y «Últimas evaluaciones» una sola. La tarjeta seguía mostrando grasa corporal. Verifica el origen de cada valor antes de modificar la presentación.

### C1 · Un criterio común de inclusión

- Deriva las tres presentaciones de la misma definición de medición válida para la cuenta y la métrica seleccionadas. Reutiliza consultas o servicios actuales. Conserva el identificador de origen para abrir el detalle correcto. Evita duplicar consultas y cargar todo el historial sin necesidad.
- **Peso.** Incluye cada peso real válido de cualquier método admitido, también el introducido en «Máquina». No filtres por el nombre del método de estimación. Si falta peso en una evaluación, omítela solo para esta métrica. No generes ceros ni deduzcas el peso de un porcentaje.
- **Grasa corporal.** Conserva las lecturas de máquina y las estimaciones por peso con su procedencia. Un registro de máquina sin peso puede seguir aportando un porcentaje válido.
- Respeta la unidad de visualización elegida y las conversiones existentes. Presenta una única unidad por eje y aplica el mismo redondeo en los tres lugares. Al editar, conserva la unidad original y el valor fuente.
- Conserva dos registros legítimos de una misma fecha. Evita duplicar una misma medición por una unión de tablas. Respeta el desempate vigente y usa identificadores estables en Blade y Livewire.

### C2 · Qué debe cambiar al seleccionar una métrica

| Elemento | Resultado esperado |
|---|---|
| Tarjeta principal | Etiqueta, valor, unidad, fecha y procedencia de la última medición válida de la métrica elegida. Si no hay peso, no conservar el porcentaje anterior como si fuera peso. |
| Evolución | Serie cronológica de esa métrica para el período seleccionado. El cambio entre línea y barras conserva fechas, identificadores, valores, unidad y período. |
| Últimas evaluaciones | Mediciones válidas de esa métrica, ordenadas de más reciente a más antigua, con el límite actual. La fila abre el registro correspondiente, aunque provenga de una evaluación de máquina. |
| Historial completo | Mantiene su acceso y reglas actuales. Un filtro visual de Progreso no borra ni transforma registros. |

Respeta el alcance real del período. Si actualmente filtra solo el gráfico, conserva ese comportamiento y distingue «Último registro» y «Últimas evaluaciones» de «Evolución del período». Si también filtra la lista, mantén ese contrato y rotúlala «Evaluaciones del período». Las cantidades pueden diferir por período o límite documentado. Para tres registros elegibles dentro del mismo período y del límite, deben verse los tres en el gráfico y la lista.

Comprueba cambios rápidos de métrica, período y tipo de gráfico. Evita mezclar el título de una selección con datos anteriores tras una actualización de Livewire. Reutiliza los eventos existentes al guardar, editar o eliminar para refrescar los tres bloques sin recargar toda la página.

### C3 · Comparaciones

Si la aplicación ya muestra variaciones de grasa, calcula la diferencia frente al registro previo comparable del mismo método y exprésala en puntos porcentuales. Conserva la comparación histórica aunque el dato anterior esté fuera del gráfico cuando esa sea la regla vigente. Si solo hay un dato, evita fabricar una tendencia. Deja cualquier indicador nuevo de variación fuera de FF-01.1.

## 5. Prioridad 3 · Gráficos y legibilidad

### G1 · Datos comparables

- En grasa corporal, separa las series de máquina y estimación. Si ambas son visibles, dibuja un trazado por método, con puntos y leyenda distinguibles mediante forma y texto además del color. Nunca unas dos métodos en la misma curva. Una serie con un único registro se representa mediante un punto. No rellenes huecos con mediciones ficticias.
- En peso, identifica el eje como «Peso corporal · lb» o «Peso corporal · kg». Sustituye la leyenda de métodos de cálculo de grasa por una identificación clara del peso. Conserva la procedencia en el detalle. Si hay dos valores en una fecha, garantiza acceso individual a ambos sin promediarlos.
- En barras de valores absolutos, usa una base visible de cero y un límite superior que permita leer las etiquetas. Así una diferencia pequeña entre pesos no se presenta como una caída extrema. Conserva la escala adaptativa de la línea con márgenes legibles. No modifiques los valores para resolver el dibujo.

### G2 · SVG adaptable

- Reserva espacio independiente para el eje vertical, las etiquetas del primer y último dato y las fechas. Se observó que la primera etiqueta de peso se confundía con la etiqueta superior del eje. En barras, evita que la primera columna cubra la escala.
- Ajusta el área de dibujo al ancho y alto disponibles. Revisa el `viewBox` y la relación de aspecto del SVG. En móvil evita que reducir el dibujo de escritorio deje una franja vacía grande y texto diminuto. Usa como referencia inicial 12 px legibles para ejes y 14 px para valores en pantalla.
- Si hay muchos puntos, reduce las etiquetas simultáneas según el espacio, conservando los datos. Permite consultar fecha, método, valor y unidad mediante teclado o toque. Mantén la acción de detalle y una alternativa textual accesible.
- Prueba sin datos, un punto, valores idénticos, registros próximos, dos métodos el mismo día y series densas. Evita divisiones por cero, fechas cortadas, etiquetas superpuestas y porcentajes mostrados en peso.

## 6. Ajustes visuales secundarios dentro del piloto

- Deja un solo título «Progreso». Compacta «Calendario» manteniendo visible su acceso. En móvil evita interponer un bloque secundario grande entre la medición y su evolución.
- Conserva Manrope, el fondo oscuro y la figura lavanda. Usa lavanda para selección, foco, enlaces secundarios y navegación activa. Reserva el lima para la acción principal del contexto activo, respetando el logotipo vigente.
- Los filtros medían 32 px de alto en el escritorio revisado. Asegura áreas táctiles de al menos 48 × 48 px, aunque el indicador interior sea menor. La acción principal tendrá al menos 56 px de alto. Verifica que la barra inferior no tape las últimas fechas ni controles.
- Mantén el alcance de `[data-df-theme="futuristic"]`. Verifica que salir de Progreso no arrastre el tema a otras vistas. Cualquier corrección funcional en un componente compartido requiere revisar sus demás consumidores.

## 7. Casos de aceptación reproducibles

Usa únicamente datos sintéticos en pruebas aisladas. Fija el reloj al 11 de diciembre de 2026 en `America/Santo_Domingo`. Para la prueba principal selecciona 3M. Construye una ficha de prueba válida para el método por peso. El porcentaje de esa estimación debe proceder del servicio vigente.

| Fecha | Método | Grasa corporal | Peso |
|---|---|---|---|
| 9 oct. 2026 | Máquina | 26,0 % | 170 lb |
| 9 nov. 2026 | Por peso | Resultado del servicio | 168 lb |
| 9 dic. 2026 | Máquina | 25,0 % | 166 lb |

| ID | Prueba | Resultado comprobable |
|---|---|---|
| A01 | Abrir y editar en Máquina y Por peso | Selector dentro del panel. Tab y Mayús+Tab quedan dentro. Cerrar devuelve el foco. Cancelar conserva los datos. |
| A02 | Error de validación y doble envío | Error visible, datos recuperables, como máximo una escritura autorizada al corregir. |
| A03 | Elegir Peso y 3M | Tarjeta de 166 lb. Gráfico con 170, 168 y 166 lb. Lista con 166, 168 y 170 lb si el límite es al menos tres. Cada fila abre el registro correcto. |
| A04 | Volver a Grasa corporal | Tarjeta de 25,0 %. Serie de máquina con dos puntos y estimación con un punto independiente. Si ya existe variación, es −1,0 punto porcentual frente a octubre. |
| A05 | Cambiar entre línea y barras y entre 1M, 3M, 6M y 1A | Mismos datos para el mismo filtro. En 1M solo el 9 de diciembre cae dentro del gráfico. Barras desde cero. Sin cruces con los ejes. |
| A06 | Probar una lectura sin peso, unidades mixtas, cero registros y dos métodos en la misma fecha | Sin ceros de relleno, unidades mezcladas ni pérdida de mediciones. Estado vacío específico de la métrica. |
| A07 | Guardar, editar y eliminar en pruebas. Repetir con una segunda cuenta | Los bloques se actualizan sin recarga. La segunda cuenta no obtiene ni modifica registros ajenos. |
| A08 | Alternar Progreso, Dashboard, Resumen e Historial | Se conserva el alcance del tema, la navegación y el uso del editor compartido. Respeta las redirecciones existentes. |

## 8. Verificación y entrega

- Antes de pruebas con escritura o reinicio, comprueba la conexión efectiva a una base exclusiva de pruebas. Si no está aislada, omite esas pruebas y continúa con las independientes. Nunca pruebes escritura en producción.
- Añade pruebas de regresión para la inclusión del peso de máquina, la separación de métodos y la actualización de tarjetas y lista. Ejecuta las pruebas pertinentes, `npm run build` y `git diff --check`. Comprueba que los cambios preexistentes sigan intactos.
- Revisa 360 × 800, 390 × 844, 768 × 1024, 1363 × 936 y 1440 × 1000. Prioriza capturas del modal de máquina, Peso en barras y Grasa corporal en línea. Diferencia navegador de escritorio, emulación y teléfono real. Si no dispones de navegador, indica «validación visual pendiente».
- Actualiza `TASKS.md` sin reescribir fases anteriores. Entrega causa, corrección, archivos, pruebas y resultado de A01–A08 como aprobado, fallido o pendiente, con evidencia y limitaciones. Incluye las mejoras posteriores al SDD que verificaste que se conservan.
- No ejecutes commit, push ni despliegue. Mensaje de commit sugerido — `fix(progreso): corregir modal, separar series y sincronizar métricas sin perder pesos de máquina`.

# DominicanFit · Progreso y Hoy

## Cómo ejecutar

Trabaja en la raíz de Laravel que contiene `artisan` y `composer.json`. Responde en español. Si se solicita FF-01.2, completa juntas las tareas A1 y A2, incluidos los indicadores y las pruebas. Si se solicitan FF-01.2 y FF-02, completa A y después B en la misma ejecución. Aplica el alcance que indique el mensaje de Ángel. No inicies FF-03. No te detengas en el plan ni solicites confirmación entre tareas ya solicitadas.

## Reglas comunes

1. Lee ambos `AGENTS.md`, `TASKS.md` y los documentos aplicables en `docs/dominicanfit/diseno/futuristic-fitness/`. Revisa `DESIGN-SYSTEM.md`, `SDD-UI-REDESIGN.md`, `hoy-referencia.png` y el prompt de FF-01.1 si está disponible. El límite de FF-01.1 correspondía a aquella ejecución. No repitas fases terminadas.
2. Inspecciona `git status --short`, los cambios preparados, los locales y las pruebas existentes. Preserva los cambios de Ángel, incluidos los de Vibe Coding aún sin documentar o sin commit. Mantén el peso introducido desde Máquina, la unidad original de cada medición, los cálculos y validaciones vigentes, la conversión visual de unidades, la separación de series, Flux y la confirmación global. No recuperes una implementación anterior desde el SDD.
3. Trabaja sobre Laravel, Blade, Livewire o Volt, Tailwind y Vite instalados. Reutiliza servicios y componentes. No añadas paquetes ni un segundo estado de aplicación en JavaScript. Conserva rutas, permisos, autenticación, fechas, índices, historial, privacidad de imágenes y contratos actuales. No ejecutes migraciones, cambios de esquema, commit, push ni despliegue.
4. Registra cada fase solicitada por separado en `TASKS.md`, conservando el trabajo previo. Inspecciona las vistas reales y sus consumidores. Antes de tocar un componente compartido identifica qué otras páginas lo usan. Si falta un recurso, continúa con las tareas independientes y registra el límite concreto.

## A · FF-01.2 · Dos tareas sobre Progreso

### A1. Corregir juntos el gráfico de líneas y el de barras

**Evidencia.** En móvil, tres mediciones de máquina correctamente ordenadas se concentran en una franja horizontal estrecha dentro de un panel alto. Fechas, cifras y puntos aparecen diminutos. El historial contiene abreviaturas en inglés. La captura no permite confirmar cómo quedaron las barras ni el modal tras FF-01.1. Reprodúcelos antes de modificarlos.

**Trazado adaptable**

- Localiza el SVG Blade y la construcción de coordenadas. Comprueba dimensiones reales del contenedor y SVG, `viewBox`, relación de aspecto, espacios internos y tamaños de texto efectivos. No atribuyas la causa a una propiedad concreta sin verificarla.
- Evita reducir proporcionalmente un dibujo de escritorio de gran anchura dentro de un móvil estrecho. Si hace falta usa geometrías compacta y amplia producidas desde el mismo conjunto de datos, con una sola versión visible y accesible a la vez. Reutiliza la misma lógica de series y selección. Evita identificadores duplicados en SVG o Livewire.
- En una pantalla de 390 px de ancho procura que la región útil entre los extremos de la escala vertical ocupe al menos el 60 % del alto de la superficie del gráfico, excluidos filtros y leyenda. Ajusta primero la geometría y los márgenes. No estires las curvas ni manipules la escala para simular una mayor variación.
- Reserva espacio para ambos ejes y las etiquetas extremas. Objetivos de tamaño renderizado móvil en CSS: al menos 12 px para fechas y ejes y 14 px para valores destacados. Evita texto deformado, desplazamiento horizontal y superposición del primer dato con el eje vertical. Si no caben todas las etiquetas a la vez, prioriza las relevantes y permite consultar las demás por toque y teclado. Conserva acceso al detalle de cada registro.
- Para grasa corporal separa Máquina y Por peso. Conecta únicamente puntos del mismo método. Con un solo dato muestra un punto. Distingue métodos con símbolos y texto además del color. La leyenda debe identificar las series visibles y no sugerir que hay registros ausentes.
- Para peso incluye registros válidos procedentes de ambos métodos, omite pesos nulos y usa una sola unidad de presentación. Conserva el origen para abrir el detalle correcto. Las barras absolutas empiezan en cero. Reserva margen superior para etiquetas. En línea conserva la escala adaptativa legible. Cambiar de línea a barras conserva las fechas, valores, filtros y unidades.
- Conserva el alcance de 1M, 3M, 6M y 1A. Prueba intervalos vacíos, valores iguales, un solo punto, muchos registros y dos métodos el mismo día. Formatea en español dominicano tanto los ejes como las filas, por ejemplo «11 dic.» y «11 dic. 2026». Usa el formato local disponible en el proyecto y fechas civiles de America/Santo_Domingo. Mantén los valores originales para persistencia y ordenación.

**Indicadores y jerarquía**

- Muestra el valor actual una sola vez y resume debajo «Desde la anterior» y «En el período» cuando proceda. No añadas una tarjeta por indicador. Reutiliza los cálculos vigentes si existen.
- Para grasa, toma la última medición válida como referencia y compara únicamente con datos de su mismo método. La variación anterior es el último valor menos el anterior comparable, aunque el anterior esté fuera del intervalo visible. La del período usa el último y el primer dato comparable dentro del filtro. Indica el método y usa puntos porcentuales, abreviados «pp» con texto accesible completo. No mezcles métodos ni confundas puntos porcentuales con cambio porcentual relativo.
- Para peso, usa pesos válidos y la unidad seleccionada. Convierte antes de restar y redondea al final. Si el proyecto ya define un criterio de comparación por origen, consérvalo y hazlo explícito. Si no hay dos datos comparables para un indicador, omítelo o informa que falta una segunda medición. Si no hay datos del período, no atribuyas al período un valor histórico. Evita valorar una subida o bajada como buena o mala sin conocer el objetivo.
- Compacta Calendario conservando su destino. Prioriza en móvil el resumen, «Nueva evaluación», evolución, últimas evaluaciones y acceso al calendario. Evita recuadros anidados sin función. Con datos de prueba a 390 × 844 y texto normal, procura que se vea parte del gráfico sin desplazarse. No sacrifiques legibilidad ni accesibilidad para conseguirlo.
- Mantén Manrope, el avatar y el fondo oscuro. Usa lavanda en filtros activos, navegación y enlaces secundarios. Reserva el lima para la acción principal del contexto. Áreas táctiles de 48 × 48 px, botón principal de al menos 56 px y espacio suficiente sobre la navegación fija.

### A2. Validar y corregir el modal de evaluación

Prueba la implementación actual de `flux:modal` en alta y edición, con Máquina y Por peso. Si un comportamiento ya está corregido, conserva la solución y aporta evidencia. No reconstruyas el editor.

- En Máquina, comprueba porcentaje, símbolo %, peso y selector lb/kg. Mide la posición de los controles respecto del panel visible. Asegura que el selector permanezca dentro de ambos márgenes, incluso a 360 px, con texto ampliado y errores. En el escritorio de 1363 × 936 comprueba el desbordamiento previo del borde derecho. En Por peso revisa la unidad, estimación y texto de ayuda.
- Si el ancho es insuficiente, apila porcentaje y peso. Mantén juntos el peso y la unidad con una columna flexible y otra de ancho propio. Evita recortar la fila para ocultar el problema. La acción Guardar debe ser alcanzable con el teclado virtual abierto.
- Verifica foco inicial, Tab, Mayús+Tab, Escape, confirmación secundaria y retorno del foco al activador. Comprueba que el fondo permanezca inactivo mientras el diálogo esté abierto. Reutiliza el modal global y la política de descarte actual. Conserva valores ante errores. Cancelar no escribe y un doble envío no crea duplicados.
- Prueba que guardar, editar y eliminar con confirmación refresquen las vistas pertinentes. Comprueba los demás consumidores del editor, especialmente Calendario e Historial, sin modificar su identidad visual.

### Aceptación de FF-01.2

Usa datos sintéticos en una base de pruebas aislada. Reproduce estos ejemplos con reloj local fijado al 11 de diciembre de 2026 y filtro 3M. No los incrustes en las vistas.

| Caso | Datos o acción | Resultado esperado |
|---|---|---|
| A01 | Máquina con 36 %, 30 % y 27 % el 11 oct., 18 nov. y 11 dic. | Tres puntos, 27 % actual, −3 pp anterior, −9 pp en el período. Fechas en español. |
| A02 | Cambiar A01 a 1M | Quedan noviembre y diciembre. La variación del período es −3 pp. |
| A03 | Máquina en octubre y diciembre, estimación en noviembre | La línea une solo las dos lecturas de máquina. La estimación queda separada. |
| A04 | Pesos de 170, 168 y 166 lb procedentes de ambos métodos | Tres registros elegibles. Barras desde cero. Último peso de 166 lb. Las unidades coinciden en tarjeta, gráfico y lista. |
| A05 | Sin registros, uno solo, valores iguales y serie densa | Sin divisiones por cero, invenciones, etiquetas ilegibles ni pérdida de acceso al detalle. |
| A06 | Abrir los dos métodos en alta y edición | Modal contenido, teclado y foco funcionales, selector visible y cancelación sin escritura. |
| A07 | Cambiar filtros y navegar entre Progreso, Resumen e Historial | No se arrastran estilos a pantallas ajenas. Las acciones Livewire siguen funcionando. |

## B · FF-02 · Hoy en el inicio autenticado

Implementa esta sección cuando el mensaje solicite FF-02. Tras las pruebas de A, continúa directamente con B en la misma ejecución. La falta de navegador deja una validación visual pendiente y permite continuar el trabajo independiente.

### B1. Encaje en la aplicación existente

- Inspecciona el destino de inicio posterior al login y las rutas efectivas de `/dashboard`, `/progreso` y `/resumen`. Determina si comparten vista, redirección o componente. Mantén los enlaces, rutas, permisos y accesos actuales a mediciones. No conviertas cada instancia de `bodycomposition` en «Hoy».
- Integra un bloque propio «Hoy» en el inicio autenticado existente, antes del resumen cuando ambos convivan. Conserva acceso inequívoco a Progreso, Calendario, Historial, Perfil, Mis rutinas y Mi dieta. No dupliques la barra inferior. Si solo hay un destino compartido indistinguible, ofrece «Hoy» y «Progreso» como vistas internas claramente seleccionables con Livewire, manteniendo la entrada directa y el estado predeterminado actual de Progreso. No cambies las redirecciones ni crees una ruta pública para resolver la maqueta.
- Acota Futuristic Fitness al inicio y al piloto migrado. Reutiliza controles y estilos de FF-01. Evita duplicar cabeceras, saludos y tarjetas de medición.

### B2. Composición de la sesión

Usa la imagen `hoy-referencia.png` como guía de composición. Integra la marca vigente, saludo corto, figura anatómica de malla lavanda, nombre de la sesión, datos reales disponibles, una acción clara y el primer ejercicio con su configuración. Mantén los textos como contenido de Blade. No incrustes la captura como fondo ni extraigas de ella cifras, identidad personal o logotipo.

- Resuelve el día en America/Santo_Domingo con los servicios actuales de Mis rutinas y el programa autorizado del usuario. Conserva días semanales y fechas de activación. No conviertas el ciclo alimentario de siete días en un calendario de entrenamientos.
- Usa los ejercicios y su orden guardado para el conteo y el primer ejercicio. Presenta duración, progreso, repeticiones, series, grupo muscular y estado de sesión únicamente si existen datos fiables para cada uno. Nunca marques un día completado porque transcurrió su fecha.
- Reutiliza los recursos de marca y la vista anatómica disponible que corresponda a la zona prevista. Si falta, utiliza una alternativa existente sin señalar músculos incorrectos y muestra el nombre de la zona cuando esté confirmado. La pantalla seguirá operativa sin ilustración. No simules rotación ni botones inactivos. Respeta el acceso autorizado a las imágenes de RepDB y su atribución.
- En móvil prioriza título y acción sobre la altura del avatar. En escritorio sitúa ilustración y detalle en dos columnas cuando haya espacio. Mantén la navegación y los controles accesibles con texto ampliado.

| Estado comprobado | Comportamiento de Hoy |
|---|---|
| Rutina asignada | Mostrar la rutina real. Usar «Ver rutina» si solo existe consulta. «Empezar» o «Continuar» requieren un flujo ya operativo. |
| Descanso explícito | Mostrar «Día de descanso» y acceso al plan o a la siguiente sesión si existe. |
| Sin plan o día pendiente | Distinguir ambas situaciones y ofrecer la acción válida para configurar o consultar Mis rutinas. |
| Programa futuro o finalizado | Mostrar el estado y fecha disponibles. No ofrecer iniciar una sesión fuera de vigencia. |
| Sin ilustración o sin datos opcionales | Conservar texto, acceso al plan y estado correcto. No fabricar duración, ejercicios ni porcentajes. |

### Aceptación de FF-02

- B01. Verifica cada estado soportado, incluido cambio de día en Santo Domingo, orden de ejercicios y acceso a la rutina correcta.
- B02. Comprueba con dos cuentas de prueba que el usuario solo vea sus propios datos. Verifica acceso sin sesión y conservación de los permisos.
- B03. Abre Progreso desde Hoy y regresa. Conserva los enlaces a mediciones y comprueba que las correcciones de A sigan activas. Revisa que no haya cabeceras, navegación ni acciones duplicadas.
- B04. Prueba con y sin imagen, nombres largos, pantalla baja y escritorio. Registra por separado los recursos visuales pendientes.

## Verificación y entrega final

- Antes de cualquier prueba con escritura verifica que la conexión efectiva sea exclusiva de pruebas. Si no está aislada, omite esas escrituras, continúa las comprobaciones independientes y reporta el límite. No uses cuentas ni datos reales en capturas o pruebas de edición.
- Añade pruebas de regresión para los casos que correspondan a cada fase. Ejecuta las pruebas pertinentes, `npm run build` o `npm.cmd run build` en Windows y `git diff --check`. Revisa el diff final con los cambios iniciales. Corrige regresiones de tu alcance y repite las verificaciones afectadas.
- Si hay navegador, revisa 360 × 800, 390 × 844, 768 × 1024, 1363 × 936 y 1440 × 1000. Prioriza evidencias de líneas, barras, modal Máquina y, si se solicitó, Hoy. Distingue pruebas automatizadas, emulación y dispositivo físico. Si no hay navegador disponible registra «validación visual pendiente». No des por aprobada una pantalla porque compile.
- Entrega un único informe agrupado por fase con archivos modificados, causas verificadas, pruebas y resultados por ID, pendientes, advertencias de fuentes y pasos de reversión limitados a tus cambios. Sugiere un mensaje de commit por fase sin ejecutarlo. Termina al concluir el alcance solicitado.

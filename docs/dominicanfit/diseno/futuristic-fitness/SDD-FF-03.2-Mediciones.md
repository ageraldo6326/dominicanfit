# DominicanFit · SDD FF-03.2
## Nueva evaluación y Editar evaluación

**Versión 1.0 · 12 de diciembre de 2026 · Especificación para implementación**  
**Pantallas** UI-03 Máquina y UI-04 Por peso · **Fase anterior** FF-03.1 Mi ficha corporal

> **OBLIGATORIO · PALETA FUTURISTIC FITNESS Y REFACTORIZACIÓN DEL DISEÑO**
>
> Aplica la nueva paleta a todo el editor y reorganiza su estructura visual para que el usuario identifique el método, introduzca el dato principal y guarde con una mano. La entrega debe demostrar ambos cambios. Reemplazar colores y conservar la distribución anterior deja la fase incompleta.
>
> La aceptación requiere comparar la interfaz anterior con la nueva en móvil, verificar los colores calculados en el navegador y demostrar que ambos métodos conservan sus resultados y validaciones. Si falta esa evidencia, registra «validación visual pendiente».

## 1. Objetivo y alcance

Al registrar una lectura de máquina, el porcentaje medido debe ser el primer dato que destaque. Al estimar por peso, el peso introducido y el resultado calculado deben reconocerse como datos distintos. La fecha y la unidad deben poder comprobarse antes de guardar.

| Incluido en FF-03.2 | Se conserva sin rediseñar en esta entrega |
|---|---|
| Alta y edición de ambos métodos en el editor real, desde todos sus accesos actuales. | Composición de Hoy, ficha corporal, Progreso, gráfico, Calendario e Historial. |
| Cabecera, fecha, selector de método, campos, unidades, estimación, mensajes y acciones. | Cálculos, almacenamiento, historial, reglas de fecha, navegación, permisos y contratos Livewire. |
| Integración con la ficha cuando falten datos, duplicados y confirmaciones que abra el editor. | Apariencia de otros consumidores del modal global y de otras pantallas. |

Las etapas siguientes de FF-03 cubren Evolución, Calendario e Historial. Este documento no da por ejecutada ni verificada ninguna fase anterior.

## 2. Sistema visual obligatorio

### 2.1 Paleta de implementación

Usa los tokens del tema Futuristic Fitness existente. Si el proyecto utiliza otros nombres, documenta la equivalencia y evita definir una segunda paleta. Centraliza las variables que falten en el ámbito de DominicanFit.

| Token de referencia | Valor exacto | Aplicación |
|---|---|---|
| `--df-bg` | **#0A0F1B** | Fondo base, interior de controles cuando corresponda y texto sobre lima. |
| `--df-surface` | **#151C2B** | Superficie continua del editor y pie de acciones. |
| `--df-text` | **#F8FAFF** | Título, etiquetas principales, cifra introducida y resultado. |
| `--df-muted` | **#ACB4C8** | Ayuda, unidades secundarias y contexto de la estimación. |
| `--df-lavender` | **#B399FF** | Método elegido, unidad seleccionada, foco, enlaces y acción secundaria. |
| `--df-action` | **#CEFA1A** | Fondo de la única acción principal habilitada en el contexto activo. |
| `--df-on-action` | **#0A0F1B** | Texto e icono sobre la acción lima. |

**Reglas de uso**

- El método y la unidad activos llevan lavanda, un indicador visible de selección y estado accesible. Reserva el lima para «Guardar evaluación», «Guardar cambios» o la acción que permita avanzar cuando el guardado esté bloqueado. No colorees en lima todos los filtros, enlaces o iconos.
- Usa las variantes semánticas del tema para error, advertencia y eliminación. Conserva icono y texto explicativo. No conviertas «Eliminar» en una acción lima. Mantén el logotipo original.
- Aplica el tema al contenedor efectivo del diálogo, incluso cuando Flux lo monte fuera del árbol del componente. Verifica el selector de fecha en su parte controlada por la aplicación. Respeta los controles nativos del sistema y cualquier modo de accesibilidad activo.
- Acota los estilos con el atributo del tema vigente o una variante del editor. Evita reglas globales sobre `body`, `input`, `button`, `dialog` o todos los componentes Flux. Mantén operativo el selector de tema si existe.
- Valida contraste con colores finales, incluyendo transparencias y estados. Exige 4.5:1 en texto normal y 3:1 en texto grande, bordes funcionales y foco. Con colores opacos, el texto principal sobre superficie da 16.31:1, el secundario 8.21:1, el lavanda 7.23:1 y el texto oscuro sobre lima 15.78:1. Estos cálculos de referencia no validan el renderizado.

### 2.2 Tipografía, espacio y movimiento

| Elemento | Tratamiento previsto en móvil |
|---|---|
| Título del editor | Manrope local, 24–28 px, peso 800. Admite dos líneas. |
| Cifra editable principal | 32–40 px, peso 700–800 y cifras tabulares cuando la fuente lo permita. Alinea la unidad sin reducir la cifra al escribir. |
| Resultado estimado | 28–32 px, peso 800, acompañado de «Grasa corporal estimada». |
| Campos y controles | 16 px como referencia mínima para entradas. Etiquetas y ayudas de 14 px o más. Etiqueta siempre visible. |
| Espacio | Márgenes móviles de 16–24 px. Entre etiqueta y control, 8 px. Entre grupos relacionados, 16 px. Entre secciones, 24 px. |
| Interacción | Área táctil mínima de 48 × 48 px. Acción principal de 56 px de alto como mínimo. Foco visible sin recorte. |
| Transiciones | Cambios de color y foco de 120–180 ms si el tema ya admite movimiento. Respeta `prefers-reduced-motion`. Evita animar el resultado numérico o desplazar el campo mientras se escribe. |

## 3. Refactorización del diseño y recorrido

### 3.1 Composición compartida

Inspecciona el editor antes de cambiarlo. Reutiliza las partes que ya cumplen. Identifica en el informe qué cambió en jerarquía, agrupación, distribución responsive y acciones. Elimina contenedores redundantes y clases heredadas que compitan con el tema.

| Orden | Bloque | Decisión de diseño |
|---|---|---|
| 1 | Cabecera | Un título según el modo, «Nueva evaluación» o «Editar evaluación», y cierre accesible. Sin saludo, avatar decorativo ni segunda cabecera dentro del diálogo. |
| 2 | Método y fecha | Selector segmentado «Máquina / Por peso» a todo el ancho y fecha en una fila compacta con etiqueta. Si el método está bloqueado al editar, muéstralo como texto de lectura. |
| 3 | Dato principal | Un campo dominante con etiqueta, cifra y unidad asociada. El teclado decimal debe abrirse en móvil. |
| 4 | Datos relacionados | Peso opcional en Máquina o resultado calculado en Por peso. Usa espacio y un divisor discreto para vincularlos con el dato principal. |
| 5 | Acciones | Una acción principal de ancho disponible y «Cancelar» como acción secundaria. Si falta espacio, apílalas. Conserva el acceso a las acciones existentes de edición. |

En móvil presenta una superficie continua, con una sola región desplazable. Evita tarjetas dentro de tarjetas, degradados detrás de cifras, ilustraciones que compitan con el formulario y barras inferiores duplicadas. Si la implementación actual emplea un diálogo Flux, conserva su ciclo de apertura, cierre y manejo de foco. Ajusta su distribución interna para que se comporte como una hoja móvil.

En escritorio centra el editor y limita su ancho de lectura a unos 528 px, ajustándolo si los controles reales lo requieren. Usa dos columnas únicamente para campos que se leen juntos. En móvil estrecho, apila grupos antes de que las unidades o los mensajes de error salgan del panel.

### 3.2 UI-03 · Máquina

1. Destaca «Grasa corporal» con el signo % integrado visualmente en el campo. Asocia la unidad con su nombre accesible. El signo no forma parte del valor enviado.
2. Debajo, presenta «Peso (opcional)» con un único control lb/kg. El porcentaje y el peso ocupan filas distintas en móvil. Reserva el ancho necesario para ambas unidades y deja el resto al campo de peso.
3. Usa como ayuda «Escribe el porcentaje que indicó la máquina». No muestres una estimación calculada a partir del peso opcional.
4. Permite guardar con ficha básica de acuerdo con las reglas actuales. Conserva el peso capturado desde Máquina, su unidad original y su participación en la evolución de peso. Al editar una lectura sin peso deja el campo vacío.
5. Admite coma y punto según el validador vigente. El caso de referencia es una entrada de 23,4 y un valor guardado de 23.4 %. No fuerces el formato mientras el usuario escribe un decimal incompleto.

### 3.3 UI-04 · Por peso

1. Destaca «Peso» y el selector lb/kg en la misma agrupación. Inicializa con la preferencia guardada para altas y la unidad original para ediciones. Respeta la conversión vigente al cambiar la unidad.
2. Bajo el peso, muestra «Grasa corporal estimada» como resultado de solo lectura. El usuario debe distinguirlo del campo editable. Explica que se calcula con los datos de su ficha.
3. Sin entrada válida muestra una indicación breve. Mientras se calcula, anuncia «Calculando…». Si cambia el dato, la fecha o la unidad, invalida el resultado anterior hasta recibir una respuesta para la entrada vigente. Nunca presentes un porcentaje obsoleto como válido.
4. Si faltan datos, menciona únicamente los que falten. Da prioridad a «Completar ficha». Retoma el borrador con fecha, método, peso y unidad al volver. Guardar la ficha no crea una evaluación. Si el usuario cancela, conserva la política de descarte y el acceso a Máquina.
5. Al editar una estimación existente, avisa antes de guardar si se recalculará con la ficha vigente. Mantén intactas las demás mediciones históricas.

### 3.4 Comportamiento en estados especiales

| Estado | Respuesta de la interfaz |
|---|---|
| Error de campo | Mensaje junto al control, asociado mediante `aria-describedby` o equivalente. Conserva la entrada y enfoca el primer campo inválido al enviar. |
| Duplicado | Identifica fecha y método. Ofrece abrir la evaluación existente siguiendo el flujo actual. No sobrescribas silenciosamente. |
| Guardando | Bloquea envíos repetidos, mantén estable el tamaño del botón y comunica el estado. |
| Error de red o sesión | Informa del problema y ofrece la recuperación existente. No simules éxito ni muestres datos de ejemplo. |
| Cancelar, Escape o cerrar | Respeta la confirmación global de descarte cuando proceda. El fondo queda inactivo y el foco vuelve al activador al cerrar. |
| Guardado correcto | Cierra según el flujo actual, confirma una vez y actualiza los consumidores sin recargar toda la aplicación. Conserva filtros y fecha seleccionada. |

## 4. Implementación técnica y límites

1. Lee los `AGENTS.md` aplicables y `TASKS.md`. Revisa `docs/dominicanfit/SDD.md`, `LIVEWIRE.md`, `pruebas/casos.json` y los documentos `DESIGN-SYSTEM.md` y `SDD-UI-REDESIGN.md` de Futuristic Fitness. Contrasta la documentación con la versión instalada y las decisiones posteriores de Ángel.
2. Inspecciona `git status --short`, cambios locales y preparados. Identifica el editor real, su apertura desde Progreso, Calendario e Historial, los componentes compartidos, los estilos compilados y el destino del modal. Conserva el trabajo previo, incluidas las modificaciones locales aún sin documentar.
3. Mantén Blade, PHP, Livewire o Volt, Flux, Tailwind y Vite instalados. Comparte cabecera, fecha, selector de unidad y acciones cuando corresponda. Separa visualmente las variantes de método sin duplicar el estado, el formulario ni las reglas PHP. Evita crear una segunda implementación para móvil.
4. Conserva nombres de eventos, identificadores, acciones, `wire:key`, validación en servidor, Policies y filtrado por usuario. Mantén la fecha civil en `America/Santo_Domingo`, las fechas admitidas y la restricción de un registro por usuario, fecha y método. No alteres el índice de unicidad.
5. Conserva el servicio PHP vigente de cálculo para vista previa y guardado. Recalcula en servidor sin confiar en porcentajes derivados enviados por el cliente. Respeta redondeo, límites, instantáneas, normalización y unidades originales. Si un SDD antiguo supone peso nulo en Máquina, prevalece el soporte posterior del peso opcional.
6. Usa la confirmación global para las acciones que la requieran. Evita diálogos nativos de JavaScript y confirmaciones paralelas. No introduzcas librerías, nuevas rutas, cambios de esquema, migraciones, commit, push ni despliegue.
7. Para el ancho de los controles trabaja con el espacio real del panel. Una opción para peso y unidad es `minmax(0, 1fr) auto` con `min-width: 0` en el campo. Si la fila no cabe, apila el selector bajo el peso conservando la agrupación. No ocultes desbordamientos con recortes.
8. Limita el alto al área visible, contempla `dvh` y el área segura inferior. Si el pie permanece fijo dentro del diálogo, reserva su altura en el contenido. Al abrir el teclado deben seguir alcanzables el campo activo, el error y Guardar.

## 5. Pruebas de aceptación

Usa datos sintéticos. Antes de ejecutar pruebas que escriban o reinicien datos, comprueba la conexión efectiva a una base exclusiva de pruebas. Si falta aislamiento, continúa con las verificaciones independientes y documenta el bloqueo. Nunca uses cuentas reales para capturas.

| ID | Prueba | Criterio de aceptación |
|---|---|---|
| M01 | Máquina con ficha básica, 23,4 % y peso vacío. | Guarda 23.4 % y conserva peso nulo. No exige los datos de Por peso. |
| M02 | Máquina con 23.4 % y 180 lb. Cambiar preferencia a kg y reabrir la edición. | La edición recupera 180 lb. La evolución de peso incluye el dato con la conversión visual vigente. |
| M03 | Por peso, caso C02 del proyecto, 180 lb, 175 cm, hombre de 40 años en la fecha evaluada. | Vista previa y guardado coinciden con el resultado de referencia de 25.0 %. El servidor ignora una vista previa manipulada. |
| M04 | Por peso con ficha incompleta. Completar y repetir cancelando. | Se retoma el borrador correcto. La ficha por sí sola no genera evaluaciones. |
| M05 | Introducir un peso válido y después borrarlo o invalidarlo. Cambiar de método durante el cálculo. | Desaparece la estimación anterior. Una respuesta tardía no contamina el método activo. |
| M06 | Guardar ambos métodos para la misma fecha. Repetir uno y probar doble envío. | Se mantienen dos registros distintos sin sobrescrituras ni duplicados. |
| M07 | Abrir desde Calendario una fecha pasada, probar fecha futura y editar un registro existente. | Se conserva la fecha seleccionada, se rechaza la futura y la edición actualiza solo el registro correcto. |
| M08 | Dos cuentas. Intentar ver o modificar desde B una medición de A. | Acceso denegado sin revelar contenido ajeno. |
| M09 | Editar o eliminar con confirmación desde los accesos existentes. | Cancelar no escribe. Tras confirmar, resumen, gráfico, calendario e historial reflejan el cambio sin perder sus filtros. |
| V01 | Comparar antes y después en ambos métodos. | Se distinguen el dato dominante, la unidad, la salida de solo lectura y la acción principal. Se documenta la evolución de la estructura. |
| V02 | Revisar normal, seleccionado, foco, carga, error, deshabilitado y confirmación. | Paleta aplicada al editor real y al modal correspondiente. Una acción principal activa como máximo. Sin contaminación de otras vistas. |
| V03 | 360 × 800 y 390 × 844 en alta y edición de ambos métodos, con errores y texto ampliado. | Sin recorte ni desplazamiento horizontal. El selector lb/kg queda dentro del panel. Todos los controles son alcanzables. |
| V04 | 768 × 1024, 1363 × 936 y 1440 × 1000. | Se aprovecha el ancho sin estirar el formulario. En 1363 px comprueba expresamente el borde derecho del selector de Máquina. |
| V05 | Teclado, Tab, Mayús+Tab, Escape, cierre, retorno del foco y movimiento reducido. | Foco visible y contenido en el diálogo, orden lógico y acceso al último control. Distingue teclado virtual real de emulación. |

### 5.1 Evidencia requerida

- Guarda capturas comparables, antes y después, de ambos métodos con el mismo estado y los mismos datos sintéticos. Incluye al menos una edición, un error de validación y una ficha incompleta. Identifica la resolución y la pantalla de origen.
- Usa `getComputedStyle()` para comprobar fondo del panel, título, ayuda, método seleccionado, foco, botón principal y su texto. Registra el color observado y el esperado. Comprueba también el diálogo abierto desde una vista que aún use el tema anterior.
- Mide con `getBoundingClientRect()` los campos, selector, botón y panel. Compara los límites laterales con el área interior disponible. Verifica `scrollWidth <= clientWidth + 1` tanto en la página como en el diálogo. Comprueba las áreas táctiles y que el pie no oculte el último error al desplazarse.
- Repite las pruebas después de una actualización Livewire y con texto ampliado al 200 %. Distingue mediciones del navegador, inspección manual y dispositivo físico. Si no hay navegador, deja V01–V05 pendientes en lo que no se pudo observar.
- Ejecuta las pruebas pertinentes de Laravel, Pint en modo de verificación, `npm run build` y `git diff --check`. Registra resultados reales. Una compilación exitosa por sí sola no aprueba el diseño.

## 6. Cierre y reversión

Registra FF-03.2 en `TASKS.md` sin cerrar el resto de FF-03. Entrega el inventario de archivos, la comparación de diseño, los colores medidos, el resultado de cada prueba y los pendientes. Clasifica cada caso como aprobado, fallido, bloqueado o no aplicable con su motivo. Para revertir, retira exclusivamente la variante y los cambios de esta fase. Conserva el trabajo previo y los cambios de terceros.

**Commit sugerido**  
`refactor(ui): aplica Futuristic Fitness al editor de evaluaciones de DominicanFit`

## 7. Prompt para Codex

```text
Implementa FF-03.2 de acuerdo con SDD-FF-03.2-Mediciones.md en la raíz real de Laravel.

REQUISITOS OBLIGATORIOS
1. Aplica la nueva paleta Futuristic Fitness al editor completo, incluidos los
   estados de selección, foco, error y el diálogo que se monta fuera de la vista.
2. Refactoriza la estructura y la jerarquía visual de Nueva evaluación y Editar
   evaluación, tanto en Máquina como en Por peso. Un cambio exclusivo de CSS
   de color deja la tarea incompleta.
3. Conserva la lógica actual, el peso opcional de Máquina, las unidades originales,
   los cálculos, permisos, confirmaciones y cambios locales existentes.

Inspecciona el diseño previo y sus consumidores. Implementa las dos variantes,
ejecuta las pruebas del SDD y verifica visualmente en 360 × 800 y 390 × 844.
Entrega la comparación antes/después, colores calculados, medidas y pendientes.
Si falta navegador, marca la validación visual pendiente. Actualiza TASKS.md.
No inicies otras fases ni ejecutes migraciones, commit, push o despliegue.
```

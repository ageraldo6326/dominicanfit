<!-- DF-FF:INICIO -->
## Dirección visual de DominicanFit · Futuristic Fitness

Ángel eligió Futuristic Fitness para las nuevas interfaces y para el rediseño progresivo de las pantallas existentes. Aplica las reglas siguientes dentro del alcance solicitado. Conserva las demás instrucciones del proyecto.

### Alcance y continuidad

- «Ejecuta el SDD», «Implementa el MVP» y «Continúa el SDD» conservan su significado para el MVP. Mantén las referencias UI-01 a UI-07 y los identificadores RF y LW. Las fases del rediseño usan FF-01 a FF-06 en una sección independiente de `TASKS.md`.
- «Audita el rediseño» pide un informe de solo lectura. Identifica pantallas, componentes compartidos, datos disponibles, riesgos y pruebas. No edites archivos ni ejecutes migraciones.
- «Implementa FF-XX» solicita solo la fase indicada. «Ejecuta el rediseño Futuristic Fitness» solicita las seis fases en orden. «Continúa el rediseño» retoma el alcance ya solicitado contrastando `TASKS.md` con el código. Respeta las fases terminadas y las modificaciones locales.
- Una consulta, la incorporación de esta guía o una corrección puntual no activan una migración visual global. En una vista pendiente de migración conserva su aspecto al corregir un fallo. Usa Futuristic Fitness en pantallas nuevas y ya migradas, sin cambiar otras vistas por efecto de estilos compartidos.

### Referencias y prioridad

Para tareas de interfaz, localiza `docs/dominicanfit/diseno/futuristic-fitness/`. Revisa `DESIGN-SYSTEM.md`, `SDD-UI-REDESIGN.md` y `hoy-referencia.png` según la tarea. Si faltan, aplica las reglas aquí descritas y señala qué comparación visual queda pendiente.

- Para funcionalidad, cálculos, permisos, datos y flujos conserva los SDD de cada módulo y las decisiones posteriores del usuario. Investiga y reporta discrepancias con el código antes de alterar el comportamiento.
- En el alcance visual autorizado, la guía Futuristic Fitness sustituye la apariencia anterior. Las referencias UI-01 a UI-07 siguen sirviendo para verificar contenido, navegación, estados y funciones. Conserva las referencias anteriores y los recursos en uso.
- La imagen de «Hoy» orienta la composición. Mantén el logotipo, los nombres y los destinos reales del proyecto. Una cifra, etiqueta o acción de la maqueta no autoriza a crear datos ni funcionalidades. Evita incrustar capturas como interfaz.

### Reglas permanentes de interfaz

1. Diseña primero para celular. Prioriza la tarea actual, controles táctiles de al menos 48 × 48 px, etiquetas legibles, navegación al alcance del pulgar, áreas seguras y formularios utilizables con teclado virtual. Comprueba que la barra inferior no tape campos, botones ni el último elemento.
2. Reutiliza Manrope local. Centraliza los valores en el tema. Usa fondo `#0A0F1B`, superficie `#151C2B`, texto `#F8FAFF`, texto secundario `#ACB4C8`, lavanda `#B399FF` para foco y selección, y lima `#CEFA1A` con texto oscuro para la acción principal. Limita el lima a una acción por contexto activo y conserva la semántica de acciones destructivas.
3. Usa la malla lavanda para relacionar el cuerpo con la zona de entrenamiento cuando aporte información. Permite completar la tarea sin imagen. En formularios, catálogos, dietas y registros, da prioridad al contenido. Evita cuadrículas repetitivas de tarjetas, brillos decorativos y métricas ficticias.
4. Reutiliza Blade, Livewire, el modal global y los componentes existentes. Conserva enlaces, eventos, validaciones, foco, acciones de cancelar y aceptar y estados de carga y error. No dupliques la lógica en JavaScript. Respeta movimiento reducido y señala el estado también mediante texto o icono.
5. Un rediseño visual conserva rutas, contratos de datos, autenticación, Policies, cálculos, unidades, historial, permisos de imágenes privadas y estructuras de base de datos. Si una idea requiere alterar un flujo o añadir persistencia, sepárala del cambio visual y documenta la dependencia.
6. Antes de modificar una pantalla, identifica su comportamiento actual y los demás consumidores de sus componentes. Usa cambios acotados y reversibles. Compara antes y después, verifica la interacción con Livewire y registra los resultados reales. Incluye un mensaje de commit sugerido al entregar cambios. Sugerirlo no autoriza ejecutar el commit.
<!-- DF-FF:FIN -->

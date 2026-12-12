# FF-01 · Piloto de Futuristic Fitness en Progreso

Implementa exclusivamente FF-01 en el proyecto Laravel actual. El piloto es la pantalla autenticada que se visita en `/progreso`. Completa los cambios y las verificaciones posibles. Detente antes de FF-02. Responde en español.

## 1. Confirma la línea de partida

Lee `AGENTS.md`, `docs/dominicanfit/AGENTS.md`, `TASKS.md` y, bajo `docs/dominicanfit/diseno/futuristic-fitness/`, `DESIGN-SYSTEM.md`, `SDD-UI-REDESIGN.md` y `hoy-referencia.png`. La referencia orienta la identidad. En esta pantalla el protagonista es el progreso de la persona.

- Inspecciona el estado de Git y conserva los cambios locales. Registra FF-01 en la sección de rediseño de TASKS.md sin alterar el progreso del MVP ni otros módulos.
- Verifica en el código las rutas, nombres, redirecciones, permisos y vistas efectivas de `/progreso`, `/resumen` y `/dashboard`. La auditoría indica que comparten `bodycomposition.blade.php`. Comprueba cuál de los dos layouts se usa realmente en cada ruta y dónde se montan el editor y el modal global.
- Si una ruta redirige a otra, documenta el destino final y respeta esa redirección. Si Progreso no tiene una vista final distinguible, no alteres las rutas para forzar la separación. Implementa la parte aislable del tema, deja desactivada la parte que se extendería a otras pantallas e informa del bloqueo.
- Antes de editar, intenta obtener capturas con los mismos datos de prueba en Progreso y una vista de control. Si el navegador integrado falla, revisa las herramientas de navegador o pruebas ya disponibles en el proyecto. Continúa con las comprobaciones independientes. No uses información personal real en capturas.

## 2. Aplica el tema de forma reversible

- Usa `[data-df-theme="futuristic"]` en el contenedor que incluya el contenido y los controles del piloto. Actívalo por la identidad de la página inicial comprobada en el proyecto. El tema debe persistir al actualizar Livewire y desaparecer al salir de Progreso. Evita recalcularlo con la URL de una petición de actualización de Livewire.
- Reutiliza los tokens df-* y Manrope de la aplicación. Acota variables y reglas nuevas al tema. Evita modificar globalmente :root, body, Flux, el modo oscuro o las preferencias guardadas. Si un diálogo se monta fuera del contenedor, transfiere el contexto visual solo a su instancia activa. No dupliques la vista de mediciones ni los componentes Livewire.
- Conserva los dos layouts durante el piloto. Evita unificarlos o migrar otras vistas en esta fase. Si necesitas extraer una pieza reutilizable, conserva el resultado anterior para consumidores sin tema.
- Asegura que retirar la activación del tema restaure la presentación anterior. Mantén intactos rutas, métodos, propiedades, eventos, wire:key, cálculos, unidades, fechas, permisos, modelos y almacenamiento. No agregues dependencias ni migraciones.

## 3. Diseña para la tarea del usuario

- Construye una lectura continua de la medición seleccionada, su unidad y fecha, la evolución y la acción principal. Evita convertir cada dato en una tarjeta. Da más espacio al valor actual y al gráfico que a los controles secundarios.
- Usa fondo #0A0F1B, superficies #151C2B, texto #F8FAFF, secundario #ACB4C8 y lavanda #B399FF para selección, foco y serie activa. Reserva #CEFA1A con texto oscuro para una acción principal por contexto. Usa «Nueva evaluación» si esa es la acción real disponible. Conserva la semántica de acciones destructivas.
- Ajusta contraste y controles del gráfico SVG de Blade sin cambiar datos, escala ni lógica. Conserva las métricas, métodos, unidades, línea y barras, períodos disponibles, texto accesible y estado vacío. No fabriques variaciones ni porcentajes.
- En móvil conserva destinos, permisos y nombres de navegación. Usa iconos de los recursos existentes con etiquetas visibles, estado activo identificable y áreas táctiles de 48 × 48 px como mínimo. Incluye el espacio seguro inferior en la barra y en la reserva de contenido sin contarlo dos veces. Comprueba el último campo con teclado virtual cuando sea posible.
- Mantén la acción principal de al menos 56 px de alto, textos ampliables y foco visible. Prueba carga, validación y cierre del editor. Reutiliza el modal global, con devolución de foco y recorrido de teclado contenido mientras esté abierto. No introduzcas confirmaciones nativas. Si el flujo del piloto utiliza un wire:confirm existente, determina qué acción protege. Sustitúyelo por el modal global solo si puedes conservar la acción, la cancelación y la autorización para todos sus consumidores y probarlas. Si requiere una corrección transversal, regístrala aparte como pendiente y no declares validado ese flujo.

## 4. Verifica antes de cerrar

| Caso | Resultado que debes verificar |
|---|---|
| Entrada directa, recarga y navegación interna | El tema corresponde a la página final. No se arrastra a destinos ajenos. |
| Cambio de métrica, período y tipo de gráfico | La actualización de Livewire conserva el tema y los valores coinciden con la línea de partida. |
| Sin evaluaciones y con evaluaciones | Mensaje y siguiente acción comprensibles. Sin cifras ficticias. |
| Editor y confirmación si existe | El error conserva campos, cancelar no escribe y confirmar ejecuta la acción una sola vez con sus permisos. |
| Dashboard, Resumen y otra vista que comparta layout | En destinos distintos del piloto, la apariencia, preferencias y navegación se conservan. Comprueba ida y vuelta. |
| Móvil y escritorio | Sin desplazamiento lateral accidental ni solapamiento de barras, diálogos o último control. |

Ejecuta `npm run build` y las pruebas pertinentes del proyecto. Añade una comprobación de regresión del alcance del tema cuando el entorno lo permita. Antes de cualquier prueba que escriba o reinicie datos confirma que la conexión efectiva usa una base exclusiva de pruebas. Si no está aislada, omite dichas pruebas y continúa con las demás.

Compara antes y después a 360 × 800, 390 × 844, 768 × 1024 y 1440 × 1000 cuando dispongas de navegador. Prioriza la pareja de capturas de Progreso a 390 × 844 y una de control al mismo tamaño. Distingue emulación, pruebas de Laravel y dispositivo físico. Si no hay navegador, informa «validación visual pendiente» e indica qué no se pudo verificar. El éxito de la compilación por sí solo no acredita el resultado visual.

## 5. Entrega

Revisa el diff, los archivos nuevos y `git diff --check`. Registra resultados reales, archivos, pendientes y cómo desactivar solo el piloto en TASKS.md. Entrega capturas disponibles y un resumen de regresiones comprobadas. Distingue problemas previos de problemas introducidos. Sugiere un mensaje de commit. No ejecutes commit, push ni despliegue.

Quedan fuera de esta fase la creación de «Hoy», la generación de avatares, la consolidación completa de layouts, la migración de imágenes RepDB, el cambio de límites de fotografía y el rediseño de rutinas, perfil, dieta y acceso público.

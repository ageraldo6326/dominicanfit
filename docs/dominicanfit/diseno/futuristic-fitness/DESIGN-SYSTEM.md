# DominicanFit · Sistema visual Futuristic Fitness

La referencia [Hoy](hoy-referencia.png) muestra la decisión de marca. El fondo oscuro, el avatar de malla lavanda y la acción lima deben ser reconocibles incluso sin logotipo. Los valores de implementación que siguen son un punto de partida verificable. Mantén la marca existente y usa los datos reales de cada persona.

## Lectura de la pantalla

En «Hoy» deben entenderse la actividad, el esfuerzo previsto y el siguiente paso. En edición de rutinas importa más cambiar una serie sin perder los datos. En mediciones importa leer el valor y la unidad correctos. Reduce o retira el avatar cuando interfiera con esas tareas.

| Zona | Criterio de composición |
|---|---|
| Cabecera | Marca vigente y acceso al perfil cuando exista. El saludo cede espacio en pantallas bajas. |
| Ilustración | Una figura integrada en el fondo. Resalta solo zonas comprobables a partir del catálogo y la sesión. Una etiqueta debe verse también en texto. |
| Sesión | Título, día y datos disponibles. No deduzcas sesiones terminadas por el paso de los días. |
| Acción | Un verbo que describa el resultado real. Si solo se puede consultar la rutina, usa «Ver rutina». |
| Detalle | El primer ejercicio y su configuración real, que puede usar repeticiones o duración. Elimina el bloque si no hay ejercicios. |
| Navegación | Conserva destinos, etiquetas y permisos. Indica la opción activa con texto, forma y color. Mantén accesibles los destinos que no aparecen en la maqueta. |

## Variables de presentación

Integra los valores en el tema que use el proyecto. Este fragmento ilustra el alcance durante la migración. Evita cambiar globalmente `:root`, `body` o componentes compartidos si aún hay pantallas pendientes. Para modales renderizados fuera de la vista, verifica el contenedor donde se monta el componente global.

```css
[data-df-theme="futuristic"] {
  --df-bg: #0A0F1B;
  --df-surface: #151C2B;
  --df-text: #F8FAFF;
  --df-muted: #ACB4C8;
  --df-lavender: #B399FF;
  --df-action: #CEFA1A;
  --df-on-action: var(--df-bg);
  --df-gutter: clamp(16px, 5vw, 24px);
  --df-touch: 48px;
  --df-action-height: 56px;
  --df-action-radius: 14px;
  color-scheme: dark;
  color: var(--df-text);
  background-color: var(--df-bg);
}
```

- Conserva los alias de las fuentes instaladas. Usa Manrope local, pesos disponibles de 700 a 800 para títulos y de 500 a 700 para texto y controles. Alternativa del sistema `system-ui, sans-serif`.
- Título de 28 a 40 px en móvil, cuerpo de 16 px y texto auxiliar de 14 px como referencias. Permite ampliación y varias líneas. Conserva números y unidades juntos cuando sea posible.
- Separa grupos con espacio y divisores discretos. Escala inicial de 4, 8, 12, 16, 24 y 32 px. Reserva las superficies elevadas para una tarea concreta.
- El lavanda distingue selección, progreso y foco. Señala errores con el color semántico correspondiente, texto e icono. Comprueba legibilidad sobre la ilustración, fondos superpuestos y estados deshabilitados.
- El lima identifica una acción principal por contexto. En un modal, la vista subyacente queda inactiva. Respeta el tratamiento de acciones destructivas.

## Movimiento y controles

- Usa imágenes optimizadas, con dimensiones reservadas y alternativa textual. Mantén texto y botones en Blade. La captura incluye rótulos y controles, por lo que sirve únicamente para comparar.
- Ofrece giro o selección de músculo solo cuando sean operativos. Una vista estática basta para la primera versión. Si falta la ilustración correspondiente, muestra el nombre de la zona y la sesión.
- Reutiliza los estados de carga de Livewire para evitar envíos duplicados. Conserva el contenido introducido ante errores de validación. Mantén la selección y el foco después de cada actualización.
- En confirmaciones reutiliza el modal global. Al abrirlo, mueve el foco al diálogo. Limita el recorrido de teclado al modal, conserva la acción explícita de cancelar y devuelve el foco al activador al cerrar. Evita disparar la acción por cierre accidental.
- Comprueba el área segura inferior, el teclado virtual y el desplazamiento del último campo. Evita que dos barras fijas compitan por el espacio. Respeta la preferencia de movimiento reducido.

## Adaptación por módulo

| Módulo | Destacar | Mantener |
|---|---|---|
| Inicio | Tarea disponible hoy | Resumen, accesos y estados actuales, aunque no haya plan |
| Ficha y mediciones | Valor, unidad y método | Ficha básica, validaciones y acciones existentes |
| Evolución | Serie seleccionada, período y unidad | SVG de Blade, datos textuales, calendario e historial |
| Mis rutinas | Zona trabajada, día y ejercicios | Días de la semana, filtros, orden, descanso y edición |
| Mi dieta | Día del ciclo, platos y porciones dominicanas | Día 1 a Día 7, objetivo, consejos y alternativas existentes |
| Acceso | Marca y formulario | Ayuda, mensajes de error y autenticación vigente |

Prueba primero en 390 × 844 px. Repite a 360 × 800, 768 × 1024 y 1440 × 1000. En escritorio aprovecha el ancho para combinar ilustración y detalle, sin estirar el formulario a todo el ancho.

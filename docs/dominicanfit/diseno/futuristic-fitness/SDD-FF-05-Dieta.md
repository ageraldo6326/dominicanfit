# DominicanFit · FF-05 · Mi dieta

**Alcance** · Refactorización visual de Mi dieta sobre el módulo D1 existente. Mantener objetivo, vínculo con el programa, menús dominicanos, porciones, avisos y persistencia. Verificar la integración con Mis rutinas sin rediseñarla.

> **Obligatorio · Futuristic Fitness.** Reorganizar el módulo alrededor de la consulta diaria. Al abrirlo debe quedar claro qué día del ciclo corresponde, qué día se está consultando y qué platos incluye. Aplicar la nueva paleta y refactorizar la jerarquía y distribución de los controles.

## 1. Contrato visual

| Papel | Color |
|---|---|
| Fondo y texto sobre lima | #0A0F1B |
| Superficie | #151C2B |
| Texto principal | #F8FAFF |
| Texto auxiliar | #ACB4C8 |
| Selección, foco y enlaces secundarios | #B399FF |
| Única acción principal del contexto activo | #CEFA1A |

Usar tokens del proyecto, Manrope local, título de 28–32 px, cuerpo de 16 px, ayudas de 14 px, márgenes de 16–24 px, áreas táctiles mínimas de 48 × 48 px y acción principal de al menos 56 px de alto. Respetar estados semánticos, ampliación y movimiento reducido. Acotar el tema al módulo y sus diálogos. No añadir un botón sin función para introducir el color lima.

## 2. Pantallas y comportamiento

### D01 · Primera visita

- Conservar el orden de D1 para resolver objetivo, programa e inicio. Mostrar el objetivo elegido y la fecha de inicio real. Si existen varias opciones autorizadas, mantener el mecanismo de elección actual. No deducir el inicio de la primera visita, de la creación de un registro ni del lunes de esa semana.
- Mostrar la vista previa de los siete días y las advertencias vigentes antes de «Guardar mi dieta». Cancelar debe dejar los datos intactos. Si falta un requisito, indicar el paso necesario mediante una acción que exista.

### D02 · Consulta diaria

- Cabecera compacta «Mi dieta» con objetivo y acceso secundario a cambiarlo. Dar prioridad al día activo y al menú. Mantener la fecha de inicio accesible sin repetirla en cada comida.
- Mostrar «Día 1» a «Día 7» como títulos. En móvil estrecho, dividir el selector en dos filas de cuatro y tres controles si es necesario. Evitar reducir las áreas táctiles. Marcar «Hoy» con texto y la selección con lavanda y estado accesible. Al explorar otro día, mostrar «Volver a hoy» si está vigente.
- Ordenar las comidas como una lista con divisores ligeros. Destacar el nombre de la comida y el plato. Mantener juntos los alimentos, sus cantidades y las medidas caseras. Conservar nombres y opciones dominicanas. Permitir que nombres largos ocupen varias líneas.
- Mostrar alternativas y consejos existentes mediante una acción secundaria junto a la comida correspondiente. No esconder las porciones ni los avisos esenciales. Evitar inventar calorías, indicadores de consumo, alimentos, fotos, recomendaciones o controles de seguimiento.
- En escritorio dejar el resumen y selector a un lado y la lista de comidas al otro si cabe. Conservar el mismo estado Livewire. En móvil verificar que la última comida quede accesible sobre la navegación fija.

### D03 · Día real y día seleccionado

Usar el servicio D1, fechas civiles de America/Santo_Domingo y la activación real del usuario. Con programa vigente, el día corresponde a 1 más el residuo de dividir entre 7 los días civiles transcurridos desde el inicio. Cambiar de pestaña solo altera la consulta. Al regresar después de medianoche se actualiza la marca de hoy.

| Estado | Resultado |
|---|---|
| Antes de comenzar | Vista previa del primer ciclo sin marca «Hoy». |
| Programa vigente | Mostrar el día calculado, incluso en descanso o día sin planificar. |
| Fin del programa | El día final es inclusivo. Después se conserva el último ciclo para consulta, sin marcar «Hoy». |
| Última semana parcial | Conservar siete pestañas. Las fechas posteriores al fin solo permiten consulta. |
| Cambios en ejercicios | Conservar el inicio y el número de día mientras continúe el mismo programa. |

### D04 · Cambio de objetivo

Conservar el menú actual mientras se previsualiza la alternativa. Mostrar el objetivo actual y el propuesto, y explicar qué se reemplazará. Reutilizar la confirmación global. «Reemplazar mi dieta» debe mantener el inicio y el día de la misma activación. Cancelar o fallar conserva el plan previo. Mantener las reglas vigentes para programas nuevos. No crear un plan adicional al navegar entre días.

## 3. Integración y aceptación

Leer los AGENTS.md aplicables, TASKS.md, SDD-D1-Dietas.md o su equivalente instalado, DESIGN-SYSTEM.md y SDD-UI-REDESIGN.md. Comprobar los cambios locales, rutas, vistas, servicios, permisos y persistencia. Conservar Laravel, Blade, Livewire, Flux, Tailwind y Vite instalados. Evitar duplicar el cálculo de día en JavaScript. Si D1 está ausente, documentar la dependencia sin inventar una implementación de producción. Sin migraciones, paquetes nuevos, commit, push ni despliegue.

| ID | Prueba | Resultado esperado |
|---|---|---|
| D05 | Programa iniciado el miércoles 09/12/2026. Consultar el viernes 11. | Dieta en Día 3. Mis rutinas corresponde al viernes. |
| D06 | Consultar el 15 y el 16 de diciembre con el mismo programa activo. | Pasa de Día 7 a Día 1. No duplica registros. |
| D07 | Consultar Día 6 durante el Día 3. Volver a hoy. | La marca de hoy no se desplaza al explorar. El menú regresa al Día 3. |
| D08 | Probar descanso, día sin asignación, cambio de ejercicios y fecha futura o vencida. | Se respetan todos los estados de D03. |
| D09 | Previsualizar, cancelar, confirmar un cambio de objetivo y recargar. Simular un fallo. | Persisten solo los cambios confirmados y se conserva el inicio. |
| D10 | Probar dos usuarios, nombres largos, alimentos y alternativas. | Aislamiento por usuario y contenido completo, sin recortes ni sustituciones. |

Verificar una base de pruebas aislada antes de cualquier escritura. Usar datos sintéticos. Comparar antes y después a 360 × 800 y 390 × 844. Revisar 768 × 1024 y 1363 × 936. Medir colores con getComputedStyle(), áreas táctiles con getBoundingClientRect() y desbordamiento horizontal con scrollWidth y clientWidth. Probar texto al 200 %, teclado y retorno del foco.

Ejecutar pruebas aplicables de Laravel, Pint en modo de comprobación, npm run build y git diff --check. Registrar FF-05 en TASKS.md con resultados y limitaciones. Una compilación exitosa sin navegador deja la validación visual pendiente. Sugerir un commit sin ejecutarlo.

## Prompt para Codex

```text
Lee SDD-FF-05-Dieta.md y el SDD de D1. Implementa FF-05 sobre Mi dieta.
Refactoriza el diseño móvil completo con la paleta obligatoria Futuristic
Fitness. Conserva los alimentos dominicanos, porciones, objetivos, fechas
y persistencia. Distingue el día real del día seleccionado y verifica el
paso del Día 7 al Día 1. Ejecuta las pruebas, entrega evidencia antes y
después y actualiza TASKS.md. No inicies otras fases ni ejecutes migraciones,
commit, push o despliegue.
```

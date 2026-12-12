# DominicanFit · Especificación del rediseño Futuristic Fitness

## Objetivo y límites

Migrar la presentación de las vistas existentes sin perder funciones ni datos. El alcance lo determina la solicitud de Ángel. Integrar estos documentos deja la aplicación intacta. El MVP, R1 a R3 y D1 conservan sus propios identificadores, reglas y pruebas. Comprueba en el código cuáles están instalados.

## Auditoría previa

Lee las instrucciones aplicables y el estado real del repositorio. Revisa los cambios sin guardar ni descartar trabajo ajeno. Localiza los layouts, vistas Blade, componentes Livewire, tema, recursos, entradas Vite y dependencias compartidas. Compara los resultados con las referencias del MVP y con [el sistema visual](DESIGN-SYSTEM.md). Examina el [ejemplo de Hoy](hoy-referencia.png).

Para cada pantalla registra ruta real, vista, acciones, permisos, estados, componentes compartidos, recursos disponibles y prueba que demuestra la conservación del flujo. Si es una auditoría de solo lectura, entrega esa matriz en la respuesta. En implementación registra el avance de las fases solicitadas en una sección «Rediseño Futuristic Fitness» de `TASKS.md`. Conserva intacto el resto del registro.

## Fases independientes del MVP

| ID | Alcance | Comprobación de salida |
|---|---|---|
| FF-01 | Tema y controles comunes. Reutilizar fuente, botón, campos, navegación y modal. Aplicar el alcance del tema de forma reversible en una vista piloto existente. | Comparar la vista piloto y al menos una vista que use los mismos componentes sin activar el nuevo tema. Probar foco, envío, carga, error, aceptar y cancelar. |
| FF-02 | Inicio autenticado. Adaptar la composición de «Hoy» a las tareas realmente disponibles. | Verificar que siguen accesibles el resumen y los accesos existentes. Comprobar plan activo, descanso, día sin plan e imagen ausente cuando existan. |
| FF-03 | Ficha, mediciones, evolución, calendario e historial. | Comparar ambos métodos y sus validaciones antes y después con los mismos casos. Revisar libras, kg, pies, pulgadas, cm, redondeo, duplicados, fechas y aislamiento por usuario. |
| FF-04 | Mis rutinas, catálogo y zonas musculares. | Probar cambios de día, filtros, edición, copia, orden, descanso, cambios pendientes y permisos existentes. Revisar variantes de RepDB y alternativa cuando falta una imagen. |
| FF-05 | Mi dieta, si está instalada. | Distinguir hoy del día seleccionado. Comprobar los siete días, el paso del día 7 al 1, inicio real, descansos, persistencia y cancelación de cambios de objetivo. |
| FF-06 | Portada, acceso y revisión transversal. | Probar navegación pública y autenticada, errores, regreso desde formularios y comparación visual de todos los módulos migrados. |

Si falta una vista o una función, marca el punto como ausente o pendiente y continúa con el resto del alcance autorizado. No inventes una sesión, un cronómetro, una estimación de duración ni la capacidad de guardar series. Si el inicio actual es un resumen de mediciones, conserva su función y documenta por separado cualquier propuesta de reorganización.

## Contratos que deben mantenerse

- Conserva rutas, middleware, destinos, Policies, modelos, cálculos, unidades, validación en servidor y zona horaria. No cambies tablas, datos ni reglas de negocio para reproducir una maqueta.
- Mantén las propiedades, identificadores, `wire:key`, eventos y acciones Livewire que sostienen cada flujo. Prueba después de una actualización parcial y después de recargar. Reutiliza el diálogo global y conserva confirmaciones explícitas.
- Conserva el esquema de acceso autorizado de imágenes privadas. Evita mover archivos de RepDB a una ruta pública, incrustarlos en el paquete de estilos o reemplazar su atribución.
- Distingue el calendario semanal de rutinas del ciclo «Día 1» a «Día 7» de Mi dieta. Los cinco hitos ilustrados representan un ejemplo de entrenamiento y no fijan la duración del plan.
- Mantén disponibles las funciones de escritorio. El tema nuevo no debe ocultar controles en vistas todavía pendientes.

## Verificación y reversión

1. Deja constancia del estado previo de cada pantalla y sus cambios locales. Cuando sea posible, captura el mismo estado con datos de prueba antes y después. Mantén fuera de capturas los secretos y datos personales reales.
2. Comprueba las pruebas pertinentes a cada fase. Antes de pruebas que escriban o reinicien datos, confirma una base exclusiva de pruebas con la conexión efectiva. Si no está aislada, omite esas pruebas, deja constancia y realiza las verificaciones independientes.
3. Ejecuta `npm run build` en las fases que modifiquen el frontend. Verifica los tamaños del sistema visual, texto ampliado, teclado, áreas seguras, ausencia de desplazamiento horizontal involuntario y navegación con foco visible. Distingue comprobaciones de prototipo, Laravel y dispositivo físico.
4. Si falla una comprobación, identifica si era previa, corrige las regresiones del alcance y repite las pruebas afectadas. Para aislar el cambio, desactiva el tema en la vista afectada y revierte exclusivamente tus modificaciones de esa fase. Preserva las ediciones posteriores y los cambios locales ajenos.
5. Registra por fase el estado, archivos, pruebas realizadas, resultados, limitaciones y siguiente paso. Entrega el resumen y sugiere un mensaje de commit. No declares aprobada una pantalla sin verificarla.

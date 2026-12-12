# Integrar Futuristic Fitness en DominicanFit

El paquete se extrae directamente dentro de `docs/dominicanfit/diseno/` y crea una sola carpeta `futuristic-fitness/`. Si ya existe, compara los archivos antes de copiar. No necesitas el paquete anterior ni una carpeta temporal en el proyecto.

## Integración documental para Codex

Ejecuta únicamente esta sección cuando Ángel solicite integrar las instrucciones. El objetivo es incorporar la decisión visual a las reglas generales sin cambiar pantallas.

1. Desde la raíz que contiene `artisan` y `composer.json`, lee `AGENTS.md` y `docs/dominicanfit/AGENTS.md` por separado. Comprueba si son archivos independientes o apuntan al mismo destino. Revisa las instrucciones aplicables y los cambios locales. No supongas que el contenido de los dos archivos coincide. Si editar el de la raíz modificaría también el archivo de documentación, informa de la vinculación antes de escribir y conserva ambos.
2. Verifica que en `docs/dominicanfit/diseno/futuristic-fitness/` estén `BLOQUE-FF.md`, `DESIGN-SYSTEM.md`, `SDD-UI-REDESIGN.md`, `PROMPT-UI-REDESIGN.md` y `hoy-referencia.png`. Estos archivos ya están en su destino. No vuelvas a copiarlos.
3. El único archivo que puedes modificar en esta integración es `AGENTS.md` de la raíz. Conserva el contenido local completo, su codificación y sus finales de línea. Compara el bloque propuesto con las reglas locales. Si faltan ambos marcadores y no existe una sección equivalente, agrega al final el contenido de `BLOQUE-FF.md` una sola vez. Respeta las instrucciones de alcance del MVP, móvil, Livewire, confirmaciones y commits. No reemplaces ni sincronices los dos archivos de instrucciones entre sí.
4. Si el bloque ya está instalado y coincide, no cambies nada. Si hay una versión local diferente, una sección equivalente, marcadores incompletos o duplicados, conserva el texto local e indica la diferencia concreta. Señala cualquier contradicción con las instrucciones de documentación y su alcance. No edites el archivo interno.
5. Comprueba que todo el contenido previo de la raíz permanezca intacto, que exista un solo par de marcadores DF-FF en orden y que el archivo interno siga idéntico a su estado inicial. Revisa los cambios de Git distinguiendo el trabajo previo. Entrega un resumen y un mensaje sugerido de commit. No edites TASKS.md, código ni datos. No ejecutes el MVP, el rediseño, migraciones, commit, push ni despliegue.

## Después de la integración

En una solicitud posterior puedes usar «Audita el rediseño» para examinar la interfaz sin cambiarla. Los demás mensajes de trabajo están en `PROMPT-UI-REDESIGN.md`.

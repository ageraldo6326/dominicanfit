# Codex · Implementar Mi descanso S1.3 en DominicanFit

Trabaja desde la raíz Laravel que contiene artisan y composer.json. Implementa el módulo completo en la aplicación existente y verifica el resultado en esta ejecución. Limita el alcance a Mi descanso, su navegación y los enlaces de integración. Respeta los cambios locales. No despliegues a producción.

## Material de entrada

Lee los AGENTS.md aplicables, incluidos los de la raíz y docs/dominicanfit si existen. Inspecciona TASKS.md, el SDD general, LIVEWIRE.md y PLAN.md. Usa estos archivos específicos de la tarea.

- `docs/dominicanfit/sueno/SDD-S1-Sueno.md`
- `docs/dominicanfit/sueno/INTEGRAR.md`
- `docs/dominicanfit/pruebas/sueno/casos.json`
- `docs/dominicanfit/referencia/mi-descanso.html`
- `docs/dominicanfit/diseno/futuristic-fitness/sueno/`

Revisa DESIGN-SYSTEM.md, SDD-UI-REDESIGN.md y hoy-referencia.png en docs/dominicanfit/diseno/futuristic-fitness si están disponibles. La última ilustración aprobada muestra al hombre y a la mujer descansando con el mismo protagonismo. La guía HTML es una referencia visual autónoma. Construye la vista con Blade y los componentes reales del proyecto. Evita iframes y medios en base64 en producción.

## Trabajo que debes ejecutar

1. Revisa git status --short, git diff y git diff --cached. Identifica archivos locales sin seguimiento y cambios que debas preservar. Comprueba composer.json, composer.lock, package.json, los layouts, las entradas Vite y la configuración de Livewire y Alpine. Usa php artisan route:list para ubicar los destinos auténticos de clientes, rutinas y dieta. Inspecciona navegación móvil, permisos y convención de medios. Si ya existe una implementación parcial, intégrala sin duplicar controles, vistas ni rutas.
2. Ejecuta `node docs/dominicanfit/sueno/instalar.mjs --verificar` y después `node docs/dominicanfit/sueno/instalar.mjs`. Lee el diagnóstico. Cuando las rutas encajen y se admitan recursos de marca públicos, ejecuta `node docs/dominicanfit/sueno/instalar.mjs --aplicar`. Si hay conflictos, archivos privados o convenciones distintas, adapta y fusiona los seis archivos manualmente según el SDD. Conserva los cambios existentes. No expongas docs por HTTP. El instalador solo copia archivos. Continúa con el resto del trabajo.
3. Crea la ruta de cliente GET /mi-descanso con nombre sleep.index o equivalente compatible, protegida igual que las demás vistas de cliente. Implementa la página Livewire según la versión instalada. Usa GuiaDescanso y el contrato del apartado 8 del SDD. Resuelve los enlaces con permisos del servidor. Conserva una única instancia de Alpine y del reproductor. Ante un fallo de contenido, muestra el estado de error previsto.
4. Integra el componente en el layout activo, importa el CSS una vez en la entrada Vite adecuada y añade «Mi descanso» al menú de clientes con estado activo. Hazlo accesible sin planes. Incluye enlaces de ida y vuelta con los módulos disponibles. Enlaza ejercicio y alimentacion mediante el parámetro tema y el ancla correspondiente, sin alterar la lógica de los planes. Verifica que no aparezcan enlaces sin permiso ni botones inactivos.
5. Aplica Futuristic Fitness. Usa la marca y Manrope existentes, el fondo #0A0F1B, las superficies #151C2B, el lavanda #B399FF y el lima #CEFA1A reservado al botón de música. Mantén ambos rostros completos en móvil y escritorio. Reutiliza la navegación inferior y la zona segura. Evita duplicar títulos y márgenes. Mantén los tres pasos, ocho temas, once referencias, precauciones y aviso educativo. No añadas diagnósticos, cuestionarios, métricas, migraciones, recetas, seguimiento personal, notificaciones ni servicios externos.
6. Añade pruebas automatizadas en el formato ya utilizado por la aplicación y ejecuta los 14 casos de aceptación aplicables. Usa una base de pruebas aislada para pruebas que escriban datos. Comprueba la compilación de los recursos, las rutas, las solicitudes parciales de audio, los estados de error y la salida con navegación dinámica. Compara el resultado con la referencia en móvil y escritorio. Corrige los errores que encuentres y repite las pruebas necesarias.
7. Devuelve un resumen en español con la URL final, archivos creados y modificados, integración del menú, pruebas y resultados reales. Separa lo que verificaste de lo que quedó pendiente. No cambies el resto de la aplicación ni reemplaces la documentación general.

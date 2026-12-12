# DominicanFit · Estado de implementación del MVP

## Fase 0 · Inspección

- [x] Leer `docs/dominicanfit/AGENTS.md`, `SDD.md`, `LIVEWIRE.md`, `PLAN.md`, diseño y casos.
- [x] Confirmar Laravel 12.76.0, Livewire Volt 1.11.2, Flux 2.22.0, Tailwind 4.0.7 y Vite 6.
- [x] Confirmar autenticación Laravel existente y base de pruebas SQLite en memoria.
- [x] Registrar que no existe `.ai/rules/index.md` ni un repositorio Git válido en esta copia.

## Fase 1 · Perfil y base visual

- [x] Exportar recursos gráficos locales.
- [x] Crear perfil por usuario con preferencias de unidades y altura canónica.
- [x] Implementar editor de perfil Livewire/Volt y estado vacío.
- [x] Añadir pruebas de perfil, unidades y aislamiento.

## Fase 2 · Mediciones y cálculo

- [x] Crear mediciones, restricciones únicas, relaciones y Policy.
- [x] Implementar conversiones y cálculo Deurenberg en un servicio PHP.
- [x] Implementar alta/edición/eliminación Livewire para máquina y peso.
- [x] Cubrir casos de cálculo representativos, duplicados lógicos, métodos simultáneos y autorización.

## Fase 3 · Resumen, calendario e historial

- [x] Implementar resumen, variación por método y gráfico SVG Blade.
- [x] Implementar calendario mensual y navegación Livewire.
- [x] Implementar historial filtrable, detalle y acciones de mutación.
- [x] Cubrir estados vacíos y sincronización entre vistas.

## Fase 4 · Revisión final

- [x] Ejecutar pruebas PHPUnit/Pest sobre base aislada.
- [x] Ejecutar `npm run build` — completado fuera del sandbox; Vite compila con advertencias de resolución runtime para fuentes locales.
- [ ] Revisar UI-01 a UI-07 en los tamaños definidos cuando sea posible — navegador no disponible.
- [x] Registrar resultados, diferencias visuales y pendientes concretos.

## Verificación

- Estado actual: fases 0–3 implementadas; revisión final en curso.
- Última prueba ejecutada: `php artisan test --compact` — 34 pruebas, 78 aserciones, todas pasan.
- Verificaciones adicionales: recursos exportados; `DashboardTest`, cálculo C01/C02, perfil, ambos métodos, duplicidad lógica e aislamiento cubiertos.
- Build: `npm.cmd run build` completado con Vite 6.1.1 fuera del sandbox; el intento interno falla por `spawn EPERM` al iniciar esbuild.
- Pendientes: revisión visual con navegador en 390×844, 768×1024 y 1440×1000; validación específica con MySQL.

## Módulo Mi dieta · D1

- [x] Copiar y validar `database/data/dietas-do.json`: 5 objetivos, 35 días y 140 textos de comidas.
- [x] Añadir objetivo explícito al perfil y persistencia reversible de `user_diets` con snapshot, versión, fechas y archivado.
- [x] Vincular la dieta a la rutina activa con al menos un día, reutilizando `routines.start_date` y respetando descansos y días sin planificar.
- [x] Implementar calendario civil `America/Santo_Domingo`, ciclo de siete días, estados programada/vigente/finalizada e idempotencia.
- [x] Añadir `GET /mi-dieta` (`diets.index`), navegación, selección Livewire, confirmación de reemplazo y consulta de la copia guardada.
- [x] Añadir cobertura D1 para objetivo, catálogo, Día 3, ciclo, fechas futuras/finalizadas, aislamiento, snapshot e idempotencia.
- [x] Ejecutar Pint, prueba D1 (7 pruebas, 18 aserciones), rutas y `npm.cmd run build` fuera del sandbox.
- [ ] Ejecutar migraciones y comprobación de índices/concurrencia sobre una base MySQL/MariaDB exclusiva; la base local no se modificó.
- [ ] Revisar la pantalla en navegador a 390×844, 768×1024 y 1440×1000; no hay navegador disponible en esta sesión.

### Verificación D1

- `php artisan test --compact tests/Feature/DietTest.php`: 7 pruebas, 18 aserciones, todas pasan.
- `php artisan test --compact`: observadas 75 pruebas y 248 aserciones pasadas; el proceso agotó 120 s antes de devolver código final.
- `php artisan route:list --path=mi-dieta --except-vendor`: ruta `GET|HEAD mi-dieta` registrada como `diets.index`.
- `npm.cmd run build` fuera del sandbox: Vite 6.1.1 compila; permanecen advertencias preexistentes de fuentes Manrope no resueltas en build.
- La fecha y el objetivo se resuelven de la rutina activa y del perfil/último plan, no de mediciones ni de RepDB. El ciclo usa diferencia de fechas civiles, por lo que descansos y días pendientes cuentan.

## Extensión nutricional · referencias energéticas aproximadas

- [x] Estimar un rango diario orientativo con Mifflin–St Jeor, último peso reportado con unidad, perfil y objetivo.
- [x] Mostrar rangos aproximados por porción para desayuno, almuerzo, merienda y cena sin falsa precisión.
- [x] Informar cuando faltan peso, sexo, edad o estatura; no crear calorías ficticias.
- [x] Añadir pruebas de cálculo diario, conversión lb/kg y rango por comida.
- [ ] Revisión por profesional de nutrición antes de usar estas referencias como contenido final de producción.

## Extensión de acceso · UI-08 y UI-09

- [x] UI-08: reemplazar la bienvenida de Laravel por la portada pública de DominicanFit.
- [x] UI-08: integrar marca, fuente Manrope, ilustraciones, gráfica y estilos desde `docs/dominicanfit/acceso/`.
- [x] UI-08: implementar preguntas frecuentes con `App\Livewire\DominicanFit\PreguntasPublicas`.
- [x] UI-09: rediseñar el login Volt manteniendo autenticación, rate limiting, recordar sesión y redirección.
- [x] UI-09: conservar registro, recuperación de contraseña y mensajes de acceso existentes.
- [ ] Validar visualmente UI-08/UI-09 en 390×844, 768×1024 y 1440×1000 con navegador — backend IAB no disponible en esta sesión.
- [x] Ejecutar `npm run build` — Vite 6.1.1 compila fuera del sandbox.

### Verificación UI-08/UI-09

- Rutas inspeccionadas: `home` (`GET /`), `login` (`GET /login`), `register`, `password.request` y `dashboard`.
- Estado: implementación completada; `php artisan test --compact` pasa con 38 pruebas y 96 aserciones; las cuatro rutas públicas verificadas responden `200`.

## Módulo Mis rutinas · R1 Persistencia y catálogo

- [x] Inspeccionar migraciones, autenticación, usuario, base efectiva y confirmar que no existían tablas RepDB ni rutinas equivalentes.
- [x] Crear migraciones incrementales y reversibles para `repdb_catalogs`, `repdb_exercises`, `routines`, `routine_exercises` y `routine_weekdays`, incluyendo índices, unicidad y FK compuesta de propietario.
- [x] Integrar `RepdbExercise`, `Routine`, `RoutineWeekday`, `RoutinePolicy` y las relaciones `User::routines()` / `User::routineWeekdays()`.
- [x] Copiar el catálogo a `database/data/repdb-catalogo.json` sin exponerlo en `public`; SHA-256 verificado: `ae32b5179ac629367d5dd8c1acd6ce10d81bc917d53dd2e26bb0e0ec75d871b0`.
- [x] Implementar `RepdbCatalogSeeder` con validación previa, transacción, upsert por `repdb_id`, preservación de claves internas y sin crear usuarios/rutinas/asignaciones.
- [x] Añadir `tests/Feature/RepdbCatalogTest.php` para idempotencia, datos esperados, relaciones, autorización, vínculos y restricciones de propiedad.
- [x] Ejecutar R1 en SQLite aislado en memoria; 5 pruebas y 19 aserciones pasan.
- [x] Revisar `php artisan migrate --pretend`; no se aplicaron migraciones sobre la base local MariaDB `dominicanfit`.
- [ ] Ejecutar comprobación equivalente sobre MySQL/MariaDB aislado autorizado, si se dispone de una base exclusiva.
- [ ] R2 pendiente: no se implementaron Livewire, vistas, rutas ni interfaz del planificador.

### Verificación R1

- Comandos: `php artisan migrate:status --no-interaction`, `php artisan migrate --pretend --no-interaction`, `vendor/bin/pint --format agent ...`, `php artisan test --compact --filter=RepdbCatalogTest`.
- Base de pruebas: SQLite en memoria definido en `phpunit.xml`; la base local de desarrollo permanece sin migrar ni sembrar.
- Suite completa posterior a R1: `php artisan test --compact` — 51 pruebas, 154 aserciones, todas pasan.
- Formato: `vendor/bin/pint --format agent ...` — correcto para los PHP modificados.
- Nota: `--pretend` mostró además una migración previa pendiente de composición corporal; se conservó sin cambios.

## Módulo Mis rutinas · R2 Planificador semanal

- [x] Confirmar R1 integrada en la base local mediante las migraciones existentes por `--path`; catálogo local con 708 ejercicios y 708 `repdb_id` únicos.
- [x] Integrar `config/df_routines.php`, `app/Actions/Routines/SaveRoutineDay.php`, `app/Livewire/WeeklyRoutines.php` y la vista Blade del planificador usando las plantillas R2 adaptadas a Livewire 4.
- [x] Añadir `GET /rutinas` con nombre `routines.index`, autenticación y navegación DominicanFit para escritorio y móvil.
- [x] Implementar semana lunes-domingo, apertura en el día actual de `America/Santo_Domingo`, estado sin planificar, descanso explícito, nueva rutina y reutilización.
- [x] Implementar búsqueda, filtros combinables, paginación, equipo extra, instrucciones e imágenes disponibles sin enlaces rotos.
- [x] Implementar agregar/quitar/reordenar ejercicios, parámetros opcionales, validación server-side y guardado atómico por usuario.
- [x] Implementar edición compartida, aviso de días afectados, copia independiente para un solo día y control de versiones/concurrencia.
- [x] Reutilizar el modal global de confirmación para descartar borradores; no se añadió JavaScript puro ni `wire:confirm`.
- [x] Añadir cobertura de invitado, acceso autenticado, persistencia, autorización entre usuarios, filtros, reutilización, descanso, copia, orden, conflicto y conservación del borrador.
- [x] Ejecutar `php artisan test --compact`: 59 pruebas, 186 aserciones, todas pasan.
- [x] Ejecutar `npm.cmd run build`: Vite 6.1.1 compila correctamente; quedan advertencias runtime preexistentes para fuentes Manrope.
- [ ] Revisión visual automatizada en 390×844, 768×1024 y 1440×1000: el backend IAB del navegador no estuvo disponible en esta sesión.
- [ ] Corregir la migración previa `2026_12_08_221000_remove_weight_value_from_profiles`, que falla al intentar borrar una columna inexistente; queda fuera del alcance R2 y no fue alterada.

## Mejora del gráfico de evolución

## Decisión funcional posterior: línea temporal unificada

- [x] Unificar máquina y peso en una sola línea temporal de resumen, gráfico e historial.
- [x] Mantener el método como etiqueta y distintivo visual de cada registro.
- [ ] Verificar visualmente la serie combinada en navegador.

- [x] Incorporar selección Livewire entre grasa corporal y peso.
- [x] Incorporar selección Livewire entre gráfico lineal y gráfico de barras.
- [x] Añadir escala dinámica, fechas de referencia, leyenda, unidades y estados vacíos.
- [x] Validar el selector con prueba de componente y suite completa: 39 pruebas, 102 aserciones.

## Fórmula visible en mediciones por peso

- [x] Mostrar la fórmula de Deurenberg, versión y datos usados al crear una medición por peso.
- [x] Recuperar y mostrar el snapshot de la fórmula al editar una medición existente.
- [x] Cubrir alta y edición con prueba Livewire.

## Confirmaciones y notificaciones

- [x] Reemplazar la confirmación nativa de eliminación por un modal Livewire accesible.
- [x] Registrar en `docs/dominicanfit/AGENTS.md` la prohibición de `prompt`, `alert`, `confirm` y `wire:confirm`.
- [x] Cubrir el ciclo aceptar/rechazar del modal con prueba Livewire.

## Rediseño Futuristic Fitness · FF-01 Piloto en Progreso

- [x] Confirmar que `/dashboard`, `/progreso` y `/resumen` comparten `bodycomposition.blade.php`; el piloto se limita a la ruta inicial `/progreso`.
- [x] Inspeccionar `hoy-referencia.png` y aplicar únicamente la identidad visual FF al piloto de Progreso, sin crear la pantalla «Hoy» de FF-02.
- [x] Añadir tema reversible `[data-df-theme="futuristic"]` con fondo azul noche, superficies oscuras, texto claro, lavanda, lima y Manrope reutilizada.
- [x] Mejorar el contraste del SVG de evolución sin cambiar métricas, escalas, unidades, periodos, métodos ni estados vacíos.
- [x] Añadir iconos Flux y áreas táctiles mínimas de 48 px a la navegación móvil del piloto, conservando destinos y etiquetas existentes.
- [x] Mantener el contexto del tema en los dos layouts sin unificarlos ni migrar otras pantallas.
- [x] Añadir regresión HTTP para comprobar que `/progreso` activa el tema y `/resumen` no lo activa.
- [x] Ejecutar Pint, pruebas focalizadas y suite completa.
- [x] Ejecutar `npm.cmd run build` fuera del sandbox; Vite compila con advertencias preexistentes de resolución runtime para fuentes Manrope.
- [ ] Validar visualmente Progreso y una vista de control a 360×800, 390×844, 768×1024 y 1440×1000; el backend IAB del navegador no estuvo disponible.
- [ ] Verificar en dispositivo físico el teclado virtual, áreas seguras, focus trap del modal y ausencia de solapamiento con la barra inferior.

### Verificación FF-01

- Tema activo: `data-df-theme="futuristic"` se imprime solo cuando la ruta inicial es `progreso`; se elimina al navegar a `/resumen`.
- Desactivación del piloto: retirar temporalmente el atributo condicional de `resources/views/layouts/dominicanfit.blade.php` y `resources/views/components/layouts/dominicanfit.blade.php`; los tokens y estilos quedan inactivos sin el atributo.
- Prueba focalizada: `php artisan test --compact tests/Feature/DashboardTest.php --filter="Futuristic Fitness theme"` — 1 prueba, 4 aserciones, correcta.
- Pruebas de regresión: `php artisan test --compact tests/Feature/DashboardTest.php tests/Feature/DominicanFitFeatureTest.php` — 14 pruebas, 52 aserciones, correctas.
- Suite completa: `php artisan test --compact` — 79 pruebas, 263 aserciones, correctas.
- Build: `npm.cmd run build` — Vite 6.1.1 compila; permanecen advertencias runtime preexistentes para `/dominicanfit/acceso/manrope.woff2` y `/dominicanfit/manrope.woff2`.
- Limitación: no se obtuvieron capturas antes/después ni validación renderizada porque el navegador IAB no pudo conectarse en esta sesión.
- Alcance pendiente: FF-02 y las fases posteriores no se iniciaron.

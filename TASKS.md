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

## Rediseño Futuristic Fitness · FF-01.1 Correcciones de Progreso

- [x] Conservar el comportamiento posterior al SDD: peso de Máquina persistido, selector lb/kg, cálculo por peso, edición, historial, autorizaciones y datos existentes.
- [x] Corregir el editor de evaluación con `flux:modal`: foco inicial, Escape, recorrido contenido, desplazamiento interno en pantallas bajas y retorno de foco mediante los eventos Livewire existentes.
- [x] Corregir la fila de peso de Máquina y Por peso con `minmax(0, 1fr) auto`, celdas `min-w-0` y selector dentro del panel; conservar validaciones y campos.
- [x] Sustituir `wire:confirm` en la eliminación por el modal global de confirmación, preservando cancelar, autorizar, eliminar y actualizar los bloques sin recarga.
- [x] Hacer que tarjeta, evolución y últimas evaluaciones usen la métrica seleccionada; Peso incluye cualquier registro válido con peso, incluida Máquina.
- [x] Normalizar la unidad presentada a la unidad del perfil mediante conversión de lectura, sin modificar valores fuente ni registros históricos.
- [x] Separar en el SVG las series de grasa por método, mantener acceso individual por `title`, establecer base cero para barras de peso y reservar margen independiente para ejes y fechas.
- [x] Añadir regresión sintética con tres fechas para pesos de Máquina/Por peso y verificar series independientes al volver a Grasa corporal.
- [x] Ejecutar Pint, pruebas focalizadas, compilación Vite y `git diff --check`.
- [ ] Validar visualmente A01–A08 a 360×800, 390×844, 768×1024, 1363×936 y 1440×1000; el backend IAB no estuvo disponible.
- [ ] Verificar en dispositivo físico teclado virtual, foco real, áreas seguras y solapamiento con la barra inferior.

### Verificación FF-01.1

- Archivos modificados: `resources/views/livewire/bodycomposition.blade.php`, `resources/views/livewire/measurementeditor.blade.php`, `resources/views/livewire/confirmationmodal.blade.php` y `tests/Feature/DominicanFitFeatureTest.php`. `AGENTS.md` y el prompt FF-01.1 ya tenían cambios locales y se conservaron.
- Causa comprobada: la lista filtraba Peso por `method=weight`, la tarjeta siempre mostraba grasa y el trazado unía métodos; el editor artesanal no atrapaba foco y la fila podía desbordar por una columna rígida.
- Diferencia conservada: el SDD/maqueta no autoriza eliminar el peso de Máquina ni cambiar la regla vigente de cálculo por peso; ambos comportamientos aceptados permanecen.
- A01: pendiente de navegador; estructura verificada con `flux:modal`, campos fluidos y eventos de foco.
- A02: aprobado por las validaciones existentes y el bloqueo `wire:loading.attr`; prueba Livewire de validación sin escritura continúa pasando.
- A03: aprobado por prueba sintética: 166, 168 y 170 lb en tarjeta, gráfico/lista; Máquina incluida.
- A04: aprobado por prueba sintética: series SVG independientes con `data-method` para Máquina y Por peso; variación nueva no añadida.
- A05: aprobado en componente para cambios de métrica/tipo; escala de barras y periodo requieren revisión visual pendiente.
- A06: lógica sin ceros de relleno, filtros `whereNotNull` y unidad única; cobertura visual de casos extremos pendiente.
- A07: pruebas existentes de guardar, editar/eliminar, confirmación y aislamiento pasan; no se ejecutaron pruebas contra la base local de desarrollo.
- A08: prueba HTTP del alcance del tema y acceso a rutas pasan; no se inició FF-02.
- Pruebas: `php artisan test --compact tests/Feature/DominicanFitFeatureTest.php tests/Feature/DashboardTest.php` — 15 pruebas, 58 aserciones, correctas. Suite completa pendiente de la verificación final.
- Build: `npm.cmd run build` — Vite 6.1.1 compila fuera del sandbox; permanecen advertencias runtime preexistentes de las fuentes Manrope y chunk JS vacío.
- Formato: `vendor/bin/pint --dirty --format agent` correcto; `git diff --check` correcto.
- Reversión del piloto: no se modifican rutas ni datos; retirar los cambios de estos cuatro archivos restaura FF-01.1, conservando los cambios locales previos. No se ejecutó commit, push ni despliegue.
- [x] Corrección posterior: mantener ambos `flux:modal` montados y sincronizados con `wire:model="open"`; el botón «Nueva evaluación» vuelve a abrir el editor desde Livewire.
- Verificación posterior: 16 pruebas, 61 aserciones; compilación Vite correcta fuera del sandbox.

## Rediseño Futuristic Fitness · FF-01.2 Correcciones de evolución

- [x] Mostrar cambios «Desde la anterior» y «En el período» con comparación por método para grasa y cualquier método válido para peso.
- [x] Mantener la evolución sin datos inventados, con fechas en español y unidades derivadas del perfil.
- [x] Ajustar el SVG de línea/barras para conservar ejes, fechas y etiquetas legibles en regiones móviles estrechas.
- [x] Conservar el modal Flux persistente de evaluación y sus consumidores existentes sin cambiar rutas, persistencia ni validaciones.
- [x] Ejecutar pruebas focalizadas y verificar el diff.
- [ ] Validar visualmente A01–A07 en las resoluciones del prompt; el navegador IAB no estuvo disponible.

### Verificación FF-01.2

- Pruebas: `php artisan test --compact tests/Feature/DominicanFitFeatureTest.php tests/Feature/DashboardTest.php` — 16 pruebas, 61 aserciones, correctas.
- Alcance: no se modificaron rutas, base de datos ni datos fuente; los comparativos usan registros reales y no rellenan fechas faltantes.
- Pendiente: comprobación renderizada y en dispositivo físico de la escala SVG, foco y teclado virtual.

## Rediseño Futuristic Fitness · FF-02 Hoy

- [x] Integrar una pantalla «Hoy» propia en `/dashboard` mediante un componente Livewire dedicado, sin cambiar la URL ni el middleware de autenticación.
- [x] Conservar `/progreso`, `/calendario`, `/historial`, `/rutinas`, `/mi-dieta` y `/settings/profile`, con accesos internos visibles desde Hoy y la navegación compartida existente.
- [x] Resolver los estados de rutina sin datos inventados: sin rutina, sin fecha, programada, finalizada, descanso, día pendiente y entrenamiento vigente.
- [x] Mostrar el día, músculos, ejercicios y primera prescripción desde la rutina real del usuario; no mostrar duración, progreso ni finalización ficticios.
- [x] Reutilizar `public/dominicanfit/torso.webp` como recurso decorativo con fallback operativo si falta el archivo.
- [x] Activar el tema Futuristic Fitness también en `/dashboard`, manteniendo `/resumen` fuera del piloto y conservando ambos layouts.
- [x] Añadir prueba de regresión con rutina, día, ejercicio, prescripción y aislamiento de autenticación existente.
- [x] Ejecutar Pint, suite completa, build Vite y `git diff --check`.
- [ ] Validar visualmente Hoy a 360×800, 390×844, 768×1024 y 1440×1000; el navegador IAB no estuvo disponible.
- [ ] Verificar en dispositivo físico notch, barra inferior, teclado virtual y navegación Livewire.

### Verificación FF-02

- Componente nuevo: `app/Livewire/Dashboard.php` y `resources/views/livewire/dashboard.blade.php`.
- Ruta conservada: `/dashboard`, ahora resuelta por `App\Livewire\Dashboard`; no se modificaron otras rutas ni la base de datos.
- Pruebas focalizadas: `php artisan test --compact tests/Feature/DashboardTest.php` — 4 pruebas, 17 aserciones, correctas.
- Suite completa: `php artisan test --compact` — 82 pruebas, 281 aserciones, correctas.
- Formato: `vendor/bin/pint --dirty --format agent` correcto.
- Build: `npm.cmd run build` correcto con Vite 6.1.1 fuera del sandbox; permanecen advertencias preexistentes de las fuentes Manrope y chunk JS vacío.
- Integridad: `git diff --check` correcto.

## Rediseño Futuristic Fitness · FF-02.1 Navegación

- [x] Inspeccionar y mantener sincronizados `layouts.dominicanfit` y `components.layouts.dominicanfit`.
- [x] Añadir navegación móvil de cinco opciones en orden Hoy, Progreso, Rutinas, Dieta y Perfil.
- [x] Añadir navegación de escritorio con los mismos destinos y rutas nombradas.
- [x] Dirigir el logotipo autenticado a `/dashboard`.
- [x] Conservar `redirectIntended` del login con `/dashboard` como destino predeterminado.
- [x] Añadir SVG lineales, etiquetas persistentes, selección lavanda, `aria-current`, áreas táctiles mínimas y safe area móvil.
- [x] Mantener accesos secundarios a Calendario, Historial, configuración, avatar y cierre de sesión.
- [x] Centralizar la navegación en `components/dominicanfit/navigation.blade.php` para evitar divergencias entre layouts.
- [x] Añadir regresión HTTP de destinos, orden y opción activa en Hoy y Progreso.
- [x] Ejecutar Pint, pruebas focalizadas, suite completa, build Vite y `git diff --check`.
- [ ] Verificar visualmente la barra en dispositivo físico; la comprobación de safe area queda validada por código.

### Verificación FF-02.1

- Pruebas focalizadas: `php artisan test --compact tests/Feature/DashboardTest.php tests/Feature/Auth/AuthenticationTest.php` — 9 pruebas, 37 aserciones, correctas.
- Login: la prueba existente confirma redirección a `/dashboard`; se conservó `redirectIntended`.
- Suite completa: `php artisan test --compact` — 83 pruebas, 292 aserciones, correctas.
- Build: `npm.cmd run build` — Vite 6.1.1 correcto fuera del sandbox; permanecen advertencias preexistentes de fuentes Manrope y chunk JS vacío.
- Integridad: `git diff --check` correcto.
- No se modificaron modelos, lógica de negocio, base de datos ni contenido de las pantallas.
- FF-03 no iniciada; no se ejecutó commit, push ni despliegue.

## Corrección adicional FF-01.2 · Legibilidad del gráfico

- [x] Identificar la causa raíz: `viewBox` fijo de 660 unidades, ancho móvil reducido, `height:auto` y escalado proporcional que disminuía las fuentes y trazos efectivos.
- [x] Separar geometrías responsive para móvil, tablet y escritorio sin duplicar ni alterar los datos de Livewire.
- [x] Establecer geometría móvil de 260×240, área de trazado de 175 px, valores de 15 unidades, ejes/fechas de 13 unidades, trazos de 2.7 y puntos de 8.6 px nominales.
- [x] Ajustar barras y líneas con las mismas coordenadas, escalas correctas y series separadas por método.
- [x] Evitar la compresión de la vista a 768–1279 px usando una composición de una columna y una geometría intermedia.
- [x] Añadir regresión estructural para `viewBox`, `preserveAspectRatio`, fuentes, trazos y puntos en línea y barras.
- [ ] Medir `getBoundingClientRect()` en 360×800 y 390×844; el navegador IAB no estuvo disponible.

### Verificación de legibilidad

- Suite completa: `php artisan test --compact` — 84 pruebas, 299 aserciones, correctas.
- Formato: `vendor/bin/pint --dirty --format agent` correcto.
- Build: `npm.cmd run build` correcto con Vite 6.1.1; permanecen advertencias preexistentes de Manrope y chunk JS vacío.
- Integridad: `git diff --check` correcto.

## Rediseño Futuristic Fitness · FF-02.2 Corrección de Hoy y días

- [x] Investigar el origen del día mostrado: Hoy usaba el ciclo relativo a `start_date` (`1 + diff % 7`) y no consultaba `routine_weekdays`; además, la vista trataba fila ausente, FK nula y rutina sin ejercicios como descanso.
- [x] Resolver la fecha civil una sola vez en `America/Santo_Domingo` y usar el día ISO lunes=1…domingo=7 cuando existen asignaciones semanales.
- [x] Separar sin plan, día sin fila, descanso explícito, rutina futura/finalizada, rutina vigente sin ejercicios y referencia inconsistente; no escribir filas al visitar Hoy.
- [x] Mostrar la fecha local una sola vez y eliminar «Día N de 7» del contenido de Hoy; conservar el ciclo y cálculo de dieta sin mezclarlo con la rutina.
- [x] Mantener el fallback del plan fechado posterior a Vibe Coding cuando aún no existen filas de `routine_weekdays`.
- [x] Añadir regresiones sintéticas para miércoles→viernes, fila ausente, FK nula y aislamiento de la resolución por usuario.

### Verificación FF-02.2

- Causa demostrada: la implementación consultaba `routine.days` por un número derivado de la fecha de inicio; R1/R2 persiste la relación semanal autorizada en `routine_weekdays`. Un inicio en miércoles desplazaba la asignación del viernes y una relación no cargada no podía distinguir descanso explícito.
- Pruebas focalizadas: `php artisan test --compact tests/Feature/DashboardTest.php tests/Feature/Settings/ProfileUpdateTest.php` — 16 pruebas, 74 aserciones, correctas.
- Archivos afectados: `app/Livewire/Dashboard.php`, `resources/views/livewire/dashboard.blade.php` y `tests/Feature/DashboardTest.php`.
- HTML de referencia: se contrastaron estados «Viernes sin planificar», «Hoy toca descanso», «Rutina sin ejercicios» y sesión vigente; sus datos ficticios no se copiaron a producción.
- Pendiente visual: navegador IAB no disponible; quedan pendientes mediciones renderizadas en 360×800, 390×844 y escritorio.

## Rediseño Futuristic Fitness · FF-03.1 Mi ficha corporal en Perfil

- [x] Adaptar la primera pantalla de FF-03 dentro de `settings/profile`, diferenciando la ficha corporal de cuenta, contraseña y seguridad.
- [x] Incorporar encabezado con avatar/iniciales, orientación, nombre visible, unidad de peso, sexo con retratos locales y opción accesible para quitar la selección.
- [x] Añadir selector de estatura pies/pulgadas↔cm con conservación del valor canónico sin edición, validación server-side y errores junto al campo.
- [x] Mantener peso opcional, avatar privado, posición de avatar, Livewire/Volt, autorizaciones, conversiones, validaciones y flujo de medición pendiente.
- [x] Usar un único botón «Guardar ficha» para el bloque corporal y conservar los formularios independientes de cuenta y contraseña.
- [x] Añadir regresión de alternancia de unidades sin pérdida de 175.00 cm y conservar las pruebas existentes de perfil, avatar y contraseña.
- [x] Reordenar la composición para mostrar «Mi ficha corporal» como primer bloque visible; cuenta y contraseña permanecen debajo sin perder funciones.
- [x] Activar el tema Futuristic Fitness también en `settings.profile`, conservando el tema histórico en las pantallas aún no migradas.
- [x] Conectar los botones primarios de Flux con los tokens FF: lima `#CEFA1A` y texto oscuro `#0A0F1B`.

### Verificación FF-03.1

- Archivos afectados: `resources/views/livewire/settings/profile.blade.php` y `tests/Feature/Settings/ProfileUpdateTest.php`.
- HTML de referencia: se reutilizó la composición de «Mi ficha», segmentación de estatura, retratos, avatar por iniciales, contraste y controles táctiles; se conservaron los contratos reales de Volt y los campos vigentes.
- Pruebas focalizadas combinadas: `php artisan test --compact tests/Feature/Settings/ProfileUpdateTest.php tests/Feature/DashboardTest.php` — 16 pruebas, 74 aserciones, correctas.
- Suite completa final: `php artisan test --compact` — 87 pruebas, 312 aserciones, correctas.
- Formato: `vendor/bin/pint --dirty --format agent` correcto.
- Build: `npm.cmd run build` — Vite 6.1.1 compila; permanecen advertencias runtime preexistentes de Manrope y chunk JS vacío.
- Integridad: `git diff --check` correcto.
- Pendiente visual: sin navegador IAB no se pudo medir `getBoundingClientRect`, teclado virtual, foco real, scrollWidth ni posición de la acción final.
- Alcance: FF-03 restante, Mis rutinas y Mi dieta no se iniciaron; no se ejecutaron migraciones, no se instalaron dependencias, no se modificaron datos reales, no se hizo commit, push ni despliegue.

## Rediseño Futuristic Fitness · FF-03.2 Nueva y Editar evaluación

- [x] Analizar el editor real `measurementeditor`, sus accesos desde Progreso, Calendario e Historial, el modal Flux y los contratos Livewire existentes.
- [x] Refactorizar la composición visual sin alterar el bloque PHP: cabecera con cierre accesible, fecha, selector de método, dato dominante, resultado de solo lectura y acciones agrupadas.
- [x] Rediseñar Máquina con porcentaje de grasa como dato principal, signo `%` integrado visualmente y peso opcional con su unidad original.
- [x] Rediseñar Por peso con peso y unidad como entrada dominante, resultado estimado separado y fórmula disponible como detalle secundario.
- [x] Aplicar Manrope, tokens Futuristic Fitness, estados lavanda para método/selección/foco y una única acción lima para guardar.
- [x] Aislar el tema del editor con `data-df-editor-theme="futuristic"` para que también funcione al abrir el modal desde Calendario e Historial sin migrar esos layouts globalmente.
- [x] Conservar acciones Livewire, validaciones, cálculos, peso opcional de Máquina, unidades originales, eliminación con confirmación, retorno de foco y navegación existente.
- [x] Añadir controles táctiles de 48 px, acción principal de 56 px, región desplazable única, soporte de área visible móvil y movimiento reducido.

### Verificación FF-03.2

- Archivos afectados: `resources/views/livewire/measurementeditor.blade.php`, `resources/css/app.css` y `TASKS.md`.
- Pruebas focalizadas: `php artisan test --compact tests/Feature/DominicanFitFeatureTest.php` — 14 pruebas, 60 aserciones, correctas.
- Pruebas de navegación y editor: `php artisan test --compact tests/Feature/DashboardTest.php tests/Feature/DominicanFitFeatureTest.php` — 21 pruebas, 97 aserciones, correctas.
- Suite completa: `php artisan test --compact` — 87 pruebas, 312 aserciones, correctas.
- Formato: `vendor/bin/pint --dirty --format agent` correcto.
- Build: `npm.cmd run build` correcto con Vite 6.1.1; permanecen advertencias preexistentes de Manrope no resuelta en rutas absolutas y chunk JS vacío.
- Integridad: `git diff --check` correcto.
- Validación visual pendiente: el navegador IAB no está disponible; no se pudieron capturar antes/después ni medir `getComputedStyle()`, `getBoundingClientRect()`, `scrollWidth`, teclado virtual y foco real en 360×800, 390×844, 768×1024, 1363×936 y 1440×1000.
- Casos SDD M01–M09: cubiertos por la suite automatizada existente en cálculo, validación, duplicados, edición, eliminación, aislamiento y confirmación; la comprobación manual de interacción visual queda pendiente por falta de navegador.
- Alcance: no se inició FF-03.3; no se ejecutaron migraciones, no se instalaron dependencias, no se modificaron datos reales, no se hizo commit, push ni despliegue.

## Rediseño Futuristic Fitness · FF-04 Mis rutinas

- [x] Activar el tema Futuristic Fitness en `routines.index` sin migrar globalmente las pantallas pendientes.
- [x] Refactorizar la cabecera de Mis rutinas, planes guardados, estados vacío/activo/inactivo y acciones de abrir, editar y eliminar.
- [x] Reorganizar el editor semanal como superficie continua mobile-first con selector de siete días en columnas iguales, marca de Hoy, descanso explícito y grupo muscular.
- [x] Conservar el detalle de rutina, navegación por días, miniaturas, ampliación de imágenes, instrucciones, músculos trabajados y crédito RepDB.
- [x] Reemplazar `wire:confirm` del borrado visible por `requestDeleteRoutine` y el modal global de confirmación existente.
- [x] Rediseñar el catálogo priorizando búsqueda, zona corporal, músculo, nivel, equipo, categoría, objetivo, equipo adicional, limpiar filtros y estado vacío.
- [x] Reutilizar las guías anatómicas y las rutas privadas de imágenes; mantener alternativa textual cuando falta una miniatura.
- [x] Mostrar y editar la configuración real de cada ejercicio: series, repeticiones, máximo de repeticiones y descanso en segundos, conservando el estado `routineDays` y el guardado existente.
- [x] Aplicar Manrope, superficies oscuras, lavanda para selección/foco y lima únicamente para guardar o crear la acción principal.
- [x] Añadir estados Livewire de guardado, focus-visible, controles táctiles mínimos, transiciones breves, `prefers-reduced-motion` y barra de acciones segura sobre la navegación inferior.

### Verificación FF-04

- Archivos afectados: `resources/views/livewire/weekly-routines.blade.php`, `resources/css/app.css`, `resources/views/layouts/dominicanfit.blade.php`, `resources/views/components/layouts/dominicanfit.blade.php`, `tests/Feature/WeeklyRoutinesTest.php` y `TASKS.md`.
- Pruebas focalizadas: `php artisan test --compact tests/Feature/WeeklyRoutinesTest.php tests/Feature/DominicanFitFeatureTest.php` — 29 pruebas, 122 aserciones, correctas.
- La prueba de catálogo se actualizó para verificar los filtros ahora visibles exigidos por FF-04; no se cambió la lógica de consulta ni el contrato Livewire.
- Suite completa: `php artisan test --compact` — 87 pruebas, 312 aserciones, correctas.
- Formato: `vendor/bin/pint --dirty --format agent` correcto.
- Build: `npm.cmd run build` correcto con Vite 6.1.1; permanecen advertencias preexistentes de Manrope no resuelta en rutas absolutas y chunk JS vacío.
- Integridad: `git diff --check` correcto.
- Validación visual pendiente: el navegador IAB no está disponible; quedan capturas, `getComputedStyle()`, `getBoundingClientRect()`, `scrollWidth`, texto ampliado, teclado y dispositivo físico en 360×800, 390×844, 768×1024 y 1363×936.
- Casos R04–R09: la cobertura automatizada existente conserva fechas, estados, orden, copia, conflicto, filtros, aislamiento, permisos y ciclo de dieta; la inspección visual manual queda pendiente por falta de navegador.
- Alcance: no se inició FF-05; no se ejecutaron migraciones, no se instalaron dependencias, no se modificaron datos reales, no se hizo commit, push ni despliegue.

### Corrección posterior FF-04 · navegación del detalle de rutinas

- [x] Corregir el 422 de Livewire al seleccionar días de rutinas con `day_number` heredados fuera del rango semanal `1..7`.
- [x] Separar la etiqueta de calendario de la posición semanal: normalizar valores heredados como `8` y `15` a su día semanal mediante ciclo de siete días.
- [x] Añadir regresión para valores heredados como `8` y `15`; la navegación vuelve a trabajar exclusivamente con posiciones `1..7`.
- Verificación: `php artisan test --compact tests/Feature/WeeklyRoutinesTest.php` — 16 pruebas, 68 aserciones, correctas; Pint y `git diff --check` correctos.
- [x] Separar el día calendario seleccionado del día semanal consultado para que la indicación visual se desplace en fechas como `8`, `15`, `22` y `29`, mientras se muestra la sesión semanal correspondiente.
- Verificación adicional: `php -d opcache.enable_cli=0 artisan test --compact tests/Feature/WeeklyRoutinesTest.php` — 16 pruebas, 69 aserciones, correctas.
- [x] Reubicar el cierre de los visores de imágenes ampliadas a la esquina superior derecha, con área táctil mínima y prioridad visual sobre la imagen.
- [x] Fijar también `top` y `right` con área segura inline para evitar que una hoja CSS desactualizada vuelva a dejar el botón en el lateral.

## Rediseño Futuristic Fitness · FF-05 Mi dieta

- [x] Auditar el módulo D1 instalado: ruta `diets.index`, componente `Diets`, `DietCatalog`, `DietPlanner`, `SaveDiet`, `UserDiet`, catálogo local y pruebas existentes.
- [x] Activar el tema Futuristic Fitness únicamente en `diets.index`, conservando la navegación y los layouts compartidos sin migración global.
- [x] Refactorizar la selección de objetivo, el vínculo con Mis rutinas, los estados sin programa, programado, vigente y finalizado, y la acción principal de guardado.
- [x] Rediseñar la consulta diaria con Día 1–Día 7, marca textual de Hoy, selección lavanda, acción Volver a hoy y actualización del estado civil local al interactuar.
- [x] Presentar desayuno, almuerzo, merienda opcional y cena como lista legible, manteniendo nombres, porciones, alternativas, guía, aviso y consejo del catálogo dominicano.
- [x] Reutilizar el modal global para revisar el cambio de objetivo y conservar el plan vigente hasta guardar el reemplazo.
- [x] Aplicar controles táctiles, foco visible, estados de carga, movimiento reducido y espacio inferior compatible con la navegación fija.

### Verificación FF-05

- Archivos afectados: `app/Livewire/Diets.php`, `resources/views/livewire/diets.blade.php`, `resources/views/livewire/confirmationmodal.blade.php`, ambos layouts de DominicanFit, `resources/css/app.css`, `tests/Feature/DietTest.php` y `TASKS.md`.
- Auditoría previa: D1 está instalado en `docs/dominicanfit/dietas/SDD-D1-Dietas.md`; `SDD-D1-Dietas.md` no existe en el subdirectorio Futuristic Fitness solicitado, por lo que se utilizó su ubicación real.
- Pruebas focalizadas: `php -d opcache.enable_cli=0 artisan test --compact tests/Feature/DietTest.php` — 12 pruebas, 36 aserciones, correctas.
- Formato PHP: `vendor/bin/pint --dirty --format agent` correcto.
- Suite completa: `php -d opcache.enable_cli=0 artisan test --compact` — 90 pruebas, 326 aserciones, correctas.
- Build: `npm.cmd run build` correcto con Vite 6.1.1; permanecen las advertencias preexistentes de Manrope no resuelta en rutas absolutas y chunk JS vacío.
- Integridad: `git diff --check` correcto; vistas compiladas limpiadas.
- Validación visual: pendiente de navegador IAB; deben comprobarse 360×800, 390×844, 768×1024, 1363×936 y 1440×1000, mediciones de controles, colores calculados y desbordamiento horizontal.
- Alcance: no se inició FF-06; no se ejecutaron migraciones, no se instalaron dependencias, no se hizo commit, push ni despliegue.

## Recuperación funcional Futuristic Fitness · FF-04.1 Mis rutinas

- [x] Respaldar fuera del repositorio los archivos objetivo y los documentos FF-04 no rastreados antes de editar. Copia recuperable: `C:\Users\18297\AppData\Local\Temp\dominicanfit-ff041-backup-20261212`.
- [x] Recuperar controles subir/bajar mediante el método Livewire `move()`, con botones táctiles, estados deshabilitados, teclado y `wire:key` estable por ejercicio.
- [x] Recuperar navegación anterior/siguiente junto al selector semanal, reutilizando `selectDay()` y confirmación de cambios pendientes.
- [x] Recuperar chips de músculo y dificultad usando el mismo estado `filters` que los demás filtros del catálogo.
- [x] Extender el lightbox existente a guías musculares, músculo seleccionado, miniaturas y variantes del catálogo y del detalle, incluyendo teclado, Escape y retorno de foco.
- [x] Recuperar foco automático, Escape y retorno de foco del modal para nombrar rutinas; conservar el modal global de confirmación para eliminar.
- [x] Añadir regresiones para reordenamiento/persistencia, navegación con borrador, chips, lightbox y modal.
- [x] Crear `docs/dominicanfit/rutinas/FUNCTIONAL-INVENTORY.md` como inventario de referencia para futuras refactorizaciones.

### Verificación FF-04.1

- Pruebas focalizadas: `php artisan test --compact tests/Feature/WeeklyRoutinesTest.php` — 22 pruebas, 95 aserciones, correctas.
- Formato PHP: `vendor/bin/pint --dirty --format agent` correcto.
- Suite completa: `php artisan test --compact` — 96 pruebas, 352 aserciones, correctas. La primera ejecución aislada encontró bloqueos transitorios de archivos compilados en Windows; la repetición pasó completa.
- Build: `npm.cmd run build` correcto con Vite 6.1.1; permanecen las advertencias conocidas de Manrope no resuelta en rutas absolutas y chunk JS vacío.
- Integridad: `git diff --check` correcto; respaldo externo conservado.
- Validación visual pendiente: no hay navegador IAB disponible; no se declaran verificadas las resoluciones 360×800, 390×844, 768×1024, 1363×936 y 1440×1000, ni el foco real, teclado virtual, desbordamiento o safe area.
- Alcance: no se ejecutaron migraciones, no se modificaron datos reales, no se hizo commit, push ni despliegue, y no se inició FF-05.

## Rediseño Futuristic Fitness · FF-06.1 Landing pública

- [x] Auditar `/`, su vista, layout público, marca, figuras, FAQ Livewire, recursos, SEO y pruebas; registrar diferencias de Vibe Coding.
- [x] Crear respaldo externo verificable antes de editar: `C:\Users\18297\AppData\Local\Temp\dominicanfit-ff061-backup-20261213` con manifiesto SHA-256.
- [x] Refactorizar la portada con identidad Futuristic Fitness aislada: fondo `#0A0F1B`, superficie `#151C2B`, texto `#F8FAFF`, secundario `#ACB4C8`, lavanda `#B399FF`, lima `#CEFA1A` y Manrope.
- [x] Conservar H1, autenticación, rutas, SEO, Open Graph, JSON-LD, FAQ existente y navegación hacia el área privada.
- [x] Añadir navegación móvil cerrada con Escape, CTA real, hero, figuras locales, demostración interactiva de Rutinas/Alimentación/Progreso, FAQ ampliada y footer.
- [x] Añadir regresiones HTTP para SEO, demo, navegación móvil, preguntas adicionales y estados de portada.
- [x] Crear `docs/dominicanfit/diseno/futuristic-fitness/landing/FUNCTIONAL-INVENTORY.md` con inventario previo/posterior, respaldo y límites.
- [ ] Ejecutar revisión visual y mediciones en 360×800, 390×844, 768×1024, 1363×936 y 1440×1000; navegador IAB no disponible en esta sesión.
- [ ] Confirmar si se entregará el `atleta.webp` ausente en la copia actual; mientras tanto se reutilizan las figuras WebP existentes.

### Verificación FF-06.1

- Pest focalizado: `vendor/bin/pest --compact tests/Feature/DominicanFitPublicoTest.php` — 5 pruebas, 30 aserciones, correctas.
- Suite completa: `php -d opcache.enable_cli=0 artisan test --compact` — 98 pruebas, 367 aserciones, correctas.
- Pint: `vendor/bin/pint --dirty --format agent` correcto. Build: `npm.cmd run build` correcto fuera del sandbox; permanecen advertencias preexistentes de fuentes Manrope no resueltas en build y chunk JS vacío.
- Integridad: `git diff --check` correcto.
- No se ejecutaron migraciones, no se hizo commit, push, despliegue ni se inició FF-06.2.

## Rediseño Futuristic Fitness · FF-06.1.1 Privacidad y consentimiento

- [x] Auditar la landing, rutas públicas, layout, autenticación, almacenamiento, modelos, migraciones, eliminación de cuenta, analítica y recursos antes de editar.
- [x] Crear respaldo externo verificable de los archivos objetivo: `C:\Users\18297\AppData\Local\Temp\dominicanfit-ff0611-privacy-backup-20261213` con `SHA256SUMS.csv`.
- [x] Crear la ruta pública `GET /privacidad` nombrada `privacidad`, accesible con y sin sesión, sin modificar rutas ni permisos existentes.
- [x] Integrar aviso Futuristic Fitness con cinco secciones, SEO/canonical, navegación de retorno, CTA de cuenta y footer real.
- [x] Ajustar la composición visual de privacidad al look and feel de la landing: hero dividido, sello futurista, índice lateral y lectura editorial responsive.
- [x] Añadir «Tus datos son confidenciales» bajo el grupo de acciones de la landing y «Privacidad» en el footer.
- [x] Añadir WhatsApp `+1 829 763 9977` solo como inicio de consulta, con mensaje genérico, acción explícita, `target="_blank"` y sin envío de datos.
- [x] Documentar la correspondencia real: datos tratados, cuenta, perfil, mediciones, rutinas, dieta, avatar, autenticación, eliminación y ausencia de analítica detectada.
- [x] Identificar como pendientes el responsable legal, domicilio, encargados, alojamiento, destinatarios, conservación, limpieza del avatar y consentimiento expreso/versionado para datos relativos a salud.
- [x] Añadir regresiones de privacidad y enlaces en `DominicanFitPublicoTest`.
- [ ] Confirmar con el responsable los datos legales, proveedores, transferencias, conservación, eliminación operativa y mecanismo técnico de consentimiento antes de publicación definitiva.
- [ ] Revisar visualmente privacidad y landing en 360×800, 390×844, 768×1024, 1363×936 y 1440×1000; el navegador IAB no estuvo disponible.

### Verificación FF-06.1.1

- Pest focalizado: `php -d opcache.enable_cli=0 vendor/bin/pest --compact tests/Feature/DominicanFitPublicoTest.php` — 7 pruebas, 48 aserciones, correctas.
- La revisión normativa consultó los artículos 5 y 76 de la Ley 172-13; el artículo 76 exige consentimiento expreso y por escrito para información referente a la salud. El código actual no implementa ese mecanismo, por lo que el aviso lo deja como pendiente.
- Suite completa: `php -d opcache.enable_cli=0 artisan test --compact` — 100 pruebas, 385 aserciones, correctas.
- Pint: `vendor/bin/pint --dirty --format agent` correcto. Build: `npm.cmd run build` correcto; permanecen advertencias preexistentes de Manrope no resuelta en build y chunk JS vacío.
- Integridad: `git diff --check` correcto.
- No se ejecutaron migraciones, commit, push, despliegue ni FF-06.2.

## Rediseño Futuristic Fitness · FF-06.2 Acceso y registro

- [x] Auditar rutas, layouts, vistas Volt, formularios, campos, validaciones, estados, redirecciones, recuperación y cambios de Vibe Coding antes de editar.
- [x] Ejecutar el diagnóstico y la copia selectiva de `acceso/instalar.mjs`; conservar logo y Manrope idénticos, incorporar atleta, CSS y componentes FF-06.2.
- [x] Refactorizar visualmente Login y Crear cuenta con `.dfa`, fondo oscuro, superficies, lavanda, lima, Manrope, cabecera compacta e imagen de atletas responsive.
- [x] Conservar autenticación, rate limiting, Recordarme, recuperación, errores, Livewire, campos de perfil, unidades, validaciones, transacción, evento y redirección.
- [x] Incorporar mostrar/ocultar contraseña por campo, estados de carga, privacidad en Login y privacidad antes del CTA de registro.
- [x] Crear `docs/dominicanfit/diseno/futuristic-fitness/acceso/FUNCTIONAL-INVENTORY.md` con inventario previo/posterior, respaldo, límites y reversión selectiva.
- [ ] Completar capturas y mediciones visuales en 360×800, 390×844, 768×1024 y 1363×936; validar teclado, gestor de contraseñas, foco y texto ampliado en navegador/dispositivo real.

### Verificación FF-06.2

- TDD: pruebas estructurales nuevas fallaron antes de la integración y pasaron después.
- Pest focalizado: 15 pruebas, 88 aserciones, correctas (`DominicanFitPublicoTest`, `RegistrationTest`, `AuthenticationTest`).
- Suite completa: `php -d opcache.enable_cli=0 artisan test --compact` — 102 pruebas, 407 aserciones, correctas.
- Pint: `vendor/bin/pint --dirty --format agent` correcto. Build: `npm.cmd run build` correcto; permanecen advertencias preexistentes de fuentes Manrope no resueltas en build y chunk JS vacío.
- Integridad: `git diff --check` correcto.
- No se ejecutaron migraciones, commit, push ni despliegue.

## Mi descanso · S1.3

- [x] Integrar el contenido editorial nuevo de `docs/dominicanfit/sueno/diseno/futuristic-fitness/sueno/` en `resources/content/dominicanfit/sueno/sueno.es-DO.json`, conservando 3 pasos, 8 temas y 11 fuentes HTTPS.
- [x] Crear `sleep.index` (`GET /mi-descanso`) con acceso `auth`, lector `GuiaDescanso`, estado de error recuperable y tema inicial validado en servidor.
- [x] Integrar la guía Futuristic Fitness con ilustración local, audio opcional sin repetición, control de progreso, fallback de audio, anclas, consulta visible y aviso educativo.
- [x] Añadir enlaces reales a Mis rutinas y Mi dieta; adaptar «Mi dieta» a «tu menú» cuando no hay plan vigente sin ocultar un destino autorizado.
- [x] Añadir navegación superior/inferior, importación única de CSS y ruta autenticada `sleep.audio` con respuestas parciales `206` para `Range`.
- [x] Cubrir acceso, contenido, temas válidos/inesperados, integración, aislamiento, medios y rango de audio en `tests/Feature/SleepTest.php`.

### Verificación S1.3

- Pruebas focalizadas con rutinas y dieta: 39 pruebas, 153 aserciones, correctas. Suite completa: 109 pruebas, 440 aserciones, correctas.
- Pint correcto y `git diff --check` correcto. Build Vite 6.1.1 correcto; permanecen las advertencias preexistentes de Manrope no resuelta y chunk JS vacío.
- Medios: WebP `200 image/webp`; audio `206 audio/mpeg` con `Content-Range` y `Content-Length` verificados mediante prueba HTTP de aplicación.
- Los casos S1-01–S1-14 fueron contrastados con las pruebas automatizadas y el contrato nuevo; teclado, zoom, dimensiones renderizadas y dispositivo físico quedan pendientes de navegador/dispositivo real.
- No se ejecutaron migraciones, no se modificaron planes ni se hizo commit, push o despliegue.

## SEO-01 · Portada y guías públicas de fitness

- [x] Actualizar title, descripción, H1 y navegación de la portada; conservar «Tu cuerpo, tu progreso.», demo, FAQ, autenticación y anclajes existentes.
- [x] Crear índice `/guias` y diez guías públicas versionadas, con slugs permitidos, contenido inicial en HTML, enlaces entre guías, fuentes oficiales y advertencias editoriales.
- [x] Centralizar el title del layout público y añadir canónicas, Open Graph, JSON-LD de Article/BreadcrumbList, migas visibles y `lang="es-DO"`.
- [x] Generar `/sitemap.xml` desde las guías publicadas y `/robots.txt` con sitemap absoluto; mantener áreas privadas fuera del sitemap y login/registro con `noindex, follow`.
- [x] Agregar pruebas de portada, índice, diez guías, 404, sitemap, robots, H1 único y metadatos; no crear CMS, migraciones ni dependencias.
- [ ] Tras publicación autorizada, verificar Search Console, canónica elegida, indexabilidad, HTML procesado y rendimiento de campo; no se solicitó indexación en esta tarea.

### Verificación SEO-01

- Pruebas focalizadas: `php artisan test --compact tests/Feature/PublicGuideTest.php tests/Feature/DominicanFitPublicoTest.php` — 14 pruebas, 164 aserciones, correctas.
- Suite completa: `php artisan test --compact` — 113 pruebas, 533 aserciones, correctas.
- HTTP local: portada, índice, guía, sitemap y robots devolvieron 200; slug desconocido devolvió 404; cada vista comprobada tuvo un H1.
- Auditoría posterior aplicada localmente: redirect `www` al host canónico configurable, BreadcrumbList en `/guias`, cabeceras `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` y HSTS bajo HTTPS, y caché pública controlada sin `Set-Cookie` en las guías.
- Sigue siendo necesario configurar en el proveedor el certificado y redirect 301 de `www.dominicanfit.com` si ese host no acepta HTTPS, además de validar Search Console y Core Web Vitals después de publicar.
- Pint correcto, `git diff --check` correcto y `npm.cmd run build` correcto fuera del sandbox. Persisten advertencias preexistentes de fuentes Manrope no resueltas y chunk JS vacío.
- No se ejecutaron migraciones, commit, push, despliegue ni solicitudes de indexación.

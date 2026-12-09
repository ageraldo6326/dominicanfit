# DominicanFit · Mis rutinas

Extensión del SDD · 8 de diciembre de 2026 · R1 y R2

## Experiencia de usuario

Quiero elegir un día, buscar ejercicios según mis necesidades, ponerlos en orden y guardar la rutina con un nombre. Si entreno lo mismo el lunes y el jueves, quiero seleccionar la rutina guardada sin repetir el trabajo. Si solo quiero cambiar el jueves, necesito una copia independiente.

Esta versión usa una semana que se repite de lunes a domingo. Cada persona puede guardar varias rutinas y asignar una a cada día. Puede dejar el día pendiente o marcar descanso. El catálogo contiene ejercicios individuales. No hay planes prescritos ni rutinas de muestra precargadas. Los ejemplos de la referencia son ilustrativos. El registro de sesiones realizadas y las excepciones para fechas específicas quedan fuera de esta entrega.

## Instrucciones comunes

Trabaja desde la raíz con artisan. Consulta AGENTS.md, docs/dominicanfit/AGENTS.md, el SDD principal y LIVEWIRE.md. Inspecciona los cambios locales, autenticación, usuarios, claves, versiones bloqueadas, migraciones previas de RepDB, configuración del frontend y pruebas. Usa Laravel 12, PHP 8.2, MySQL, Blade, Livewire, Tailwind y Vite según la instalación. No cambies versiones para encajar una plantilla. No añadas JavaScript manual.

Todos los recursos de esta extensión están en docs/dominicanfit/rutinas/. Codex debe realizar la integración sin pedir al usuario que reparta los archivos. Cada ruta bajo plantillas/ representa su destino sugerido desde la raíz. Quita únicamente el sufijo .stub, asigna fechas reales a las migraciones y adapta nombres, claves, namespace, pruebas y componentes a la aplicación. Si hay implementaciones equivalentes, amplíalas con cambios incrementales. No crees un segundo catálogo ni sustituyas archivos a ciegas. Conserva docs y las funciones de acceso, perfil y composición corporal. Evita dependencias de docs durante la ejecución de la aplicación.

Actualiza TASKS.md con la fase, los cambios, las comprobaciones y los bloqueos. Si la solicitud indica solamente R1, termina al verificar la base y entrega el estado de R1. Si pide ambas fases, avanza en orden y completa las verificaciones posibles. No declares probada una operación que no se haya ejecutado.

## R1 · Persistencia y carga inicial

1. Revisa si existe una tabla de ejercicios o un identificador estable de RepDB. Si existe, revisa duplicados, claves y referencias antes de incorporar restricciones. Añade solo las columnas e índices necesarios con una migración nueva y reversible. Para una instalación sin catálogo usa, en orden, las dos plantillas de database/migrations/. Adapta el tipo de user_id al real, incluida la clave compuesta. Los métodos down solo deben revertir elementos creados por la migración.
2. Integra app/Models/, app/Policies/RoutinePolicy y database/seeders/RepdbCatalogSeeder. Añade las relaciones routines() y routineWeekdays() al modelo autenticado si corresponde. Verifica la resolución de la política. Copia datos/repdb-catalogo.json a database/data/repdb-catalogo.json. Si ya existe uno diferente, compara versiones y conserva los cambios locales. Verifica el SHA-256 de la copia entregada con pruebas/catalogo.json.
3. Las migraciones crean las tablas. El seeder importa datos del catálogo de forma explícita. No crea usuarios, rutinas ni asignaciones. El importador trabaja sin servicios externos, valida la fuente antes de escribir, usa transacción y actualiza por repdb_id. Si las tablas existentes contienen campos locales adicionales, no los reemplaces. Mantén los adjuntos originales y el JSON fuera de public.
4. Adapta tests/Feature/RepdbCatalogTest. Comprueba la conexión efectiva antes de escribir, incluyendo configuración cacheada. Usa una base MySQL exclusiva de pruebas, o SQLite aislado como comprobación complementaria. Nunca ejecutes RefreshDatabase, migrate:fresh, rollback ni pruebas destructivas sobre datos reales. No modifiques producción. Aplica migraciones incrementales al entorno local autorizado solo tras revisar que corresponden al proyecto y no afectan a migraciones ajenas. Si el destino es ambiguo, deja los comandos para el usuario y registra el motivo.
5. En el entorno adecuado, ejecuta php artisan migrate:status, revisa php artisan migrate --pretend, aplica las migraciones de la entrega y ejecuta php artisan db:seed --class=RepdbCatalogSeeder. Repite la carga y verifica con php artisan test --filter=RepdbCatalogTest en la base aislada. Comprueba reversibilidad solo en una base desechable. Los conteos de referencia corresponden exclusivamente a la fuente entregada.

### Modelo propuesto

| Tabla | Datos y relación |
|---|---|
| repdb_catalogs | Fuente única y metadatos con diccionarios de músculos, equipamiento e idiomas. |
| repdb_exercises | Clave interna y repdb_id único. Texto en español, atributos consultables y ficha original completa. |
| routines | Propietario, nombre y versión. Nombre único por usuario. |
| routine_exercises | Ejercicios ordenados de una rutina. Posición única y ejercicio único por rutina. Series, repeticiones o duración, y pausa opcionales. |
| routine_weekdays | Usuario, día ISO del 1 al 7, rutina opcional y versión. Una fila por usuario y día. La referencia compuesta impide asignar una rutina ajena. |

Una fila inexistente representa un día sin planificar. Una fila con routine_id nulo representa descanso explícito. Reemplazar una asignación no elimina la rutina anterior. Restringe la eliminación de ejercicios que ya pertenecen a rutinas.

### Datos y aceptación de R1

- El JSON incluye 708 identificadores únicos, 32 entradas de músculos, 68 de equipo, 9 zonas, 3 dificultades, 5 categorías y 7 objetivos. Las opciones de diccionario pueden existir sin ser equipo principal de ningún ejercicio.
- Conserva los campos opcionales. Por ejemplo, savasana no declara músculos principales. En columnas de filtro usa listas vacías cuando corresponda y conserva la ficha original intacta.
- Verifica que una segunda carga no cambie las claves internas. En una copia de prueba actualiza un texto y comprueba que se mantengan la relación de la rutina, los datos ajenos y el resto del catálogo. Una fuente inválida o con IDs duplicados debe fallar antes de mutar datos.
- Prueba unicidad de posición, de ejercicio por rutina y de día por usuario. Prueba el rechazo de una asignación con dueño distinto a nivel de base de datos. Si el proyecto usa tablas preexistentes, adapta los conteos al subconjunto de IDs de la fuente.

## R2 · Planificador en Livewire

Integra config/df_routines, app/Actions/Routines/SaveRoutineDay, app/Livewire/WeeklyRoutines, resources/views/livewire/weekly-routines.blade.php y tests/Feature/WeeklyRoutinesTest. Adapta los atributos Locked, paginación y confirmación a la versión instalada de Livewire. Mantén los identificadores y versiones bajo control del servidor. Usa el layout autenticado actual. Añade «Mis rutinas» en navegación de escritorio y móvil. Utiliza GET /rutinas con nombre routines.index y middleware auth dentro del grupo existente. Si el proyecto no usa componentes de página completa, monta el componente en una vista Blade autenticada.

### UI-10 · Semana

Abre en el día actual de America/Santo_Domingo. Identifica el día seleccionado mediante texto y aria-pressed. Presenta los siete días con nombre de rutina, descanso o sin planificar. Distingue borrador y estado persistido. Al cambiar de día o rutina con cambios pendientes pide confirmación dentro de Livewire. Una cancelación mantiene el borrador. Mantén navegables los siete días en móvil.

### UI-11 · Seleccionar y guardar

- En cada día ofrece nueva rutina, descanso o una de las rutinas del usuario. Permite revisar antes de asignar. «Descanso» solo se confirma al guardar. Carga las rutinas del propietario desde MySQL cada vez que corresponda.
- Combina búsqueda en español, zona corporal, músculo principal o secundario, equipo principal, nivel, categoría y objetivo. Usa AND entre filtros y OR entre las dos listas de músculos. Pagina en el servidor y vuelve a la primera página al cambiar filtros. Las claves de filtro proceden de una lista permitida. No expongas el JSON completo al navegador.
- «Peso corporal» usa is_bodyweight. «Mancuernas» usa equipment=dumbbell. Muestra additional_required_equipment de forma visible. El filtro «Sin equipo adicional declarado» comprueba que esa lista esté vacía. No garantiza que el texto de la ficha no mencione un soporte. Mantén separados los equipos alternativos y los obligatorios.
- La ficha expandible muestra instrucciones en español e imágenes disponibles. El catálogo declara 523 pares start/peak y 185 imágenes main. Usa images/flat/{image_alias o id}-{variante}.webp cuando estén instaladas. Las imágenes originales no están en esta entrega. Si faltan, muestra la descripción y las instrucciones sin enlaces rotos. Conserva «Exercise data by RepDB (repdb.co)».
- Permite agregar, quitar y ordenar sin arrastrar mediante botones accesibles. Los valores de cada línea son opcionales. Si se indican, usa enteros positivos para series, repeticiones o duración, y pausa no negativa en segundos. No combinar repeticiones y duración en la misma línea. No inventes valores iniciales de entrenamiento. Los límites técnicos del borrador pueden adaptarse a los criterios del proyecto.
- Guardar rutina y asignar es una operación atómica. Reutilizar comparte la misma rutina. Advierte qué días cambiarán al editar el original y ofrece copiar con nombre nuevo. Solo debe cambiar el día elegido al guardar una copia. Un error conserva los datos anteriores y el borrador. Una sesión desactualizada debe recibir aviso de conflicto, nunca sobrescribir en silencio.
- Usa la identidad autenticada, consultas por propietario, políticas y claves foráneas. La validación siempre se ejecuta en el servidor. Evita acciones duplicadas al guardar. No publiques IDs de otro usuario ni confíes en un user_id del cliente.

### Diseño y verificación

Abre referencia.html para revisar jerarquía, días y fichas. Es una referencia de consulta con ejemplos, no persiste y sus filtros son ilustrativos. La versión Laravel debe implementar la edición y los filtros reales. Reutiliza la fuente local Manrope, violeta #6941e7, fondo #f6f7fb, tarjetas blancas con radio de 22 px y acentos verdes de DominicanFit. No incrustes el HTML ni uses datos de ejemplo como valores predeterminados. Respeta el layout, los tokens y los recursos existentes.

Verifica en entorno aislado los dos archivos de pruebas. Añade cobertura de acceso invitado, intentos de edición ajena, conservación del borrador, copia, reordenación, cambio de rutina original compartida, conflictos de versión y ausencia de imágenes. Usa pruebas/catalogo.json para los resultados de búsqueda. Verifica recarga tras cierre de sesión y nuevo acceso del mismo usuario, además de una segunda cuenta sin acceso a la primera. Comprueba la interfaz a 390, 768 y 1440 px, ejecuta npm run build y verifica Blade, rutas y pruebas de regresión. Informa comandos y resultados reales, diferencias de entorno y pendientes.

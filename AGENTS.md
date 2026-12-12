<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.2. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:

- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

- This is a mobile first app, so it must look and be handle as a native mobile app, menu, simplicity, friendly, very close to the look and feel of a mobile app.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
    - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== laravel/v12 rules ===

# Laravel 12

- CRITICAL: ALWAYS use `search-docs` tool for version-specific Laravel documentation and updated code examples.
- This project uses the streamlined Laravel 11+ structure: register middleware, exceptions, and routing in `bootstrap/app.php` and service providers in `bootstrap/providers.php`. There is no `app/Http/Kernel.php` or `app/Console/Kernel.php`, and commands in `app/Console/Commands/` auto-register.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel 12 allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== volt/core rules ===

# Livewire Volt

- Single-file Livewire components: PHP logic and Blade templates in one file.
- Always check existing Volt components to determine functional vs class-based style.
- IMPORTANT: Always use `search-docs` tool for version-specific Volt documentation and updated code examples.
- IMPORTANT: Activate `volt-development` every time you're working with a Volt or single-file component-related task.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>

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

## Evolución del producto mediante Vibe Coding

- DominicanFit evoluciona mediante SDD y Vibe Coding.
- Las funcionalidades implementadas posteriormente al SDD
  y aceptadas por el propietario forman parte del producto.
- Una diferencia entre documentación y código no constituye
  automáticamente un error.
- Conserva las funcionalidades existentes, incluso aquellas
  que todavía no estén documentadas.
- Nunca elimines ni reviertas una funcionalidad únicamente
  para recuperar la conformidad con un SDD anterior.
- Documenta las diferencias identificadas en TASKS.md.
- Prioriza las decisiones explícitas más recientes del usuario.

### Reglas permanentes de interfaz

1. Diseña primero para celular. Prioriza la tarea actual, controles táctiles de al menos 48 × 48 px, etiquetas legibles, navegación al alcance del pulgar, áreas seguras y formularios utilizables con teclado virtual. Comprueba que la barra inferior no tape campos, botones ni el último elemento.
2. Reutiliza Manrope local. Centraliza los valores en el tema. Usa fondo `#0A0F1B`, superficie `#151C2B`, texto `#F8FAFF`, texto secundario `#ACB4C8`, lavanda `#B399FF` para foco y selección, y lima `#CEFA1A` con texto oscuro para la acción principal. Limita el lima a una acción por contexto activo y conserva la semántica de acciones destructivas.
3. Usa la malla lavanda para relacionar el cuerpo con la zona de entrenamiento cuando aporte información. Permite completar la tarea sin imagen. En formularios, catálogos, dietas y registros, da prioridad al contenido. Evita cuadrículas repetitivas de tarjetas, brillos decorativos y métricas ficticias.
4. Reutiliza Blade, Livewire, el modal global y los componentes existentes. Conserva enlaces, eventos, validaciones, foco, acciones de cancelar y aceptar y estados de carga y error. No dupliques la lógica en JavaScript. Respeta movimiento reducido y señala el estado también mediante texto o icono.
5. Un rediseño visual conserva rutas, contratos de datos, autenticación, Policies, cálculos, unidades, historial, permisos de imágenes privadas y estructuras de base de datos. Si una idea requiere alterar un flujo o añadir persistencia, sepárala del cambio visual y documenta la dependencia.
6. Antes de modificar una pantalla, identifica su comportamiento actual y los demás consumidores de sus componentes. Usa cambios acotados y reversibles. Compara antes y después, verifica la interacción con Livewire y registra los resultados reales. Incluye un mensaje de commit sugerido al entregar cambios. Sugerirlo no autoriza ejecutar el commit.
 <!-- DF-FF:FIN -->

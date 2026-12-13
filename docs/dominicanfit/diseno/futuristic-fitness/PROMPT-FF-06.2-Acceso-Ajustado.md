# DominicanFit · FF-06.2 · Iniciar sesión y Crear cuenta

Implementa la refactorización visual de las dos pantallas en el repositorio Laravel actual. Modifica las vistas existentes y aprovecha los recursos de la carpeta local indicada aquí. El objetivo es que ambos formularios se reconozcan como parte de DominicanFit y sean fáciles de completar en el celular.

## 1. Proteger lo que ya funciona

Lee los AGENTS.md aplicables, TASKS.md y los documentos DESIGN-SYSTEM.md y SDD-UI-REDESIGN.md que están junto a este prompt. Inspecciona git status --short, git diff, git diff --cached y archivos nuevos. Conserva los cambios locales y las mejoras de Vibe Coding. Guarda fuera del repositorio una copia verificable de las vistas, estilos y pruebas que vayas a tocar, incluidos archivos nuevos. Excluye secretos.

Ubica las rutas reales de acceso, registro y recuperación con php artisan route:list. Identifica sus controladores, componentes Livewire o Volt, layouts, partials, estilos e integraciones actuales. Revisa en particular auth/login.blade.php, auth/register.blade.php, auth-public.blade.php, dominicanfit/publico/login.blade.php, formulario-livewire.blade.php y df-publico.css si existen. No des por hecho que todos participan en el flujo activo.

Antes de editar, levanta un inventario por pantalla de campos visibles y condicionales, enlaces, orden, atributos de autocompletado, mensajes de estado, reglas, consentimientos, acciones, permisos y redirecciones. Captura las vistas con datos sintéticos cuando sea posible. Conserva ese inventario y compáralo al terminar.

## 2. Rutas del proyecto e integración

Trabaja desde la raíz de Laravel, donde están `artisan` y `composer.json`. La carpeta de diseño es `docs/dominicanfit/diseno/futuristic-fitness/`. Lee `acceso/INTEGRAR.md` dentro de esa carpeta. La versión de FF-06.2 que debes usar está en `docs/dominicanfit/diseno/futuristic-fitness/acceso/`. Conserva intactos los otros documentos, la carpeta landing y los paquetes anteriores. Si hay otra copia de los recursos en public o resources dentro de la carpeta de diseño, compárala para detectar ajustes locales antes de integrar. No ejecutes el prompt anterior.

1. Revisa el código de `acceso/instalar.mjs` y ejecuta la comprobación desde la raíz de Laravel.

   ```sh
   node docs/dominicanfit/diseno/futuristic-fitness/acceso/instalar.mjs
   ```

2. Si el informe está limpio, ejecuta la copia de los archivos faltantes.

   ```sh
   node docs/dominicanfit/diseno/futuristic-fitness/acceso/instalar.mjs --aplicar
   ```

3. Si hay diferencias, revisa los archivos uno por uno. Conserva las personalizaciones del proyecto, incluido el logo y la fuente locales. Copia manualmente solo los archivos ausentes del listado de INTEGRAR.md y fusiona los cambios necesarios en los destinos reales, sin reemplazos masivos. No sigas enlaces simbólicos para escribir fuera del proyecto. No borres las referencias anteriores.
4. Integra el CSS una sola vez en el punto de entrada que cargan ambas vistas. Si es `resources/css/app.css`, agrega `@import './df-acceso-ff.css';` junto a las demás importaciones, antes de las reglas. Si hay entradas distintas, respeta la organización de Vite y evita cargas duplicadas. Comprueba que el escaneo de estilos no incorpore las referencias de docs de forma accidental.
5. Integra los componentes en los formularios reales según la guía. Verifica la URL de inicio, las rutas de login, registro y privacidad, y la carga del WebP, SVG y WOFF2. Si el proyecto se sirve desde una subcarpeta, adapta la URL de la fuente al montaje real. Ningún recurso en ejecución debe depender de una ruta de docs ni del sitio de demostración.

La copia solo prepara los recursos. Continúa con la integración, pruebas y verificación visual de ambas pantallas.

### Referencias visuales opcionales

- Inicio de sesión en https://dominicanfit-portada-ff06.mildwood16.chatgpt.site/acceso/
- Crear cuenta en https://dominicanfit-portada-ff06.mildwood16.chatgpt.site/crear-cuenta/

Estas vistas privadas son maquetas de solo lectura. No copies valores de muestra, controles de demostración, atributos readonly, scripts de simulación ni enlaces privados al repositorio. La captura original de registro termina en «Nombre para mostrar». Conserva TODOS los campos y validaciones que aparezcan a continuación en el proyecto real. No deduzcas que los campos ausentes de una imagen deben eliminarse, agregarse o volverse obligatorios.

Usa el componente de referencia como envoltura para los formularios actuales cuando sea compatible. Si Livewire requiere un elemento raíz, conserva esa raíz y los atributos del componente. Reutiliza las rutas, slots y layouts actuales. Adapta las clases al DOM resultante. Evita dos formularios, botones de envío o cargas de Alpine o Livewire para la misma acción.

## 3. Dirección visual obligatoria

- Fondo #0A0F1B, campos #151C2B, texto #F8FAFF, ayudas #ACB4C8, enlaces y foco #B399FF. Una única acción principal lima #CEFA1A con texto oscuro. Conservar el logotipo oficial, la palabra Fit en lima y Manrope local.
- Cabecera compacta con marca y «Volver al inicio». Evita la franja vacía de las capturas y los recuadros anidados. El fondo cubre toda la pantalla. Usa clases acotadas a .dfa para que la portada, privacidad, recuperación y vistas autenticadas conserven sus estilos.
- En escritorio, dos columnas con atletas de malla lavanda a la izquierda y un formulario de ancho legible a la derecha. Al desplazarse por el registro, la imagen permanece en su columna. Sin barras de scroll interiores.
- En móvil, título corto de dos líneas y retratos a la derecha, con degradado hacia el fondo. Reduce la ilustración u ocúltala en pantallas bajas y con texto ampliado si interfiere con el título o el teclado. El formulario debe seguir operativo sin imagen. Reserva dimensiones para evitar saltos de contenido.
- Etiquetas permanentes, texto de entrada de 16 px o más, controles de 48 px como mínimo y botón principal de al menos 56 px. Mantén contraste, áreas seguras, foco visible y movimiento reducido. Aplica los estados de autofill al campo interior para que el texto siga siendo legible y no queden zonas claras dentro de los campos oscuros. Conserva la compatibilidad con el gestor de contraseñas y el pegado.
- Reutiliza el control existente de mostrar y ocultar contraseña. Si falta, implementa uno por campo con botón type="button", icono accesible y estado anunciado. Usar el mismo input sin duplicar ni guardar el valor en otro estado. No envíes el formulario al revelar una contraseña.

## 4. Inicio de sesión

Mantén el título «Inicia sesión», el texto «Accede a tus rutinas y revisa tu progreso», correo electrónico, contraseña, Recordarme, recuperación si está habilitada, Iniciar sesión y acceso a Crear cuenta si existe la ruta. Añade el enlace al aviso «Tus datos son confidenciales» si existe la página de privacidad. No enlaces rutas ausentes.

Mantén los valores reales de name, id, wire:model, wire:submit, autocomplete y las condiciones de estado. Preserva mensajes del servidor, protección de intentos, sesión, CSRF, redirección prevista y doble factor si existe. No alteres la forma de identificar al usuario. Conserva los mensajes genéricos de error vigentes y evita revelar si una cuenta existe.

## 5. Crear cuenta

Usa «Crea tu cuenta» y «Completa tus datos y prepara tu perfil». Mantén un flujo continuo si así funciona el proyecto actual. Agrupa Datos de acceso y Datos de tu perfil con subtítulos lavanda, campos apilados y un divisor sutil.

Conserva nombre completo, nombre de usuario, correo, contraseña, confirmación, nombre para mostrar y el resto del inventario real. Mantén sin cambios las distinciones entre usuario, nombre completo y nombre de la ficha, su normalización, las unidades y todos los valores predeterminados. No introduzcas un asistente por pasos ni cambies la persistencia.

Respeta los controles de consentimiento y términos vigentes. Coloca el enlace de privacidad cerca de Crear cuenta sin duplicar el actual. Consultar el aviso no representa consentimiento. Evita perder el borrador al consultarlo. Mantén «¿Ya tienes cuenta? Inicia sesión» y la política actual si el registro está cerrado.

## 6. Aceptación y entrega

1. Comprueba los casos con sesión y sin sesión, login correcto y fallido, Recordarme, recuperación, registro habilitado y deshabilitado, errores por campo, contraseña y confirmación, envío doble, creación de ficha y redirección. Conserva la política actual de validación. Usa datos sintéticos solo en una base de pruebas aislada. No envíes correos reales.
2. Verifica el orden de Tab, el foco en errores, el botón de mostrar contraseña, el gestor de contraseñas, autofill, teclado virtual y la posibilidad de llegar al último campo. Comprueba la superposición de extensiones del navegador con el botón del ojo.
3. Compara antes y después en 360 × 800, 390 × 844, 768 × 1024 y 1363 × 936. Revisa texto al 200 %, errores visibles y formularios completos, incluidos los datos de perfil. Mide dimensiones efectivas, colores, contraste y desbordamiento. Capturas sin datos personales ni claves. Si falta navegador o dispositivo, indica qué pruebas visuales quedan pendientes.
4. Verifica que la portada, FAQ, privacidad, recuperación y navegación interna siguen funcionando. Ejecuta las pruebas pertinentes y php artisan test si la conexión efectiva está aislada, Pint en modo de comprobación, npm run build y git diff --check. Corrige regresiones del alcance y repite las pruebas afectadas.
5. Actualiza TASKS.md e inventario con lo realizado, archivos, evidencias, límites y reversión selectiva. No ejecutes migraciones, restauraciones de Git, commit, push ni despliegue. Entrega una sugerencia de commit. Implementa ambas pantallas sin detenerte en el plan.

# FF-06.1 · Refactorizar únicamente la portada pública de DominicanFit

Implementa esta fase en la raíz real del proyecto Laravel. Adapta el código actual a la referencia visual del paquete. Entrega los cambios y sus pruebas en esta misma ejecución. Limita el alcance a la portada pública de /. Mantén intactas las pantallas de autenticación y el área privada.

## 1. Proteger el trabajo anterior

Lee los AGENTS.md aplicables, TASKS.md, DESIGN-SYSTEM.md y SDD-UI-REDESIGN.md. Revisa git status --short, git diff, git diff --cached y los archivos nuevos. El estado local previo a esta tarea, incluidos los cambios de Vibe Coding, es la referencia funcional. Revisa la ruta /, su controlador, layouts, componentes y pruebas. Busca inicio.blade.php en resources/views/dominicanfit/publico, df-publico.css, marca, figuras, grafico y PreguntasPublicas. Verifica sus nombres reales y todos sus consumidores.

Antes de editar, guarda fuera del repositorio una copia privada de cada archivo que modificarás, incluidos los nuevos aún sin seguimiento, con rutas relativas y hashes comprobados. Excluye secretos. Crea en la documentación de la portada un inventario funcional previo con enlaces, estados, SEO, preguntas, comportamientos, recursos y pruebas. Si hay navegador, captura el antes. No sustituyas archivos completos con versiones antiguas o con el paquete de referencia. Conserva cada función que exista en el proyecto aunque no figure en el SDD.

## 2. Refactorización obligatoria de diseño

Usa el paquete FF-06.1 como referencia de composición, contenido y arte. La vista privada es https://dominicanfit-portada-ff06.mildwood16.chatgpt.site y los archivos locales permiten trabajar sin acceder a ella. Adapta el fragmento Blade al layout real, evita duplicar la navegación, el logo y las preguntas. Importa el CSS acotado desde la entrada Vite existente. Reutiliza Manrope local y los tokens del proyecto. El único recurso gráfico nuevo es atleta.webp. El CSS de la portada no debe cambiar login, registro, recuperación, Hoy, Rutinas, Progreso ni Dieta.

- Fondo #0A0F1B, superficies #151C2B, texto #F8FAFF, secundario #ACB4C8, lavanda #B399FF para selección, enlaces y foco, lima #CEFA1A con texto #0A0F1B para la acción principal. Conservar colores de marca. Una sola acción dominante.
- Cabecera con marca DominicanFit, Inicio, Cómo funciona, Preguntas frecuentes y acceso. En móvil usar menú plegable inicialmente cerrado, con aria-expanded, Escape y retorno del foco.
- Hero con el titular «Tu cuerpo, tu progreso.» en dos líneas. Destacar «tu progreso.» en lavanda. Mantenerlo como texto HTML. Usar «Organiza tus rutinas, disfruta un menú con sabor dominicano y sigue tu progreso en un solo lugar». En escritorio, texto a la izquierda y atleta de malla lavanda a la derecha, integrado al fondo. En móvil, figura arriba y mensaje y CTA visibles sin desplazar a tamaño de texto normal. No tapar el rostro ni cortar el texto. Reservar dimensiones de imagen, usar WebP local sin carga diferida en la imagen principal y alt vacío si es decorativa.
- Invitado con registro disponible, «Crear mi cuenta» hacia la ruta real de registro e «Iniciar sesión» en cabecera. Registro deshabilitado, ofrecer acceso sin enlace roto. Usuario autenticado, conservar «Ir a mi panel» o su equivalente al destino actual. Usar rutas Laravel y comprobaciones de sesión reales. Preservar enlaces adicionales existentes y cualquier parámetro de retorno.
- «Ver cómo funciona» lleva a una demostración interactiva. Tres controles con icono y texto, Rutinas, Alimentación y Progreso. Mostrar una sección a la vez y mantener estado accesible. En Rutinas permitir explorar una semana de ejemplo con sesión y descanso. En Alimentación mostrar un menú dominicano de ejemplo con Día 3. En Progreso mostrar registros comparables con fecha, porcentaje y método. Distinguir todos los ejemplos de datos reales. No realizar consultas a información privada ni escrituras desde la demostración.
- Mantener el componente Livewire de preguntas, su contenido y acciones. Incorporar las dos preguntas de rutinas y dieta de la referencia si faltan. Conservar consultas sobre unidades, perfil, máquina y comparación de métodos. Pie con marca, enlaces actuales y volver al inicio.
- Evitar tarjetas anidadas, promesas de resultados, valoraciones inventadas, precios o afirmaciones de gratuidad. Respetar movimiento reducido, texto ampliado y navegación por teclado. Controles táctiles de 48 px y CTA de 56 px como mínimo.

## 3. Compatibilidad y pruebas

Conservar Blade, Livewire, Flux, Tailwind y Vite instalados. Usar Alpine solo si ya está disponible para estado efímero local o adaptar el ejemplo a Livewire. No añadir librerías ni segundo estado de aplicación. Mantener un H1, idioma es-DO, título, descripción, canonical, Open Graph, metadatos sociales, datos estructurados y favicon vigentes. Las URL de SEO deben corresponder al dominio real, nunca a la referencia privada. Si falta una imagen social válida, documentar el pendiente. Conservar rendimiento y accesibilidad.

Prueba con cuentas sintéticas y conexión de pruebas aislada antes de escribir. Añade regresiones para visitante, sesión iniciada, registro deshabilitado, preguntas, enlaces, demostración y ausencia de efectos en login y registro. Compara el inventario antes y después, corrige regresiones y documenta las decisiones.

Verifica 360 × 800, 390 × 844, 768 × 1024, 1363 × 936 y 1440 × 1000. Comprueba menú cerrado y abierto, navegación, 7 días de ejemplo, 3 secciones, FAQ, foco, teclado, texto al 200 %, ausencia de desbordamiento y legibilidad sobre la imagen. Mide getBoundingClientRect(), getComputedStyle(), scrollWidth y clientWidth. Entrega capturas comparables y diferencia emulación de dispositivo físico. Si falta navegador, registra la validación visual pendiente.

Ejecuta php artisan test con aislamiento confirmado, Pint --test para PHP afectado, npm run build y git diff --check. Revisa el diff contra los cambios iniciales. Actualiza TASKS.md y el inventario de la portada. Informa archivos, pruebas, pendientes, ubicación del respaldo y cómo revertir solo esta fase. Sugiere un mensaje de commit.

No ejecutes migraciones, reset, restore, checkout destructivo, clean, stash, commit, push ni despliegue. No inicies FF-06.2. Procede con la implementación completa de FF-06.1.

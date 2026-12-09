# DominicanFit · Especificación del MVP

**Versión 1.1 · 8 de diciembre de 2026**  
**Módulos** · Mi perfil y Mi composición corporal  
**Destino** · Laravel Framework 12.76.0, PHP 8.2.12, MySQL, Blade, Livewire y Tailwind CSS

## 1. Qué debe conseguir la primera entrega

Como usuario quiero registrar el porcentaje de grasa que me dio la máquina del gimnasio o estimarlo introduciendo mi peso. Al abrir el resumen quiero ver mi último resultado, su procedencia y cómo cambia frente a mis registros anteriores del mismo método.

La [referencia interactiva](referencia/interfaz.html) reproduce el diseño de la versión 3 de [DominicanFit](https://dominicanfit-progreso.mildwood16.chatgpt.site), revisión `eb8c0e0`. Funciona sin iniciar sesión ni conectarse al sitio. Usa el 8 de diciembre de 2026 como fecha de prueba y descarta los cambios al recargar. **Usar datos ficticios.** El enlace publicado es privado y puede cambiar con futuras versiones.

**Regla de implementación.** La referencia local define la apariencia, las etiquetas y las interacciones. Este documento define las reglas, el aislamiento entre usuarios y la persistencia real. Si hay una diferencia, aplicar las reglas de este documento y registrar la decisión. El [plan](PLAN.md) ordena la implementación y contiene instrucciones para Codex.

## 2. Decisiones y alcance

| Decisión | Criterio |
|---|---|
| Tecnologías elegidas por el propietario | Laravel 12.76.0, PHP 8.2.12, Blade, Livewire, Tailwind CSS y MySQL. Comprobar versiones efectivas y archivos de bloqueo antes de tocar dependencias. |
| Interactividad obligatoria | Livewire gestiona formularios, estados, diálogos, filtros, gráfico, calendario e historial. Blade genera el HTML y el SVG. Tailwind define los estilos y Vite los compila. |
| Versión de Livewire | Verificar la versión instalada con `composer show livewire/livewire`. Si falta, resolver una compatible con el proyecto y documentarla. El propietario no ha fijado una versión mayor. |
| Identidad | Reutilizar el usuario autenticado de Laravel. Una ficha por cuenta. El perfil complementa la cuenta y se puede editar. |
| Localización | Español dominicano, zona America/Santo_Domingo, libras y pies más pulgadas por defecto. Permitir kg y cm. |
| Fuera de alcance | Dietas, rutinas, predicciones, objetivos, fotografías personales, conexión directa a máquinas y migración automática del sitio privado. |

La referencia está compilada desde una interfaz React/TypeScript y usa una simulación en memoria. En Laravel se aprovechan las imágenes, la fuente, el diseño, los estados y los casos de prueba. Los componentes React no son plantillas Blade. El JavaScript compilado de la referencia no se debe instalar ni cargar en producción.

## 3. Pantallas y criterios funcionales

Las rutas con ancla abren escenarios de prueba. Si el lector Markdown bloquea HTML, abrir el archivo directamente en Chrome o Edge y añadir el ancla al final de la dirección.

| ID y referencia | Acción del usuario | Resultado verificable |
|---|---|---|
| UI-01 · [Resumen](referencia/interfaz.html#resumen) | Abrir sin ficha | Ver “Datos de ejemplo”, grasa corporal, evolución, calendario y las cinco últimas mediciones. Los ejemplos nunca se escriben en MySQL. |
| UI-02 · [Perfil](referencia/interfaz.html#perfil) | Crear o editar mi ficha | Ver nombre, tarjetas Hombre y Mujer, fecha de nacimiento, unidad de peso, pies y pulgadas. Guardar solo el nombre permite usar el gimnasio. Quitar selección restaura las iniciales. |
| UI-03 · [Máquina](referencia/interfaz.html#maquina) | Introducir fecha y 23,4 | Guardar 23.4 %, sin exigir peso, sexo, edad ni estatura. Mostrar el método y la fecha correcta. |
| UI-04 · [Por peso](referencia/interfaz.html#peso) | Escribir 180 lb con la ficha de prueba | Mostrar 25.0 % estimado para 175 cm, sexo masculino y 40 años. El servidor recalcula al guardar. Si la ficha está incompleta, ofrecer completarla y retomar el registro. |
| UI-05 · [Calendario](referencia/interfaz.html#calendario) | Cambiar de mes y pulsar una fecha | Día vacío abre alta en esa fecha. Un registro abre detalle. Dos registros permiten elegir. Desactivar fechas futuras. Semana de lunes a domingo. |
| UI-06 · [Historial](referencia/interfaz.html#historial) | Filtrar por método y abrir una fila | Ver las mediciones más recientes primero. La demostración es de solo lectura. En la cuenta real se puede editar y eliminar con confirmación. |
| UI-07 · [Sin mediciones](referencia/interfaz.html#vacio) | Guardar la primera ficha o eliminar el último registro | Mostrar estado vacío con acción para registrar. No volver a llenar el historial con ejemplos. |

### Comportamiento común

- **RF-01.** «Nueva medición» sin ficha abre primero el perfil y continúa con el formulario. En móvil, el botón + conserva el nombre accesible. El nombre de la ficha tiene de 1 a 55 caracteres tras recortar espacios.
- **RF-02.** La ficha se abre en pies y pulgadas. La unidad de peso empieza en lb y se respeta la preferencia guardada. Al abrir una medición anterior se conserva su unidad original.
- **RF-03.** La fecha local se propone por defecto. Admitir fechas reales desde 1900-01-01 hasta hoy. El mismo día permite una lectura de gimnasio y una estimación. Un segundo registro del mismo método ofrece editar el existente. Proteger también ante solicitudes simultáneas.
- **RF-04.** Ordenar una única línea temporal por fecha descendente, actualización descendente e ID para desempatar. El resumen usa el registro más reciente sin importar el método. La variación se calcula con la medición anterior disponible, también sin importar el método y aunque esté fuera del período visible. Mostrar “Primer registro” si falta comparación. Cada fila conserva una etiqueta visible que indica `Máquina` o `Estimación por peso`.
- **RF-05.** El gráfico muestra una única serie combinada con todas las mediciones. Ofrece 1M, 3M, 6M y 1A, equivalentes a 30, 90, 180 y 365 días incluyendo hoy. Orden cronológico ascendente. Un punto se dibuja como punto, con color o distintivo accesible según el método y leyenda textual. No interpolar mediciones inexistentes ni separar la serie por método. Al enfocar un punto mostrar fecha, valor y procedencia. Al pulsarlo, abrir el detalle.
- **RF-06.** Antes de eliminar, mostrar porcentaje y fecha. Cancelar conserva los datos. Tras guardar, editar o eliminar, actualizar resumen, gráfico, calendario e historial. Evitar doble envío y mantener el formulario abierto ante errores.
- **RF-07.** El historial mantiene los resultados ya calculados al editar el perfil. Si se modifica una estimación individual, indicar que se recalculará con la ficha vigente y conservar su nueva instantánea. En la creación y edición de una medición por peso, el formulario muestra el porcentaje estimado, la fórmula de Deurenberg utilizada, su versión y los datos principales empleados.
- **RF-08.** Ante fallo de red o sesión, mostrar error y acción de recuperación. No presentar ejemplos como sustituto de datos que no se pudieron consultar.

## 4. Guía de fidelidad visual

| Pieza | Regla verificable |
|---|---|
| Identidad | Manrope local, pesos 500–800. Marca con “Fit” violeta. Iconos lineales Lucide o equivalentes. Mantener las ilustraciones tridimensionales lavanda. |
| Superficies | Fondo #F6F7FB, panel blanco, título #191A30, texto secundario #6E7287, borde #E7E8F0, acción #6941E7. |
| Escritorio | Contenedor centrado de 1184 px como máximo, ancho habitual 91 %. Cabecera blanca de 80 px. Dos columnas 35/65 con separación de 22 px. Indicador y calendario a la izquierda. Evolución y registros a la derecha. |
| Tarjetas | Radio 22 px y relleno habitual de 26 px. Indicador sobre degradado lavanda con torso a la derecha. El porcentaje y su unidad deben leerse sin interferencia de la figura. |
| Gráfico | Línea violeta #7752F4 para gimnasio y turquesa #14B4A2 para peso. Área semitransparente, puntos interactivos y cuadrícula tenue. Etiquetar siempre el método. |
| Perfil | Diálogo de hasta 528 px. Dos tarjetas ilustradas, borde y marca de selección. Avatar en la cabecera. Mostrar iniciales sin selección. |
| Móvil | Hasta 740 px, una columna, navegación inferior y orden de UI-01. Debajo de 521 px, botón + compacto. Historial en filas adaptadas, sin desplazamiento horizontal. |
| Accesibilidad | Etiquetas persistentes, foco visible, controles de teclado, cierre con Escape, retorno del foco, errores anunciados y texto además de color. |

Usar [el tema propuesto](diseno/tema.css) y [la guía de recursos](diseno/README.md). La referencia no depende de un CDN. Para comparar, fijar reloj, datos, navegador, escala y dimensiones iguales. Revisar a 390 × 844, 768 × 1024 y 1440 × 1000. Comparar posición, tipografía, recorte de ilustraciones, espacios y estados. No aceptar superposiciones ni texto truncado. Registrar las diferencias aprobadas.

## 5. Regla de cálculo

El dato principal es el **porcentaje de grasa corporal**. El IMC únicamente interviene en la estimación. El resultado es orientativo y puede diferir varios puntos de una medición individual. No emitir diagnósticos.

1. Normalizar coma o punto decimal. Gimnasio admite 0.1–99.9 con un decimal como máximo. Peso admite hasta dos decimales. Validar otra vez en PHP.
2. Convertir la estatura a cm mediante `(pies × 12 + pulgadas) × 2.54`. Pies enteros, pulgadas de 0 a menos de 12. Conservar cm con dos decimales. Si la estatura ya estaba guardada y solo cambió la presentación de unidades, preservar el valor canónico. No redondear dos veces.
3. Usar el peso en kg o convertir `lb × 0.45359237`. Calcular la edad cumplida en la fecha de la medición. Calcular `IMC = kg / (cm / 100)²`.
4. Aplicar Deurenberg para adultos. `grasa = 1.20 × IMC + 0.23 × edad − 10.8 × S − 5.4`, con S = 1 para Hombre y 0 para Mujer. Ausencia de selección impide estimar. Redondear el resultado a un decimal, con mitades hacia arriba.
5. Límites de producto del MVP. Estatura de 100 a 250 cm. Si se informa nacimiento, validar de 18 a 120 años al guardar ficha. Para estimar, de 18 a 83 años el día de medición, 20–400 kg, IMC entre 13.9 y 40.9 y porcentaje final mayor de 0 y menor de 100. Fuera de esos límites, explicar el motivo y ofrecer registro de máquina. Estos límites no constituyen una clasificación clínica.

Livewire solicita la vista previa en el servidor al cambiar peso, unidad o fecha. Usar el mismo servicio PHP en la vista previa y al guardar. Si el método es por peso, descartar cualquier porcentaje calculado enviado por el cliente. Ver [casos de prueba](pruebas/casos.json).

## 6. Diseño técnico propuesto

### Modelo MySQL

Reutilizar `users` y su clave primaria real. Aplicar migraciones incrementales. La tabla de cuentas y la ficha son distintas para poder identificar el primer acceso.

| Tabla | Columnas sugeridas | Restricciones |
|---|---|---|
| `profiles` | id, user_id, display_name VARCHAR(55), birth_date DATE NULL, sex CHAR(1) NULL, height_cm DECIMAL(5,2) NULL, weight_unit CHAR(2) DEFAULT 'lb', timestamps | user_id único y FK a users. Sexo M/F o NULL. Unidad lb/kg. |
| `body_fat_measurements` | id, user_id, measured_on DATE, method VARCHAR(10), fat_percent DECIMAL(4,1), weight_value DECIMAL(6,2) NULL, weight_unit CHAR(2) NULL, calculation_snapshot JSON NULL, timestamps | FK a users. Único por (user_id, measured_on, method). Índice (user_id, method, measured_on). |

Para `gym`, peso, unidad e instantánea quedan nulos. Para `weight`, guardar peso original, unidad e instantánea con altura en cm, edad utilizada, sexo y versión de fórmula, por ejemplo `deurenberg-1991-v1`. No duplicar la fecha de nacimiento en cada medición.

### Arquitectura de interacción con Livewire

La lógica de interacción de DominicanFit se implementa en componentes Livewire. No crear controladores de interfaz en JavaScript puro, llamadas manuales con fetch, un segundo estado en el navegador ni una API REST para comunicar estos componentes. Livewire utiliza su propio código de cliente. El script de Node incluido en el paquete solo extrae recursos durante el desarrollo.

| Componente Livewire sugerido | Pantallas | Estado y acciones |
|---|---|---|
| `ProfileEditor` | UI-02 | Abrir y cerrar ficha, seleccionar o quitar avatar, alternar unidades, validar y guardar la ficha del usuario autenticado. |
| `MeasurementEditor` | UI-03 y UI-04 | Seleccionar método, cambiar fecha, previsualizar la estimación, validar y guardar. Si faltan datos, abrir la ficha y reanudar la medición. |
| `BodyComposition` | UI-01 y UI-07 | Mostrar resumen y últimos registros. Manejar período y renderizar el SVG combinado con Blade usando la serie calculada en PHP. |
| `MeasurementCalendar` | UI-05 y calendario compacto | Cambiar mes, volver a hoy y abrir la medición o la lista del día. |
| `MeasurementHistory` | UI-06 | Filtrar resultados, consultar el detalle, abrir edición y confirmar la eliminación. |

Los nombres son sugerencias. Dividir el marcado reutilizable en componentes Blade de presentación. Mantener un solo responsable del estado de cada diálogo. Los modelos `Profile` y `BodyFatMeasurement` se relacionan con `User` mediante `hasOne` y `hasMany`. Extraer las conversiones y los cálculos a servicios PHP independientes.

### Navegación, validación y actualización

- Utilizar páginas protegidas por `auth` para `/resumen`, `/calendario` y `/historial`. Los formularios y diálogos ejecutan acciones Livewire. No se requieren rutas CRUD adicionales para el MVP.
- Enlazar campos con `wire:model` y enviar mediante `wire:submit`. Usar actualización en vivo con una pausa breve solo donde aporte valor, como el peso de la vista previa. El cambio de fecha, unidad o método invalida el cálculo anterior. No mostrar estimaciones parciales si faltan datos. Para el método por peso, presentar también la ecuación legible y el snapshot de datos usados, tanto al crear como al editar.
- Usar `wire:click` para selección y navegación local. Mantener claves estables con `wire:key` en fechas y registros repetidos. En el gráfico, combinar etiquetas SVG y foco accesible con acciones Livewire para abrir el detalle.
- Tras confirmar la escritura, actualizar los componentes visibles a través del estado del padre o de eventos Livewire. La ficha actualiza el avatar. Una medición guardada o eliminada actualiza resumen, serie, calendario e historial sin recargar toda la página.
- Aplicar validación en el componente o en un objeto de formulario Livewire. Mostrar los errores junto al campo, conservar entradas válidas y activar indicadores de carga en la acción correspondiente. Proteger los envíos repetidos también con el índice único de MySQL.
- Tratar las propiedades públicas, identificadores y parámetros de acciones como entradas del cliente. Resolver registros desde la cuenta autenticada y comprobar autorización en cada lectura, edición y eliminación mediante Policies. Ignorar cualquier propietario o resultado estimado enviado por el cliente. Mantener CSRF y la sesión web de Laravel. No exponer datos personales en registros de depuración ni en cachés públicas.

Ver [guía de implementación y pruebas Livewire](LIVEWIRE.md).

## 7. Criterio de entrega

- [ ] Las interacciones de UI-01 a UI-07 usan Livewire. La referencia HTML y sus dependencias permanecen fuera del código ejecutable de producción.
- [ ] Se ejecutan las pruebas de componentes y navegador definidas en [LIVEWIRE.md](LIVEWIRE.md).

- [ ] Las siete escenas se reproducen con datos de prueba. El contenido real se conserva al cerrar sesión y volver a entrar.
- [ ] Se ejecutan los casos de cálculo y las pruebas de aislamiento entre dos usuarios en una base MySQL de pruebas.
- [ ] El mismo día permite dos métodos. Un duplicado no sobrescribe silenciosamente el registro anterior.
- [ ] El historial, la gráfica y el calendario reflejan la misma línea temporal, fechas y etiquetas de método tras una edición o eliminación.
- [ ] La versión móvil permite completar ambas altas y cerrar los diálogos sin solapamientos.
- [ ] Se documentan pruebas ejecutadas, diferencias visuales y verificaciones pendientes.

## Referencias técnicas

- [Documentación oficial de Livewire](https://livewire.laravel.com/docs). Usar la documentación correspondiente a la versión resuelta por Composer.

- [Laravel Framework v12.76.0](https://github.com/laravel/framework/releases/tag/v12.76.0) y [compatibilidad de Laravel 12](https://laravel.com/docs/12.x/releases).
- [Vite en Laravel](https://laravel.com/docs/12.x/vite) y [guía oficial de Tailwind para Laravel](https://tailwindcss.com/docs/installation/framework-guides/laravel/vite).
- [Deurenberg, Weststrate y Seidell, 1991](https://pubmed.ncbi.nlm.nih.gov/2043597/). Ver ecuación de adultos y error estándar de estimación.

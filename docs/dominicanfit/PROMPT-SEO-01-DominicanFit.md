# DominicanFit · SEO 01 · Portada y guías públicas de fitness

Actúa como desarrollador sénior de Laravel, especialista en SEO técnico y editor de contenidos en español dominicano. Trabaja en el repositorio de DominicanFit. Implementa y prueba los cambios en el entorno de desarrollo. No despliegues en producción, envíes solicitudes de indexación ni modifiques cuentas externas.

**Objetivo.** Que una persona que busca cómo rebajar, ganar músculo, entrenar en casa o dormir mejor pueda encontrar una respuesta útil, leerla completa sin registrarse y descubrir qué puede hacer con DominicanFit. Mide por separado descubrimiento, clics orgánicos y registros. Evita promesas de posiciones o plazos.

## 1. Comprueba el punto de partida

- Lee las instrucciones del repositorio y revisa la documentación, las versiones instaladas, las rutas, los middleware, los layouts públicos y privados, Blade, Livewire, Tailwind, Vite, la suite de pruebas y la configuración de URL. El stack esperado es Laravel 12, Livewire, Tailwind y MySQL. Adáptate a lo instalado.
- Inspecciona como visitante el HTML inicial, los encabezados HTTP, los enlaces, las redirecciones, las etiquetas SEO, el sitemap y robots.txt. Distingue lo observado localmente de lo comprobado en producción. Comprueba si Apache sirve archivos estáticos que tienen prioridad sobre rutas de Laravel.
- La portada pública observada el 24 de diciembre de 2026 usa «Tu cuerpo, tu progreso.» como H1 y «Tu cuerpo, tu progreso · DominicanFit» como título. Ofrece una demostración con pestañas de rutinas, alimentación y progreso, secciones de ejercicios, alimentación y sueño, preguntas frecuentes, registro y acceso. Confirma qué sigue vigente. Conserva la identidad visual, los anclajes existentes, los flujos de autenticación y la experiencia móvil.
- Haz un inventario de páginas por intención. Si ya hay una URL pública útil para el mismo tema, mejórala y conserva su dirección. Evita páginas separadas para variantes ortográficas, sinónimos o ciudades. Si una URL cambia necesariamente, implementa una redirección permanente directa a su equivalente y actualiza los enlaces.
- Resume los hallazgos y continúa con la implementación. No sobrescribas cambios ajenos ni expongas secretos o datos de usuarios.

## 2. Mejora la portada y crea un índice de guías

| Elemento | Portada / | Índice /guias |
|---|---|---|
| Title | Rutinas de ejercicio y alimentación dominicana \| DominicanFit | Guías de ejercicio, alimentación y descanso \| DominicanFit |
| H1 | Rutinas de ejercicio y alimentación para tus metas | Guías de fitness para empezar y progresar |
| Meta description | Organiza tus rutinas, explora menús con alimentos dominicanos y compara tus avances. Descubre cómo entrenar, comer mejor y cuidar tu descanso. | Elige una guía para bajar de peso, ganar músculo, entrenar en casa o dormir mejor. Encuentra ejemplos prácticos con alimentos dominicanos. |
| Contenido | Mantén «Tu cuerpo, tu progreso.» como lema visible. Conserva la demostración y el acceso a la cuenta. | Agrupa por objetivo. Muestra el título, el beneficio concreto y un enlace HTML por guía publicada. |

En la portada añade «Guías» a la navegación y un H2 «¿Qué quieres lograr?» con accesos a bajar de peso, ganar músculo, entrenar en casa y dormir mejor. Convierte cada pilar existente en un punto de entrada a las guías pertinentes. Conserva «Crear mi cuenta» como acción principal del producto. Si faltan guías publicadas, oculta sus enlaces y adapta el texto a lo disponible. No publiques un índice vacío.

## 3. Usa estas señales de búsqueda para priorizar

Se consultó [Google Trends para República Dominicana](https://trends.google.com/trends/explore?date=today%2012-m&geo=DO&q=bajar%20de%20peso,rebajar,masa%20muscular,dormir%20mejor,ejercicios%20en%20casa&hl=es) el 24 de diciembre de 2026. Filtros de búsqueda web, todas las categorías y últimos 12 meses. El enlace es dinámico. En la misma comparación, los índices medios de interés fueron 70 para «bajar de peso», 43 para «rebajar», 39 para «masa muscular», 3 para «dormir mejor» y 2 para «ejercicios en casa».

Las fichas siguientes indican la posición dentro de la lista de consultas relacionadas de cada término. Los índices de cada lista tienen su propia escala. El crecimiento porcentual pertenece a la vista «En ascenso». No sumes estos datos ni los conviertas en búsquedas mensuales. El orden de las fichas refleja demanda observada, utilidad del producto y posibilidades de aportar ejemplos locales. No publiques estas notas de investigación en las páginas.

### 01 · Cómo bajar de peso

- **Señal local.** «Cómo bajar de peso» y «cómo rebajar» ocuparon el primer puesto en sus respectivas listas principales.
- **URL** `/guias/como-bajar-de-peso`
- **Clave principal** — cómo bajar de peso. **Variantes** — cómo rebajar, perder peso, cómo empezar a rebajar.
- **Title** — Cómo bajar de peso con hábitos sostenibles | DominicanFit
- **H1** — Cómo bajar de peso sin dejar de comer lo que te gusta
- **Meta description** — ¿Quieres rebajar y no sabes por dónde empezar? Organiza tus comidas, elige una actividad para tu semana y aprende a comparar tus avances.
- **H2** — ¿Por dónde empiezo si quiero rebajar? · Cómo organizar un plato dominicano · Qué actividad cabe en tu semana · Cómo comparar tus mediciones.
- **Aporte propio** — Muestra una semana de ejemplo con decisiones concretas y un registro ficticio de hábitos. Explica la diferencia entre seguir una tendencia y fijarse en una sola medición.
- **Enlaces** — Menú dominicano (02), cintura (06) y rutina en casa (07). **Acción** — Ver cómo registrar mi progreso.

### 02 · Dieta para bajar de peso

- **Señal local.** «Dieta para bajar de peso» fue la segunda consulta principal relacionada con «bajar de peso».
- **URL** `/guias/dieta-dominicana-para-bajar-de-peso`
- **Clave principal** — dieta para bajar de peso. **Variantes** — menú dominicano para rebajar, dieta económica, menú semanal saludable.
- **Title** — Dieta para bajar de peso con comida dominicana | DominicanFit
- **H1** — Menú dominicano de 7 días para bajar de peso
- **Meta description** — Consulta siete días de desayunos, almuerzos y cenas con alimentos dominicanos, una lista de compras y alternativas según tu presupuesto.
- **H2** — Cómo usar este menú de ejemplo · Del día 1 al día 7 · Lista de compras · Qué sustituir si cambia tu presupuesto.
- **Aporte propio** — Entrega las 21 comidas prometidas, con opciones como arroz, habichuelas, pollo, víveres, huevos y ensalada. Reutiliza ingredientes y explica sustituciones. Evita cantidades universales y precios inventados.
- **Enlaces** — Cómo rebajar (01) y entrenamiento en casa (07). **Acción** — Explorar la demostración de alimentación.

### 03 · Cómo aumentar masa muscular

- **Señal local.** «Cómo aumentar masa muscular» y «cómo ganar masa muscular» fueron segunda y tercera en «masa muscular».
- **URL** `/guias/como-aumentar-masa-muscular`
- **Clave principal** — cómo aumentar masa muscular. **Variantes** — cómo ganar masa muscular, ganar músculo, hipertrofia para principiantes.
- **Title** — Cómo aumentar masa muscular paso a paso | DominicanFit
- **H1** — Cómo ganar masa muscular con entrenamiento, comida y descanso
- **Meta description** — Aprende a organizar una semana de fuerza, elegir comidas y llevar un registro de tus ejercicios para saber cuándo ajustar tu rutina.
- **H2** — Cómo empezar a entrenar fuerza · Cómo registrar y ajustar la dificultad · Qué comer durante la semana · Cómo organizar el descanso.
- **Aporte propio** — Compara dos semanas ficticias del mismo ejercicio con peso, repeticiones y percepción del esfuerzo. No atribuyas un cambio de peso a músculo ganado sin evidencia.
- **Enlaces** — Proteínas (04), comidas (05), fuerza (09) y descanso (08). **Acción** — Ver una semana de entrenamiento.

### 04 · Proteína para aumentar masa muscular

- **Señal local.** «Proteína para aumentar masa muscular» encabezó las consultas principales de «masa muscular».
- **URL** `/guias/proteina-para-aumentar-masa-muscular`
- **Clave principal** — proteína para aumentar masa muscular. **Variantes** — alimentos ricos en proteína, proteína para ganar músculo, proteína en polvo o alimentos.
- **Title** — Proteína para aumentar masa muscular | DominicanFit
- **H1** — ¿Qué proteína elegir para aumentar masa muscular?
- **Meta description** — Compara fuentes de proteína como huevos, habichuelas, pollo y yogur. Aprende a leer una etiqueta y a valorar si necesitas un suplemento.
- **H2** — Cómo comparar fuentes de proteína · Qué aporta cada porción · Cómo leer la etiqueta · Cuándo consultar sobre suplementos.
- **Aporte propio** — Tabla de alimentos y porciones con unidad, preparación y referencia verificable por dato. Distingue peso del alimento y gramos de proteína. No recomiendes marcas ni prescribas suplementos.
- **Enlaces** — Ganar músculo (03), comidas (05) y desayunos (10). **Acción** — Comparar ejemplos de comidas.

### 05 · Qué comer para aumentar masa muscular

- **Señal local.** «Qué comer para aumentar masa muscular» apareció en cuarto lugar en «masa muscular».
- **URL** `/guias/que-comer-para-aumentar-masa-muscular`
- **Clave principal** — qué comer para aumentar masa muscular. **Variantes** — comidas para ganar músculo, menú para ganar masa muscular, alimentación para entrenar.
- **Title** — Qué comer para aumentar masa muscular | DominicanFit
- **H1** — Qué comer para ganar músculo con alimentos dominicanos
- **Meta description** — Arma un día de comidas con ingredientes dominicanos. Compara opciones para entrenar por la mañana o por la tarde y prepara tu compra.
- **H2** — Cómo combinar los alimentos · Un día de comidas si entrenas temprano · Alternativas si entrenas por la tarde · Qué comprar y preparar con antelación.
- **Aporte propio** — Dos horarios de ejemplo y una lista de preparación. Centra esta página en las comidas del día completo. Deja la comparación de nutrientes y las recetas de desayuno para sus guías.
- **Enlaces** — Proteínas (04), desayunos (10) y entrenamiento (03). **Acción** — Ver el ejemplo de alimentación.

### 06 · Cómo rebajar la barriga

- **Señal local.** «Cómo rebajar la barriga» ocupó el quinto lugar entre las consultas principales de «rebajar».
- **URL** `/guias/como-rebajar-la-barriga`
- **Clave principal** — cómo rebajar la barriga. **Variantes** — bajar grasa abdominal, reducir cintura, cómo medir la cintura.
- **Title** — Cómo rebajar la barriga y medir tu cintura | DominicanFit
- **H1** — ¿Cómo rebajar la barriga y saber si estás avanzando?
- **Meta description** — Revisa qué se sabe sobre la grasa abdominal, qué pueden hacer los ejercicios de abdomen y cómo comparar tus medidas de cintura.
- **H2** — ¿Se puede elegir dónde perder grasa? · Qué aportan los abdominales · Cómo medir la cintura de forma consistente · Qué cambios observar.
- **Aporte propio** — Ilustra un protocolo de medición respaldado por una fuente sanitaria y una tabla de seguimiento ficticia. Distingue la medición de cintura de una estimación de grasa. Evita promesas de reducción localizada.
- **Enlaces** — Cómo bajar de peso (01) y rutina en casa (07). **Acción** — Conocer el seguimiento de progreso. No prometas que se guarda la cintura si el módulo no lo permite.

### 07 · Ejercicios en casa

- **Señal local.** «Ejercicios para hacer en casa» y «rutina de ejercicios en casa» fueron primera y segunda en «ejercicios en casa». «Mejores ejercicios en casa» también figuró en ascenso (+250 %).
- **URL** `/guias/rutina-de-ejercicios-en-casa`
- **Clave principal** — rutina de ejercicios en casa. **Variantes** — ejercicios para hacer en casa, mejores ejercicios en casa, rutina sin equipo para principiantes.
- **Title** — Rutina de ejercicios en casa sin equipo | DominicanFit
- **H1** — Rutina de 3 días en casa para principiantes sin equipo
- **Meta description** — Sigue una rutina de tres días sin equipo. Consulta los movimientos de cada sesión, cómo hacerlos y qué alternativa elegir si estás empezando.
- **H2** — Qué espacio necesitas · Día 1, día 2 y día 3 · Cómo adaptar cada movimiento · Cómo organizar la siguiente semana.
- **Aporte propio** — Tres sesiones diferenciadas con calentamiento, ejecución, descansos y alternativas de menor dificultad. Usa recursos públicos autorizados. Mantén la rutina accesible sin entrar a la app.
- **Enlaces** — Fuerza con mancuernas (09), hábitos de peso (01) y descanso (08). **Acción** — Ver cómo organizar mis rutinas.

### 08 · Cómo dormir mejor

- **Señal local.** «Qué hacer para dormir mejor» fue tercera entre las principales de «dormir mejor» y primera en ascenso (+100 %).
- **URL** `/guias/como-dormir-mejor`
- **Clave principal** — cómo dormir mejor. **Variantes** — qué hacer para dormir mejor, rutina de sueño, hábitos de descanso.
- **Title** — Cómo dormir mejor y organizar tu descanso | DominicanFit
- **H1** — ¿Qué puedes hacer para dormir mejor esta noche?
- **Meta description** — Organiza una rutina antes de acostarte, lleva un registro de siete noches y descubre qué señales conviene comentar con un profesional.
- **H2** — Qué revisar durante el día · Cómo preparar tu noche · Registro de siete noches · Cuándo buscar ayuda.
- **Aporte propio** — Lista breve de hábitos y plantilla semanal imprimible con horarios y percepción de descanso. Evita diagnósticos y recomendaciones de fármacos o suplementos.
- **Enlaces** — Ganar músculo (03) y rutina en casa (07). **Acción** — Usar el registro de siete noches. Solo enlaza al módulo de descanso si existe una ruta apropiada.

### 09 · Ejercicios de fuerza en casa

- **Señal local.** «Ejercicios de fuerza en casa» apareció en cuarto lugar entre las principales de «ejercicios en casa».
- **URL** `/guias/ejercicios-de-fuerza-en-casa`
- **Clave principal** — ejercicios de fuerza en casa. **Variantes** — rutina con mancuernas en casa, ejercicios con pesas, progresión de cargas.
- **Title** — Ejercicios de fuerza en casa con mancuernas | DominicanFit
- **H1** — Cómo entrenar fuerza en casa con un par de mancuernas
- **Meta description** — Aprende a organizar una sesión de fuerza con mancuernas, revisar tu técnica y anotar repeticiones y cargas en libras o kilogramos.
- **H2** — Cómo elegir una carga inicial · Movimientos para una sesión de cuerpo completo · Qué revisar en la técnica · Cómo progresar con el mismo par de mancuernas.
- **Aporte propio** — Fichas con ejecución, errores frecuentes y una tabla en lb y kg. Evalúa la progresión con equipo disponible. Diferencia esta página de la rutina para principiantes sin equipo.
- **Enlaces** — Rutina sin equipo (07) y ganar músculo (03). **Acción** — Explorar la demostración de rutinas.

### 10 · Desayuno para aumentar masa muscular

- **Señal local.** «Desayuno para aumentar masa muscular» fue segunda en la lista en ascenso de «masa muscular» (+160 %).
- **URL** `/guias/desayunos-para-aumentar-masa-muscular`
- **Clave principal** — desayuno para aumentar masa muscular. **Variantes** — desayunos altos en proteína, desayuno dominicano con proteína, desayuno para ganar músculo.
- **Title** — 5 desayunos para aumentar masa muscular | DominicanFit
- **H1** — Cinco desayunos dominicanos para ganar masa muscular
- **Meta description** — Prepara cinco desayunos con ingredientes como avena, huevos, yogur y plátano. Incluye opciones rápidas y sustituciones para variar la semana.
- **H2** — Cómo armar el desayuno · Cinco recetas paso a paso · Qué puedes preparar la noche anterior · Sustituciones según tu despensa.
- **Aporte propio** — Cinco preparaciones reales con ingredientes, rendimiento, instrucciones y sustituciones. Incluye al menos una opción sin lácteos. No inventes tiempos de preparación ni valores nutricionales.
- **Enlaces** — Comidas del día (05) y proteínas (04). **Acción** — Ver cómo organizar el resto del día.

## 4. Redacta contenido que resuelva cada consulta

- Escribe las diez guías completas como piezas independientes. Empieza con una respuesta directa y un ejemplo práctico antes de promocionar la app. Usa encabezados H2 para las secciones propuestas y H3 para pasos, días o recetas. Ajusta los títulos si cambia lo que realmente entregas. Evita introducciones repetitivas, extensiones arbitrarias y cuotas de palabras clave.
- Usa un español claro para adultos, con vocabulario habitual en República Dominicana. Aprovecha ejemplos locales cuando aporten valor. Permite consultar tablas y recetas en móvil sin perder datos. No cambies las palabras visibles según quién rastree la página.
- Verifica cada afirmación de salud, entrenamiento o nutrición en guías vigentes de organismos sanitarios, asociaciones profesionales o literatura científica pertinente. Vincula cada recomendación importante con su fuente específica. Da preferencia a fuentes dominicanas cuando correspondan. Para datos nutricionales, identifica alimento, porción y método de preparación. No inventes citas, testimonios, experiencias personales, autores ni revisores.
- Muestra autoría verificable, fecha real de publicación y, cuando haya cambios sustanciales, fecha de actualización. Explica cómo se elaboró la guía y qué puede requerir atención profesional. Evita diagnósticos, tratamientos personalizados, restricciones extremas y garantías de resultados. Si falta evidencia o una revisión necesaria, entrega el contenido como borrador fuera del acceso público e identifica la validación pendiente.
- Usa llamadas a la acción descriptivas y enlaces entre guías dentro del texto. Solo enlaza contenido disponible. Si el destino es una pestaña, haz que el enlace abra la demostración correcta y comprueba su funcionamiento al cargar la URL directamente. Si requiere cuenta, indícalo antes del clic. Conserva el enlace al registro sin bloquear la lectura.

## 5. Implementa el SEO en Laravel

1. Reutiliza la arquitectura existente. Si no hay sistema editorial, usa un catálogo versionado con estado, slug, título, H1, descripción, autor, fechas, recursos, fuentes y relaciones, junto con vistas Blade o Markdown saneado. Evita instalar un CMS o crear tablas si no aportan valor. Resuelve las guías por una lista permitida de slugs. Un slug inexistente o no publicado devuelve 404 a visitantes.
2. Entrega contenido, metadatos y enlaces en el HTML inicial servido por Laravel. Usa enlaces reales `<a href="…">` con rutas nombradas. Livewire puede mejorar la interacción. Verifica el título y el contenido al entrar directamente, al navegar con Livewire y al volver atrás. No dependas de un clic, una petición posterior o un fragmento de URL para descubrir la guía.
3. Centraliza los metadatos en el layout público. Genera un solo `<title>`, una metadescripción única, una canónica absoluta limpia en HTTPS y un H1 destacado por página como convención editorial. Evita sufijos de marca duplicados. Usa `lang="es-DO"` y viewport adecuado. No agregues `meta keywords`. Google puede elegir otro título o fragmento. No impongas límites fijos de caracteres como requisito de posicionamiento.
4. Genera URLs desde la configuración confiable del dominio. Unifica host, esquema y barra final sin bucles. Los parámetros de campaña no deben crear variantes canónicas. No apuntes todas las páginas a la portada. Mantén coherencia entre enlaces, sitemap y canónicas.
5. Conserva la vista previa social de DominicanFit y personaliza Open Graph por página con URL e imagen pública válidas. Mantén separadas las imágenes públicas de los recursos privados de rutinas. Incluye dimensiones, formatos eficientes, srcset cuando proceda, alt descriptivo o vacío en decoración y carga diferida fuera del primer pantallazo. Evita retrasar la imagen principal.
6. Agrega migas visibles «Inicio → Guías → Nombre de la guía». Usa JSON-LD de Article y BreadcrumbList donde corresponda, con datos reales que coincidan con la vista. Serializa de forma segura. Omite propiedades no verificadas. No inventes valoraciones ni añadas marcado de preguntas frecuentes para intentar forzar resultados enriquecidos.
7. Genera o actualiza `/sitemap.xml` desde el mismo catálogo. Incluye solo URLs canónicas públicas, indexables, con respuesta 200, incluida la portada. Conserva otras páginas válidas del sitio. Usa `lastmod` solo cuando se conozca la fecha real del último cambio relevante. Añade la ubicación absoluta del sitemap en `/robots.txt` y comprueba que se pueden rastrear las guías y sus recursos.
8. Mantén protegidos panel, perfil, mediciones, historial, planes personales y recursos privados mediante autenticación y autorización. Excluye estas URLs, acceso, registro, recuperación, borradores, API y endpoints de Livewire del sitemap. Usa `noindex` en pantallas públicas de cuenta cuando proceda y permite su rastreo para que Google lo lea. Nunca confíes la privacidad a robots.txt. Evita que datos personales lleguen al HTML público, JSON-LD, URLs, caché compartida o analítica.
9. Revisa el rendimiento en móvil. Busca LCP ≤ 2,5 s, INP ≤ 200 ms y CLS ≤ 0,1 en el percentil 75 de datos de campo. Mide lo disponible y distingue laboratorio de campo. No declares métricas reales si no hay datos suficientes.

## 6. Prueba, entrega y mide

- Agrega pruebas de Laravel para la portada, el índice, las diez fichas en estado publicado de prueba, las rutas desconocidas y los borradores. Verifica como invitado los estados HTTP, el contenido sin JavaScript, un H1 por vista, títulos y descripciones únicos, canónicas, JSON-LD válido y ausencia de bloqueos accidentales.
- Comprueba que cada guía publicada sea alcanzable desde la portada en un máximo de dos clics como objetivo de diseño. Valida que las relaciones, los enlaces del menú, los CTA y las migas funcionen. Comprueba el XML, la exclusión de rutas privadas y borradores, los parámetros de seguimiento y el acceso denegado a datos privados.
- Ejecuta las pruebas existentes y nuevas, así como la compilación de producción de los recursos en local con el gestor del proyecto. Comprueba en móvil y escritorio las pestañas, preguntas frecuentes, acceso y registro. Informa qué se ejecutó, los resultados y cualquier limitación real.
- Entrega el código, las guías, una tabla de URL y estado editorial, archivos modificados, comandos de despliegue y reversión aplicables a este repositorio, así como una lista de verificaciones externas. No marques una página como indexada por el hecho de que responda 200.
- Tras la publicación autorizada, plantea verificar la propiedad en Search Console, enviar el sitemap e inspeccionar la portada, el índice y las primeras guías. Comprueba la canónica elegida por Google, la indexabilidad y el HTML procesado. Solicita indexación de las URLs prioritarias una vez si corresponde. No automatices reenvíos.
- Como primer grupo editorial, prioriza 01, 02 y 03. Después completa los temas de apoyo según la revisión editorial. A los 28 días de cada publicación compara consultas, páginas, impresiones, clics, CTR y posición media filtrando República Dominicana y móvil. Compara períodos equivalentes cuando haya datos. Distingue las búsquedas de marca. Si existe analítica autorizada, mide los clics al registro y registros terminados por guía sin incluir información de salud.
- Si hay impresiones y pocos clics, revisa la correspondencia entre consulta, título y respuesta. Si no hay impresiones, empieza por rastreo e indexación. Si varias páginas alternan para la misma intención, evalúa unirlas o diferenciarlas. Para estimaciones de búsquedas mensuales, consulta el Planificador de palabras clave con ubicación República Dominicana, red Google y período explícito. No uses la competencia publicitaria como dificultad SEO.

## Referencias oficiales para verificar durante la implementación

- [Fundamentos de la Búsqueda](https://developers.google.com/search/docs/essentials?hl=es-419) · [Guía de SEO](https://developers.google.com/search/docs/fundamentals/seo-starter-guide?hl=es) · [Contenido útil y fiable](https://developers.google.com/search/docs/fundamentals/creating-helpful-content?hl=es-419) · [Políticas de spam](https://developers.google.com/search/docs/essentials/spam-policies?hl=es)
- [Títulos](https://developers.google.com/search/docs/appearance/title-link?hl=es) · [Metadescripciones](https://developers.google.com/search/docs/appearance/snippet?hl=es) · [Etiquetas admitidas](https://developers.google.com/search/docs/crawling-indexing/special-tags?hl=es) · [Enlaces rastreables](https://developers.google.com/search/docs/crawling-indexing/links-crawlable?hl=es)
- [Canónicas](https://developers.google.com/search/docs/crawling-indexing/consolidate-duplicate-urls?hl=es) · [Sitemaps](https://developers.google.com/search/docs/crawling-indexing/sitemaps/build-sitemap?hl=es) · [Robots.txt](https://developers.google.com/search/docs/crawling-indexing/robots/intro?hl=es) · [Noindex](https://developers.google.com/search/docs/crawling-indexing/block-indexing?hl=es)
- [Artículo](https://developers.google.com/search/docs/appearance/structured-data/article?hl=es) · [Migas de pan](https://developers.google.com/search/docs/appearance/structured-data/breadcrumb?hl=es) · [Core Web Vitals](https://developers.google.com/search/docs/appearance/core-web-vitals?hl=es)
- [Solicitudes de rastreo](https://developers.google.com/search/docs/crawling-indexing/ask-google-to-recrawl?hl=es) · [Rendimiento en Search Console](https://support.google.com/webmasters/answer/7576553?hl=es) · [Interpretar Google Trends](https://support.google.com/trends/answer/4365533?hl=es) · [Planificador de palabras clave](https://support.google.com/google-ads/answer/3022575?hl=es)

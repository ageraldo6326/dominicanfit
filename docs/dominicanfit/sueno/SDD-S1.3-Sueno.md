# DominicanFit · Mi descanso

**S1.3 · Futuristic Fitness · Diseño funcional y técnico · 14 de diciembre de 2026**  
**Alcance** · Guía educativa en español dominicano para personas adultas. Versión propuesta para integrar en la aplicación existente.

[Integración](INTEGRAR.md) · [Prompt de ejecución](PROMPT-S1-Sueno.md) · [Casos de aceptación](../pruebas/sueno/casos.json)

## 1. Qué resuelve

Quiero entender cómo el sueño influye en mi entrenamiento y mi alimentación, elegir una acción sencilla para esta noche y poder soltar el celular. Si me despierto cansado con frecuencia, quiero saber cuándo pedir ayuda.

El acceso principal se llama **Mi descanso**. Ubicarlo al mismo nivel que **Mis rutinas** y **Mi dieta**. Dar acceso aunque la persona no tenga un plan activo o esté en un día de recuperación. La persona puede leer sin introducir datos. La guía sigue siendo útil si el audio falla.

## 2. Recorrido

1. **Entrada.** Encabezado con la relación entre recuperación, apetito y descanso. Accesos visibles a «Cuándo consultar» y «Fuentes».
2. **Música opcional.** Ofrecer «Marea baja» con un botón principal y controles HTML accesibles y duración de 5 minutos. Iniciar únicamente a petición del usuario. Permitir pausar, avanzar y reiniciar. La pista termina sin repetición ni avisos. La duración responde al diseño del ejemplo y carece de significado clínico.
3. **Para esta noche.** Mostrar tres pasos cortos en orden. Permitir leerlos de una vez. Evitar obligar a marcar tareas, registrarse de nuevo o mirar una cuenta regresiva. La persona puede elegir solo un cambio.
4. **Guía de sueño.** Ocho preguntas desplegables de forma independiente. Cada una contiene la explicación, una propuesta concreta y enlaces a sus fuentes. No ocultar la precaución sobre la manzanilla detrás de otro clic dentro del tema.
5. **Cuándo buscar ayuda.** Mantener fuera de los desplegables, con acceso desde arriba. Conservar el consejo sobre la conducción y el aviso de orientación general también si falla el audio.
6. **Fuentes.** Mostrar fecha de consulta, institución, título y una indicación para las páginas en inglés. Abrir solo por iniciativa del lector.

## 3. Relación entre los tres pilares

| Punto de acceso | Texto sugerido | Destino |
|---|---|---|
| Resumen de una rutina o día de descanso | ¿Cómo se recupera tu cuerpo mientras duermes? | Mi descanso, tema ejercicio |
| Mi dieta, cerca de la cena | ¿Qué relación hay entre dormir y sentir hambre? | Mi descanso, tema alimentación |
| Mi descanso, tema ejercicio | Ver mis rutinas | Listado real de rutinas |
| Mi descanso, tema alimentación | Ver mi dieta | Vista real de dietas |

Reutilizar permisos y nombres de rutas verificados en el proyecto. Mostrar cada enlace cruzado solo si existe el destino y el usuario tiene acceso. Si un módulo aún no está disponible, conservar el contenido educativo sin un botón inactivo. Si el menú no está disponible para este cliente, reemplazar la mención de Mi dieta por «tu menú». No cambiar menús, calorías, días, objetivos, cargas ni programación. Ninguna relación depende del número del día de la rutina.

## 4. Implementación de referencia en Laravel

- Inspeccionar primero estructura, autenticación, navegación, localización, convenciones y pruebas del repositorio. El paquete no presupone una versión de Livewire ni una tabla de usuarios concreta.
- Si encaja con el proyecto, usar GET /mi-descanso, nombre sleep.index y el mismo grupo de acceso que las otras vistas de cliente. Renderizar en servidor con Blade o con los componentes existentes. Un parámetro opcional tema admite los ocho identificadores del contenido. Por ejemplo, /mi-descanso?tema=ejercicio#ejercicio abre la pregunta y posiciona la lectura. Una clave inválida, un arreglo o una cadena vacía muestran la guía normal.
- Integrar `resources/content/dominicanfit/sueno/sueno.es-DO.json` con el lector incluido. Leer mediante ruta fija y decodificar con errores explícitos. Mantener textos y fuentes en una sola copia. Renderizar texto escapado. Nunca usar datos de la URL para elegir archivos o construir HTML.
- Validar enlaces HTTPS con las instituciones de la lista. Para otra pestaña usar rel="noopener noreferrer". Identificar el idioma de la página enlazada. No descargar recursos de terceros al entrar.
- Servir marea-baja.mp3 como audio/mpeg con soporte para solicitudes parciales desde el origen de la app. Respetar el esquema de distribución de recursos propio del proyecto. Si los recursos requieren sesión, proteger también el audio. Usar preload="none" o "metadata". No copiar el MP3 codificado dentro de la plantilla de producción. La copia en el HTML es exclusivamente para revisión sin conexión.
- Si el audio no está disponible, mostrar «No se pudo cargar la pista. Puedes seguir la guía en silencio o elegir música que te relaje». Detenerlo al salir del módulo en navegación dinámica. No prometer que todo teléfono mantendrá el sonido con pantalla bloqueada.
- No hacen falta migraciones, diarios de salud, horarios personales, IA, sensores, notificaciones ni servicios de música. Evitar recoger respuestas, síntomas, historial de reproducción o información sensible.
- Conservar la identidad visual de DominicanFit y sus componentes. Asegurar buen contraste, texto legible, foco visible y controles táctiles cómodos. Evitar destellos, animación continua y cualquier sonido de inicio. Usar encabezados, listas, details y summary o equivalentes accesibles.

## 5. Contrato editorial

La fuente de contenido es `resources/content/dominicanfit/sueno/sueno.es-DO.json`, en UTF-8. El HTML sirve para revisar la lectura y el audio. El JSON contiene el texto destinado al producto.

| Campo | Regla |
|---|---|
| version, locale, fecha_fuentes | Versión editorial, es-DO y fecha ISO de consulta. No presentar como validación de un médico. |
| titulo, intro, fuentes_intro, aviso | Texto principal, atribución y límite educativo. |
| pasos | Tres entradas con titulo, texto y fuentes. |
| audio | titulo, archivo local, duracion_segundos, descripcion y fuentes del consejo general. |
| temas | Ocho entradas con id estable, titulo, parrafos, accion y fuentes. |
| consulta | titulo, parrafos y fuentes. Siempre visible. |
| fuentes | Catálogo con id numérico único, entidad, titulo descriptivo, url e idioma. Los demás bloques usan listas de estos identificadores. |

Las referencias respaldan los principios. Los ejemplos de horas, alimentos locales y la pista son recursos editoriales de DominicanFit. Ninguna institución respalda esta aplicación o ha probado la grabación. Mantener la distinción entre calidad percibida del sueño y resultados medidos. No atribuir efectos terapéuticos a la música, una frecuencia concreta o una infusión. No indicar dosis ni recomendar suplementos. Conservar las advertencias y los rangos de edad al editar. Revisar enlaces y afirmaciones antes de publicar cambios de contenido.

## 6. Comprobaciones de aceptación

- Cliente autorizado sin rutina, con rutina, con dieta o sin ella puede abrir la guía. Un visitante recibe la respuesta de acceso habitual. El módulo no escribe datos de negocio ni modifica los planes.
- Aparecen los tres pasos, los ocho temas, la consulta visible, el aviso y las once referencias. Cada enlace de fuente resuelve al registro correcto. La navegación por teclado funciona, y ampliar la letra no recorta el contenido.
- Desde rutinas o dieta se abre la pregunta adecuada. Un tema desconocido no causa errores. Si falta una ruta relacionada no se muestra un enlace roto.
- Comprobar 320, 390, 768 y 1280 px. Sin desplazamiento lateral, incluso con todas las respuestas abiertas. En móvil, asegurar que el control de volumen o pausa no quede recortado.
- Reproductor inicialmente en pausa, sin bucle. Probar inicio, pausa, fin, salida y error de carga. Verificar también con un dispositivo real que la guía sigue siendo útil si el sistema suspende el audio.
- No introducir métricas de calidad inventadas, diagnóstico, predicciones de rendimiento ni cambios automáticos en los otros pilares.

## 7. Diseño obligatorio de S1.3 · Futuristic Fitness

La referencia visual es [mi-descanso.html](../referencia/mi-descanso.html). Aplicar el sistema de «Hoy», «Mis rutinas» y «Mi dieta» al módulo nuevo. Leer DESIGN-SYSTEM.md y SDD-UI-REDESIGN.md del proyecto, y comparar con hoy-referencia.png. Esta revisión cambia la presentación y conserva el contenido educativo S1.0.

### Composición y recursos

- Mantener el encabezado, la marca, el perfil y la navegación reales del área autenticada. Los accesos «Cuándo consultar» y «Fuentes» son anclas internas. En móvil se puede abreviar el primero. El encabezado autónomo de la muestra no se duplica dentro de la aplicación.
- Usar la ilustración suministrada `public/dominicanfit/sueno/descanso-ff.webp`, 1536 × 1024, relación 3:2. Integrarla en el fondo con un degradado discreto hacia el azul nocturno, sin tarjeta, rótulos incrustados, indicadores musculares o métricas ficticias. Mostrar juntos al hombre y a la mujer con la misma importancia visual en móvil, tableta y escritorio. Mantener la proporción 3:2 con la imagen centrada y ajuste contain. Verificar que ambos rostros queden completos, sin recortes ni texto superpuesto. Usar texto alternativo «Un hombre y una mujer duermen sobre almohadas, representados en malla lavanda». Reservar el espacio al cargar y ocultar el contenedor si falla el recurso.
- En móvil, mostrar ilustración, categoría con luna, título de 34 a 40 px, texto, nombre de pista, duración, botón y consejo de volumen. En 390 × 844 la acción queda visible al abrir con el tamaño de texto predeterminado. En escritorio colocar el texto a la izquierda y la ilustración a la derecha. En tableta verificar que la imagen no reste contraste.
- Aplicar el tema Futuristic Fitness solo a este módulo. Usar fondo #0A0F1B, superficie #151C2B, texto #F8FAFF, secundario #ACB4C8, énfasis y foco #B399FF. Reservar #CEFA1A para el único botón de audio, con texto #0A0F1B, altura mínima de 56 px y radio de 14 px.
- Usar Manrope local, pesos 700–800 en títulos y 500–700 en textos, cuerpo de 16 px y auxiliares de 14 px. Márgenes móviles de 16 a 24 px y áreas táctiles de al menos 48 × 48 px. Reutilizar marca y tipografía instaladas. En `docs/dominicanfit/diseno/futuristic-fitness/sueno/respaldo/` se incluyen las copias del módulo de acceso y la licencia de Manrope.
- Mostrar «Para esta noche» con tres iconos lineales lavanda. Apilar en móvil y usar tres columnas en escritorio. Mantener la guía desplegable, las señales de consulta siempre visibles, el índice de referencias y el aviso. Evitar animaciones, carruseles o brillos intermitentes.

### Audio y accesibilidad

El botón cambia entre «Reproducir música», «Pausar música», «Continuar música» y «Volver a escuchar» según el estado real del elemento audio. Al comenzar se muestra el progreso ajustable con tiempo transcurrido y duración. Usar controles nativos si la mejora interactiva no está disponible. Integrar el control en el mecanismo del proyecto para componentes Livewire y Alpine. Conservar el audio al expandir preguntas y detenerlo al salir. No registrar preferencias ni reproducir automáticamente.

Verificar la lectura y los controles en 320, 360, 390, 768 y 1440 px, con teclado y zoom. Comprobar que la navegación inferior del proyecto no tape el aviso. Si el reproductor falla, mostrar el mensaje de contingencia del apartado 4.

## 8. Contrato de integración S1.3

Las rutas de esta sección parten de la raíz Laravel. El material se distribuye dentro de `docs/dominicanfit/diseno/futuristic-fitness/sueno/` con la misma estructura relativa de destino. La aplicación lee los archivos instalados. El directorio de documentación queda fuera del acceso web.

| Archivo de destino | Responsabilidad |
|---|---|
| `app/Support/DominicanFit/GuiaDescanso.php` | Leer el JSON, comprobar las fuentes, resolver el tema y preparar los iconos. |
| `resources/content/dominicanfit/sueno/sueno.es-DO.json` | Contenido S1.0 en español dominicano y once referencias. |
| `resources/views/components/dominicanfit/descanso-ff.blade.php` | Componente anónimo de una sola raíz para el layout autenticado. |
| `resources/css/df-descanso-ff.css` | Estilos limitados a .df-s1. Incorporar a la entrada de Vite correspondiente. |
| `public/dominicanfit/sueno/descanso-ff.webp` | Escena de descanso con ambos atletas. |
| `public/dominicanfit/sueno/marea-baja.mp3` | Instrumental de 300 segundos. |

**Acceso a archivos.** El paquete propone imagen y música estáticas de marca, sin datos de usuario. La pantalla debe exigir el acceso que usa el área de clientes. Si el proyecto protege también estos medios, omitir la copia pública, integrarlos manualmente en el almacenamiento protegido y proporcionar al componente las URL autorizadas del mismo origen. Comprobar que el audio conserva las solicitudes de rango.

**Control de la página.** Usar la convención del proyecto para la pantalla Livewire. Determinar las dos URL de retorno con las rutas y permisos vigentes. Usar null para cada destino no disponible. Leer el parámetro escalar o arreglo desde la consulta durante la entrada inicial. Si se necesita conservar el tema entre solicitudes, guardar solo la clave permitida, volver a validarla y recalcular permisos en el servidor. Evitar exponer el JSON como propiedad pública mutable.

Ejemplo dentro de la preparación de datos de la vista, una vez resueltos los enlaces opcionales.

```php
$datos = app(\App\Support\DominicanFit\GuiaDescanso::class)
    ->cargar(request()->query('tema'), $dietaUrl !== null);
$datos['rutinasUrl'] = $rutinasUrl;
$datos['dietaUrl'] = $dietaUrl;
```

Pasar el arreglo como datos de la vista. Insertar dentro del layout, una sola vez.

```blade
<x-dominicanfit.descanso-ff
    :guia="$guia" :tema="$tema"
    :rutinas-url="$rutinasUrl" :dieta-url="$dietaUrl" />
```

El lector produce los campos transitorios `indice`, `refsInicio` e `icono`. No modificar el JSON para añadirlos. Si se usa un medio protegido, pasar también `:imagen-url` o `:audio-url`. La cabecera, el menú y el perfil pertenecen al layout. Ajustar `--s1-gutter` y `--s1-scroll` en el contenedor si el layout ya añade márgenes o una cabecera fija.

**Estados de error.** Si el JSON falta, es inválido o contiene una fuente no permitida, registrar el fallo técnico sin datos personales y mostrar una vista recuperable dentro del layout con «La guía de descanso no está disponible en este momento», un enlace para volver y el aviso educativo. Mantener los demás módulos utilizables. Si falta un medio, conservar todo el texto. Probar permisos con y sin planes y la salida con navegación dinámica.

**Cierre.** Registrar el resultado de S1.3 en TASKS.md si el proyecto usa ese seguimiento. Ejecutar los casos del archivo de pruebas. Detallar las rutas y controles reales utilizados, pruebas ejecutadas, diferencias de integración y verificaciones pendientes.

# DominicanFit · Mi dieta

**SDD D1 · Diseño funcional y técnico · 11 de diciembre de 2026**  
**Entrega** · Un módulo para elegir un objetivo y guardar un menú dominicano de siete días junto al programa de entrenamiento.

## 1. Experiencia del cliente

> Quiero abrir «Mi dieta», confirmar lo que busco y ver qué puedo preparar hoy con alimentos que consigo en República Dominicana. Si vuelvo mañana, quiero encontrar el día que corresponde a mi rutina, aunque hoy haya descansado.

**Ejemplo.** Mi programa empezó el 9 de diciembre. Entro por primera vez el 11 y confirmo «Bajar grasa corporal». Se abre el **Día 3**. El almuerzo es moro de guandules con pechuga a la plancha y ensalada de repollo y zanahoria. Si la pechuga está cara, puedo consultar una alternativa sin perder el menú guardado.

La primera versión ofrece cinco menús fijos, una sola meta por plan y una merienda opcional por día. Usa alimentos y preparaciones dominicanas. No requiere servicios externos, generación con IA, cron, suplementos, registro de consumo, cálculo de calorías, compras ni edición de recetas. La orientación es general y no garantiza cambios de peso o composición corporal.

## 2. Objetivo y selección

**D1-01 · Verificar el objetivo antes de mostrar una propuesta.** Consultar el objetivo personal del cliente autenticado. Si ya está guardado y se puede asociar inequívocamente con una opción, mostrar «Tu objetivo es …» con «Continuar» y «Cambiar». Si falta, es ambiguo o hay varios, preguntar «¿Cuál es tu objetivo principal?» y exigir una elección. No asignar ninguna opción por defecto. El porcentaje de grasa, el IMC, la edad y las etiquetas de ejercicios de RepDB no determinan la intención del cliente.

| Código estable | Opción | Criterio para elegir | Diferencia en el menú |
|---|---|---|---|
| `fat_loss` | Bajar grasa corporal | Mi prioridad es reducir grasa. | Vegetales abundantes, proteínas magras y víveres hervidos o asados. |
| `muscle_gain` | Aumentar masa muscular | Mi prioridad es ganar músculo con entrenamiento de fuerza. | Comidas con proteína y energía adicional disponible en víveres, arroz, avena y meriendas. |
| `recomposition` | Recomposición corporal | Quiero reducir grasa y desarrollar o conservar músculo a la vez. | Fuentes de proteína repartidas durante el día, con vegetales y acompañamientos según actividad. |
| `maintenance` | Mantener el peso | Quiero conservar mi peso actual y comer variado. | Rotación de platos criollos, frutas, legumbres y proteínas con porciones habituales. |
| `performance` | Mejorar el rendimiento | Mi prioridad es tener energía para entrenar y recuperarme. | Comidas con carbohidratos y proteína, con merienda que se puede mover según el entrenamiento. |

**D1-02 · Recordar la selección.** Reutilizar el campo de objetivo del perfil si representa la misma decisión. Si no existe, el último plan guardado conserva la elección para la próxima visita. No hace falta añadir un segundo perfil. Si cambia la meta del perfil, advertir «Tu objetivo cambió. ¿Quieres revisar el nuevo menú?» y conservar el menú vigente hasta confirmar el reemplazo. Una meta distinta de entrenamiento no se sobrescribe.

## 3. Rutina y fechas

**D1-03 · Usar la programación activa del propietario.** Inspeccionar primero el repositorio actual. La especificación de rutinas R1/R2 y la migración de R1 revisadas definen `routines` reutilizables y `routine_weekdays` por usuario y día ISO. La semana se repite y puede mezclar rutinas. Esos archivos no incluyen una fecha de activación del conjunto. Usar la primera variante aplicable.

| Situación encontrada | Decisión |
|---|---|
| Hay una asignación o programa con inicio y vigencia | Usar su identidad y fecha real, además del fin si existe. Vincular con esa asignación del usuario. Si hay varios candidatos sin uno principal, pedir elegir entre los propios. |
| Solo existe el planificador semanal R1/R2 | Tomar la semana del usuario como un programa si contiene al menos una asignación con rutina. Si falta la fecha, preguntar una vez «¿Cuándo comenzó tu plan de entrenamiento?». Proponer hoy como fecha editable. Guardar la fecha confirmada para la semana completa y mostrarla también en «Mis rutinas». |
| No hay programa vigente o programado ni una rutina asignada | Conservar la selección en el formulario. Mostrar «Asigna una rutina para vincular tu dieta» y un enlace a «Mis rutinas». Si existe una dieta anterior, mantenerla guardada, sin marcarla como vigente. |

Nunca deducir el inicio de `created_at`, la primera visita, el primer ejercicio registrado o el primer día de la semana. Una fila semanal con `routine_id` nulo indica descanso. Una fila ausente indica día sin planificar. Ninguna de las dos interrumpe el conteo mientras el programa siga vigente. Editar ejercicios, mover una sesión o cambiar la rutina de un día tampoco reinicia la dieta.

**D1-04 · Numerar por fechas locales.** La fecha inicial del programa es el Día 1. Se propone repetir el menú después del Día 7 mientras continúe el mismo programa. No crear nuevos registros cada semana. Si existe un fin, es inclusivo. Usar fechas civiles de `America/Santo_Domingo`, con diferencia entera y con signo desde el inicio hasta hoy. Evitar cálculos por horas transcurridas o por número ISO del día de semana.

```text
si el programa dejó de estar vigente por cancelación o reemplazo → conservar como anterior
si hoy < inicio → programada, vista previa del Día 1, sin marca Hoy
si hay fin y hoy > fin → finalizada, solo lectura
en otro caso
    n = días de calendario desde inicio hasta hoy
    día actual = 1 + (n % 7)
    inicio del ciclo visible = inicio + 7 × piso(n / 7) días
    fecha de la pestaña i = inicio del ciclo visible + (i − 1) días
```

| Con inicio el 09/12/2026 | Resultado |
|---|---|
| 08/12/2026 | Programada. Mostrar «Empieza el 09/12/2026». |
| 09/12/2026 | Día 1 |
| 11/12/2026 | Día 3, aunque se guarde por primera vez en esa fecha |
| 15/12/2026 | Día 7 |
| 16/12/2026 | Día 1 del siguiente ciclo si continúa el programa |
| 17/12/2026 con fin el 16/12/2026 | Finalizada. No sugerir una comida de hoy. |

Mostrar siempre las siete pestañas. En una última semana parcial, las fechas posteriores al fin solo son de consulta, sin asignación. Antes del inicio se previsualiza el primer ciclo. Al finalizar se consulta el último ciclo alcanzado.

**D1-05 · Cambios de programa.** Corregir la fecha de inicio del mismo programa requiere confirmar el nuevo día calculado. Actualizar el vínculo y la fecha del plan vigente sin regenerar el menú. Si el calendario se gestiona en otro módulo, seguir su fecha real al leer y sincronizar la copia al modificar el programa. Para una activación nueva, conservar el menú anterior y ofrecer «Usar mi objetivo anterior» o «Cambiar objetivo». Aunque coincidan las fechas, distinguir activaciones por identidad. Con R1/R2, «Iniciar nuevo programa» o quitar la última asignación de ejercicio cierra el vínculo anterior y permite confirmar otro inicio. Verificar el estado final de toda la operación antes de cerrarlo.

## 4. Pantalla y acciones

**D1-06 · Ruta autenticada** `GET /mi-dieta` · `diets.index`. Añadir «Mi dieta» junto a «Mis rutinas» en móvil y escritorio. Un componente Livewire y una vista Blade son suficientes. Conservar la navegación, Manrope, violeta #6941E7, fondo #F6F7FB y tarjetas blancas del proyecto.

1. **Primera visita.** Resolver objetivo, programa y fecha, en ese orden. Mostrar el objetivo, el inicio, la advertencia de uso y la vista previa de siete días. «Guardar mi dieta» confirma todo. Cancelar no escribe datos.
2. **Visitas posteriores.** Recuperar la copia guardada del usuario. Mostrar el objetivo, la programación vinculada, la fecha inicial y el día que corresponde. Ejemplo de cabecera «Día 3 de 7 · Hoy · 11/12/2026». No pedir otra vez la meta si sigue vigente.
3. **Explorar.** Usar exclusivamente «Día 1» a «Día 7» como títulos, nunca nombres de días de la semana. Distinguir «Hoy» del día seleccionado. Cambiar de pestaña solo cambia la consulta. «Volver a hoy» recupera la fecha actual si está vigente. Actualizar al volver a abrir o interactuar tras medianoche.
4. **Comidas.** Mostrar desayuno, almuerzo, merienda opcional y cena en ese orden. Debajo, incluir el consejo del objetivo y los desplegables «Cómo servir las comidas» y «Opciones si no lo consigo». Las alternativas son informativas y no modifican el plan.
5. **Cambiar objetivo.** Previsualizar el nuevo menú y confirmar «Reemplazar mi dieta». Mantener el inicio del programa y, por tanto, el número de día. Cancelar conserva todo. Si falla la operación, recuperar el plan anterior y ofrecer reintento.
6. **Accesibilidad.** Usar botones con texto, foco visible, `aria-pressed` en la selección y una indicación textual de hoy. En móvil disponer los días en dos filas si hace falta. Deshabilitar la acción durante el guardado y anunciar errores junto al campo.

## 5. Persistencia y reglas de integración

**D1-07 · Catálogo local.** Se entrega `dietas-do.json` versión 1.0.0. Copiarlo a `database/data/dietas-do.json` o ruta privada equivalente del proyecto. En ausencia del JSON, construirlo a partir de las secciones 2, 7 y 8. No depender de `docs` ni de internet en ejecución. Leerlo en el servidor, validar las cinco claves, los siete días consecutivos y los cuatro textos por día. Cada opción tiene `code`, `label`, `description`, `tip` y `days`. Cada día tiene `day`, `breakfast`, `lunch`, `snack` y `dinner`. La raíz contiene `version`, `locale`, `notice`, `guide`, `swaps` y `plans`.

**D1-08 · Modelo mínimo.** Reutilizar equivalentes existentes. La propuesta usa una tabla nueva `user_diets` para las asignaciones y conserva las versiones anteriores sin crear un módulo de historial.

| Campo | Tipo orientativo y regla |
|---|---|
| `id`, `user_id` | Clave primaria y FK del propietario con tipo real de la cuenta. Relación `User hasMany UserDiet`. |
| `program_id` | Si existe programa persistido, FK a su asignación y validación de propietario. En R1/R2 se omite y se usa la programación única de la cuenta. No enlazar a un ejercicio o a una rutina diaria arbitraria. |
| `starts_on`, `ends_on` | DATE de inicio confirmado y fin inclusivo opcional. Rechazar fin anterior al inicio. |
| `goal_code`, `catalog_version` | Cadenas validadas. Identifican el objetivo y la versión que se guardó. |
| `snapshot` | JSON con la opción seleccionada completa y sus siete días, más `notice`, `guide` y `swaps`. No guardar las otras cuatro opciones. |
| `current_slot`, `archived_at` | TINYINT nullable con valor 1 para la última asignación y NULL para anteriores. Índice UNIQUE en `(user_id, current_slot)` en MySQL. Guardar la fecha de archivo al reemplazar. La vigencia real depende también del programa y las fechas. |
| `created_at`, `updated_at` | Auditoría normal de Laravel. El ID de la asignación esperada permite detectar reemplazos concurrentes. |

Si solo existe R1/R2, añadir una única fecha nullable `routine_started_on` a la entidad estable del propietario de la semana, por ejemplo `users`, si carece de equivalente. Esa fecha es compartida por los dos módulos. El cierre del programa archiva el registro y limpia el inicio semanal en la misma transacción. Si existe una entidad de programa con fechas, evitar el campo adicional. Conservar el menú al retirar un programa, incluso si hay que anular su FK.

**D1-09 · Escritura segura.** Recibir únicamente elecciones válidas. Resolver propietario, programa, fechas y menú en servidor. Proteger con middleware, políticas y relaciones del usuario autenticado. En una transacción, bloquear la fila del propietario, volver a consultar el programa, contrastar el plan y las fechas esperados y validar el catálogo. Ante doble envío idéntico devolver lo ya guardado. Ante otra modificación concurrente solicitar recarga. Archivar el plan anterior e insertar la nueva copia solo al confirmar. Revertir todo si falla. No aceptar el JSON, el ID del propietario ni un día calculado por el navegador como autoridad.

**D1-10 · Lectura estable.** Consultar siempre la copia guardada. Un cambio o fallo del catálogo afecta solo a propuestas nuevas. No alterar el plan al recargar, al cambiar de semana o al desplegar otra versión. Si una copia está dañada, comunicar el error y conservar el registro para recuperación. Nunca mostrar datos ficticios.

## 6. Criterios de aceptación

| Prueba | Resultado esperado |
|---|---|
| A01 · Objetivo | Sin objetivo se solicita uno. Con objetivo compatible se propone. Selección inválida o ambigua no genera dieta. |
| A02 · Catálogo | Cinco opciones distintas, 35 días y 140 textos de comidas. Falta un día o se repite un número y se rechaza la propuesta sin afectar el plan anterior. |
| A03 · Asignación | Con dos rutinas diarias distintas se conserva un solo menú. Sin asignaciones válidas se ofrece configurar la rutina. Se conserva la fecha confirmada tras volver a entrar. |
| A04 · Reloj | Cubrir la tabla de fechas de la sección 3. El 10/12/2026 a las 03:59 UTC sigue siendo Día 1 en RD. A las 04:00 UTC empieza el Día 2. |
| A05 · Descanso | Tanto el descanso explícito como un día pendiente cuentan. Ver otra pestaña no altera «Hoy». |
| A06 · Persistencia | Cerrar sesión, cambiar el catálogo y volver a entrar conserva los siete días y la versión original. El día 8 no se inserta otra fila. |
| A07 · Cambios | Cancelar conserva la copia. Cambiar objetivo en Día 5 conserva Día 5. Corregir inicio recalcula el día. Activar un programa nuevo conserva la dieta anterior como archivada. |
| A08 · Integridad | Invitados sin acceso. Otra cuenta no puede consultar o modificar la dieta. Doble clic, dos pestañas y fallo de escritura nunca dejan dos asignaciones actuales ni borran el plan previo por error. |
| A09 · Interfaz | A 390, 768 y 1440 px se alcanzan las siete pestañas y las cuatro comidas, sin nombres de días ni desbordamiento. El aviso y las opciones dominicanas están disponibles. |

## 7. Menús dominicanos de siete días

**Aviso visible antes de guardar y al consultar el plan**

> Guía general para adultos. Las cantidades dependen de tus necesidades y actividad. Revisa los ingredientes y evita tus alérgenos. Si necesitas una dieta médica, estás en embarazo o lactancia o eres menor de edad, consulta a un profesional de nutrición antes de seguir este menú.

### Cómo servir las comidas

- Usa como referencia visual medio plato de vegetales y frutas, un cuarto de alimentos con proteína y un cuarto de cereales integrales. En comidas criollas puedes alternar el cereal con víveres. Ajusta las cantidades a tus necesidades.
- En la bandera, sirve el arroz junto a las habichuelas, añade pollo y completa con ensalada. Si preparas moro o locrio, acompáñalo con vegetales. Para el mangú, maja el plátano hervido con un poco de agua de cocción y añade cebolla salteada.
- Sazona con ajo, orégano, cebolla, cilantro, ají cubanela y limón. Modera la sal, los cubitos y el aceite. Prefiere agua, yogur natural sin azúcar añadida y frutas enteras. La merienda es opcional.
- Para ahorrar, cocina una base de habichuelas y úsala en un moro o como acompañamiento. Las sustituciones son opciones de cocina, sin equivalencia exacta de calorías o nutrientes.

### 7.1 · Bajar grasa corporal

Dale espacio a la ensalada o a los vegetales guisados. Conserva la proteína y sirve los víveres hervidos o al horno. Elige agua en lugar de refresco.

| Día | Desayuno | Almuerzo | Merienda opcional | Cena |
|---|---|---|---|---|
| Día 1 | Mangú con huevo hervido y cebolla salteada, con tomate | La bandera con pollo guisado sin piel, arroz, habichuelas rojas y abundante repollo con pepino | Lechosa con yogur natural | Ensalada de tayota, zanahoria y pollo desmenuzado con batata asada |
| Día 2 | Avena cocida en leche con canela y guineo maduro | Dorado a la plancha con yuca hervida y ensalada de tomate, aguacate y pepino | Una naranja entera | Tortilla de huevo con ají cubanela y cebolla, auyama asada y casabe |
| Día 3 | Yautía hervida con huevo revuelto, cebollín y tomate | Moro de guandules con pechuga a la plancha y ensalada de repollo y zanahoria | Piña con maní tostado sin sal | Caldo de pollo con auyama, yuca, tayota y cilantro |
| Día 4 | Pan integral con aguacate y huevo, acompañado de lechosa | Berenjena guisada con res magra molida, arroz y ensalada verde | Yogur natural con chinola sin azúcar añadida | Sardinas con cebolla y limón, guineítos verdes hervidos y pepino |
| Día 5 | Arepitas de yuca al horno con huevo y tomate | Locrio de pollo sin piel con ensalada grande de repollo, remolacha y pepino | Guayaba y semillas de auyama tostadas | Habichuelas blancas guisadas con auyama, espinaca y casabe |
| Día 6 | Revoltillo de huevo con espinaca, batata hervida y melón | Filete de tilapia al horno con moro de habichuelas negras y vegetales al vapor | Una mandarina con maní sin sal | Ensalada de pollo con aguacate, lechuga, tomate y maíz hervido |
| Día 7 | Yogur natural con avena, lechosa y canela | Sancocho de pollo sin piel con yautía, yuca, auyama y maíz, acompañado de ensalada verde | Mango en trozos | Berenjena asada rellena de lentejas con queso blanco bajo en sal y tomate |

### 7.2 · Aumentar masa muscular

Combina proteína y una fuente de energía en las comidas principales. Si necesitas más energía, puedes ampliar la porción de arroz o víveres o integrar la merienda.

| Día | Desayuno | Almuerzo | Merienda opcional | Cena |
|---|---|---|---|---|
| Día 1 | Mangú con huevos revueltos, queso blanco bajo en sal y aguacate | La bandera con arroz, habichuelas rojas, pollo guisado y ensalada de repollo | Batida de leche, guineo maduro, avena y maní sin azúcar añadida | Yuca con pollo desmenuzado, cebolla, tomate y aguacate |
| Día 2 | Avena en leche con lechosa y maní, acompañada de huevo hervido | Moro de guandules con lomo de cerdo al horno, ensalada verde y aguacate | Pan integral con mantequilla de maní y guineo maduro | Dorado guisado con batata al horno y tayota salteada |
| Día 3 | Guineítos verdes con huevos, cebolla y aguacate | Locrio de pollo con guandules guisados y ensalada de tomate y pepino | Yogur natural con mango y avena | Pastelón de plátano maduro al horno con res magra molida, queso y ensalada verde |
| Día 4 | Sándwich integral de pollo, aguacate y tomate con una naranja | Arroz con habichuelas negras, res magra guisada, auyama y repollo | Batida de leche con lechosa y avena sin azúcar añadida | Espaguetis con sardinas en salsa de tomate natural, ají cubanela y ensalada |
| Día 5 | Yuca hervida con huevos, queso blanco y cebolla salteada | Pescado al horno con arroz con maíz, habichuelas y ensalada de pepino | Yogur natural con piña y maní | Puré de yautía con pechuga guisada, zanahoria y aguacate |
| Día 6 | Mangú de plátano verde con huevo, aguacate y melón | Asopao de pollo con arroz, auyama y verduras, con aguacate | Casabe con crema de maní y un vaso de leche | Moro de habichuelas rojas con tortilla de huevo, espinaca y tomate |
| Día 7 | Arepa dominicana de maíz al horno con poca azúcar, huevos y leche | Sancocho de res magra y pollo con víveres, arroz y ensalada de repollo | Yogur natural con guineo maduro y avena | Batata asada rellena de pollo, habichuelas negras y aguacate con ensalada verde |

### 7.3 · Recomposición corporal

Incluye proteína en cada comida principal. Combínala con vegetales y una porción de arroz, víveres o avena según tu actividad. Mantén la regularidad también cuando descanses.

| Día | Desayuno | Almuerzo | Merienda opcional | Cena |
|---|---|---|---|---|
| Día 1 | Huevos con tomate y ají cubanela, mangú y una naranja | Pechuga guisada con moro de habichuelas negras y ensalada de repollo y aguacate | Yogur natural con lechosa | Filete de pescado con yautía y tayota al ajillo |
| Día 2 | Avena en leche con guineo maduro y huevo hervido aparte | Arroz con guandules guisados, res magra encebollada y ensalada verde | Guayaba con queso blanco bajo en sal | Ensalada de pollo con batata, pepino, tomate y aguacate |
| Día 3 | Yuca con revoltillo de huevo, cebolla y espinaca | Tilapia a la plancha con arroz, habichuelas rojas y ensalada de remolacha | Yogur natural con mango | Berenjena guisada con pollo desmenuzado, auyama y casabe |
| Día 4 | Pan integral con pollo desmenuzado, tomate y aguacate | Locrio de cerdo magro con ensalada de repollo, pepino y zanahoria | Piña con maní tostado | Tortilla de huevo y vegetales con guineítos verdes y queso blanco bajo en sal |
| Día 5 | Yogur natural con avena, lechosa y semillas de auyama | Arroz con lentejas guisadas, pollo a la plancha y ensalada de tomate | Huevo hervido y una mandarina | Sardinas guisadas con yuca, cebolla y ensalada de pepino |
| Día 6 | Puré de yautía con huevo y queso blanco bajo en sal, con tomate | Asopao de pollo con auyama, arroz y cilantro, acompañado de aguacate | Leche con guineo maduro y canela | Carne molida magra con berenjena, batata asada y ensalada verde |
| Día 7 | Tostadas integrales con huevos y aguacate, con melón | Moro de guandules con pescado al horno y ensalada de repollo morado | Yogur natural con piña | Sopa de pollo con yuca, zanahoria, auyama y tayota |

### 7.4 · Mantener el peso

Usa tus porciones habituales como punto de partida si tu peso está estable. Alterna habichuelas, guandules y lentejas, y aprovecha las frutas de temporada.

| Día | Desayuno | Almuerzo | Merienda opcional | Cena |
|---|---|---|---|---|
| Día 1 | Mangú con huevo, cebolla y aguacate, acompañado de lechosa | La bandera con arroz, habichuelas rojas, pollo guisado y ensalada verde | Una naranja con maní tostado | Crema de auyama con pollo desmenuzado y casabe |
| Día 2 | Avena en leche con canela, guineo maduro y maní | Moro de guandules con pescado guisado y ensalada de repollo | Yogur natural con piña | Yuca con huevo revuelto, tomate y aguacate |
| Día 3 | Pan integral con queso blanco, tomate y huevo, con melón | Res magra guisada con arroz, habichuelas negras y ensalada de tayota | Mango picado | Pastelón de berenjena con pollo y plátano maduro al horno |
| Día 4 | Guineítos verdes con huevo, aguacate y cebolla | Locrio de pollo con ensalada de remolacha, repollo y zanahoria | Lechosa con yogur natural | Sopa de lentejas con auyama, yautía y cilantro, acompañada de casabe |
| Día 5 | Batata asada con queso blanco y huevo hervido, con una mandarina | Arroz con guandules, lomo de cerdo guisado y ensalada de pepino | Guayaba y maní sin sal | Espaguetis con pollo, tomate fresco, ají cubanela y ensalada de repollo |
| Día 6 | Casabe con aguacate, revoltillo de huevo y piña | Dorado al horno con yuca encebollada y ensalada de tomate y lechuga | Yogur natural con avena | Moro de habichuelas negras con vegetales salteados y huevo a la plancha |
| Día 7 | Arepa de maíz al horno con poca azúcar, leche y lechosa | Sancocho de pollo y res con víveres, aguacate y ensalada verde | Guineo maduro con maní tostado | Sándwich integral de pollo con tomate, pepino y aguacate |

### 7.5 · Mejorar el rendimiento

Organiza la merienda según tu horario y tolerancia. Si entrenas pronto, puedes reservar la fruta para antes y combinar el resto con la comida posterior. Toma agua durante el día.

| Día | Desayuno | Almuerzo | Merienda opcional | Cena |
|---|---|---|---|---|
| Día 1 | Avena en leche con guineo maduro, canela y huevo hervido aparte | Arroz con habichuelas rojas, pechuga a la plancha y ensalada de tomate y aguacate | Lechosa con yogur natural y avena | Pescado guisado con puré de yautía, zanahoria y tayota |
| Día 2 | Mangú con huevos y cebolla salteada, con una naranja | Locrio de pollo con maíz, ensalada verde y aguacate | Guineo maduro con un vaso de leche | Espaguetis con res magra molida, tomate y vegetales salteados |
| Día 3 | Pan integral con pollo y aguacate, acompañado de piña | Moro de guandules con tilapia al horno, remolacha y pepino | Batida de leche con mango y avena sin azúcar añadida | Yuca hervida con pollo encebollado y ensalada de repollo |
| Día 4 | Yautía majada con huevo, queso blanco y tomate | Arroz con lentejas, pollo al horno y ensalada de zanahoria y repollo | Melón con yogur natural y avena | Asopao de pescado con arroz, auyama, cilantro y aguacate |
| Día 5 | Avena con leche, lechosa y maní tostado | Pastelón de plátano maduro con pollo desmenuzado, acompañado de ensalada verde | Mandarina y pan integral con queso blanco | Moro de habichuelas rojas con huevo y vegetales salteados |
| Día 6 | Batata hervida con huevos revueltos y una naranja | Pollo guisado con arroz con maíz, guandules y ensalada de pepino | Yogur natural con guineo maduro | Sardinas en salsa criolla con guineítos verdes y ensalada de tomate y aguacate |
| Día 7 | Casabe con huevo y aguacate, acompañado de leche y piña | Sancocho de pollo con yautía, plátano, maíz, arroz y ensalada de repollo | Batida de guineo maduro, leche y avena sin azúcar añadida | Pasta con pollo, auyama y ají cubanela, acompañada de ensalada verde |

## 8. Sustituciones para la compra en RD

| Grupo | Opciones del colmado, mercado o supermercado |
|---|---|
| Víveres | Si sube la yautía, usa yuca, batata, plátano verde o guineítos verdes hervidos. Escoge uno para acompañar la comida. |
| Cereales | Si no tienes arroz integral, usa el arroz que tengas en casa con habichuelas y ensalada. El casabe puede acompañar una sopa en lugar del pan. |
| Legumbres | En el moro o como acompañamiento, alterna habichuelas rojas, negras, guandules y lentejas según el precio. |
| Pescado | Si el dorado está caro, elige tilapia o sardinas. Para las enlatadas, busca opciones con menos sal y escúrrelas. |
| Carnes y huevos | Para un guiso económico, cambia la pechuga por muslo de pollo sin piel. Otra opción para acompañar los víveres es huevo con habichuelas. |
| Vegetales | Si falta lechuga, prepara repollo con zanahoria y limón. Si no hay tayota, usa berenjena o auyama guisada. |
| Frutas | Compra la fruta de temporada que te resulte más económica entre lechosa, piña, naranja, mango, guayaba, melón o guineo maduro. Prefiere la fruta entera. |
| Grasas | Si el aguacate está caro, puedes incluir maní tostado sin sal o semillas de auyama en otra comida, siempre que los toleres. |

## 9. Referencias y límites

Los menús son propuestas originales para DominicanFit. Las fuentes siguientes orientan la selección de alimentos y las proporciones generales. Las cantidades individuales dependen de las necesidades del cliente. La aplicación no calcula déficits, superávits ni equivalencias exactas. Antes de publicar, se recomienda una revisión de los menús por un profesional de nutrición en República Dominicana.

- [Guías alimentarias de la República Dominicana · El pilón de la alimentación y nutrición](https://www.fao.org/fileadmin/user_upload/red-icean/docs/Dominican%20Republic_FBDG.pdf). Grupos de alimentos y uso local de habichuelas y cereales.
- [OMS · Alimentación saludable](https://www.who.int/es/news-room/fact-sheets/detail/healthy-diet). Variedad, frutas, vegetales, legumbres y moderación de azúcares y sal.
- [Health Canada · Cómo combinar los grupos de alimentos en el plato](https://www.canada.ca/en/health-canada/services/food-guide/eating-support/cooking/make-healthy-meals-plate.html). Referencia visual de proporciones. La adaptación con víveres es una decisión de DominicanFit.
- [Sports Dietitians Australia · Increasing muscle mass](https://www.sportsdietitians.com.au/wp-content/uploads/2015/04/110519-Increasing-Muscle-Mass_PV.pdf). Energía, proteína y entrenamiento de fuerza.

**Base técnica consultada** · SDD 1.2 de DominicanFit, instrucciones del proyecto, contrato Livewire, SDD de Mis rutinas R1/R2 y migración de R1. Verificar los cambios posteriores en la aplicación antes de migrar.

<?php

declare(strict_types=1);

namespace App\Support\DominicanFit;

final class GuiaPublica
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function todas(): array
    {
        return [
            'como-bajar-de-peso' => [
                'slug' => 'como-bajar-de-peso', 'status' => 'published', 'title' => 'Cómo bajar de peso con hábitos sostenibles | DominicanFit',
                'h1' => 'Cómo bajar de peso sin dejar de comer lo que te gusta', 'description' => '¿Quieres rebajar y no sabes por dónde empezar? Organiza tus comidas, elige una actividad para tu semana y aprende a comparar tus avances.', 'category' => 'Bajar de peso',
                'summary' => 'Empieza con dos decisiones observables: arma comidas regulares con alimentos que ya conoces y reserva momentos realistas para moverte. Una sola medición no cuenta toda la historia.',
                'sections' => [
                    ['heading' => '¿Por dónde empiezo si quiero rebajar?', 'paragraphs' => ['Escoge una comida del día para ordenar primero. Por ejemplo, conserva el arroz y las habichuelas, agrega una fuente de proteína y completa con vegetales o ensalada. Luego elige tres momentos de caminata de 20 a 30 minutos que realmente quepan en tu semana.', 'La pérdida de peso depende de muchos factores. El CDC recomienda combinar patrones de alimentación, actividad física, sueño suficiente y manejo del estrés; si tienes una condición médica o tomas medicamentos, conversa con un profesional.'], 'items' => ['Anota durante siete días qué comiste, cuándo te moviste y cómo dormiste.', 'Cambia una decisión a la vez para saber qué te ayuda.', 'Observa tendencias semanales, no una cifra aislada.']],
                    ['heading' => 'Cómo organizar un plato dominicano', 'paragraphs' => ['Usa el plato como una guía flexible, no como una regla médica: una parte de vegetales o ensalada, una parte de proteína como pollo, huevos o habichuelas y una porción de arroz, yuca, batata o plátano. Ajusta la cantidad a tu hambre, actividad, salud y recomendaciones profesionales.']],
                    ['heading' => 'Qué actividad cabe en tu semana', 'paragraphs' => ['Caminar a paso que acelere la respiración sin impedir conversar puede ser un punto de partida. Las guías de la OMS para adultos indican 150 a 300 minutos semanales de actividad moderada y fortalecimiento de los principales grupos musculares al menos dos días, pero cualquier actividad segura es mejor que ninguna.']],
                    ['heading' => 'Cómo comparar tus mediciones', 'paragraphs' => ['Registra la fecha, la hora, el método y las condiciones. Compara mediciones tomadas de forma parecida y revisa el promedio o la dirección de varias semanas. Una variación de un día no demuestra por sí sola pérdida de grasa ni músculo.'], 'items' => ['Semana 1: 3 caminatas, 5 noches con horario estable, 4 comidas registradas.', 'Semana 2: 4 caminatas, 6 noches con horario estable, 6 comidas registradas.', 'Siguiente decisión: mantener la caminata y preparar una comida en casa.']],
                ], 'related' => ['dieta-dominicana-para-bajar-de-peso', 'como-rebajar-la-barriga', 'rutina-de-ejercicios-en-casa'],
                'sources' => [['label' => 'CDC: pasos para perder peso', 'url' => 'https://www.cdc.gov/healthy-weight-growth/losing-weight/'], ['label' => 'OMS: actividad física', 'url' => 'https://www.who.int/europe/news-room/fact-sheets/item/physical-activity/']],
            ],
            'dieta-dominicana-para-bajar-de-peso' => [
                'slug' => 'dieta-dominicana-para-bajar-de-peso', 'status' => 'published', 'title' => 'Dieta para bajar de peso con comida dominicana | DominicanFit',
                'h1' => 'Menú dominicano de 7 días para bajar de peso', 'description' => 'Consulta siete días de desayunos, almuerzos y cenas con alimentos dominicanos, una lista de compras y alternativas según tu presupuesto.', 'category' => 'Bajar de peso',
                'summary' => 'Este es un menú de ejemplo, no una dieta universal. Reutiliza ingredientes, ajusta porciones a tus necesidades y cambia alimentos según disponibilidad, presupuesto, alergias y orientación profesional.',
                'sections' => [
                    ['heading' => 'Cómo usar este menú de ejemplo', 'paragraphs' => ['Elige la combinación que te resulte práctica y agrega agua según tu sed. No necesitas eliminar el arroz, los víveres ni las habichuelas para comer de forma más organizada. Si tienes diabetes, enfermedad renal, embarazo, alergias u otra situación clínica, busca orientación individual antes de usarlo.']],
                    ['heading' => 'Del día 1 al día 7', 'days' => [
                        ['heading' => 'Día 1', 'items' => ['Desayuno: avena con guineo y canela.', 'Almuerzo: pollo guisado, arroz, habichuelas y ensalada.', 'Cena: yuca hervida, huevos y tomate.']],
                        ['heading' => 'Día 2', 'items' => ['Desayuno: huevos revueltos, pan integral y fruta.', 'Almuerzo: pescado, batata asada y ensalada.', 'Cena: habichuelas guisadas con plátano hervido y aguacate.']],
                        ['heading' => 'Día 3', 'items' => ['Desayuno: yogur natural con avena y fruta.', 'Almuerzo: pollo al horno, arroz y vegetales salteados.', 'Cena: ensalada con habichuelas, maíz y huevo.']],
                        ['heading' => 'Día 4', 'items' => ['Desayuno: mangú con huevo y cebolla, con fruta al lado.', 'Almuerzo: carne magra guisada, yautía y ensalada.', 'Cena: sopa de vegetales con pollo desmenuzado.']],
                        ['heading' => 'Día 5', 'items' => ['Desayuno: avena con leche o bebida fortificada y papaya.', 'Almuerzo: moro de habichuelas con pollo y ensalada.', 'Cena: batata, atún y vegetales.']],
                        ['heading' => 'Día 6', 'items' => ['Desayuno: tortilla de huevos con vegetales y pan.', 'Almuerzo: pescado guisado, arroz y habichuelas.', 'Cena: plátano hervido con queso y ensalada.']],
                        ['heading' => 'Día 7', 'items' => ['Desayuno: yogur o leche, guineo y avena.', 'Almuerzo: pollo guisado, yuca y ensalada.', 'Cena: arroz con habichuelas, huevo y vegetales.']],
                    ]],
                    ['heading' => 'Lista de compras', 'items' => ['Arroz, avena, pan, plátano, yuca, batata y yautía.', 'Habichuelas, huevos, pollo, pescado, atún y yogur natural.', 'Tomate, cebolla, repollo, zanahoria, pepino, hojas verdes y frutas de temporada.']],
                    ['heading' => 'Qué sustituir si cambia tu presupuesto', 'paragraphs' => ['Cambia pollo o pescado por huevos y habichuelas; usa el vívere disponible en vez de comprar uno específico; elige fruta de temporada y vegetales congelados o en oferta. La sustitución debe mantener variedad y ser segura para tu salud.']],
                ], 'related' => ['como-bajar-de-peso', 'rutina-de-ejercicios-en-casa'],
                'sources' => [['label' => 'CDC: pérdida de peso saludable', 'url' => 'https://www.cdc.gov/healthy-weight-growth/losing-weight/']],
            ],
            'como-aumentar-masa-muscular' => [
                'slug' => 'como-aumentar-masa-muscular', 'status' => 'published', 'title' => 'Cómo aumentar masa muscular paso a paso | DominicanFit',
                'h1' => 'Cómo ganar masa muscular con entrenamiento, comida y descanso', 'description' => 'Aprende a organizar una semana de fuerza, elegir comidas y llevar un registro de tus ejercicios para saber cuándo ajustar tu rutina.', 'category' => 'Ganar músculo',
                'summary' => 'Ganar músculo requiere práctica de fuerza, alimentación suficiente y descanso. Registra el ejercicio para ver si aumentan de forma gradual las repeticiones, la carga o el control del movimiento.',
                'sections' => [
                    ['heading' => 'Cómo empezar a entrenar fuerza', 'paragraphs' => ['Haz dos o tres sesiones de cuerpo completo con movimientos que puedas ejecutar con control: sentarte y levantarte, empujar, halar, elevar la cadera y cargar un objeto. Comienza con una dificultad que permita terminar con técnica estable.']],
                    ['heading' => 'Cómo registrar y ajustar la dificultad', 'paragraphs' => ['Ejemplo ficticio para sentadilla: semana 1, 2 series de 8 repeticiones con una mochila ligera y esfuerzo percibido 6/10; semana 2, 2 series de 10 con la misma mochila y esfuerzo 7/10. Solo aumenta la dificultad si la técnica se mantiene y no aparece dolor fuera de lo esperado.']],
                    ['heading' => 'Qué comer durante la semana', 'paragraphs' => ['Incluye proteína en comidas como huevos, habichuelas, pollo, pescado, yogur, leche, tofu o frutos secos, además de carbohidratos y vegetales. La proteína por sí sola no construye músculo: el entrenamiento de resistencia y la energía total también importan.']],
                    ['heading' => 'Cómo organizar el descanso', 'paragraphs' => ['Deja tiempo entre sesiones que trabajen los mismos músculos y cuida el sueño. Si el dolor es intenso, persistente o viene con lesión, detén el ejercicio y consulta.']],
                ], 'related' => ['proteina-para-aumentar-masa-muscular', 'que-comer-para-aumentar-masa-muscular', 'ejercicios-de-fuerza-en-casa', 'como-dormir-mejor'],
                'sources' => [['label' => 'OMS: actividad física', 'url' => 'https://www.who.int/europe/news-room/fact-sheets/item/physical-activity/'], ['label' => 'MedlinePlus: nutrición y rendimiento', 'url' => 'https://medlineplus.gov/ency/article/002458.htm']],
            ],
            'proteina-para-aumentar-masa-muscular' => [
                'slug' => 'proteina-para-aumentar-masa-muscular', 'status' => 'published', 'title' => 'Proteína para aumentar masa muscular | DominicanFit',
                'h1' => '¿Qué proteína elegir para aumentar masa muscular?', 'description' => 'Compara fuentes de proteína como huevos, habichuelas, pollo y yogur. Aprende a leer una etiqueta y a valorar si necesitas un suplemento.', 'category' => 'Ganar músculo',
                'summary' => 'La mejor fuente es la que puedes comer de forma segura, variada y constante. Compara el alimento completo, su preparación y la porción; no confundas el peso del alimento con los gramos de proteína.',
                'sections' => [
                    ['heading' => 'Cómo comparar fuentes de proteína', 'table' => [['Alimento', 'Porción de referencia', 'Qué observar'], ['Huevo', '1 unidad', 'Preparación y tamaño'], ['Habichuelas cocidas', '1 taza', 'Fibra y acompañamientos'], ['Pollo cocido', 'Porción habitual', 'Corte y método de cocción'], ['Yogur natural', 'Envase o porción indicada', 'Etiqueta y azúcar añadida']]],
                    ['heading' => 'Qué aporta cada porción', 'paragraphs' => ['Las cifras cambian por marca, tamaño, corte y preparación. Usa la etiqueta del producto o una base de datos nutricional confiable para el dato exacto. Esta tabla orienta la comparación, no sustituye una medición nutricional individual.']],
                    ['heading' => 'Cómo leer la etiqueta', 'items' => ['Busca el tamaño de porción y cuántas porciones contiene el envase.', 'Compara gramos de proteína por porción, no el peso total del alimento.', 'Revisa sodio, azúcares y alérgenos según tus necesidades.']],
                    ['heading' => 'Cuándo consultar sobre suplementos', 'paragraphs' => ['No necesitas un suplemento solo por entrenar. Si consideras proteína en polvo, tienes enfermedad renal, tomas medicamentos, estás embarazada o tienes una alergia, consulta a un profesional. MedlinePlus señala que la evidencia y las interacciones dependen del producto y de la persona.']],
                ], 'related' => ['como-aumentar-masa-muscular', 'que-comer-para-aumentar-masa-muscular', 'desayunos-para-aumentar-masa-muscular'],
                'sources' => [['label' => 'MedlinePlus: proteínas alimentarias', 'url' => 'https://medlineplus.gov/dietaryproteins.html'], ['label' => 'MedlinePlus: proteína de suero', 'url' => 'https://medlineplus.gov/druginfo/natural/833.html']],
            ],
            'que-comer-para-aumentar-masa-muscular' => [
                'slug' => 'que-comer-para-aumentar-masa-muscular', 'status' => 'published', 'title' => 'Qué comer para aumentar masa muscular | DominicanFit',
                'h1' => 'Qué comer para ganar músculo con alimentos dominicanos', 'description' => 'Arma un día de comidas con ingredientes dominicanos. Compara opciones para entrenar por la mañana o por la tarde y prepara tu compra.', 'category' => 'Ganar músculo',
                'summary' => 'Organiza un día completo con proteína, carbohidratos, frutas o vegetales y líquidos. El objetivo es que la comida acompañe el entrenamiento, no perseguir un número universal.',
                'sections' => [
                    ['heading' => 'Cómo combinar los alimentos', 'paragraphs' => ['Una comida práctica puede juntar arroz o víveres, habichuelas o una proteína animal, vegetales y fruta según el momento. Repite ingredientes para hacer la compra más simple y cambia la preparación para no aburrirte.']],
                    ['heading' => 'Un día de comidas si entrenas temprano', 'items' => ['Antes: guineo con yogur o avena, según tolerancia.', 'Después: huevos con mangú y fruta, o arroz con habichuelas y pollo si es tu comida principal.', 'Resto del día: almuerzo con pescado o pollo y cena con habichuelas, huevos y vegetales.']],
                    ['heading' => 'Alternativas si entrenas por la tarde', 'items' => ['Desayuno: avena, huevos o yogur con fruta.', 'Almuerzo: arroz, habichuelas, pollo y ensalada.', 'Antes de entrenar: batata o pan con huevo; después: una comida completa que incluya proteína.']],
                    ['heading' => 'Qué comprar y preparar con antelación', 'items' => ['Cocina una olla de habichuelas y una base de arroz o víveres.', 'Deja huevos, pollo o pescado listos en porciones seguras y refrigeradas.', 'Lava y corta vegetales; usa recipientes etiquetados con fecha.']],
                ], 'related' => ['proteina-para-aumentar-masa-muscular', 'desayunos-para-aumentar-masa-muscular', 'como-aumentar-masa-muscular'],
                'sources' => [['label' => 'MedlinePlus: nutrición y rendimiento', 'url' => 'https://medlineplus.gov/ency/article/002458.htm']],
            ],
            'como-rebajar-la-barriga' => [
                'slug' => 'como-rebajar-la-barriga', 'status' => 'published', 'title' => 'Cómo rebajar la barriga y medir tu cintura | DominicanFit',
                'h1' => '¿Cómo rebajar la barriga y saber si estás avanzando?', 'description' => 'Revisa qué se sabe sobre la grasa abdominal, qué pueden hacer los ejercicios de abdomen y cómo comparar tus medidas de cintura.', 'category' => 'Bajar de peso',
                'summary' => 'No puedes elegir con precisión de qué zona perder grasa. Sí puedes combinar hábitos sostenibles y medir tu cintura de forma consistente para observar cambios sin convertir una medida en diagnóstico.',
                'sections' => [
                    ['heading' => '¿Se puede elegir dónde perder grasa?', 'paragraphs' => ['Los abdominales fortalecen la zona, pero no garantizan que la grasa se pierda justo allí. La pérdida de grasa responde al conjunto de alimentación, actividad, sueño, genética y otros factores. Desconfía de promesas de reducción localizada.']],
                    ['heading' => 'Qué aportan los abdominales', 'paragraphs' => ['Incluye planchas, dead bug o variantes que puedas hacer con control, junto con fuerza de cuerpo completo y actividad aeróbica. Una rutina debe adaptarse a tu nivel y no producir dolor agudo.']],
                    ['heading' => 'Cómo medir la cintura de forma consistente', 'items' => ['Mide de pie, al final de una exhalación normal y sin apretar la cinta.', 'Usa el mismo punto anatómico y la misma cinta cada vez.', 'Registra fecha, hora y condiciones; toma dos lecturas si la primera parece dudosa.', 'Compara cada dos o cuatro semanas, no varias veces al día.']],
                    ['heading' => 'Qué cambios observar', 'paragraphs' => ['Una tabla ficticia puede mostrar: 1 de diciembre, 92 cm; 15 de diciembre, 91.5 cm; 29 de diciembre, 92 cm. La lectura correcta es que hay variación y todavía se necesitan más observaciones, no que una semana determinó el resultado.']],
                ], 'related' => ['como-bajar-de-peso', 'rutina-de-ejercicios-en-casa'],
                'sources' => [['label' => 'CDC: actividad física y peso', 'url' => 'https://www.cdc.gov/healthy-weight-growth/physical-activity/']],
            ],
            'rutina-de-ejercicios-en-casa' => [
                'slug' => 'rutina-de-ejercicios-en-casa', 'status' => 'published', 'title' => 'Rutina de ejercicios en casa sin equipo | DominicanFit',
                'h1' => 'Rutina de 3 días en casa para principiantes sin equipo', 'description' => 'Sigue una rutina de tres días sin equipo. Consulta los movimientos de cada sesión, cómo hacerlos y qué alternativa elegir si estás empezando.', 'category' => 'Entrenar en casa',
                'summary' => 'Reserva tres sesiones cortas, deja al menos un día fácil entre ellas y empieza con movimientos que puedas controlar. Reduce repeticiones o usa una variante más sencilla cuando lo necesites.',
                'sections' => [
                    ['heading' => 'Qué espacio necesitas', 'paragraphs' => ['Un área despejada, calzado estable y agua son suficientes. Calienta con cinco minutos de marcha suave, movilidad de hombros y cadera. Detén la sesión si aparece dolor agudo, mareo o falta de aire fuera de lo esperado.']],
                    ['heading' => 'Día 1: cuerpo completo', 'items' => ['Sentadilla a una silla: 2 series de 8 a 10.', 'Flexión contra la pared: 2 series de 6 a 10.', 'Puente de glúteos: 2 series de 8 a 12.', 'Marcha en el sitio: 3 intervalos de 30 segundos.']],
                    ['heading' => 'Día 2: movilidad y control', 'items' => ['Marcha suave: 5 minutos.', 'Bird-dog: 2 series de 6 por lado.', 'Bisagra de cadera sin peso: 2 series de 8.', 'Estiramientos suaves sin rebotes: 5 minutos.']],
                    ['heading' => 'Día 3: fuerza básica', 'items' => ['Zancada asistida o paso atrás corto: 2 series de 6 por lado.', 'Flexión inclinada: 2 series de 6 a 10.', 'Plancha elevada: 3 repeticiones de 15 a 20 segundos.', 'Subir y bajar un escalón bajo: 2 series de 6 por lado.']],
                    ['heading' => 'Cómo adaptar cada movimiento', 'paragraphs' => ['Haz menos repeticiones, acorta el rango o usa una superficie más alta. La siguiente semana cambia una sola variable: una repetición adicional, una serie o un poco más de control.']],
                    ['heading' => 'Cómo organizar la siguiente semana', 'paragraphs' => ['Ejemplo: lunes día 1, miércoles día 2, viernes día 3. Camina otros días si te resulta cómodo. Las recomendaciones generales de actividad son una referencia, no una obligación inmediata para alguien que está comenzando.']],
                ], 'related' => ['ejercicios-de-fuerza-en-casa', 'como-bajar-de-peso', 'como-dormir-mejor'],
                'sources' => [['label' => 'OMS: actividad física', 'url' => 'https://www.who.int/europe/news-room/fact-sheets/item/physical-activity/']],
            ],
            'como-dormir-mejor' => [
                'slug' => 'como-dormir-mejor', 'status' => 'published', 'title' => 'Cómo dormir mejor y organizar tu descanso | DominicanFit',
                'h1' => '¿Qué puedes hacer para dormir mejor esta noche?', 'description' => 'Organiza una rutina antes de acostarte, lleva un registro de siete noches y descubre qué señales conviene comentar con un profesional.', 'category' => 'Dormir mejor',
                'summary' => 'Esta noche prueba una rutina simple: hora de levantarte estable, luz más tenue antes de dormir y una habitación fresca, tranquila y oscura. Registra lo que ocurre durante siete noches.',
                'sections' => [
                    ['heading' => 'Qué revisar durante el día', 'items' => ['Anota la hora a la que te levantaste y si recibiste luz natural.', 'Mueve el cuerpo durante el día, evitando que la sesión intensa quede pegada a la hora de dormir.', 'Revisa si la cafeína, el alcohol o una comida pesada aparecen cerca de la noche.']],
                    ['heading' => 'Cómo preparar tu noche', 'paragraphs' => ['El NHLBI recomienda mantener horarios parecidos, reservar un período tranquilo antes de dormir y cuidar que el dormitorio sea fresco, silencioso y oscuro. La misma rutina no funciona igual para todos: ajústala a tu trabajo, familia y seguridad.']],
                    ['heading' => 'Registro de siete noches', 'table' => [['Noche', 'Me acosté', 'Me levanté', 'Descanso percibido'], ['1', '10:30 p. m.', '6:30 a. m.', 'Regular'], ['2', '10:45 p. m.', '6:30 a. m.', 'Mejor'], ['3', '11:30 p. m.', '6:30 a. m.', 'Bajo'], ['4–7', 'Completa tus datos', 'Completa tus datos', '1 a 5']]],
                    ['heading' => 'Cuándo buscar ayuda', 'paragraphs' => ['Comenta con un profesional si los problemas persisten, afectan tu funcionamiento, hay ronquidos fuertes con pausas respiratorias, somnolencia peligrosa o necesitas usar medicamentos o suplementos para dormir. Esta guía no diagnostica ni prescribe.']],
                ], 'related' => ['como-aumentar-masa-muscular', 'rutina-de-ejercicios-en-casa'],
                'sources' => [['label' => 'NHLBI: hábitos de sueño saludable', 'url' => 'https://www.nhlbi.nih.gov/health/sleep-deprivation/healthy-sleep-habits']],
            ],
            'ejercicios-de-fuerza-en-casa' => [
                'slug' => 'ejercicios-de-fuerza-en-casa', 'status' => 'published', 'title' => 'Ejercicios de fuerza en casa con mancuernas | DominicanFit',
                'h1' => 'Cómo entrenar fuerza en casa con un par de mancuernas', 'description' => 'Aprende a organizar una sesión de fuerza con mancuernas, revisar tu técnica y anotar repeticiones y cargas en libras o kilogramos.', 'category' => 'Entrenar en casa',
                'summary' => 'Elige una carga que te deje controlar el movimiento y anota peso, repeticiones y esfuerzo. Puedes progresar con el mismo par de mancuernas aumentando repeticiones, series o control.',
                'sections' => [
                    ['heading' => 'Cómo elegir una carga inicial', 'paragraphs' => ['Haz una prueba con 8 repeticiones lentas. La carga es razonable si las últimas repeticiones cuestan pero conservas postura y recorrido, sin dolor agudo. 10 lb son aproximadamente 4.5 kg; usa una calculadora o etiqueta para convertir y no mezcles unidades.']],
                    ['heading' => 'Movimientos para una sesión de cuerpo completo', 'items' => ['Sentadilla con mancuernas: 2 a 3 series de 6 a 12.', 'Remo inclinado: 2 a 3 series de 6 a 12.', 'Press de hombros sentado: 2 series de 6 a 10.', 'Peso muerto rumano: 2 series de 6 a 10.', 'Caminata del granjero: 2 recorridos cortos.']],
                    ['heading' => 'Qué revisar en la técnica', 'items' => ['Mantén el peso cerca del cuerpo.', 'Respira sin aguantar el aire por mucho tiempo.', 'Usa un rango que puedas controlar.', 'Deja el suelo despejado y revisa el agarre de la mancuerna.']],
                    ['heading' => 'Cómo progresar con el mismo par', 'paragraphs' => ['Registra: semana 1, 2×8 con 10 lb; semana 2, 2×10 con 10 lb; semana 3, 3×8 con 10 lb. Si la técnica empeora, conserva la semana anterior. La fuerza no se evalúa por una sola sesión.']],
                ], 'related' => ['rutina-de-ejercicios-en-casa', 'como-aumentar-masa-muscular'],
                'sources' => [['label' => 'OMS: actividad física', 'url' => 'https://www.who.int/europe/news-room/fact-sheets/item/physical-activity/']],
            ],
            'desayunos-para-aumentar-masa-muscular' => [
                'slug' => 'desayunos-para-aumentar-masa-muscular', 'status' => 'published', 'title' => '5 desayunos para aumentar masa muscular | DominicanFit',
                'h1' => 'Cinco desayunos dominicanos para ganar masa muscular', 'description' => 'Prepara cinco desayunos con ingredientes como avena, huevos, yogur y plátano. Incluye opciones rápidas y sustituciones para variar la semana.', 'category' => 'Ganar músculo',
                'summary' => 'Cada desayuno combina una fuente de proteína con energía y fruta o vegetales. Las recetas son ejemplos: ajusta la porción, la tolerancia y el presupuesto a tu situación.',
                'sections' => [
                    ['heading' => 'Cómo armar el desayuno', 'paragraphs' => ['Escoge una proteína, un alimento que te dé energía para el día y una fruta o vegetal. Si entrenas temprano, prueba una porción que toleres antes y completa después. No se dan valores nutricionales inventados: las cantidades y marcas cambian.']],
                    ['heading' => 'Cinco recetas paso a paso', 'recipes' => [
                        ['heading' => '1. Avena con guineo y yogur', 'items' => ['Cocina avena con agua o leche.', 'Agrega guineo, canela y yogur natural al servir.', 'Sin lácteos: usa una bebida fortificada y una fuente alternativa de proteína.']],
                        ['heading' => '2. Mangú con huevos', 'items' => ['Hierve y maja plátano.', 'Sirve con huevos y cebolla cocida.', 'Acompaña con fruta o vegetales según disponibilidad.']],
                        ['heading' => '3. Pan con huevo y aguacate', 'items' => ['Tuesta pan.', 'Agrega huevo cocido o revuelto y aguacate.', 'Completa con tomate o una fruta.']],
                        ['heading' => '4. Batida de avena y yogur', 'items' => ['Mezcla yogur natural, avena, guineo y agua.', 'Revisa ingredientes y azúcares si usas un producto empacado.', 'Sin lácteos: sustituye por bebida fortificada.']],
                        ['heading' => '5. Arroz, habichuelas y huevo', 'items' => ['Usa sobras refrigeradas de forma segura.', 'Calienta arroz y habichuelas y agrega huevo.', 'Añade fruta o vegetales para completar.']],
                    ]],
                    ['heading' => 'Qué puedes preparar la noche anterior', 'items' => ['Deja avena porcionada y fruta lavada.', 'Hierve huevos y refrigéralos según prácticas seguras.', 'Cocina habichuelas o arroz y etiqueta la fecha.']],
                    ['heading' => 'Sustituciones según tu despensa', 'paragraphs' => ['Cambia yogur por leche o una alternativa fortificada; guineo por papaya; plátano por batata o yuca; huevos por habichuelas o tofu. Revisa alergias y consulta si tienes restricciones médicas.']],
                ], 'related' => ['que-comer-para-aumentar-masa-muscular', 'proteina-para-aumentar-masa-muscular'],
                'sources' => [['label' => 'MedlinePlus: proteínas alimentarias', 'url' => 'https://medlineplus.gov/dietaryproteins.html'], ['label' => 'MedlinePlus: nutrición y rendimiento', 'url' => 'https://medlineplus.gov/ency/article/002458.htm']],
            ],
        ];
    }

    /** @return array<string, array<string, mixed>> */
    public static function publicadas(): array
    {
        return array_filter(self::todas(), static fn (array $guide): bool => $guide['status'] === 'published');
    }

    /** @return array<string, mixed>|null */
    public static function buscar(string $slug): ?array
    {
        return self::todas()[$slug] ?? null;
    }

    /** @param array<int, string> $slugs
     * @return array<int, array<string, mixed>>
     */
    public static function relacionadas(array $slugs): array
    {
        return array_values(array_filter(array_map(static fn (string $slug): ?array => self::buscar($slug), $slugs)));
    }
}

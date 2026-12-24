# DominicanFit · AUTH-02 · Registro sencillo y errores junto a cada campo

## Objetivo

Implementa y prueba la mejora del formulario de creación de cuentas de DominicanFit. Una persona que se equivoca debe poder ver qué dato corregir, cómo corregirlo y continuar sin empezar de nuevo. El registro debe resolverse en una sola pantalla, con una acción principal, **Crear cuenta**.

Trabaja en el repositorio actual. Lee sus instrucciones y revisa las rutas, el formulario, las reglas de validación, las traducciones y las pruebas del registro. Identifica las versiones instaladas de Laravel, Livewire y Volt, y reutiliza los componentes Blade y Tailwind existentes. Si existe la especificación AUTH-01, respeta su flujo de verificación. Implementa los cambios y entrega los resultados de las pruebas.

## 1. Facilita el primer intento

- Conserva los campos indispensables que ya exige la aplicación. No añadas un nombre de usuario, confirmación de correo, preguntas de salud, pasos adicionales ni requisitos nuevos. Si ya hay un campo de usuario, trátalo por separado del nombre de la persona. Dos personas pueden llamarse igual.
- Usa etiquetas visibles y breves, siempre por encima del control. El ejemplo dentro del campo es opcional y nunca sustituye a su etiqueta. Marca los campos opcionales si los hay.
- Explica las reglas de contraseña antes de que la persona empiece a escribir. Genera la ayuda y los mensajes a partir de la política vigente. Si pide ocho caracteres, muestra «Usa al menos 8 caracteres». No inventes requisitos ni cambies la política para ajustarla al ejemplo.
- Permite pegar, usar gestores de contraseñas y autocompletar. Configura el teclado y los valores de `autocomplete` según cada dato, incluidos `name`, `email`, `username` si existe y `new-password`. Añade un control accesible «Mostrar contraseña» / «Ocultar contraseña» que conserve el valor y no envíe el formulario.
- Mantén «Crear cuenta» disponible aunque falten datos, de modo que pulsarlo explique qué falta. Evita dobles envíos mientras se procesa la solicitud. Muestra «Creando cuenta…» y recupera el botón si hay un error. Permite enviar con Enter.
- Incluye una vía clara para quien ya tiene cuenta, «¿Ya tienes cuenta? Inicia sesión». Usa las rutas del proyecto.

## 2. Muestra el error donde se corrige

1. Al abrir la página, todos los campos deben verse neutrales. No muestres errores por avanzar con Tab sobre un campo vacío antes del primer intento de envío.
2. Cuando una persona escriba un dato y salga del campo, valida solo ese dato. Evita marcarlo mientras aún lo escribe. Comprueba las contraseñas entre sí cuando la confirmación ya tenga contenido o al enviar.
3. Al pulsar «Crear cuenta», valida todo en el servidor y muestra en el mismo intento todos los campos incorrectos. En cada uno, presenta **un solo mensaje**, el más útil para corregirlo. Prioriza dato vacío, luego formato o requisitos y finalmente disponibilidad.
4. Coloca el mensaje en el mismo bloque del campo, inmediatamente debajo del control, alineado con su borde izquierdo. Mantén la etiqueta y el valor visibles. Usa un borde de error, un indicador visual y texto legible. Nunca sustituyas el contenido del campo con el error ni dependas exclusivamente del color.
5. Si el envío falla, tras actualizar la interfaz mueve el foco al primer campo con error según el orden visual. En móvil, deja visibles la etiqueta, el control y el mensaje por encima del teclado. No robes el foco durante las correcciones individuales.
6. Al corregir un dato, vuelve a evaluar ese campo y retira el aviso tan pronto como sea válido. Conserva los demás avisos y valores. Si cambia la contraseña, vuelve a comprobar su confirmación cuando corresponda. Descarta respuestas tardías que ya no coincidan con el valor actual.
7. Evita ventanas emergentes, avisos fugaces y listas genéricas al principio de la pantalla para errores de campo. Evita también que los mensajes nativos del navegador oculten o dupliquen los de la aplicación. Si usas `novalidate`, mantén la validación completa del servidor.

## 3. Mensajes que debe ver el usuario

Usa español directo, sin nombres internos, códigos técnicos ni reproches. Aplica solo las filas que correspondan al formulario real. Sustituye los valores entre llaves por los datos de la regla antes de mostrar el texto.

| Situación | Dónde aparece | Mensaje |
| --- | --- | --- |
| Falta el nombre | Nombre | Escribe tu nombre. |
| Falta el correo | Correo electrónico | Escribe tu correo electrónico. |
| Correo incompleto o mal escrito | Correo electrónico | Revisa tu correo. Debe tener un formato como nombre@ejemplo.com. |
| Correo duplicado | Correo electrónico | No pudimos registrar este correo. Si ya tienes cuenta, inicia sesión o recupera tu contraseña. |
| Falta el usuario, si se exige | Nombre de usuario | Elige un nombre de usuario. |
| Usuario ocupado | Nombre de usuario | Ese nombre de usuario ya está en uso. Prueba con otro. |
| Falta la contraseña | Contraseña | Crea una contraseña. |
| Contraseña corta | Contraseña | Usa al menos {mínimo} caracteres. |
| Falta un requisito vigente | Contraseña | Indica el requisito que falta, por ejemplo «Agrega un número». |
| Falta repetir la contraseña | Confirmar contraseña | Vuelve a escribir tu contraseña. |
| Las contraseñas difieren | Confirmar contraseña | Las contraseñas no coinciden. Revisa la segunda. |
| Se supera un máximo | Campo correspondiente | Usa como máximo {máximo} caracteres. |
| Falta una aceptación obligatoria existente | Debajo de la casilla y su etiqueta | Acepta los términos para crear tu cuenta. |

En el aviso de correo duplicado, convierte «inicia sesión» y «recupera tu contraseña» en enlaces si existen esas rutas. Conserva cualquier política más estricta de privacidad ya implementada. No reveles si la cuenta está verificada. Para cualquier otra regla del proyecto, redacta una instrucción igualmente concreta. Evita mensajes como «El campo email es obligatorio», «validation.unique» o «Los datos proporcionados no son válidos».

## 4. Implementación y accesibilidad

- Usa las claves reales de validación del componente y los mensajes localizados. Conserva el alcance del cambio en el registro. Si la regla `confirmed` asocia la discrepancia a `password`, dirige solo ese error a `password_confirmation`. Conserva los errores de fortaleza en la primera contraseña. Evita mostrar dos veces el mismo error.
- Usa un identificador único para cada control, etiqueta asociada y mensaje. Relaciona la ayuda y el error con el control mediante `aria-describedby`. Activa `aria-invalid="true"` solo si hay un error. Anuncia los cambios de forma discreta y evita lecturas repetidas. Verifica contraste, foco visible, navegación por teclado y ajuste de los mensajes largos en pantallas estrechas.
- Respeta la identidad visual de DominicanFit, con fondo oscuro, detalles lavanda y acción principal verde lima. Comprueba que los mensajes no tapen otros campos, iconos ni botones.
- Conserva el estado del formulario al fallar la validación. En una actualización Livewire, evita vaciar las contraseñas que siguen en el formulario activo. No las repobles desde el servidor tras una recarga ni las guardes en sesión, almacenamiento del navegador, registros o analítica.
- Reutiliza las reglas del servidor. Con Livewire, usa validación por campo compatible con la versión instalada. Evita consultas de disponibilidad por cada pulsación. Comprueba la unicidad del correo al enviar y aplica la normalización existente. Conserva los índices únicos y traduce conflictos simultáneos conocidos al mensaje del campo correcto. No confundas otros fallos de base de datos con un duplicado.

## 5. Distingue los fallos del servicio

Reserva un aviso persistente junto al botón para problemas que el usuario no puede corregir editando un dato. Si falla la red y se desconoce el resultado, muestra «Se perdió la conexión. Comprueba tu internet y vuelve a intentarlo». Conserva los datos que sigan en pantalla y evita duplicar el alta. Si hay una espera obligatoria, indica cuánto falta según el servidor.

Cuando la cuenta ya se haya creado, sigue el flujo de verificación existente. Si falla el envío del correo, muestra en la pantalla de verificación «Tu cuenta ya está creada. No pudimos enviar el correo de verificación. Intenta reenviarlo en unos minutos». Ofrece **Reenviar correo** con los límites vigentes. No obligues al usuario a registrarse otra vez. Si AUTH-01 aún no está implementado, informa de esa dependencia y conserva el flujo de éxito actual.

## 6. Pruebas y criterios de aceptación

- **Varios errores.** Escribe un nombre válido, un correo incompleto y dos contraseñas válidas de igual longitud que difieran en un carácter. Envía el formulario. Deben aparecer dos avisos, uno bajo el correo y otro bajo la confirmación. El foco debe quedar en el correo. Corrige el correo y comprueba que desaparezca únicamente su aviso.
- **Formulario vacío.** La primera carga no muestra errores. Al enviar, cada campo obligatorio presenta una sola instrucción. El botón vuelve a estar disponible.
- **Identidad.** Dos personas con igual nombre y distintos correos pueden registrarse si los demás datos son válidos y únicos donde corresponda. Un correo repetido se gestiona junto al correo. Si hay usuario único, prueba también el caso de usuario ocupado con correo diferente.
- **Registro válido.** El doble clic crea una sola cuenta y, si está activa la verificación, genera una sola notificación. Simula también un fallo del envío posterior al alta y comprueba que permita el reenvío.
- **Uso real.** Comprueba teclado, pegado, autocompletado, mostrar y ocultar contraseña, lectura de errores y una pantalla de 360 px de ancho. Verifica que el texto de ayuda refleje los límites reales. Comprueba que no se pierdan datos al corregir errores.

Añade o ajusta las pruebas automatizadas del proyecto en un entorno aislado, sin enviar correos reales. Ejecuta primero las pruebas de registro y luego `php artisan test`. Compila los recursos si corresponde. Usa pruebas de navegador cuando estén disponibles para comprobar el foco y la posición de los mensajes. Entrega los archivos modificados, resultados reales y comprobaciones visuales pendientes. No despliegues en producción.

# DominicanFit · AUTH-01 · Verificación del correo al crear una cuenta

## Encargo para el agente de desarrollo

Implementa y prueba la verificación obligatoria del correo electrónico en DominicanFit. Usa la funcionalidad nativa de Laravel 12 y el transporte SMTP de Laravel, inicialmente con Brevo. Trabaja en el repositorio actual, con Livewire, Volt, Blade, Tailwind y MySQL según lo instalado. Entrega cambios funcionales, pruebas y una guía breve de despliegue. No ejecutes el despliegue ni envíes mensajes a clientes reales.

### 1. Inspección inicial

- Lee las instrucciones del repositorio y la documentación de acceso en `docs/` si existe. Revisa `composer.lock`, el modelo de usuario, el esquema de `users`, las rutas web y de autenticación, el registro, el inicio de sesión, la actualización del correo y las pruebas existentes. Usa `php artisan route:list -v` para detectar rutas y middleware ya activos.
- Identifica qué piezas de verificación ya existen y completa las que falten. Conserva las URL y los nombres de rutas que ya funcionen. Evita reinstalar la autenticación, duplicar rutas o registrar el mismo evento dos veces.
- Revisa `config/mail.php`, `config/auth.php` y `.env.example`. No muestres secretos, no modifiques el archivo `.env` real ni sobrescribas cambios ajenos.

### 2. Alta y acceso

1. Valida el correo en el servidor. Aplica la misma normalización al registrar, iniciar sesión y cambiar la dirección. Evita duplicados por espacios o diferencias de mayúsculas. Comprueba la unicidad en la aplicación y en MySQL. Controla también dos altas simultáneas. Ante un duplicado, conserva intacta la cuenta, evita un segundo envío automático y ofrece iniciar sesión o recuperar la contraseña sin revelar el estado de verificación.
2. Comprueba que `User` implemente `Illuminate\Contracts\Auth\MustVerifyEmail` y pueda recibir notificaciones. El campo `email_verified_at` debe admitir nulos. Crea una migración incremental y reversible solo si falta algún elemento del esquema. Si detectas duplicados históricos que impidan crear el índice único, informa del conflicto sin fusionar ni eliminar cuentas.
3. Crea la cuenta con `email_verified_at = null`. Usa el evento `Registered` y el flujo nativo para enviar una sola notificación una vez guardada la cuenta. Evita combinar el envío automático con otro manual durante el alta. Impide que el cliente escriba el campo de verificación desde formularios o propiedades Livewire.
4. Tras el registro o un inicio de sesión con credenciales correctas, permite al usuario pendiente una sesión restringida. Muéstrale el aviso de verificación con opciones para reenviar y cerrar sesión. Si las credenciales son incorrectas, conserva el error normal de acceso.
5. Aplica `auth` y `verified` a los módulos privados existentes, incluidos Hoy, Progreso, Rutinas, Dietas, Sueño, Perfil, Mediciones y sus acciones de lectura y escritura. Comprueba que las acciones Livewire sigan protegidas en solicitudes posteriores. Conserva las restricciones adicionales de cada módulo.
6. Deja accesibles el inicio público, las guías, la privacidad, el sitemap y los flujos públicos de autenticación y recuperación. Evita bucles de redirección en el aviso, la validación, el reenvío y el cierre de sesión.

### 3. Enlace y reenvío

| Operación | Comportamiento esperado |
| --- | --- |
| `verification.notice` | Con sesión, mostrar el aviso si falta verificar. Si ya se verificó, ir al panel. |
| `verification.verify` | GET con `auth` y `signed`. Usa `EmailVerificationRequest` para comprobar el usuario y el correo actual. Ejecuta `fulfill()` cuando proceda y redirige al panel con un mensaje de éxito. |
| `verification.send` o acción Livewire equivalente | POST protegido contra CSRF o acción Livewire autenticada. Envía solo a la dirección actual de la cuenta pendiente. No aceptes un destinatario arbitrario desde el navegador. |

- Configura una vigencia inicial de **60 minutos** mediante la configuración de verificación compatible con la versión instalada. La plantilla debe leer el mismo valor. Usa la URL temporal firmada de Laravel, sin tokens caseros ni enlaces acortados.
- Si se abre el enlace en otro dispositivo sin sesión, solicita iniciar sesión y conserva el destino firmado completo. Tras autenticar a la cuenta correcta, continúa la verificación antes de aplicar la redirección general al aviso. Admite únicamente destinos internos seguros. Si la sesión pertenece a otra cuenta, no verifiques ninguna y permite cambiar de sesión.
- Ante un enlace vencido o alterado, muestra «Este enlace venció o no es válido. Solicita uno nuevo». Ofrece volver al aviso. Limita este manejo a la ruta de verificación sin relajar la validación de firmas de otras rutas.
- Si se vuelve a pulsar un enlace válido ya utilizado, muestra «Tu correo ya está verificado» y conserva la fecha original. Evita repetir el evento `Verified` y cualquier efecto posterior. El reenvío no tiene que revocar enlaces previos aún vigentes para la misma dirección.
- Como límites iniciales, permite un reenvío por minuto y hasta cinco por hora por cuenta, con protección adicional por IP para registro y reenvío. Aplica los límites en el servidor y muestra el tiempo restante en pantalla. Bloquea el doble clic mientras se procesa la acción. No reenvíes al actualizar la página o volver a iniciar sesión.
- Si una persona verificada cambia su correo mediante el flujo autorizado del perfil, valida la nueva dirección, restablece `email_verified_at` a nulo y envía la verificación al nuevo correo. El enlace anterior debe fallar. Si solo cambia el nombre, conserva la verificación. Recuperar la contraseña tampoco debe verificar el correo por accidente.

### 4. Interfaz y mensaje

Reutiliza los componentes de acceso y la identidad de DominicanFit. Mantén el fondo oscuro, los acentos lavanda y el botón verde lima con texto legible. Comprueba móvil, escritorio, navegación con teclado y mensajes de estado accesibles. Usa español en toda la experiencia.

**Pantalla de espera**

> **Revisa tu correo**  
> Para activar tu cuenta de DominicanFit, abre el enlace que enviamos a **{correo}**. Si no lo encuentras, revisa la carpeta de spam.
>
> **Reenviar correo** · **Cerrar sesión**

**Asunto del correo** — Confirma tu correo y activa tu cuenta de DominicanFit

> ¡Hola, {nombre}!
>
> Gracias por registrarte en DominicanFit. Confirma tu correo para acceder a tus rutinas y llevar un registro de tu progreso.
>
> **Verificar mi correo**
>
> Este enlace vence en {minutos} minutos. Si el botón no funciona, copia y pega el siguiente enlace en tu navegador.
>
> {URL firmada}
>
> Si no creaste esta cuenta, puedes ignorar este mensaje.
>
> Equipo de DominicanFit

Personaliza la notificación mediante `VerifyEmail::toMailUsing` o el mecanismo equivalente ya instalado. Escapa los datos dinámicos y proporciona una versión de texto. Usa la misma URL en el botón y en el enlace alternativo. Evita duplicar el enlace de respaldo si ya lo incorpora la plantilla. Al confirmar, muestra «¡Correo verificado! Ya puedes usar DominicanFit».

### 5. Transporte SMTP y errores

Documenta el siguiente ejemplo para producción. Adáptalo a las variables que lea el proyecto. Mantén un transporte local seguro para desarrollo y pruebas. En `.env.example` usa únicamente marcadores de posición.

```dotenv
APP_NAME="DominicanFit"
APP_URL=https://dominicanfit.com
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME="USUARIO_SMTP_DE_BREVO"
MAIL_PASSWORD="CLAVE_SMTP_DE_BREVO"
MAIL_FROM_ADDRESS="cuentas@dominicanfit.com"
MAIL_FROM_NAME="DominicanFit"
```

- Confirma el dominio HTTPS canónico y el remitente autorizado antes del despliegue. Comprueba que `MAIL_URL` no sustituya esos valores. Conserva STARTTLS y la validación del certificado. Revisa la generación de enlaces HTTPS detrás de Apache o de un proxy si corresponde.
- Documenta cómo autenticar el dominio con los registros DNS proporcionados por Brevo, revisar DKIM y DMARC sin duplicar registros existentes, autorizar el remitente y obtener el usuario y la clave SMTP. Nunca incluyas contraseñas reales en Git, capturas o informes.
- Si no hay un trabajador de colas operativo, permite el envío síncrono inicial. Si ya existen colas operativas, respeta la arquitectura y documenta reintentos y fallos. No dependas de un proceso de fondo que no esté configurado.
- Si falla el transporte, conserva la cuenta pendiente y la posibilidad de reintentar. Para un fallo inmediato muestra «Tu cuenta se creó, pero no pudimos enviar el correo. Intenta reenviarlo en unos minutos». Adapta el mensaje si falla un reenvío. No muestres éxito ante un fallo conocido. Registra el incidente sin exponer credenciales, enlaces firmados ni datos de salud. No ocultes errores ajenos al envío.

### 6. Cuentas existentes y despliegue

Conserva todas las fechas de verificación existentes. Antes de activar la restricción en producción, documenta una consulta de solo lectura para contar las cuentas con `email_verified_at IS NULL`. Estas cuentas también quedarán pendientes al activar `verified`. Advierte del impacto, especialmente para administradores, y prueba con una cuenta previa que pueda solicitar el correo. No marques cuentas en masa como verificadas ni envíes correos masivos.

Incluye en la guía para Ubuntu y Apache los pasos necesarios para aplicar migraciones pendientes, si existen, y regenerar la configuración con `php artisan config:cache` tras configurar SMTP. Reinicia trabajadores solo si corresponde. Comprueba con un destinatario controlado en un entorno autorizado la recepción, el remitente, la firma del enlace y la llegada al panel. Si careces de credenciales, deja esa comprobación señalada como pendiente.

### 7. Pruebas y entrega

Usa la base de datos de pruebas y los dobles de Laravel. No envíes correos externos durante la suite. Verifica el comportamiento del enlace generado por la notificación real en al menos una prueba, además de comprobar el envío con `Notification::fake()`.

- Alta válida con fecha nula y una notificación. Alta duplicada sin crear ni sobrescribir otra cuenta.
- Acceso restringido antes de confirmar, incluido intento por URL directa y acción Livewire. Mantén accesibles las páginas públicas.
- Enlace válido con sesión y sin ella, actualización de la fecha, evento único, acceso al panel y segundo clic sin efectos adicionales.
- Enlace vencido, firma modificada, sesión de otra cuenta y correo sustituido. Ninguno debe conceder acceso.
- Reenvío autorizado, límites efectivos, rechazo para usuarios ya verificados, fallo SMTP simulado y reintento posterior.
- Cuenta anterior pendiente, cuenta ya verificada, cambio de nombre y cambio real de correo.

Ejecuta las pruebas específicas y después `php artisan test` en un entorno aislado. Compila los recursos si modificaste el frontend y el proyecto lo requiere. Entrega una lista breve de archivos modificados, decisiones, comandos ejecutados, resultados reales, pasos de configuración pendientes y procedimiento de reversión sin borrar usuarios. Distingue las pruebas simuladas de la entrega real por SMTP.

## Referencias oficiales

- [Verificación de correo en Laravel 12](https://laravel.com/docs/12.x/verification)
- [Configuración SMTP de Laravel 12](https://github.com/laravel/laravel/blob/12.x/config/mail.php)
- [Envíos transaccionales con Brevo SMTP](https://help.brevo.com/hc/es/articles/7924908994450)
- [Autenticación del dominio en Brevo](https://help.brevo.com/hc/es/articles/12163873383186)
- [Límites del plan gratuito](https://help.brevo.com/hc/es/articles/208580669)

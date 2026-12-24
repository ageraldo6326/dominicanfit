# AUTH-01 · Guía breve de despliegue

## SMTP de Brevo

Configura estas variables en el entorno autorizado de producción. Los valores de usuario, clave y remitente son marcadores: nunca deben copiarse al repositorio.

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

En Brevo, autentica el dominio siguiendo los registros DNS que proporciona el panel, comprueba que no existan registros DKIM o DMARC duplicados, y autoriza el remitente `cuentas@dominicanfit.com`. Conserva STARTTLS y la validación del certificado del servidor. Si el dominio canónico real es distinto de `dominicanfit.com`, usa ese dominio en `APP_URL` y en el remitente autorizado.

Después de editar el entorno:

```bash
php artisan migrate --force
php artisan config:cache
```

Para probar el transporte sin crear una cuenta ni modificar `users`, ejecuta:

```bash
php artisan mail:test destinatario-controlado@example.com
```

El comando valida el destinatario, envía un correo diagnóstico y devuelve un error claro si falla SMTP. En desarrollo, con `MAIL_MAILER=log`, el mensaje queda en los logs; en un entorno con Brevo configurado, comprueba la recepción real, el remitente y el asunto `Prueba de correo · DominicanFit`.

El proyecto envía inicialmente de forma síncrona; no depende de un trabajador de cola. Verifica con un destinatario controlado que el remitente, el asunto, el enlace firmado HTTPS y el acceso posterior al dashboard sean correctos. Si se habilita una cola más adelante, documenta y supervisa sus reintentos antes de cambiar el modo de envío.

## Comprobaciones previas

Esta consulta es solo de lectura y permite conocer el impacto antes de exigir `verified` en producción:

```sql
SELECT COUNT(*) AS pendientes
FROM users
WHERE email_verified_at IS NULL;
```

Las cuentas pendientes no se marcan en masa ni reciben correos masivos. Cada persona puede solicitar su propio correo desde la pantalla de espera. Comprueba también con una cuenta administrativa previa que el acceso y el reenvío funcionan antes de aplicar la restricción a usuarios reales.

## Reversión segura

La reversión operativa consiste en corregir la configuración SMTP y ejecutar de nuevo `php artisan config:cache`. No borres usuarios ni cambies fechas de verificación. Para retirar temporalmente la restricción, revierte el cambio de middleware en una entrega posterior y conserva el campo `email_verified_at`.

La recepción real por Brevo queda pendiente hasta disponer de credenciales y un destinatario controlado; la suite usa dobles de Laravel y no envía mensajes externos.

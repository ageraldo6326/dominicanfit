# Inventario funcional · Acceso FF-06.2

## Estado previo a la refactorización

| Pantalla | Comportamiento real | Evidencia |
|---|---|---|
| `/login` | Volt `auth.login`; valida correo y contraseña, aplica rate limit de 5 intentos, conserva `remember`, muestra error genérico, regenera sesión y redirige al destino intended o dashboard | `routes/auth.php`, `resources/views/livewire/auth/login.blade.php` |
| `/register` | Volt `auth.register`; crea usuario y perfil en transacción, emite `Registered`, inicia sesión y redirige a dashboard | `resources/views/livewire/auth/register.blade.php` |
| Login | Campos: `email`/`username`, `password`/`current-password`, Recordarme y recuperación condicional; enlace a registro si existe | `formulario-livewire.blade.php` |
| Registro | Nombre completo `name`, username, correo, contraseña, confirmación, nombre para mostrar, fecha opcional, sexo opcional, unidad `lb`/`kg`, pies y pulgadas opcionales | `auth.register` y prueba de registro |
| Validación | Usuario `alpha_dash`, 3–40, único; correo lowercase, email, único; contraseña confirmada y reglas por defecto; fecha 1900–hoy y mínimo 18 para estimación; estatura 100–250 cm | método `register()` |
| Vibe Coding | Portada y privacidad FF-06.1/FF-06.1.1 migradas; acceso aún usaba `dfp-*` y figuras locales anteriores | `TASKS.md`, `landing/FUNCTIONAL-INVENTORY.md` |

## Estado posterior FF-06.2

- Las rutas, Volt, propiedades, `wire:model`, `wire:submit`, nombres, `autocomplete`, validaciones, rate limiting, transacción, evento, sesión y redirecciones permanecen sin cambios funcionales.
- Login y registro usan la envoltura aislada `.dfa` y `df-acceso-ff.css`, con fondo `#0A0F1B`, superficies `#151C2B`, texto `#F8FAFF`, ayudas `#ACB4C8`, lavanda `#B399FF`, lima `#CEFA1A` y Manrope local.
- Se incorporó `atletas-ff.webp` con dimensiones reservadas, cabecera compacta, retorno real a `home`, formulario legible en escritorio y composición móvil sin depender de la imagen.
- Contraseñas y confirmación usan el mismo input con `x-bind:type`, `button type="button"`, `aria-controls`, `aria-pressed` y estado independiente por campo.
- Login incluye el enlace real a privacidad; registro lo coloca antes del botón y mantiene el acceso a Login. Consultar el aviso no es consentimiento.
- Registro conserva todos los campos previos en flujo continuo, agrupa Acceso/Perfil y mantiene sexo, unidades, estatura, valores por defecto y acciones Livewire.

## Verificación y límites

- Rojo TDD: las regresiones de envoltura, control de clave, privacidad y campos fallaron antes de implementar.
- Verde focalizado: `tests/Feature/DominicanFitPublicoTest.php`, `tests/Feature/Auth/RegistrationTest.php` y `tests/Feature/Auth/AuthenticationTest.php` — 15 pruebas, 88 aserciones, correctas.
- Respaldo verificable de los archivos integrados: `C:\Users\18297\AppData\Local\Temp\dominicanfit-ff062-access-backup-20261213\SHA256SUMS.csv`.
- Pendiente antes de declarar revisión visual completa: capturas y mediciones reales en 360×800, 390×844, 768×1024 y 1363×936; teclado virtual, gestor de contraseñas, texto al 200 %, foco y dispositivo físico no están disponibles en esta sesión.
- No se ejecutaron migraciones, commit, push ni despliegue.

## Reversión selectiva

Revisar el diff y restaurar únicamente las vistas, CSS, componentes, recurso WebP y prueba listados en el manifiesto del respaldo. No restaurar `app.css` sin revisar sus importaciones posteriores ni retirar cambios ajenos.

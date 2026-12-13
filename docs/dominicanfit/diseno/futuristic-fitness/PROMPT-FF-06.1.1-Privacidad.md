# DominicanFit · FF-06.1.1 · Privacidad y consentimiento

Integra la página informativa en la portada actual de Laravel. Adapta los archivos del paquete a la versión real. Mantén la identidad Futuristic Fitness, Manrope y los cambios locales de Vibe Coding. Limita la implementación al aviso y sus enlaces. No cambies el registro, los permisos ni la forma de tratar datos en esta tarea.

## Antes de editar

Lee AGENTS.md, TASKS.md y los documentos visuales. Comprueba git status, git diff, git diff --cached, vistas y componentes públicos, navegación y SEO. Inventaría los flujos existentes y respalda fuera del repositorio los archivos que vayas a modificar, incluidos cambios sin commit. No reemplaces la landing completa. Si ya existe una política, conserva su contenido y ruta, integra este aviso sin duplicarla y señala cualquier discrepancia.

## Integración

1. Reutiliza el layout de portada y habilita una ruta GET pública /privacidad también para usuarios autenticados. El fragmento rutas.txt supone la ruta nombrada privacidad y la vista dominicanfit.publico.privacidad. Verifica nombres y colisiones. Usa una única cabecera, un h1 y el pie real. Los enlaces Inicio, Cómo funciona y Preguntas frecuentes vuelven a la portada y a sus anclas. Conserva los destinos de invitados y usuarios con sesión.
2. Integra el contenido del fragmento privacidad.blade.php en el layout existente dentro del contenedor .dff o adapta el prefijo al real. Importa privacidad.css mediante Vite después del tema de portada. Reutiliza sus tokens, clases y Manrope. Agrega título, descripción y canonical del dominio real. No indexar la dirección privada de demostración.
3. Incorpora el enlace con candado «Tus datos son confidenciales» debajo del grupo de acciones principal y «Privacidad» en el footer. Usa los fragmentos del paquete. No alteres el formulario ni crees casillas premarcadas.
4. Usa WhatsApp +1 829 763 9977 exclusivamente para iniciar la consulta. Mantén el mensaje genérico, sin variables de usuario, referencias internas, mediciones, códigos ni identidad. El enlace externo solo se abre por acción de la persona. No uses SDK, píxeles, envío automático, descarga de datos ni borrado desde WhatsApp. Una solicitud por WhatsApp requiere verificar la identidad mediante un canal de cuenta antes de entregar, modificar o eliminar datos.
5. El aviso es informativo. Leerlo, hacer clic, registrarse o navegar no constituye una autorización específica. No marques ningún permiso ni escribas datos personales al visitar la página.

## Verificación previa a producción

Entrega un informe separado sobre la correspondencia entre el aviso y la aplicación. Comprueba si existe un proceso de autorización expresa y por escrito para datos de salud, limitado a su finalidad, con constancia, versión del texto, fecha y revocación. Comprueba quién accede a los datos, encargados, alojamiento, analítica, cookies, comunicaciones externas, conservación y eliminación. No inventes controles, garantías ni plazos.

Se debe confirmar con el responsable la identidad legal y domicilio del responsable del tratamiento, los destinatarios y los plazos reales de conservación. No uses el número de WhatsApp como sustituto de esos datos. Si algún compromiso carece de respaldo, deja el cambio como propuesta sin desplegar e informa qué falta. El mecanismo técnico de consentimiento requiere una tarea aparte si no existe. Revisar los artículos 5 y 76 de la Ley dominicana 172-13 antes de la publicación pública.

Texto de referencia oficial
https://mescyt.gob.do/wp-content/uploads/2022/02/Ley-172-13-sobre-proteccion-de-datos-personales-de-fecha-13-de-diciembre-de-2013.pdf

## Pruebas y cierre

Adapta las pruebas incluidas al repositorio. Comprueba respuesta 200 sin sesión, ambos accesos de la portada, retorno, cinco secciones, WhatsApp y ausencia de cambios en las demás páginas. Comprueba escritorio, 360 × 800, 390 × 844, texto ampliado, teclado y foco. No envíes mensajes. Ejecuta pruebas con base aislada, Pint --test, npm run build y git diff --check. Actualiza TASKS.md y el inventario. Documenta archivos, pruebas pendientes y riesgos. Sin migraciones, commit, push ni despliegue.

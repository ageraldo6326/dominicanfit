@extends('dominicanfit.publico.base')
@section('title', 'Privacidad y uso responsable de tus datos')
@section('body-class', 'dfp-privacy')
@section('head')
    <meta name="description" content="Conoce qué datos trata DominicanFit, para qué los usa y qué opciones tienes para consultarlos, corregirlos o eliminar tu cuenta.">
    <link rel="canonical" href="{{ route('privacidad') }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#0A0F1B">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_DO">
    <meta property="og:site_name" content="DominicanFit">
    <meta property="og:title" content="Privacidad | DominicanFit">
    <meta property="og:description" content="Información clara sobre el uso de tus datos en DominicanFit.">
    <meta property="og:url" content="{{ route('privacidad') }}">
@endsection
@section('content')
<div x-data="{ menuOpen: false }" x-on:keydown.escape.window="menuOpen = false; $nextTick(() => $refs.menuButton.focus())" class="dfp-privacy-shell">
    <header class="dfp-header">
        <div class="dfp-wrap dfp-landing-header">
            @include('dominicanfit.publico.marca')
            <nav class="dfp-nav items-center" aria-label="Navegación principal">
                <a href="{{ route('home') }}">Inicio</a>
                <a href="{{ route('home') }}#como-funciona">Cómo funciona</a>
                <a href="{{ route('home') }}#preguntas">Preguntas frecuentes</a>
            </nav>
            <div class="dfp-actions flex items-center">
                @auth
                    <a class="dfp-btn dfp-primary" href="{{ route('dashboard') }}">Ir a mi panel</a>
                @else
                    <a href="{{ route('login') }}" class="dfp-textlink">Iniciar sesión</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="dfp-btn dfp-primary dfp-register">Crear cuenta</a>
                    @endif
                @endauth
                <button type="button" class="dfp-menu-toggle" aria-label="Abrir menú" aria-controls="df-privacy-mobile-navigation" aria-expanded="false" x-bind:aria-expanded="menuOpen.toString()" x-on:click="menuOpen = !menuOpen" x-ref="menuButton"><span></span><span></span><span></span></button>
            </div>
        </div>
        <nav id="df-privacy-mobile-navigation" class="dfp-mobile-nav" aria-label="Navegación móvil" x-cloak x-show="menuOpen" x-transition.opacity x-on:click="menuOpen = false">
            <a href="{{ route('home') }}">Inicio</a>
            <a href="{{ route('home') }}#como-funciona">Cómo funciona</a>
            <a href="{{ route('home') }}#preguntas">Preguntas frecuentes</a>
            @guest <a href="{{ route('login') }}">Iniciar sesión</a> @endguest
        </nav>
    </header>

    <main class="dfp-privacy-main">
        <div class="dfp-wrap">
            <section class="dfp-privacy-hero" aria-labelledby="privacy-title">
            <div class="dfp-privacy-intro">
                <div class="dfp-label">DominicanFit / privacidad</div>
                <h1 id="privacy-title">Tus datos son<br><em>confidenciales.</em></h1>
                <p>Este aviso explica, en lenguaje claro, qué información necesita la aplicación para funcionar, para qué la usa y qué opciones tienes sobre ella.</p>
                <p class="dfp-privacy-date"><time datetime="2026-12-13">Actualizado el 13 de diciembre de 2026</time></p>
            </div>
            <div class="dfp-privacy-seal" aria-hidden="true">
                <div class="dfp-privacy-orbits"></div>
                <svg viewBox="0 0 80 92" role="presentation"><rect x="16" y="38" width="48" height="40" rx="10"></rect><path d="M25 38V27a15 15 0 0 1 30 0v11M40 52v13"></path></svg>
            </div>
            </section>

            <div class="dfp-privacy-content">
                <aside class="dfp-privacy-index-list" aria-label="Secciones del aviso">
                    <div class="dfp-label">En esta página</div>
                    <a href="#datos">Datos que usamos</a>
                    <a href="#uso">Tu consentimiento</a>
                    <a href="#seguridad">Quién puede acceder</a>
                    <a href="#derechos">Tus derechos</a>
                    <a href="#contacto">Contacto por WhatsApp</a>
                </aside>
                <article class="dfp-privacy-article">
                <article class="dfp-privacy-card" id="datos">
                    <span class="dfp-privacy-index">01</span>
                    <h2>Qué datos tratamos</h2>
                    <p>Al crear una cuenta tratamos tu nombre visible, nombre de usuario, correo electrónico y contraseña. La contraseña se guarda mediante el mecanismo de autenticación de la aplicación, no como texto visible.</p>
                    <p>Si usas las funciones privadas, puedes guardar datos de perfil como fecha de nacimiento, sexo, estatura y unidad de peso; mediciones de composición corporal; rutinas, ejercicios y planes de alimentación. También puede guardarse una imagen de perfil si la eliges.</p>
                    <p>La portada pública solo muestra contenido de ejemplo. Visitarla o leer este aviso no crea un perfil ni registra datos personales en la aplicación.</p>
                </article>

                <article class="dfp-privacy-card" id="uso">
                    <span class="dfp-privacy-index">02</span>
                    <h2>Tú decides qué autorizas</h2>
                    <p>Usamos estos datos para crear tu cuenta, autenticarte y mostrarte tus propios registros de acondicionamiento físico, rutinas, alimentación y progreso. El contenido se mantiene asociado a tu cuenta para que puedas consultarlo y actualizarlo dentro de la aplicación.</p>
                    <p>Este aviso no constituye una autorización específica ni sustituye un mecanismo técnico de consentimiento. Registrarse, navegar o hacer clic no marca permisos ni autoriza tratamientos adicionales.</p>
                    <p>Si se implementa un uso distinto, como publicidad o testimonios, deberá solicitarse autorización por separado. Guardar una medición para ver tu progreso no autoriza publicar tus resultados.</p>
                    <p>En la copia actual no se identificó código de analítica, píxeles publicitarios ni SDK de seguimiento. Esta afirmación debe revisarse si se agregan servicios, integraciones o proveedores externos.</p>
                </article>

                <article class="dfp-privacy-card" id="derechos">
                    <span class="dfp-privacy-index">03</span>
                    <h2>Puedes consultar, corregir o solicitar la eliminación de tus datos</h2>
                    <p>Puedes revisar y actualizar los datos disponibles desde tu cuenta. También puedes eliminar tu cuenta desde Ajustes: la aplicación solicita tu contraseña actual, cierra la sesión y elimina la cuenta y los registros relacionados en la base de datos mediante las relaciones configuradas. La limpieza del archivo de avatar debe confirmarse por separado.</p>
                    <p>Si necesitas iniciar una consulta, escribe por WhatsApp al <a href="https://wa.me/18297639977?text=Hola%2C%20DominicanFit.%20Quiero%20hacer%20una%20consulta%20sobre%20la%20privacidad%20de%20mis%20datos." target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer">+1 829 763 9977</a>. El mensaje es genérico y no debe incluir mediciones, códigos, contraseñas, documentos de identidad ni otros datos personales. Antes de entregar, modificar o eliminar información se debe verificar tu identidad mediante el canal de cuenta correspondiente.</p>
                    <p class="dfp-privacy-notice">Se abrirá WhatsApp, un servicio externo. Tú decides si envías el mensaje; no se usa SDK, píxel, envío automático ni descarga de datos desde este enlace.</p>
                </article>

                <article class="dfp-privacy-card" id="seguridad">
                    <span class="dfp-privacy-index">04</span>
                    <h2>Quién puede acceder a tu información</h2>
                    <p>El acceso a los registros privados requiere autenticación y las consultas de los módulos se limitan al usuario autenticado. Las políticas y relaciones del dominio restringen los datos de perfil, mediciones y rutinas a su propietario.</p>
                    <p>Las imágenes de perfil se almacenan en el disco público configurado por la aplicación; por eso este aviso no promete que un avatar sea privado ni que se elimine automáticamente junto con la cuenta. El alojamiento, los encargados, las transferencias internacionales, los plazos de conservación y las medidas operativas deben confirmarse con el responsable antes de publicar compromisos más específicos.</p>
                </article>

                <article class="dfp-privacy-card" id="contacto">
                    <span class="dfp-privacy-index">05</span>
                    <h2>Solicitudes de privacidad</h2>
                    <p>La identidad legal y el domicilio del responsable del tratamiento, los destinatarios y los plazos reales de conservación todavía requieren confirmación del responsable. No se sustituyen con este número de WhatsApp.</p>
                    <p>Este aviso puede actualizarse cuando cambien las funciones o los proveedores. Antes de la publicación definitiva deben documentarse el responsable, las finalidades, los destinatarios y, para datos relativos a la salud, un consentimiento expreso y por escrito con finalidad limitada, versión, fecha y mecanismo de revocación.</p>
                    <p>La revisión se realizó tomando como referencia los principios de información y consentimiento de los artículos 5 y 76 de la Ley dominicana 172-13. Esto no sustituye una revisión legal profesional.</p>
                </article>
                </article>
            </div>

            <div class="dfp-privacy-actions">
                <a class="dfp-btn dfp-primary" href="{{ route('home') }}">Volver a DominicanFit</a>
                <a class="dfp-btn dfp-outline" href="{{ route('login') }}">Ir a mi cuenta</a>
            </div>
        </div>
    </main>

    <footer class="dfp-footer">
        <div class="dfp-wrap flex items-center justify-between">
            <div><p class="dfp-footer-kicker">DominicanFit</p><p>Tu cuerpo, tu progreso.</p></div>
            <div class="dfp-footer-links"><a href="{{ route('home') }}">Inicio</a><a href="{{ route('login') }}">Iniciar sesión</a><a href="{{ route('privacidad') }}" aria-current="page">Privacidad</a></div>
        </div>
    </footer>
</div>
@endsection

<?php
require_once "includes.php";
requerirLogin();
?>

<div class="encuesta-hero">
    <div class="hero-icono" aria-hidden="true">📱</div>
    <div>
        <span class="etiqueta-hero">GUÍA PRÁCTICA</span>
        <h1>Uso responsable del celular</h1>
        <p>Recomendaciones para aprovechar la tecnología, cuidar tu bienestar y respetar a los demás dentro y fuera de la prepa.</p>
    </div>
</div>

<section class="guia-responsable guia-responsable-positivo" id="usos-responsables" aria-labelledby="titulo-usos-responsables">
    <div class="guia-encabezado">
        <div class="seccion-intro">
            <span class="seccion-numero">01</span>
            <div>
                <span class="guia-etiqueta">BUENOS HÁBITOS</span>
                <h2 id="titulo-usos-responsables">Usos responsables dentro y fuera de la prepa</h2>
                <p>Aprovecha el celular para aprender, comunicarte y cuidarte. En la escuela, sigue las indicaciones de tus docentes y el reglamento del plantel.</p>
            </div>
        </div>
        <div class="guia-ilustracion" aria-hidden="true">
            <svg viewBox="0 0 220 160" role="presentation">
                <circle cx="116" cy="82" r="68" fill="#dcfce7"/>
                <path d="M37 120c22-15 42-15 61 0v19c-19-13-39-13-61 0z" fill="#86efac"/>
                <path d="M98 120c20-15 41-15 62 0v19c-21-13-42-13-62 0z" fill="#4ade80"/>
                <path d="M97 119v21" stroke="#15803d" stroke-width="3"/>
                <g transform="rotate(-8 137 72)">
                    <rect x="113" y="20" width="49" height="88" rx="11" fill="#166534"/>
                    <rect x="117" y="27" width="41" height="71" rx="6" fill="#f0fdf4"/>
                    <circle cx="138" cy="103" r="2.5" fill="#dcfce7"/>
                    <path d="m128 63 7 7 14-16" fill="none" stroke="#22c55e" stroke-linecap="round" stroke-linejoin="round" stroke-width="5"/>
                </g>
                <circle cx="68" cy="54" r="18" fill="#fff" opacity=".92"/>
                <path d="m60 54 6 6 11-13" fill="none" stroke="#16a34a" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"/>
                <path d="m178 39 3 7 7 3-7 3-3 7-3-7-7-3 7-3z" fill="#facc15"/>
            </svg>
        </div>
    </div>

    <h3 class="subtitulo-guia">Dentro de la prepa</h3>
    <div class="guia-grid">
        <article class="guia-card">
            <h3>En clase, úsalo para aprender</h3>
            <p>Cuando el docente lo autorice, consulta fuentes confiables, usa calculadora o diccionario, revisa materiales de clase y participa en actividades educativas. Mantén abiertas solo las aplicaciones necesarias.</p>
        </article>
        <article class="guia-card">
            <h3>Respeta la privacidad</h3>
            <p>Pide permiso antes de tomar o compartir fotos, audios o videos de otras personas. No grabes clases, evaluaciones ni conversaciones sin autorización; no difundas información privada.</p>
        </article>
        <article class="guia-card">
            <h3>Comunícate con respeto</h3>
            <p>Escribe en los chats escolares con cortesía y solo sobre el tema. No participes en burlas, amenazas, rumores ni difusión de contenido íntimo. Si algo te preocupa, avisa a una persona adulta de confianza.</p>
        </article>
        <article class="guia-card">
            <h3>Cuida la honestidad académica</h3>
            <p>Usa herramientas digitales como apoyo, no para copiar o suplantar tu trabajo. Sigue las instrucciones del docente sobre el uso de traductores, asistentes y fuentes; cita la información cuando corresponda.</p>
        </article>
        <article class="guia-card">
            <h3>Protege el equipo</h3>
            <p>Guarda el teléfono en un lugar seguro, no lo dejes desatendido y sigue las reglas de la escuela sobre su uso y resguardo. Si ocurre un problema, repórtalo a un docente o a la dirección.</p>
        </article>
    </div>

    <h3 class="subtitulo-guia">Fuera de la prepa</h3>
    <div class="guia-grid">
        <article class="guia-card">
            <h3>Camina y conduce con atención</h3>
            <p>No escribas ni mires la pantalla al cruzar calles, andar en bicicleta o conducir. Detente en un lugar seguro antes de responder mensajes y mantén libres tus manos y tu atención.</p>
        </article>
        <article class="guia-card">
            <h3>Cuida tus datos personales</h3>
            <p>Usa contraseñas largas y diferentes, activa la verificación en dos pasos cuando esté disponible y bloquea la pantalla. No compartas contraseñas, dirección, ubicación en tiempo real ni códigos de acceso.</p>
        </article>
        <article class="guia-card">
            <h3>Piensa antes de publicar</h3>
            <p>Verifica la información antes de reenviarla y considera quién podrá verla. Comparte solo contenido propio o autorizado; una publicación puede guardarse o difundirse aunque después la borres.</p>
        </article>
        <article class="guia-card">
            <h3>Reconoce riesgos en línea</h3>
            <p>Desconfía de enlaces, premios y mensajes que pidan dinero o datos con urgencia. Revisa permisos de las aplicaciones y descarga programas desde tiendas oficiales. Ante acoso o amenazas, guarda evidencia y busca ayuda.</p>
        </article>
        <article class="guia-card">
            <h3>Mantén un equilibrio saludable</h3>
            <p>Reserva momentos sin pantalla para estudiar, descansar, convivir y realizar actividad física. Haz pausas, cuida tu postura y evita usar el teléfono justo antes de dormir si afecta tu descanso.</p>
        </article>
        <article class="guia-card">
            <h3>Úsalo para comunicarte con responsabilidad</h3>
            <p>Acuerda horarios y formas de contacto con tu familia. En una emergencia, llama a los servicios correspondientes y comparte tu ubicación solo con personas de confianza cuando sea necesario.</p>
        </article>
    </div>
</section>

<section class="guia-responsable guia-responsable-alerta" id="usos-que-distraen" aria-labelledby="titulo-usos-que-distraen">
    <div class="guia-encabezado">
        <div class="seccion-intro">
            <span class="seccion-numero">02</span>
            <div>
                <span class="guia-etiqueta">OJO CON LAS DISTRACCIONES</span>
                <h2 id="titulo-usos-que-distraen">Usos que distraen</h2>
                <p>Estos hábitos pueden interrumpir el aprendizaje, la convivencia o la seguridad. Si necesitas atender algo, espera a una pausa o busca un lugar seguro.</p>
            </div>
        </div>
        <div class="guia-ilustracion" aria-hidden="true">
            <svg viewBox="0 0 220 160" role="presentation">
                <circle cx="112" cy="83" r="67" fill="#ffedd5"/>
                <rect x="81" y="25" width="62" height="110" rx="14" fill="#9a3412"/>
                <rect x="86" y="33" width="52" height="90" rx="8" fill="#fff7ed"/>
                <rect x="95" y="50" width="34" height="7" rx="3.5" fill="#fed7aa"/>
                <rect x="95" y="64" width="27" height="7" rx="3.5" fill="#fed7aa"/>
                <rect x="95" y="78" width="34" height="7" rx="3.5" fill="#fed7aa"/>
                <circle cx="112" cy="129" r="2.5" fill="#ffedd5"/>
                <circle cx="59" cy="49" r="17" fill="#fb923c"/>
                <path d="M59 39v12m0 7h.1" stroke="#fff" stroke-linecap="round" stroke-width="4"/>
                <circle cx="165" cy="72" r="15" fill="#f97316"/>
                <path d="M158 72h14m-7-7v14" stroke="#fff" stroke-linecap="round" stroke-width="3"/>
                <path d="M50 112c0-8 7-14 16-14s16 6 16 14-7 14-16 14h-5l-8 6 2-9c-3-3-5-7-5-11" fill="#fdba74"/>
                <circle cx="62" cy="112" r="2" fill="#9a3412"/>
                <circle cx="70" cy="112" r="2" fill="#9a3412"/>
            </svg>
        </div>
    </div>
    <div class="guia-grid">
        <article class="guia-card">
            <h3>Redes sociales, juegos y videos</h3>
            <p>Revisar publicaciones, jugar o ver videos mientras estudias, estás en clase o convives con otras personas divide tu atención y puede hacerte perder información importante.</p>
        </article>
        <article class="guia-card">
            <h3>Mensajes y notificaciones constantes</h3>
            <p>Las alertas y conversaciones que no son urgentes interrumpen tareas y explicaciones. Silencia notificaciones y revisa tus mensajes en los descansos.</p>
        </article>
        <article class="guia-card">
            <h3>Usar el celular en momentos de riesgo</h3>
            <p>Mirar la pantalla al cruzar la calle, caminar por zonas transitadas o conducir distrae y puede provocar accidentes. Guarda el teléfono y presta atención al entorno.</p>
        </article>
    </div>
</section>

<section class="guia-responsable guia-responsable-acuerdo" id="usos-en-prepa" aria-labelledby="titulo-usos-en-prepa">
    <div class="guia-encabezado">
        <div class="seccion-intro">
            <span class="seccion-numero">03</span>
            <div>
                <span class="guia-etiqueta">ACUERDOS ESCOLARES</span>
                <h2 id="titulo-usos-en-prepa">Qué se permite y qué se debe evitar en la prepa</h2>
                <p>El reglamento de cada plantel puede variar. Sigue siempre las indicaciones de tus docentes y pide autorización antes de usar el celular durante una actividad escolar.</p>
            </div>
        </div>
        <div class="guia-ilustracion" aria-hidden="true">
            <svg viewBox="0 0 220 160" role="presentation">
                <circle cx="112" cy="82" r="68" fill="#ede9fe"/>
                <rect x="68" y="25" width="86" height="111" rx="12" fill="#5b21b6"/>
                <rect x="75" y="34" width="72" height="94" rx="7" fill="#fff"/>
                <rect x="94" y="18" width="34" height="17" rx="7" fill="#7c3aed"/>
                <rect x="88" y="54" width="42" height="7" rx="3.5" fill="#ddd6fe"/>
                <path d="m88 78 5 5 10-11" fill="none" stroke="#22c55e" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"/>
                <rect x="108" y="76" width="23" height="5" rx="2.5" fill="#c4b5fd"/>
                <path d="m88 99 5 5 10-11" fill="none" stroke="#22c55e" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"/>
                <rect x="108" y="97" width="23" height="5" rx="2.5" fill="#c4b5fd"/>
                <circle cx="164" cy="51" r="20" fill="#22c55e"/>
                <path d="m155 51 6 6 12-13" fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="4"/>
                <circle cx="54" cy="105" r="17" fill="#fda4af"/>
                <path d="m48 99 12 12m0-12-12 12" stroke="#9f1239" stroke-linecap="round" stroke-width="3"/>
            </svg>
        </div>
    </div>
    <div class="guia-grid">
        <article class="guia-card">
            <h3>Usos adecuados, con autorización</h3>
            <ul class="lista-guia">
                <li>Buscar información en fuentes confiables para una actividad.</li>
                <li>Consultar diccionarios, calculadora, libros o materiales digitales.</li>
                <li>Tomar apuntes o fotografiar el pizarrón solo si el docente lo permite.</li>
                <li>Usar aplicaciones educativas indicadas por el docente.</li>
                <li>Contactar a la familia en una emergencia, siguiendo el procedimiento de la escuela.</li>
            </ul>
        </article>
        <article class="guia-card">
            <h3>Usos que debes evitar o que pueden estar prohibidos</h3>
            <ul class="lista-guia">
                <li>Jugar, ver videos o revisar redes sociales durante la clase.</li>
                <li>Enviar mensajes que no se relacionen con la actividad mientras se explica.</li>
                <li>Usar el teléfono durante exámenes o para copiar y presentar trabajo ajeno.</li>
                <li>Grabar, fotografiar o compartir imágenes de otras personas sin permiso.</li>
                <li>Interrumpir clases, actos escolares o la convivencia con sonidos y notificaciones.</li>
            </ul>
            <p>Si el reglamento del plantel prohíbe alguno de estos usos o el uso del equipo en cierto momento, respeta esa indicación.</p>
        </article>
    </div>
</section>

<section class="guia-recordatorio" aria-labelledby="titulo-recordatorio">
    <h2 id="titulo-recordatorio">Antes de usar o compartir</h2>
    <p>Pregúntate: <strong>¿Está permitido? ¿Es seguro? ¿Respeta a las demás personas? ¿Me ayuda con lo que necesito hacer?</strong> Si alguna respuesta es no, espera, pide autorización o elige otra opción.</p>
</section>

<div class="acciones-formulario">
    <a href="acerca_de.php" class="btn btn-secundario btn-volver">← Volver a Uso del celular</a>
</div>

<script src="uso_responsable.js"></script>
</main>
</body>
</html>

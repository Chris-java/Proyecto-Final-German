<?php
require_once "includes.php";
requerirLogin();
?>

<div class="encuesta-hero">
    <div class="hero-icono" aria-hidden="true">📱</div>
    <div>
        <span class="etiqueta-hero">USO CONSCIENTE DEL CELULAR</span>
        <h1>El celular en la escuela</h1>
        <p>Aprende a usarlo con equilibrio, respeto y seguridad.</p>
    </div>
</div>

<section class="info-escuela" aria-labelledby="titulo-celular-escuela">
    <div class="uso-seccion-encabezado">
        <div class="seccion-intro">
            <span class="seccion-numero">01</span>
            <div>
                <h2 id="titulo-celular-escuela">
                    <a class="titulo-enlace" href="uso_responsable.php">Uso responsable</a>
                </h2>
                <p>Úsalo con permiso, para aprender y respetar a los demás.</p>
            </div>
        </div>
        <div class="uso-seccion-imagen" role="img" aria-label="Celular con un libro y una señal de uso responsable">
            <svg viewBox="0 0 220 160" aria-hidden="true">
                <circle cx="112" cy="82" r="67" fill="#dbeafe"/>
                <path d="M37 114c20-12 40-12 60 0v24c-20-12-40-12-60 0zm60 0c20-12 40-12 60 0v24c-20-12-40-12-60 0z" fill="#60a5fa"/>
                <path d="M97 114v24" stroke="#1d4ed8" stroke-width="3"/>
                <g transform="rotate(-8 143 73)">
                    <rect x="119" y="23" width="48" height="87" rx="11" fill="#1e3a8a"/>
                    <rect x="123" y="30" width="40" height="69" rx="6" fill="#eff6ff"/>
                    <circle cx="143" cy="104" r="2.5" fill="#bfdbfe"/>
                    <path d="m132 67 7 7 15-17" fill="none" stroke="#22c55e" stroke-linecap="round" stroke-linejoin="round" stroke-width="5"/>
                </g>
                <circle cx="68" cy="53" r="17" fill="#fff"/>
                <path d="M61 54h14m-7-7v14" stroke="#2563eb" stroke-linecap="round" stroke-width="3"/>
                <path d="m177 36 3 7 7 3-7 3-3 7-3-7-7-3 7-3z" fill="#facc15"/>
            </svg>
        </div>
    </div>

    <div class="uso-celular-grid">
        <article class="uso-celular-card uso-beneficio">
            <div class="card-icono" aria-hidden="true">📚</div>
            <h3>Usos positivos</h3>
            <p>Investiga, toma apuntes y usa herramientas educativas con autorización.</p>
            <a href="uso_responsable.php#usos-responsables" class="btn btn-detalle-card">Ver usos responsables</a>
        </article>
        <article class="uso-celular-card uso-riesgo">
            <div class="card-icono" aria-hidden="true">🔔</div>
            <h3>Usos que distraen</h3>
            <p>Redes, juegos y mensajes pueden quitarte atención en clase.</p>
            <a href="uso_responsable.php#usos-que-distraen" class="btn btn-detalle-card">Ver usos que distraen</a>
        </article>
        <article class="uso-celular-card uso-acuerdo">
            <div class="card-icono" aria-hidden="true">🤝</div>
            <h3>Acuerdos escolares</h3>
            <p>Pide permiso y cuida la privacidad de tus compañeros.</p>
            <a href="uso_responsable.php#usos-en-prepa" class="btn btn-detalle-card">Qué se permite y qué no</a>
        </article>
    </div>
</section>

<section class="consecuencias" aria-labelledby="titulo-consecuencias">
    <div class="uso-seccion-encabezado">
        <div class="seccion-intro">
            <span class="seccion-numero">02</span>
            <div>
                <h2 id="titulo-consecuencias">Cuida tu bienestar</h2>
                <p>Demasiado tiempo de pantalla puede afectar tu día.</p>
            </div>
        </div>
        <div class="uso-seccion-imagen uso-seccion-imagen-bienestar" role="img" aria-label="Ilustración de descanso y bienestar digital">
            <svg viewBox="0 0 220 160" aria-hidden="true">
                <circle cx="108" cy="82" r="68" fill="#ede9fe"/>
                <path d="M52 108a42 42 0 0 0 74-27 37 37 0 1 1-52-43 42 42 0 0 0-22 70z" fill="#8b5cf6"/>
                <circle cx="155" cy="54" r="21" fill="#fff"/>
                <path d="M155 42v13l9 5" fill="none" stroke="#7c3aed" stroke-linecap="round" stroke-width="3"/>
                <path d="M125 106c0-11 13-15 20-5 7-10 20-6 20 5 0 10-20 23-20 23s-20-13-20-23z" fill="#fb7185"/>
                <circle cx="76" cy="45" r="4" fill="#facc15"/>
                <circle cx="169" cy="100" r="4" fill="#38bdf8"/>
            </svg>
        </div>
    </div>

    <div class="consecuencias-grid">
        <article class="consecuencia-card">
            <span class="consecuencia-icono" aria-hidden="true">🧠</span>
            <h3>Concentración</h3>
            <p>Las notificaciones interrumpen tu atención.</p>
        </article>
        <article class="consecuencia-card">
            <span class="consecuencia-icono" aria-hidden="true">📚</span>
            <h3>Rendimiento</h3>
            <p>Menos distracciones dejan más tiempo para estudiar.</p>
        </article>
        <article class="consecuencia-card">
            <span class="consecuencia-icono" aria-hidden="true">🌙</span>
            <h3>Sueño</h3>
            <p>Deja la pantalla antes de dormir y descansa mejor.</p>
        </article>
        <article class="consecuencia-card">
            <span class="consecuencia-icono" aria-hidden="true">👀</span>
            <h3>Vista y postura</h3>
            <p>Haz pausas y cambia de postura para cuidar tu cuerpo.</p>
        </article>
        <article class="consecuencia-card">
            <span class="consecuencia-icono" aria-hidden="true">💬</span>
            <h3>Convivencia</h3>
            <p>Guarda el celular en los momentos para convivir.</p>
        </article>
        <article class="consecuencia-card">
            <span class="consecuencia-icono" aria-hidden="true">😊</span>
            <h3>Bienestar emocional</h3>
            <p>Recuerda: lo que ves en redes no cuenta toda la historia.</p>
        </article>
    </div>
</section>

<div class="acciones-formulario">
    <a href="encuesta.php" class="btn btn-enviar">Responder encuesta <span aria-hidden="true">→</span></a>
</div>

</main>
</body>
</html>
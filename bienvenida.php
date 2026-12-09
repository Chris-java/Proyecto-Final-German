<?php
require_once "includes.php";
requerirLogin();
?>

<div class="encuesta-hero bienvenida-hero">
    <div class="hero-icono" aria-hidden="true">🎓</div>
    <div>
        <span class="etiqueta-hero">PROYECTO FINAL INTEGRADOR</span>
        <h1>Bienvenido a EncuestaMóvil</h1>
        <p>Una aplicación web diseñada para conocer y analizar el uso responsable de las aplicaciones móviles en la vida diaria.</p>
    </div>
</div>

<section class="info-escuela" aria-labelledby="titulo-proyecto">
    <div class="seccion-intro">
        <span class="seccion-numero">01</span>
        <div>
            <h2 id="titulo-proyecto">Acerca del proyecto</h2>
            <p>Este proyecto final integra los conocimientos adquiridos en las materias <strong>Implementa Aplicaciones Web</strong> y <strong>Construye Aplicaciones Web con PHP</strong>.</p>
        </div>
    </div>

    <div class="uso-celular-grid">
        <article class="uso-celular-card uso-beneficio">
            <div class="card-icono" aria-hidden="true">🌐</div>
            <h3>Implementa Aplicaciones Web</h3>
            <p>Aplicación de HTML, CSS y JavaScript para crear una interfaz accesible, atractiva y adaptable a distintos dispositivos.</p>
        </article>
        <article class="uso-celular-card uso-acuerdo">
            <div class="card-icono" aria-hidden="true">🐘</div>
            <h3>Construye Aplicaciones Web con PHP</h3>
            <p>Uso de PHP, sesiones y una base de datos para procesar información, administrar usuarios y generar reportes.</p>
        </article>
        <article class="uso-celular-card uso-riesgo">
            <div class="card-icono" aria-hidden="true">📊</div>
            <h3>Objetivo de la encuesta</h3>
            <p>Registrar el tiempo dedicado a las aplicaciones móviles y analizar cómo influyen en las actividades de las personas.</p>
        </article>
    </div>
</section>

<section class="consecuencias" aria-labelledby="titulo-como-funciona">
    <div class="seccion-intro">
        <span class="seccion-numero">02</span>
        <div>
            <h2 id="titulo-como-funciona">¿Cómo puedes participar?</h2>
            <p>Navega por el sistema y realiza las actividades disponibles según tu usuario.</p>
        </div>
    </div>

    <div class="consecuencias-grid">
        <article class="consecuencia-card">
            <span class="consecuencia-icono" aria-hidden="true">ℹ️</span>
            <h3>Conoce el tema</h3>
            <p>Consulta la sección “Uso del celular” para conocer beneficios, riesgos y recomendaciones.</p>
        </article>
        <article class="consecuencia-card">
            <span class="consecuencia-icono" aria-hidden="true">📝</span>
            <h3>Responde la encuesta</h3>
            <p>Selecciona tu rango de edad y registra las horas que utilizas distintas aplicaciones.</p>
        </article>
        <article class="consecuencia-card">
            <span class="consecuencia-icono" aria-hidden="true">📈</span>
            <h3>Consulta resultados</h3>
            <p>Los usuarios administradores pueden revisar reportes y administrar las aplicaciones registradas.</p>
        </article>
    </div>
</section>

<div class="acciones-formulario">
    <a href="encuesta.php" class="btn btn-enviar">Comenzar encuesta <span aria-hidden="true">→</span></a>
</div>

</main>
</body>
</html>
<?php
require_once "includes.php";
require_once "conexion.php";
requerirLogin();

$totalEncuestas = $pdo->query("SELECT COUNT(*) FROM encuestas")->fetchColumn();
$totalAppsActivas = $pdo->query("SELECT COUNT(*) FROM aplicaciones WHERE activa = 1")->fetchColumn();
?>

<div class="encuesta-hero dashboard-hero">
    <div class="hero-icono" aria-hidden="true">📊</div>
    <div>
        <span class="etiqueta-hero">TU ESPACIO DIGITAL</span>
        <h1>¡Hola, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>!</h1>
        <p>Este es el resumen de la actividad de EncuestaMóvil.</p>
    </div>
</div>

<?php if (($_GET['error'] ?? '') === 'sin_permisos'): ?>
    <div class="alerta error">No tienes permisos de administrador para acceder a esa sección.</div>
<?php endif; ?>

<div class="tarjetas">
    <div class="tarjeta tarjeta-estadistica tarjeta-encuestas">
        <span class="estadistica-icono" aria-hidden="true">📝</span>
        <div>
            <h2>Encuestas respondidas</h2>
            <p class="numero-grande"><?= (int)$totalEncuestas ?></p>
            <span class="estadistica-ayuda">Respuestas recibidas</span>
        </div>
    </div>
    <div class="tarjeta tarjeta-estadistica tarjeta-aplicaciones">
        <span class="estadistica-icono" aria-hidden="true">📱</span>
        <div>
            <h2>Aplicaciones activas</h2>
            <p class="numero-grande"><?= (int)$totalAppsActivas ?></p>
            <span class="estadistica-ayuda">Disponibles en la encuesta</span>
        </div>
    </div>
</div>

</main>
</body>
</html>
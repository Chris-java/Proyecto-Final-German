<?php
require_once "includes.php";
require_once "conexion.php";
requerirLogin();

$totalEncuestas = $pdo->query("SELECT COUNT(*) FROM encuestas")->fetchColumn();
$totalAppsActivas = $pdo->query("SELECT COUNT(*) FROM aplicaciones WHERE activa = 1")->fetchColumn();
?>

<h1>Panel Principal</h1>
<p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['usuario_nombre']) ?></strong> (Rol: <?= htmlspecialchars($_SESSION['usuario_rol']) ?>).</p>

<?php if (($_GET['error'] ?? '') === 'sin_permisos'): ?>
    <p style="color: crimson;">No tienes permisos de administrador para acceder a esa sección.</p>
<?php endif; ?>

<div class="tarjetas">
    <div class="tarjeta">
        <h3>Encuestas respondidas</h3>
        <p><?= (int)$totalEncuestas ?></p>
    </div>
    <div class="tarjeta">
        <h3>Apps activas en encuesta</h3>
        <p><?= (int)$totalAppsActivas ?></p>
    </div>
</div>

</main>
</body>
</html>
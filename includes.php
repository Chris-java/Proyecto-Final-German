<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$rol = $_SESSION['usuario_rol'] ?? 'invitado';
$nombre = $_SESSION['usuario_nombre'] ?? 'Invitado';
$estaLogueado = isset($_SESSION['usuario_id']);

function requerirLogin(): void
{
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login.php");
        exit;
    }
}

function requerirAdmin(): void
{
    requerirLogin();
    if (($_SESSION['usuario_rol'] ?? '') !== 'admin') {
        header("Location: dashboard.php?error=sin_permisos");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta Móvil | Panel del Sistema</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body data-rol="<?= htmlspecialchars($rol) ?>">
    <header class="site-header">
        <div class="header-container">
            <a href="<?= $estaLogueado ? 'bienvenida.php' : 'login.php' ?>" class="brand">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <rect x="5" y="2" width="14" height="20" rx="2" ry="2"></rect>
                    <line x1="12" y1="18" x2="12.01" y2="18"></line>
                </svg>
                <span>EncuestaMóvil</span>
            </a>

            <?php if ($estaLogueado): ?>
                <button type="button" class="menu-toggle" id="btnMenu" aria-label="Abrir menú de navegación" aria-expanded="false" aria-controls="navPrincipal">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

                <nav class="navbar" id="navPrincipal" aria-label="Navegación principal">
                    <ul class="nav-links">
                        <li><a href="bienvenida.php"><span aria-hidden="true">🏠</span> Bienvenida</a></li>
                        <li><a href="dashboard.php"><span aria-hidden="true">📊</span> Dashboard</a></li>
                        <li><a href="acerca_de.php"><span aria-hidden="true">📱</span> Uso del celular</a></li>
                        <li><a href="encuesta.php"><span aria-hidden="true">📝</span> Encuesta</a></li>
                        <?php if ($rol === 'admin'): ?>
                            <li data-solo-admin><a href="apps.php"><span aria-hidden="true">🧩</span> Aplicaciones</a></li>
                            <li data-solo-admin><a href="reportes.php"><span aria-hidden="true">📈</span> Reportes</a></li>
                        <?php endif; ?>
                        <li class="nav-user">
                            <span class="badge-rol"><?= htmlspecialchars(strtoupper($rol)) ?></span>
                            <a href="logout.php" class="btn-salir"><span aria-hidden="true">↪</span> Salir (<?= htmlspecialchars($nombre) ?>)</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </header>

    <main class="contenedor" id="contenidoPrincipal">
        <div id="alertaDinamica" class="alerta oculto" role="alert" aria-live="polite"></div>
    <script src="apps.js"></script>
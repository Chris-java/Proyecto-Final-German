<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$rol = $_SESSION['usuario_rol'] ?? 'usuario';
$nombre = $_SESSION['usuario_nombre'] ?? 'Invitado';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encuesta Móvil</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <nav class="navbar">
        <span class="brand">📱 Encuesta Móvil</span>
        <ul class="nav-links">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="encuesta.php">Responder Encuesta</a></li>
            <?php if ($rol === 'admin'): ?>
                <li><a href="apps.php">CRUD Apps</a></li>
                <li><a href="reportes.php">Reportes</a></li>
            <?php endif; ?>
            <li><a href="logout.php">Cerrar sesión (<?= htmlspecialchars($nombre) ?>)</a></li>
        </ul>
    </nav>
    <main class="contenedor"></main>
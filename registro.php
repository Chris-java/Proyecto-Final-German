<?php
session_start();
require_once "conexion.php";

$mensaje = "";
$tipoMensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nombre === "" || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $mensaje = "Completa todos los campos. El correo debe ser válido y la contraseña de al menos 6 caracteres.";
        $tipoMensaje = "error";
    } else {
        $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE correo = :correo");
        $stmt->execute(["correo" => $correo]);

        if ($stmt->fetch()) {
            $mensaje = "Ese correo ya está registrado.";
            $tipoMensaje = "error";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare(
                "INSERT INTO usuarios (nombre, correo, password_hash, rol) VALUES (:nombre, :correo, :hash, 'usuario')"
            );
            $insert->execute([
                "nombre" => $nombre,
                "correo" => $correo,
                "hash" => $hash
            ]);

            $mensaje = "Cuenta creada correctamente. Ya puedes iniciar sesión.";
            $tipoMensaje = "exito";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="auth-page">
    <div class="auth-brand">
        <span class="auth-brand-icon" aria-hidden="true">📱</span>
        <span>EncuestaMóvil</span>
    </div>
    <h2>Únete a la comunidad</h2>
    <p class="auth-subtitulo">Crea tu cuenta en unos pasos</p>

    <?php if ($mensaje !== ""): ?>
        <div class="alerta <?= $tipoMensaje ?> auth-mensaje"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="nombre">Nombre completo:</label>
        <input type="text" id="nombre" name="nombre" required value="<?= htmlspecialchars($nombre ?? '') ?>">

        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" required value="<?= htmlspecialchars($correo ?? '') ?>">

        <label for="password">Contraseña (mín. 6 caracteres):</label>
        <input type="password" id="password" name="password" required minlength="6">

        <button type="submit">Crear cuenta <span aria-hidden="true">→</span></button>
    </form>

    <p class="auth-enlace">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
</body>
</html>
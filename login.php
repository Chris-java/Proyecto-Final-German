<?php
session_start();
require_once "conexion.php";

if (isset($_SESSION['usuario_id'])) {
    header("Location: bienvenida.php");
    exit;
}

$error = "";
$mostrarTerminos = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    $terminosAceptados = ($_POST["terminos_aceptados"] ?? "") === "1"
        || ($_POST["terminos_fallback"] ?? "") === "1";

    if (!$terminosAceptados) {
        $error = "Para iniciar sesión, primero debes aceptar los términos y condiciones.";
        $mostrarTerminos = true;
    } else {
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $password === "") {
            $error = "Ingresa un correo válido y tu contraseña.";
        } else {
            $stmt = $pdo->prepare("SELECT id_usuario, nombre, password_hash, rol FROM usuarios WHERE correo = :correo LIMIT 1");
            $stmt->execute(["correo" => $correo]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($password, $usuario['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['usuario_rol'] = $usuario['rol'];

                header("Location: bienvenida.php");
                exit;
            } else {
                $error = "Correo o contraseña incorrectos.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="auth-page">
    <div class="auth-brand">
        <span class="auth-brand-icon" aria-hidden="true">📱</span>
        <span>EncuestaMóvil</span>
    </div>
    <h2>¡Qué bueno verte!</h2>
    <p class="auth-subtitulo">Inicia sesión para continuar</p>

    <?php if ($error !== ""): ?>
        <div class="alerta error auth-mensaje"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="" id="formLogin">
        <label for="correo">Correo electrónico:</label>
        <input type="email" id="correo" name="correo" required value="<?= htmlspecialchars($correo ?? '') ?>">

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required>

        <input type="hidden" name="terminos_aceptados" id="terminosAceptados" value="0">
        <?php if ($mostrarTerminos): ?>
            <div class="terminos-respaldo">
                <h3>Confirma tu aceptación</h3>
                <p>La encuesta usa tu nombre, correo, rango de edad y respuestas para elaborar reportes del proyecto, que pueden ser consultados por las personas administradoras.</p>
                <label>
                    <input type="checkbox" name="terminos_fallback" value="1" required>
                    He leído y acepto los términos y condiciones.
                </label>
            </div>
        <?php endif; ?>

        <button type="submit">Entrar <span aria-hidden="true">→</span></button>
    </form>

    <dialog id="dialogoTerminos" class="dialogo-terminos"
            aria-labelledby="tituloTerminos" aria-describedby="descripcionTerminos">
        <div class="terminos-caja">
            <div class="terminos-encabezado">
                <span class="terminos-icono" aria-hidden="true">📋</span>
                <div>
                    <span class="etiqueta-terminos">ANTES DE CONTINUAR</span>
                    <h2 id="tituloTerminos">Términos y condiciones</h2>
                </div>
            </div>
            <div class="terminos-contenido" id="descripcionTerminos" tabindex="0">
                <p>Al iniciar sesión en EncuestaMóvil, aceptas lo siguiente:</p>
                <ul>
                    <li>Usar la plataforma con respeto y proporcionar respuestas honestas.</li>
                    <li>Entiendes que la encuesta puede incluir tu nombre, correo, rango de edad y tiempo de uso de aplicaciones.</li>
                    <li>La información se utiliza para el proyecto y sus reportes; las personas administradoras pueden consultar los resultados.</li>
                    <li>No compartas tu contraseña ni agregues información sensible en tus respuestas.</li>
                </ul>
            </div>
            <p class="terminos-nota">Para continuar con el inicio de sesión, debes aceptar estos términos.</p>
            <div class="terminos-acciones">
                <button type="button" id="btnRechazarTerminos" class="btn-secundario">No acepto y salir</button>
                <button type="button" id="btnAceptarTerminos" class="btn-aceptar-terminos">
                    Acepto y continuar <span aria-hidden="true">→</span>
                </button>
            </div>
        </div>
    </dialog>

    <p class="auth-enlace">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>
    <script src="login.js"></script>
</body>
</html>
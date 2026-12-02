<?php
require_once "includes.php";
require_once "conexion.php";
requerirLogin();

$rangosPermitidos = ['13-17', '18-24', '25-34', '35-44', '45+'];
$apps = $pdo->query("SELECT id_app, nombre_app, categoria FROM aplicaciones WHERE activa = 1 ORDER BY nombre_app ASC")->fetchAll();

$mensaje = "";
$tipoMensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rangoEdad = $_POST["rango_edad"] ?? "";
    $horasInput = $_POST["horas"] ?? [];
    $errores = [];
    $detallesValidos = [];
    $sumaHoras = 0;
    if (!in_array($rangoEdad, $rangosPermitidos, true)) {
        $errores[] = "Selecciona un rango de edad válido.";
    }
    if (empty($apps)) {
        $errores[] = "No hay aplicaciones activas disponibles para evaluar.";
    } else {
        foreach ($apps as $app) {
            $idApp = (int)$app['id_app'];
            $valor = trim((string)($horasInput[$idApp] ?? ""));

            if ($valor === "" || !is_numeric($valor)) {
                $errores[] = "Ingresa un número válido de horas para " . $app['nombre_app'] . ".";
                continue;
            }

            $horas = (float)$valor;
            if ($horas < 0 || $horas > 24) {
                $errores[] = "Las horas para " . $app['nombre_app'] . " deben estar entre 0 y 24.";
                continue;
            }

            $sumaHoras += $horas;
            if ($horas > 0) {
                $detallesValidos[] = [
                    'id_app' => $idApp,
                    'horas_uso' => $horas
                ];
            }
        }
    }
    if (empty($errores) && empty($detallesValidos)) {
        $errores[] = "Debes registrar al menos una aplicación con más de 0 horas de uso.";
    }
    if (empty($errores) && $sumaHoras > 24) {
        $errores[] = "La suma total de horas diarias ($sumaHoras hrs) no puede superar las 24 horas.";
    }
    if (empty($errores)) {
        try {
            $pdo->beginTransaction();

            $stmtEncuesta = $pdo->prepare(
                "INSERT INTO encuestas (id_usuario, rango_edad) VALUES (:id_usuario, :rango_edad)"
            );
            $stmtEncuesta->execute([
                'id_usuario' => $_SESSION['usuario_id'],
                'rango_edad' => $rangoEdad
            ]);
            $idEncuesta = $pdo->lastInsertId();

            $stmtDetalle = $pdo->prepare(
                "INSERT INTO detalle_encuesta (id_encuesta, id_app, horas_uso) VALUES (:id_encuesta, :id_app, :horas_uso)"
            );
            foreach ($detallesValidos as $detalle) {
                $stmtDetalle->execute([
                    'id_encuesta' => $idEncuesta,
                    'id_app' => $detalle['id_app'],
                    'horas_uso' => $detalle['horas_uso']
                ]);
            }

            $pdo->commit();
            $mensaje = "¡Encuesta guardada correctamente! Muchas gracias por participar.";
            $tipoMensaje = "exito";
            $_POST = [];
        } catch (Exception $e) {
            $pdo->rollBack();
            $mensaje = "Ocurrió un error al guardar la encuesta. Intenta de nuevo.";
            $tipoMensaje = "error";
        }
    } else {
        $mensaje = implode(" ", $errores);
        $tipoMensaje = "error";
    }
}

require_once "includes.php";
?>

<h1>Encuesta sobre Uso de Dispositivos Móviles</h1>
<p>Indica tu grupo de edad y cuántas horas al día dedicas aproximadamente a cada aplicación (usa 0 si no la utilizas).</p>

<?php if ($mensaje !== ""): ?>
    <div class="alerta <?= $tipoMensaje ?>">
        <?= htmlspecialchars($mensaje) ?>
    </div>
<?php endif; ?>

<form method="POST" action="" id="formEncuesta">
    <label for="rango_edad"><strong>Grupo de edad: *</strong></label><br>
    <select name="rango_edad" id="rango_edad" required>
        <option value="">-- Selecciona tu rango de edad --</option>
        <?php foreach ($rangosPermitidos as $rango): ?>
            <option value="<?= $rango ?>" <?= (($_POST['rango_edad'] ?? '') === $rango) ? 'selected' : '' ?>>
                <?= $rango ?> años
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Aplicación</th>
                <th>Categoría</th>
                <th>Horas diarias (0 - 24) *</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($apps as $app): 
                $id = $app['id_app'];
                $valorPrevio = $_POST['horas'][$id] ?? "0";
            ?>
                <tr>
                    <td><?= htmlspecialchars($app['nombre_app']) ?></td>
                    <td><?= $app['categoria'] === 'productiva' ? 'Productiva' : 'No productiva' ?></td>
                    <td>
                        <input 
                            type="number" 
                            name="horas[<?= $id ?>]" 
                            min="0" 
                            max="24" 
                            step="0.5" 
                            required 
                            value="<?= htmlspecialchars((string)$valorPrevio) ?>"
                        >
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <button type="submit">Enviar Encuesta</button>
</form>

</main>
</body>
</html>
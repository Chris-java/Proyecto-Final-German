<?php
require_once "includes.php";
require_once "conexion.php";
requerirLogin();

$rangosPermitidos = ['13-17', '18-24', '25-34', '35-44', '45+'];
$nivelesAcademicos = ['Primaria', 'Secundaria', 'Preparatoria', 'Universidad', 'Posgrado', 'Otro'];
$generos = ['Femenino', 'Masculino', 'No binario', 'Prefiero no decirlo', 'Otro'];

$columnasEncuesta = $pdo->query("SHOW COLUMNS FROM encuestas")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('nivel_academico', $columnasEncuesta, true)) {
    $pdo->exec("ALTER TABLE encuestas ADD COLUMN nivel_academico ENUM('Primaria', 'Secundaria', 'Preparatoria', 'Universidad', 'Posgrado', 'Otro') NULL AFTER rango_edad");
}
if (!in_array('genero', $columnasEncuesta, true)) {
    $pdo->exec("ALTER TABLE encuestas ADD COLUMN genero ENUM('Femenino', 'Masculino', 'No binario', 'Prefiero no decirlo', 'Otro') NULL AFTER nivel_academico");
}
$apps = $pdo->query("SELECT id_app, nombre_app, categoria FROM aplicaciones WHERE activa = 1 ORDER BY nombre_app ASC")->fetchAll();

$mensaje = "";
$tipoMensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rangoEdad = $_POST["rango_edad"] ?? "";
    $nivelAcademico = $_POST["nivel_academico"] ?? "";
    $genero = $_POST["genero"] ?? "";
    $horasInput = $_POST["horas"] ?? [];
    $errores = [];
    $detallesValidos = [];
    $sumaHoras = 0;
    if (!in_array($rangoEdad, $rangosPermitidos, true)) {
        $errores[] = "Selecciona un rango de edad válido.";
    }
    if (!in_array($nivelAcademico, $nivelesAcademicos, true)) {
        $errores[] = "Selecciona un nivel académico válido.";
    }
    if (!in_array($genero, $generos, true)) {
        $errores[] = "Selecciona una opción de género válida.";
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
                "INSERT INTO encuestas (id_usuario, rango_edad, nivel_academico, genero)
                 VALUES (:id_usuario, :rango_edad, :nivel_academico, :genero)"
            );
            $stmtEncuesta->execute([
                'id_usuario' => $_SESSION['usuario_id'],
                'rango_edad' => $rangoEdad,
                'nivel_academico' => $nivelAcademico,
                'genero' => $genero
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

<div class="encuesta-hero formulario-hero">
    <div class="hero-icono" aria-hidden="true">📝</div>
    <div>
        <span class="etiqueta-hero">TUS HÁBITOS DIGITALES</span>
        <h1>Encuesta sobre uso de aplicaciones</h1>
        <p>Registra las horas aproximadas que dedicas al día a cada aplicación móvil.</p>
    </div>
</div>

<section class="formulario-encuesta" aria-labelledby="titulo-encuesta">
    <div class="seccion-intro">
        <span class="seccion-numero">03</span>
        <div>
            <h2 id="titulo-encuesta">Completa la encuesta</h2>
            <p>Indica tu grupo de edad, nivel académico, género y las horas aproximadas que dedicas al día a cada aplicación. Usa 0 si no la utilizas.</p>
        </div>
    </div>

    <?php if ($mensaje !== ""): ?>
        <div class="alerta <?= $tipoMensaje ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" id="formEncuesta">
        <div class="campo-edad">
            <label for="rango_edad"><strong>Grupo de edad: *</strong></label>
            <select name="rango_edad" id="rango_edad" required>
                <option value="">-- Selecciona tu rango de edad --</option>
                <?php foreach ($rangosPermitidos as $rango): ?>
                    <option value="<?= $rango ?>" <?= (($_POST['rango_edad'] ?? '') === $rango) ? 'selected' : '' ?>>
                        <?= $rango ?> años
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo-edad">
            <label for="nivel_academico"><strong>Nivel académico: *</strong></label>
            <select name="nivel_academico" id="nivel_academico" required>
                <option value="">-- Selecciona tu nivel académico --</option>
                <?php foreach ($nivelesAcademicos as $nivel): ?>
                    <option value="<?= htmlspecialchars($nivel) ?>" <?= (($_POST['nivel_academico'] ?? '') === $nivel) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($nivel) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo-edad">
            <label for="genero"><strong>Género: *</strong></label>
            <select name="genero" id="genero" required>
                <option value="">-- Selecciona tu género --</option>
                <?php foreach ($generos as $opcionGenero): ?>
                    <option value="<?= htmlspecialchars($opcionGenero) ?>" <?= (($_POST['genero'] ?? '') === $opcionGenero) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($opcionGenero) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="tabla-responsive">
            <table class="tabla-apps">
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
                            <td><strong><?= htmlspecialchars($app['nombre_app']) ?></strong></td>
                            <td>
                                <span class="categoria <?= $app['categoria'] === 'productiva' ? 'categoria-productiva' : 'categoria-no-productiva' ?>">
                                    <?= $app['categoria'] === 'productiva' ? 'Productiva' : 'No productiva' ?>
                                </span>
                            </td>
                            <td>
                                <input
                                    type="number"
                                    name="horas[<?= $id ?>]"
                                    min="0"
                                    max="24"
                                    step="0.5"
                                    required
                                    value="<?= htmlspecialchars((string)$valorPrevio) ?>"
                                    aria-label="Horas diarias de uso de <?= htmlspecialchars($app['nombre_app']) ?>"
                                >
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="acciones-formulario">
            <span class="nota-tiempo">⏱️ Recuerda que el total no puede superar 24 horas al día.</span>
            <button type="submit" class="btn-enviar">Enviar encuesta <span aria-hidden="true">→</span></button>
        </div>
    </form>
</section>

</main>
</body>
</html>
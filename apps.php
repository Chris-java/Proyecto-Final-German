<?php
require_once "includes.php";
require_once "conexion.php";
requerirAdmin();

$mensaje = "";
$tipoMensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion === "crear") {
        $nombre = trim($_POST["nombre_app"] ?? "");
        $categoria = $_POST["categoria"] ?? "";
        $activa = isset($_POST["activa"]) ? 1 : 0;

        if ($nombre === "" || !in_array($categoria, ["productiva", "no_productiva"], true)) {
            $mensaje = "Completa el nombre y selecciona una categoria valida.";
            $tipoMensaje = "error";
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO aplicaciones (nombre_app, categoria, activa) VALUES (:nombre, :categoria, :activa)"
            );
            $stmt->execute(["nombre" => $nombre, "categoria" => $categoria, "activa" => $activa]);
            $mensaje = "Aplicacion creada correctamente.";
            $tipoMensaje = "exito";
        }
    }

    if ($accion === "editar") {
        $idApp = filter_input(INPUT_POST, "id_app", FILTER_VALIDATE_INT);
        $nombre = trim($_POST["nombre_app"] ?? "");
        $categoria = $_POST["categoria"] ?? "";
        $activa = isset($_POST["activa"]) ? 1 : 0;

        if (!$idApp || $nombre === "" || !in_array($categoria, ["productiva", "no_productiva"], true)) {
            $mensaje = "Los datos de la aplicacion no son validos.";
            $tipoMensaje = "error";
        } else {
            $stmt = $pdo->prepare(
                "UPDATE aplicaciones SET nombre_app = :nombre, categoria = :categoria, activa = :activa WHERE id_app = :id"
            );
            $stmt->execute([
                "nombre" => $nombre,
                "categoria" => $categoria,
                "activa" => $activa,
                "id" => $idApp
            ]);
            $mensaje = "Aplicacion actualizada correctamente.";
            $tipoMensaje = "exito";
        }
    }

    if ($accion === "eliminar") {
        $idApp = filter_input(INPUT_POST, "id_app", FILTER_VALIDATE_INT);
        if (!$idApp) {
            $mensaje = "La aplicacion seleccionada no es valida.";
            $tipoMensaje = "error";
        } else {
            try {
                $pdo->beginTransaction();
                $stmtDetalles = $pdo->prepare("DELETE FROM detalle_encuesta WHERE id_app = :id");
                $stmtDetalles->execute(["id" => $idApp]);
                $stmtApp = $pdo->prepare("DELETE FROM aplicaciones WHERE id_app = :id");
                $stmtApp->execute(["id" => $idApp]);
                $pdo->commit();
                $mensaje = "Aplicacion eliminada correctamente.";
                $tipoMensaje = "exito";
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                $mensaje = "No se pudo eliminar la aplicacion.";
                $tipoMensaje = "error";
            }
        }
    }
}

$apps = $pdo->query(
    "SELECT id_app, nombre_app, categoria, activa FROM aplicaciones ORDER BY nombre_app ASC"
)->fetchAll();
?>

<div class="encuesta-hero apps-hero">
    <div class="hero-icono" aria-hidden="true">🧩</div>
    <div>
        <span class="etiqueta-hero">PANEL DE ADMINISTRACIÓN</span>
        <h1>Aplicaciones</h1>
        <p>Organiza qué aplicaciones aparecen en la encuesta y mantén la lista al día.</p>
    </div>
</div>

<?php if ($mensaje !== ""): ?>
    <div class="alerta <?= $tipoMensaje ?>">
        <?= htmlspecialchars($mensaje) ?>
    </div>
<?php endif; ?>

<section class="panel-admin">
    <h2><span class="panel-icono" aria-hidden="true">✨</span>Nueva aplicación</h2>
    <form method="POST" action="">
        <input type="hidden" name="accion" value="crear">
        <label for="nombre_app">Nombre:</label><br>
        <input type="text" id="nombre_app" name="nombre_app" required><br><br>
        <label for="categoria_nueva">Categoria:</label><br>
        <select id="categoria_nueva" name="categoria" required>
            <option value="">Selecciona...</option>
            <option value="productiva">Productiva</option>
            <option value="no_productiva">No productiva</option>
        </select><br><br>
        <label>
            <input type="checkbox" name="activa" checked>
            Activa
        </label><br><br>
        <button type="submit">Crear aplicacion</button>
    </form>
</section>

<section class="panel-admin">
    <h2><span class="panel-icono" aria-hidden="true">📱</span>Aplicaciones registradas</h2>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Categoria</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($apps as $app): ?>
                <tr>
                    <td><?= htmlspecialchars($app["nombre_app"]) ?></td>
                    <td><?= $app["categoria"] === "productiva" ? "Productiva" : "No productiva" ?></td>
                    <td><?= (int)$app["activa"] === 1 ? "Activa" : "Inactiva" ?></td>
                    <td>
                        <form method="POST" action="">
                            <input type="hidden" name="accion" value="editar">
                            <input type="hidden" name="id_app" value="<?= (int)$app["id_app"] ?>">
                            <input type="text" name="nombre_app" required
                                   value="<?= htmlspecialchars($app["nombre_app"]) ?>">
                            <select name="categoria" required>
                                <option value="productiva" <?= $app["categoria"] === "productiva" ? "selected" : "" ?>>Productiva</option>
                                <option value="no_productiva" <?= $app["categoria"] === "no_productiva" ? "selected" : "" ?>>No productiva</option>
                            </select>
                            <label>
                                <input type="checkbox" name="activa" <?= (int)$app["activa"] === 1 ? "checked" : "" ?>>
                                Activa
                            </label>
                            <button type="submit" class="btn-secundario">Guardar</button>
                        </form>
                        <form method="POST" action="" class="form-eliminar-app"
                              data-nombre-app="<?= htmlspecialchars($app["nombre_app"]) ?>" style="display:inline;">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id_app" value="<?= (int)$app["id_app"] ?>">
                            <button type="submit" class="btn-peligro">Eliminar</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<div id="modalConfirmacion" class="modal-backdrop oculto" role="dialog" aria-modal="true">
    <div class="modal-caja">
        <p id="modalMensaje">Confirmar eliminacion.</p>
        <div class="modal-footer">
            <button type="button" id="btnModalCancelar" class="btn-secundario">Cancelar</button>
            <button type="button" id="btnModalConfirmar" class="btn-peligro">Eliminar</button>
        </div>
    </div>
</div>

</main>
</body>
</html>

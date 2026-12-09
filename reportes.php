<?php
require_once "includes.php";
require_once "conexion.php";
requerirAdmin();

$columnasEncuesta = $pdo->query("SHOW COLUMNS FROM encuestas")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('nivel_academico', $columnasEncuesta, true)) {
    $pdo->exec("ALTER TABLE encuestas ADD COLUMN nivel_academico ENUM('Primaria', 'Secundaria', 'Preparatoria', 'Universidad', 'Posgrado', 'Otro') NULL AFTER rango_edad");
}
if (!in_array('genero', $columnasEncuesta, true)) {
    $pdo->exec("ALTER TABLE encuestas ADD COLUMN genero ENUM('Femenino', 'Masculino', 'No binario', 'Prefiero no decirlo', 'Otro') NULL AFTER nivel_academico");
}

$reporteGeneral = $pdo->query("
    SELECT a.nombre_app, a.categoria,
           COALESCE(SUM(d.horas_uso), 0) AS total_horas,
           COALESCE(ROUND(AVG(d.horas_uso), 2), 0) AS promedio_horas,
           COUNT(d.id_detalle) AS veces_reportada
    FROM aplicaciones a
    LEFT JOIN detalle_encuesta d ON a.id_app = d.id_app
    GROUP BY a.id_app, a.nombre_app, a.categoria
    ORDER BY total_horas DESC, a.nombre_app ASC
")->fetchAll();

$reporteEdades = $pdo->query("
    SELECT e.rango_edad,
           COUNT(DISTINCT e.id_encuesta) AS total_encuestas,
           COALESCE(SUM(d.horas_uso), 0) AS total_horas,
           COALESCE(ROUND(SUM(d.horas_uso) / COUNT(DISTINCT e.id_encuesta), 2), 0) AS promedio_por_persona
    FROM encuestas e
    LEFT JOIN detalle_encuesta d ON e.id_encuesta = d.id_encuesta
    GROUP BY e.rango_edad
    ORDER BY FIELD(e.rango_edad, '13-17', '18-24', '25-34', '35-44', '45+')
")->fetchAll();

$reporteAcademico = $pdo->query("
    SELECT COALESCE(nivel_academico, 'Sin dato') AS nivel_academico,
           COUNT(*) AS personas,
           COALESCE(ROUND(AVG((
               SELECT SUM(d2.horas_uso)
               FROM detalle_encuesta d2
               WHERE d2.id_encuesta = e.id_encuesta
           )), 2), 0) AS promedio_horas
    FROM encuestas e
    GROUP BY COALESCE(nivel_academico, 'Sin dato')
    ORDER BY personas DESC, nivel_academico ASC
")->fetchAll();

$reporteGenero = $pdo->query("
    SELECT COALESCE(genero, 'Sin dato') AS genero,
           COUNT(*) AS personas,
           COALESCE(ROUND(AVG((
               SELECT SUM(d2.horas_uso)
               FROM detalle_encuesta d2
               WHERE d2.id_encuesta = e.id_encuesta
           )), 2), 0) AS promedio_horas
    FROM encuestas e
    GROUP BY COALESCE(genero, 'Sin dato')
    ORDER BY personas DESC, genero ASC
")->fetchAll();

$respuestasUsuarios = $pdo->query("
    SELECT u.nombre, u.correo, e.id_encuesta, e.rango_edad, e.nivel_academico, e.genero,
           COUNT(d.id_detalle) AS aplicaciones_reportadas,
           COALESCE(SUM(d.horas_uso), 0) AS horas_totales
    FROM encuestas e
    INNER JOIN usuarios u ON u.id_usuario = e.id_usuario
    LEFT JOIN detalle_encuesta d ON d.id_encuesta = e.id_encuesta
    GROUP BY e.id_encuesta, u.nombre, u.correo, e.rango_edad, e.nivel_academico, e.genero
    ORDER BY e.id_encuesta DESC
")->fetchAll();

$appsPorEncuesta = $pdo->query("
    SELECT d.id_encuesta, a.nombre_app, d.horas_uso
    FROM detalle_encuesta d
    INNER JOIN aplicaciones a ON a.id_app = d.id_app
    ORDER BY d.id_encuesta DESC, a.nombre_app ASC
")->fetchAll();

$appMayorUso = [];
foreach ($appsPorEncuesta as $detalle) {
    $idEncuesta = (int)$detalle["id_encuesta"];
    $horas = (float)$detalle["horas_uso"];
    if (!isset($appMayorUso[$idEncuesta]) || $horas > $appMayorUso[$idEncuesta]["horas"]) {
        $appMayorUso[$idEncuesta] = [
            "nombre" => $detalle["nombre_app"],
            "horas" => $horas
        ];
    }
}
?>

<div class="encuesta-hero reportes-hero">
    <div class="hero-icono" aria-hidden="true">📈</div>
    <div>
        <span class="etiqueta-hero">DATOS DE LA COMUNIDAD</span>
        <h1>Reportes de uso</h1>
        <p>Explora los resultados de las encuestas y descubre tendencias de uso.</p>
    </div>
</div>

<section class="bloque-reporte">
    <h2><span class="panel-icono" aria-hidden="true">📱</span>Horas de uso por aplicación</h2>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Aplicacion</th>
                    <th>Categoria</th>
                    <th>Total de horas</th>
                    <th>Promedio por reporte</th>
                    <th>Encuestas</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($reporteGeneral as $fila): ?>
                <tr>
                    <td><?= htmlspecialchars($fila["nombre_app"]) ?></td>
                    <td><?= $fila["categoria"] === "productiva" ? "Productiva" : "No productiva" ?></td>
                    <td><strong><?= number_format((float)$fila["total_horas"], 2) ?> hrs</strong></td>
                    <td><?= number_format((float)$fila["promedio_horas"], 2) ?> hrs</td>
                    <td><?= (int)$fila["veces_reportada"] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="bloque-reporte">
    <h2><span class="panel-icono" aria-hidden="true">👥</span>Uso por grupo de edad</h2>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Grupo de edad</th>
                    <th>Personas encuestadas</th>
                    <th>Total de horas</th>
                    <th>Promedio diario por persona</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($reporteEdades)): ?>
                <tr><td colspan="4">Aun no hay encuestas registradas.</td></tr>
            <?php else: ?>
                <?php foreach ($reporteEdades as $fila): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($fila["rango_edad"]) ?> anos</strong></td>
                        <td><?= (int)$fila["total_encuestas"] ?></td>
                        <td><?= number_format((float)$fila["total_horas"], 2) ?> hrs</td>
                        <td><?= number_format((float)$fila["promedio_por_persona"], 2) ?> hrs</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="bloque-reporte">
    <h2><span class="panel-icono" aria-hidden="true">🎓</span>Uso por nivel académico</h2>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nivel académico</th>
                    <th>Personas encuestadas</th>
                    <th>Promedio de horas diarias</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($reporteAcademico)): ?>
                <tr><td colspan="3">Aún no hay encuestas registradas.</td></tr>
            <?php else: ?>
                <?php foreach ($reporteAcademico as $fila): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($fila["nivel_academico"]) ?></strong></td>
                        <td><?= (int)$fila["personas"] ?></td>
                        <td><?= number_format((float)$fila["promedio_horas"], 2) ?> hrs</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="bloque-reporte">
    <h2><span class="panel-icono" aria-hidden="true">⚧</span>Uso por género</h2>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Género</th>
                    <th>Personas encuestadas</th>
                    <th>Promedio de horas diarias</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($reporteGenero)): ?>
                <tr><td colspan="3">Aún no hay encuestas registradas.</td></tr>
            <?php else: ?>
                <?php foreach ($reporteGenero as $fila): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($fila["genero"]) ?></strong></td>
                        <td><?= (int)$fila["personas"] ?></td>
                        <td><?= number_format((float)$fila["promedio_horas"], 2) ?> hrs</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="bloque-reporte">
    <h2><span class="panel-icono" aria-hidden="true">📝</span>Usuarios que respondieron la encuesta</h2>
    <div class="tabla-responsive">
        <table>
            <thead>
                <tr>
                    <th>Encuesta</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Grupo de edad</th>
                    <th>Nivel académico</th>
                    <th>Género</th>
                    <th>Aplicación con más tiempo</th>
                    <th>Horas totales</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($respuestasUsuarios)): ?>
                <tr><td colspan="8">Todavia no hay usuarios que hayan respondido.</td></tr>
            <?php else: ?>
                <?php foreach ($respuestasUsuarios as $respuesta): ?>
                    <tr>
                        <td><strong>#<?= (int)$respuesta["id_encuesta"] ?></strong></td>
                        <td><?= htmlspecialchars($respuesta["nombre"]) ?></td>
                        <td><?= htmlspecialchars($respuesta["correo"]) ?></td>
                        <td><?= htmlspecialchars($respuesta["rango_edad"]) ?> anos</td>
                        <td><?= htmlspecialchars($respuesta["nivel_academico"] ?? "Sin dato") ?></td>
                        <td><?= htmlspecialchars($respuesta["genero"] ?? "Sin dato") ?></td>
                        <td>
                            <?php if (isset($appMayorUso[(int)$respuesta["id_encuesta"]])): ?>
                                <?= htmlspecialchars($appMayorUso[(int)$respuesta["id_encuesta"]]["nombre"]) ?>
                                (<?= number_format($appMayorUso[(int)$respuesta["id_encuesta"]]["horas"], 1) ?> hrs)
                            <?php else: ?>
                                Sin aplicaciones
                            <?php endif; ?>
                        </td>
                        <td><?= number_format((float)$respuesta["horas_totales"], 2) ?> hrs</td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

</main>
</body>
</html>

<?php
require_once "conexion.php";

$nombre = "Admin Equipo";
$correo = "admin.equipo@encuesta.com";
$passwordPlano = "Admin2026#";

$hash = password_hash($passwordPlano, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO usuarios (nombre, correo, password_hash, rol)
    VALUES (:nombre, :correo, :hash, 'admin')
");
$stmt->execute([
    "nombre" => $nombre,
    "correo" => $correo,
    "hash" => $hash
]);

echo "Administrador creado correctamente.";
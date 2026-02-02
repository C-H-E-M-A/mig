<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require 'conexion.php';

$sql = "SELECT id, nombre, correo, calificacion, comentario, fecha FROM comentarios ORDER BY fecha DESC";
$res = $conn->query($sql);

$comentarios = [];

if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        // Si fecha está en formato datetime, lo transformamos
        $row['fecha'] = date("Y-m-d", strtotime($row['fecha']));
        $comentarios[] = $row;
    }
}

echo json_encode(["comentarios" => $comentarios], JSON_UNESCAPED_UNICODE);
$conn->close();

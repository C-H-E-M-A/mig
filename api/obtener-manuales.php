<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json");

require 'conexion.php';

$sql = "SELECT id, titulo, descripcion, archivo_url FROM manuales";
$resultado = $conn->query($sql);

$manuales = [];

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $manuales[] = $fila;
    }
}

// Cambiado para que coincida con el formato que espera el frontend
echo json_encode([
    "success" => true,
    "data" => $manuales
], JSON_UNESCAPED_UNICODE);

$conn->close();
?>

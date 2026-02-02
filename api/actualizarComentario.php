<?php
// ===== ENCABEZADOS CORS NECESARIOS =====
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Manejar preflight request (cuando el navegador verifica los permisos CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ===== CONEXIÓN Y LÓGICA DE ACTUALIZACIÓN =====
require 'conexion.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id)) {
    echo json_encode(['success' => false, 'message' => 'Falta el ID']);
    exit;
}

$id = $conn->real_escape_string($data->id);
$nombre = $conn->real_escape_string($data->nombre);
$correo = $conn->real_escape_string($data->correo);
$comentario = $conn->real_escape_string($data->comentario);
$calificacion = (int)$data->calificacion;

$sql = "UPDATE comentarios 
        SET nombre='$nombre', correo='$correo', comentario='$comentario', calificacion=$calificacion 
        WHERE id='$id'";

if ($conn->query($sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
}

$conn->close();

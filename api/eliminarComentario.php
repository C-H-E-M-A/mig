<?php
// Permitir solicitudes desde cualquier origen
header("Access-Control-Allow-Origin: *");

// Permitir métodos
header("Access-Control-Allow-Methods: POST, OPTIONS");

// Permitir encabezados personalizados
header("Access-Control-Allow-Headers: Content-Type");

// Si es una solicitud preflight (OPTIONS), responde y termina
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

header("Content-Type: application/json");

require_once 'conexion.php';

// Obtener el cuerpo del JSON
$data = json_decode(file_get_contents("php://input"));

// Validar que venga el ID
if (!isset($data->id)) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el ID del comentario"]);
    exit;
}

$id = intval($data->id);

$sql = "DELETE FROM comentarios WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al eliminar: " . $conn->error]);
}

$conn->close();

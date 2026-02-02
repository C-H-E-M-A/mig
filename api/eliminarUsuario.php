<?php
// Permitir solicitudes CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

header("Content-Type: application/json");

require_once 'conexion.php';

// Leer datos del cuerpo JSON
$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id)) {
  http_response_code(400);
  echo json_encode(["error" => "Falta el ID del usuario"]);
  exit;
}

$id = intval($data->id);

$sql = "DELETE FROM usuarios WHERE id = $id";

if ($conn->query($sql) === TRUE) {
  echo json_encode(["success" => true]);
} else {
  http_response_code(500);
  echo json_encode(["error" => "Error al eliminar: " . $conn->error]);
}

$conn->close();

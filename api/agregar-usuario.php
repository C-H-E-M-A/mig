<?php
// Encabezados necesarios para CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Manejar preflight request (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

header("Content-Type: application/json");

require_once 'conexion.php';

$data = json_decode(file_get_contents("php://input"));

$nombre = $conn->real_escape_string($data->nombre ?? '');
$institucion = $conn->real_escape_string($data->institucion ?? '');
$rol = $conn->real_escape_string($data->rol ?? '');
$correo = $conn->real_escape_string($data->correo ?? '');
$password = password_hash($data->password ?? '', PASSWORD_BCRYPT);

$sql = "INSERT INTO usuarios (nombre, institucion, rol, correo, password) VALUES ('$nombre', '$institucion', '$rol', '$correo', '$password')";

if ($conn->query($sql) === TRUE) {
  echo json_encode(["success" => true]);
} else {
  http_response_code(500);
  echo json_encode(["error" => "Error al registrar: " . $conn->error]);
}

$conn->close();

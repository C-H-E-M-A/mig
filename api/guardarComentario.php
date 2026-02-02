<?php
// ==== CABECERAS CORS ====
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type');
header('Access-Control-Allow-Methods: POST, OPTIONS');

// Manejar solicitud preflight (preverifica CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ==== CONEXIÓN Y PROCESAMIENTO ====
include 'conexion.php';

$input = json_decode(file_get_contents("php://input"), true);

if (!$input) {
  echo json_encode(["success" => false, "message" => "No se recibió ningún dato"]);
  exit;
}

$nombre = $input["nombre"] ?? '';
$correo = $input["correo"] ?? '';
$comentario = $input["comentario"] ?? '';
$calificacion = $input["calificacion"] ?? 0;

if (!$nombre || !$correo || !$comentario || !$calificacion) {
  echo json_encode(["success" => false, "message" => "Faltan campos obligatorios"]);
  exit;
}

$fecha = date("Y-m-d H:i:s");

$sql = "INSERT INTO comentarios (nombre, correo, comentario, calificacion, fecha) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssds", $nombre, $correo, $comentario, $calificacion, $fecha);

if ($stmt->execute()) {
  echo json_encode(["success" => true]);
} else {
  echo json_encode(["success" => false, "message" => "Error al guardar"]);
}
?>

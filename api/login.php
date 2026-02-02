<?php
// Habilitar CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Manejar preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(200);
  exit;
}

require_once 'conexion.php';

// Obtener datos del cuerpo de la petición
$input = json_decode(file_get_contents("php://input"), true);
$correo = $input['correo'] ?? '';
$password = $input['password'] ?? '';

if (!$correo || !$password) {
  http_response_code(400);
  echo json_encode(['status' => 'error', 'message' => 'Correo y contraseña requeridos']);
  exit;
}

// Consulta usando prepared statement (seguro contra inyecciones)
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $user = $result->fetch_assoc();

  if (password_verify($password, $user['password'])) {
    unset($user['password']); // No enviar contraseña al frontend
    echo json_encode(['status' => 'ok', 'usuario' => $user]);
  } else {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Contraseña incorrecta']);
  }
} else {
  http_response_code(401);
  echo json_encode(['status' => 'error', 'message' => 'Correo no encontrado']);
}

$stmt->close();
$conn->close();
?>

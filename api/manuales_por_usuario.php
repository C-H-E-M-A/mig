<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json");

include 'conexion.php';

$id_usuario = $_GET['id_usuario'] ?? '';

if (!$id_usuario) {
  echo json_encode([
    "success" => false,
    "message" => "Falta id_usuario"
  ]);
  exit;
}

// ✅ 1. Obtener el rol del usuario
$sqlRol = "SELECT rol FROM usuarios WHERE id = ?";
$stmtRol = $conn->prepare($sqlRol);
$stmtRol->bind_param("i", $id_usuario);
$stmtRol->execute();
$resultRol = $stmtRol->get_result();
$rol = $resultRol->fetch_assoc()['rol'] ?? '';

// ✅ 2. Si es admin, obtener TODOS los manuales
if ($rol === 'admin') {
  $sqlAll = "SELECT id, titulo, descripcion, archivo_Url FROM manuales";
  $resultAll = $conn->query($sqlAll);
  $manuales = [];
  while ($row = $resultAll->fetch_assoc()) {
    $manuales[] = $row;
  }
  echo json_encode([
    "success" => true,
    "data" => $manuales
  ]);
  exit;
}

// 🔒 3. Si NO es admin, obtener solo los permitidos
$sql = "SELECT manual_id FROM manuales_usuarios WHERE usuario_id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
  echo json_encode([
    "success" => false,
    "message" => "Error al preparar consulta de permisos",
    "error" => $conn->error
  ]);
  exit;
}
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$res = $stmt->get_result();

$manuales_ids = [];
while ($row = $res->fetch_assoc()) {
  $manuales_ids[] = $row['manual_id'];
}

if (empty($manuales_ids)) {
  echo json_encode([
    "success" => true,
    "data" => []
  ]);
  exit;
}

// 4. Obtener detalles de los manuales asignados
$placeholders = implode(',', array_fill(0, count($manuales_ids), '?'));
$types = str_repeat('i', count($manuales_ids));
$sql2 = "SELECT id, titulo, descripcion, archivo_Url FROM manuales WHERE id IN ($placeholders)";
$stmt2 = $conn->prepare($sql2);
if (!$stmt2) {
  echo json_encode([
    "success" => false,
    "message" => "Error al preparar consulta de manuales",
    "error" => $conn->error
  ]);
  exit;
}
$stmt2->bind_param($types, ...$manuales_ids);
$stmt2->execute();
$res2 = $stmt2->get_result();

$manuales = [];
while ($row = $res2->fetch_assoc()) {
  $manuales[] = $row;
}

echo json_encode([
  "success" => true,
  "data" => $manuales
]);
?>

<?php
// Permitir solicitudes desde cualquier origen
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

header("Content-Type: application/json");
require_once 'conexion.php';

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->id)) {
    http_response_code(400);
    echo json_encode(["error" => "Falta el ID del usuario"]);
    exit;
}

// Sanitizar datos
$id = intval($data->id);
$nombre = $conn->real_escape_string($data->nombre ?? '');
$institucion = $conn->real_escape_string($data->institucion ?? '');
$correo = $conn->real_escape_string($data->correo ?? '');
$telefono = $conn->real_escape_string($data->telefono ?? '');
$rol = $conn->real_escape_string($data->rol ?? '');
$password = $data->password ?? ''; // texto plano, opcional

// Si se actualiza contraseña, se hashea
if (!empty($password)) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE usuarios SET 
                nombre = '$nombre', 
                institucion = '$institucion', 
                correo = '$correo', 
                telefono = '$telefono', 
                rol = '$rol',
                password = '$passwordHash'
            WHERE id = $id";
} else {
    // No se cambia la contraseña
    $sql = "UPDATE usuarios SET nombre = '$nombre', institucion = '$institucion', correo = '$correo', telefono = '$telefono', rol = '$rol' WHERE id = $id";
}

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Error al actualizar: " . $conn->error]);
}

$conn->close();

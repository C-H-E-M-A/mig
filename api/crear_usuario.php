<?php
// Habilitar CORS y cabeceras necesarias
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require_once 'conexion.php';

// Obtener los datos del cuerpo de la petición
$data = json_decode(file_get_contents("php://input"));

$nombre = $conn->real_escape_string($data->nombre ?? '');
$institucion = $conn->real_escape_string($data->institucion ?? '');
$correo = $conn->real_escape_string($data->correo ?? '');
$passwordPlano = $data->password ?? '';
$telefono = $conn->real_escape_string($data->telefono ?? '');
$rol = $conn->real_escape_string($data->rol ?? 'cliente');

// Validaciones básicas
if (!$nombre || !$correo || !$passwordPlano) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Faltan campos obligatorios']);
    exit;
}

// Encriptar contraseña
$passwordHasheada = password_hash($passwordPlano, PASSWORD_DEFAULT);

// Insertar en la base de datos
$sql = "INSERT INTO usuarios (nombre, institucion, correo, password, telefono, rol)
        VALUES ('$nombre', '$institucion', '$correo', '$passwordHasheada', '$telefono', '$rol')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(['status' => 'ok', 'message' => 'Usuario creado exitosamente']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Error al crear usuario: ' . $conn->error]);
}

$conn->close();
?>

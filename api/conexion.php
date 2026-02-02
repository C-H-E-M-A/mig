<?php
$host = 'localhost';
$usuario = 'root';
$contrasena = ''; // pon tu contraseña si tienes
$base_datos = 'medicalimaginggroup'; // reemplaza con el nombre real

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verifica la conexión
if ($conn->connect_error) {
    http_response_code(500); // Código de error HTTP
    header('Content-Type: application/json');
    echo json_encode(["error" => "Conexión fallida: " . $conn->connect_error]);
    exit;
}

// Asegura que use UTF-8
$conn->set_charset("utf8");
?>

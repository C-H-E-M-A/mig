<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json");

// 👉 Manejar solicitud OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require 'conexion.php';


$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['usuarioId']) || !isset($data['manualesPermitidos'])) {
    echo json_encode(["success" => false, "message" => "Datos incompletos."]);
    exit;
}

$usuario_id = intval($data['usuarioId']);
$manuales = $data['manualesPermitidos']; // array de IDs


if (!is_array($manuales)) {
    echo json_encode(["success" => false, "message" => "El formato de manuales debe ser un array."]);
    exit;
}

try {
    // Eliminar permisos anteriores
    $stmtDelete = $conn->prepare("DELETE FROM manuales_usuarios WHERE usuario_id = ?");
    $stmtDelete->bind_param("i", $usuario_id);
    $stmtDelete->execute();

    // Insertar los nuevos
    $stmtInsert = $conn->prepare("INSERT INTO manuales_usuarios (usuario_id, manual_id) VALUES (?, ?)");
    foreach ($manuales as $manual_id) {
        $stmtInsert->bind_param("ii", $usuario_id, $manual_id);
        $stmtInsert->execute();
    }

    echo json_encode(["success" => true, "message" => "Permisos actualizados correctamente."]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}

$conn->close();

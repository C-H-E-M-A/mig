<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json");

require 'conexion.php';

$titulo = $_POST['titulo'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$archivo = $_FILES['archivo'] ?? null;

if (!$titulo || !$archivo) {
    echo json_encode(['success' => false, 'message' => 'Faltan datos obligatorios.']);
    exit;
}

$carpetaDestino = '../manuales/';
$nombreArchivo = basename($archivo['name']);
$rutaFinal = $carpetaDestino . $nombreArchivo;

// Mover el archivo
if (move_uploaded_file($archivo['tmp_name'], $rutaFinal)) {
    $archivo_url = "/manuales/$nombreArchivo";

    $stmt = $conn->prepare("INSERT INTO manuales (titulo, descripcion, archivo_url) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $titulo, $descripcion, $archivo_url);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al insertar en la base de datos.']);
    }

    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Error al mover el archivo.']);
}

$conn->close();

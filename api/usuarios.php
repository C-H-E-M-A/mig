<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once 'conexion.php';

$sql = "SELECT id, nombre, institucion,correo,telefono, rol FROM usuarios";
$result = $conn->query($sql);

$usuarios = [];

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $usuarios[] = $row;
  }
}

echo json_encode($usuarios);
$conn->close();

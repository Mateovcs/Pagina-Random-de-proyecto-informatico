<?php
include "db.php";
session_start();
if (!isset($_SESSION['usuario_id'])) {
    echo "No logueado";
    exit;
}
$usuario_id = $_SESSION['usuario_id'];
$tiempo = $_POST['tiempo'];

$sql = "INSERT INTO memoria_resultados (usuario_id, tiempo) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $usuario_id, $tiempo);
if ($stmt->execute()) {
    echo "Resultado guardado";
} else {
    echo "Error: " . $conn->error;
}
?>
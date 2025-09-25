<?php
include "db.php";
session_start();

if (!isset($_SESSION['usuario_id'])) {
    echo "No logueado";
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$puntaje = isset($_POST['puntaje']) ? intval($_POST['puntaje']) : 0;

$sql = "INSERT INTO rastreador_resultados (usuario_id, puntaje) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $usuario_id, $puntaje);

if ($stmt->execute()) {
    echo "Resultado guardado";
} else {
    echo "Error: " . $conn->error;
}
?>
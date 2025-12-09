<?php
session_start();
require_once "../conexao.php";

if (!isset($_SESSION["logado"])) {
    header("Location: ../login.php");
    exit;
}

// Listar todas as notas do usuário
$usuario_id = $_SESSION["usuario"]["id"];
$sql = "SELECT * FROM notas WHERE usuario_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$notas = [];
while ($row = $result->fetch_assoc()) {
    $notas[] = $row;
}

header('Content-Type: application/json');
echo json_encode($notas);

<?php
session_start();
require "conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $usuario = $result->fetch_assoc();

    if (password_verify($senha, $usuario["senha"])) {

        $_SESSION["logado"] = true;
        $_SESSION["usuario"] = $usuario;

        header("Location: dashboard.php");
        exit;

    } else {
        echo "Senha incorreta.";
    }
} else {
    echo "Usuário não encontrado.";
}


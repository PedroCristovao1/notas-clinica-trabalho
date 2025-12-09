<?php
session_start();
require_once "../conexao.php";

if (!isset($_SESSION["logado"])) {
    http_response_code(401);
    echo json_encode(["error" => "Não autorizado"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario_id = $_SESSION["usuario"]["id"];
    $titulo = $_POST["titulo"] ?? "";
    $conteudo = $_POST["conteudo"] ?? "";

    if (empty($titulo) || empty($conteudo)) {
        http_response_code(400);
        echo json_encode(["error" => "Título e conteúdo são obrigatórios"]);
        exit;
    }

    $sql = "INSERT INTO notas (usuario_id, titulo, conteudo) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $usuario_id, $titulo, $conteudo);

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            "success" => true,
            "id" => $conn->insert_id,
            "message" => "Nota criada com sucesso"
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Erro ao criar nota"]);
    }
} else {
    http_response_code(405);
    echo json_encode(["error" => "Método não permitido"]);
}

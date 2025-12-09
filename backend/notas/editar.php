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
    $nota_id = $_POST["id"] ?? 0;
    $titulo = $_POST["titulo"] ?? "";
    $conteudo = $_POST["conteudo"] ?? "";

    if (empty($nota_id) || empty($titulo) || empty($conteudo)) {
        http_response_code(400);
        echo json_encode(["error" => "ID, título e conteúdo são obrigatórios"]);
        exit;
    }

    // Verificar se a nota pertence ao usuário
    $sql = "UPDATE notas SET titulo = ?, conteudo = ?, updated_at = NOW() WHERE id = ? AND usuario_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssii", $titulo, $conteudo, $nota_id, $usuario_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                "success" => true,
                "message" => "Nota atualizada com sucesso"
            ]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Nota não encontrada ou sem permissão"]);
        }
    } else {
        http_response_code(500);
        echo json_encode(["error" => "Erro ao atualizar nota"]);
    }
} else {
    http_response_code(405);
    echo json_encode(["error" => "Método não permitido"]);
}

<?php
session_start();
require_once "../conexao.php";

header('Content-Type: application/json');

if (!isset($_SESSION["logado"])) {
    http_response_code(401);
    echo json_encode(["error" => "Não autorizado"]);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];
$usuario_id = $_SESSION["usuario"]["id"];

switch ($method) {
    case "GET":
        // Listar notas ou obter uma nota específica
        if (isset($_GET["id"])) {
            $nota_id = intval($_GET["id"]);
            $sql = "SELECT * FROM notas WHERE id = ? AND usuario_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $nota_id, $usuario_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($nota = $result->fetch_assoc()) {
                echo json_encode($nota);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Nota não encontrada"]);
            }
        } else {
            // Listar todas as notas
            $sql = "SELECT * FROM notas WHERE usuario_id = ? ORDER BY created_at DESC";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $usuario_id);
            $stmt->execute();
            $result = $stmt->get_result();

            $notas = [];
            while ($row = $result->fetch_assoc()) {
                $notas[] = $row;
            }
            echo json_encode($notas);
        }
        break;

    case "POST":
        // Criar nova nota
        $data = json_decode(file_get_contents("php://input"), true);
        $titulo = $data["titulo"] ?? "";
        $conteudo = $data["conteudo"] ?? "";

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
        break;

    case "PUT":
        // Atualizar nota
        $data = json_decode(file_get_contents("php://input"), true);
        $nota_id = $data["id"] ?? 0;
        $titulo = $data["titulo"] ?? "";
        $conteudo = $data["conteudo"] ?? "";

        if (empty($nota_id) || empty($titulo) || empty($conteudo)) {
            http_response_code(400);
            echo json_encode(["error" => "ID, título e conteúdo são obrigatórios"]);
            exit;
        }

        $sql = "UPDATE notas SET titulo = ?, conteudo = ?, updated_at = NOW() WHERE id = ? AND usuario_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssii", $titulo, $conteudo, $nota_id, $usuario_id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            echo json_encode([
                "success" => true,
                "message" => "Nota atualizada com sucesso"
            ]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Nota não encontrada ou sem permissão"]);
        }
        break;

    case "DELETE":
        // Deletar nota
        $data = json_decode(file_get_contents("php://input"), true);
        $nota_id = $data["id"] ?? 0;

        if (empty($nota_id)) {
            http_response_code(400);
            echo json_encode(["error" => "ID é obrigatório"]);
            exit;
        }

        $sql = "DELETE FROM notas WHERE id = ? AND usuario_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $nota_id, $usuario_id);

        if ($stmt->execute() && $stmt->affected_rows > 0) {
            echo json_encode([
                "success" => true,
                "message" => "Nota deletada com sucesso"
            ]);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Nota não encontrada ou sem permissão"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["error" => "Método não permitido"]);
        break;
}

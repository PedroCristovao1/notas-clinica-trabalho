-- Banco de dados: tarefa
-- Sistema de Notas VidaPlus

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS tarefa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tarefa;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de notas
CREATE TABLE IF NOT EXISTS notas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    conteudo TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_id (usuario_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir usuário de teste (senha: 123456)
INSERT INTO usuarios (nome, email, senha) VALUES
('Usuário Teste', 'teste@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Inserir algumas notas de exemplo
INSERT INTO notas (usuario_id, titulo, conteudo) VALUES
(1, 'Primeira Nota', 'Esta é minha primeira nota no sistema VidaPlus!'),
(1, 'Lista de Tarefas', 'Comprar mantimentos\nEstudar PHP\nFazer exercícios'),
(1, 'Ideias do Projeto', 'Implementar sistema de tags\nAdicionar busca de notas\nMelhorar interface');

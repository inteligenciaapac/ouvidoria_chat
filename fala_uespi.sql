CREATE DATABASE IF NOT EXISTS fala_uespi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fala_uespi;

-- Tabela de Usuários (Administrativo)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('admin', 'atendente') DEFAULT 'atendente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela de Manifestações
CREATE TABLE IF NOT EXISTS manifestacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    protocolo VARCHAR(20) UNIQUE NOT NULL,
    tipo ENUM('Denúncia', 'Reclamação', 'Sugestão', 'Elogio', 'Solicitação', 'Informação') NOT NULL,
    anonimo TINYINT(1) DEFAULT 0,
    nome VARCHAR(100) NULL,
    cpf VARCHAR(14) NULL,
    email VARCHAR(100) NULL,
    telefone VARCHAR(15) NULL,
    campus VARCHAR(50) NOT NULL,
    assunto VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    arquivo VARCHAR(255) NULL,
    status ENUM('Recebido', 'Em Análise', 'Respondido', 'Arquivado') DEFAULT 'Recebido',
    avaliacao INT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela de Respostas
CREATE TABLE IF NOT EXISTS respostas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    manifestacao_id INT NOT NULL,
    usuario_id INT NOT NULL,
    resposta TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (manifestacao_id) REFERENCES manifestacoes(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- Tabela de FAQ
CREATE TABLE IF NOT EXISTS faq (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pergunta VARCHAR(255) NOT NULL,
    resposta TEXT NOT NULL
) ENGINE=InnoDB;

-- Tabela de Notícias
CREATE TABLE IF NOT EXISTS noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    resumo VARCHAR(255) NOT NULL,
    conteudo TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Inserir usuário administrador padrão (Senha: admin123)
INSERT INTO usuarios (nome, email, senha, perfil) VALUES 
('Administrador Ouvidoria', 'admin@universidade.edu.br', '$2y$10$U2xlF9.YvGk9bFmC4fG8UeKzI8qXp6z3v7yRWWKjLmW77o0gK2M2q', 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- Inserir FAQs de exemplo
INSERT INTO faq (pergunta, resposta) VALUES 
('Qual o prazo de resposta da Ouvidoria?', 'O prazo padrão é de até 20 dias, prorrogável por mais 10 dias mediante justificativa.'),
('Posso fazer uma manifestação anônima?', 'Sim. No formulário de envio, basta selecionar a opção "Manifestação Anônima". Guarde bem o seu protocolo.');

-- Inserir Notícia de exemplo
INSERT INTO noticias (titulo, resumo, conteudo) VALUES 
('Relatório Anual de 2025 publicado', 'A ouvidoria publicou os dados compilados do último ano letivo.', 'O documento detalha os principais índices de satisfação...');

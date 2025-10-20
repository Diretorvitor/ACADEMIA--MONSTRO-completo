-- Script para corrigir a estrutura da tabela tb_modalidades
-- Execute este script se estiver tendo problemas com valores de mensalidade

USE db_pdo;

-- Verificar a estrutura atual da tabela
DESCRIBE tb_modalidades;

-- Se a tabela existir mas com estrutura incorreta, vamos recriá-la
DROP TABLE IF EXISTS tb_modalidades;

-- Recriar a tabela com a estrutura correta
CREATE TABLE tb_modalidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modalidade VARCHAR(100) NOT NULL,
    mensalidade DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir dados de exemplo
INSERT INTO tb_modalidades (modalidade, mensalidade) VALUES 
('Musculação', 89.90),
('Aeróbico', 69.90),
('CrossFit', 129.90),
('Pilates', 149.90),
('Yoga', 79.90);

-- Verificar se foi criada corretamente
DESCRIBE tb_modalidades;
SELECT * FROM tb_modalidades; 
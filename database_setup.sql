-- Script para criar o banco de dados e tabelas do sistema de academia
-- Execute este script no MySQL para configurar o banco

-- Criar o banco de dados
CREATE DATABASE IF NOT EXISTS db_pdo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar o banco de dados
USE db_pdo;

-- Criar tabela de modalidades
CREATE TABLE IF NOT EXISTS tb_modalidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modalidade VARCHAR(100) NOT NULL,
    mensalidade DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Criar tabela de alunos (para futuras funcionalidades)
CREATE TABLE IF NOT EXISTS tb_alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    telefone VARCHAR(20),
    modalidade_id INT,
    data_matricula DATE DEFAULT CURRENT_DATE,
    status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (modalidade_id) REFERENCES tb_modalidades(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir algumas modalidades de exemplo
INSERT INTO tb_modalidades (modalidade, mensalidade) VALUES 
('Musculação', 89.90),
('Aeróbico', 69.90),
('CrossFit', 129.90),
('Pilates', 149.90),
('Yoga', 79.90);

-- Tabela para logs de ações do sistema
CREATE TABLE IF NOT EXISTS tb_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) DEFAULT 'Sistema',
    acao VARCHAR(255) NOT NULL,
    tabela_afetada VARCHAR(100),
    registro_id INT,
    dados_anteriores TEXT,
    dados_novos TEXT,
    ip_address VARCHAR(45),
    data_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    detalhes TEXT
);

-- Índices para melhor performance
CREATE INDEX idx_logs_data_hora ON tb_logs(data_hora);
CREATE INDEX idx_logs_acao ON tb_logs(acao);
CREATE INDEX idx_logs_usuario ON tb_logs(usuario);

-- Mostrar as tabelas criadas
SHOW TABLES;

-- Mostrar estrutura da tabela modalidades
DESCRIBE tb_modalidades;

-- Mostrar dados inseridos
SELECT * FROM tb_modalidades; 

-- Tabela para FAQ e Ajuda
CREATE TABLE IF NOT EXISTS tb_faq (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria VARCHAR(100) NOT NULL,
    pergunta TEXT NOT NULL,
    resposta TEXT NOT NULL,
    tags VARCHAR(255),
    visualizacoes INT DEFAULT 0,
    util_sim INT DEFAULT 0,
    util_nao INT DEFAULT 0,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela para guias interativos
CREATE TABLE IF NOT EXISTS tb_guias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    conteudo TEXT NOT NULL,
    nivel VARCHAR(50) DEFAULT 'iniciante',
    categoria VARCHAR(100),
    ordem INT DEFAULT 0,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela para busca de ajuda
CREATE TABLE IF NOT EXISTS tb_busca_ajuda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    termo_busca VARCHAR(255) NOT NULL,
    resultados_encontrados INT,
    usuario VARCHAR(100),
    data_busca TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir dados iniciais do FAQ
INSERT INTO tb_faq (categoria, pergunta, resposta, tags) VALUES
('Geral', 'Como cadastrar uma nova modalidade?', 'Para cadastrar uma nova modalidade, acesse o menu "Modalidade" e clique no botão "Nova Modalidade". Preencha o nome da modalidade e o valor da mensalidade, depois clique em "Salvar".', 'modalidade,cadastro,novo'),
('Geral', 'Como editar informações de uma modalidade?', 'Na listagem de modalidades, clique no ícone de editar (lápis) ao lado da modalidade desejada. Faça as alterações necessárias e clique em "Salvar".', 'modalidade,editar,alterar'),
('Geral', 'Como excluir uma modalidade?', 'Na listagem de modalidades, clique no ícone de excluir (lixeira) ao lado da modalidade. Confirme a exclusão no popup que aparecerá.', 'modalidade,excluir,remover'),
('Sistema', 'Como acessar os logs do sistema?', 'Clique no menu "Logs" no cabeçalho da página. Lá você pode visualizar todas as ações realizadas no sistema, com filtros por data, usuário e tipo de ação.', 'logs,sistema,histórico'),
('Perfil', 'Como alterar minha foto de perfil?', 'Acesse seu perfil e clique em "Editar Perfil". Na página de edição, você pode fazer upload de uma nova foto clicando no botão "Foto".', 'perfil,foto,avatar'),
('Perfil', 'Como alterar minha senha?', 'Na página de edição do perfil, preencha sua senha atual e a nova senha desejada. Confirme a nova senha e clique em "Salvar Alterações".', 'perfil,senha,segurança'),
('Dashboard', 'O que significam os números no dashboard?', 'O dashboard mostra estatísticas em tempo real: total de alunos, modalidades ativas, alunos ativos/inativos e outras métricas importantes do sistema.', 'dashboard,estatísticas,números'),
('Técnico', 'Como funciona o sistema de logs?', 'O sistema registra automaticamente todas as ações importantes: criação, edição e exclusão de dados. Os logs incluem informações sobre quem fez a ação, quando e quais dados foram alterados.', 'logs,técnico,auditoria');

-- Inserir guias interativos
INSERT INTO tb_guias (titulo, descricao, conteudo, categoria, ordem) VALUES
('Primeiros Passos', 'Guia para começar a usar o sistema', '<h3>Bem-vindo ao Sistema da Academia Monstro!</h3><p>Este guia vai te ajudar a começar a usar o sistema de forma eficiente.</p><h4>1. Dashboard</h4><p>Comece explorando o dashboard para ver as estatísticas gerais.</p><h4>2. Modalidades</h4><p>Cadastre as modalidades oferecidas pela academia.</p><h4>3. Perfil</h4><p>Configure seu perfil de usuário.</p>', 'iniciante', 1),
('Gerenciando Modalidades', 'Como cadastrar e gerenciar modalidades', '<h3>Gerenciamento de Modalidades</h3><p>Aprenda a cadastrar, editar e excluir modalidades.</p><h4>Cadastrando Nova Modalidade</h4><ol><li>Acesse o menu "Modalidade"</li><li>Clique em "Nova Modalidade"</li><li>Preencha nome e valor</li><li>Clique em "Salvar"</li></ol>', 'modalidades', 2),
('Sistema de Logs', 'Entendendo o sistema de auditoria', '<h3>Sistema de Logs</h3><p>O sistema registra todas as ações para auditoria.</p><h4>O que é registrado:</h4><ul><li>Criação de registros</li><li>Edição de dados</li><li>Exclusão de registros</li><li>Acessos ao sistema</li></ul>', 'avançado', 3); 
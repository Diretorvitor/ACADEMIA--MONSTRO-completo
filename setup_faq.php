<?php
require_once 'classes/autoload.php';

try {
    $connection = new Connection();
    $conn = $connection->connect();
    
    echo "🔧 Configurando sistema de FAQ/Ajuda...\n";
    
    // Criar tabela FAQ
    $sql = "CREATE TABLE IF NOT EXISTS tb_faq (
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
    )";
    
    if ($conn->query($sql)) {
        echo "✅ Tabela tb_faq criada com sucesso!\n";
    } else {
        echo "❌ Erro ao criar tabela tb_faq: " . $conn->error . "\n";
    }
    
    // Criar tabela Guias
    $sql = "CREATE TABLE IF NOT EXISTS tb_guias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titulo VARCHAR(200) NOT NULL,
        descricao TEXT,
        conteudo TEXT NOT NULL,
        nivel VARCHAR(50) DEFAULT 'iniciante',
        categoria VARCHAR(100),
        ordem INT DEFAULT 0,
        ativo BOOLEAN DEFAULT TRUE,
        data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql)) {
        echo "✅ Tabela tb_guias criada com sucesso!\n";
    } else {
        echo "❌ Erro ao criar tabela tb_guias: " . $conn->error . "\n";
    }
    
    // Criar tabela Busca
    $sql = "CREATE TABLE IF NOT EXISTS tb_busca_ajuda (
        id INT AUTO_INCREMENT PRIMARY KEY,
        termo_busca VARCHAR(255) NOT NULL,
        resultados_encontrados INT,
        usuario VARCHAR(100),
        data_busca TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql)) {
        echo "✅ Tabela tb_busca_ajuda criada com sucesso!\n";
    } else {
        echo "❌ Erro ao criar tabela tb_busca_ajuda: " . $conn->error . "\n";
    }
    
    // Inserir dados iniciais do FAQ
    $faqs = [
        ['Geral', 'Como cadastrar uma nova modalidade?', 'Para cadastrar uma nova modalidade, acesse o menu "Modalidade" e clique no botão "Nova Modalidade". Preencha o nome da modalidade e o valor da mensalidade, depois clique em "Salvar".', 'modalidade,cadastro,novo'],
        ['Geral', 'Como editar informações de uma modalidade?', 'Na listagem de modalidades, clique no ícone de editar (lápis) ao lado da modalidade desejada. Faça as alterações necessárias e clique em "Salvar".', 'modalidade,editar,alterar'],
        ['Geral', 'Como excluir uma modalidade?', 'Na listagem de modalidades, clique no ícone de excluir (lixeira) ao lado da modalidade. Confirme a exclusão no popup que aparecerá.', 'modalidade,excluir,remover'],
        ['Sistema', 'Como acessar os logs do sistema?', 'Clique no menu "Logs" no cabeçalho da página. Lá você pode visualizar todas as ações realizadas no sistema, com filtros por data, usuário e tipo de ação.', 'logs,sistema,histórico'],
        ['Perfil', 'Como alterar minha foto de perfil?', 'Acesse seu perfil e clique em "Editar Perfil". Na página de edição, você pode fazer upload de uma nova foto clicando no botão "Foto".', 'perfil,foto,avatar'],
        ['Perfil', 'Como alterar minha senha?', 'Na página de edição do perfil, preencha sua senha atual e a nova senha desejada. Confirme a nova senha e clique em "Salvar Alterações".', 'perfil,senha,segurança'],
        ['Dashboard', 'O que significam os números no dashboard?', 'O dashboard mostra estatísticas em tempo real: total de alunos, modalidades ativas, alunos ativos/inativos e outras métricas importantes do sistema.', 'dashboard,estatísticas,números'],
        ['Técnico', 'Como funciona o sistema de logs?', 'O sistema registra automaticamente todas as ações importantes: criação, edição e exclusão de dados. Os logs incluem informações sobre quem fez a ação, quando e quais dados foram alterados.', 'logs,técnico,auditoria']
    ];
    
    $stmt = $conn->prepare("INSERT INTO tb_faq (categoria, pergunta, resposta, tags) VALUES (?, ?, ?, ?)");
    $inseridos = 0;
    
    foreach ($faqs as $faq) {
        try {
            $stmt->execute($faq);
            $inseridos++;
        } catch (Exception $e) {
            // Ignora se já existir
        }
    }
    
    echo "✅ $inseridos FAQs inseridos com sucesso!\n";
    
    // Inserir guias interativos
    $guias = [
        ['Primeiros Passos', 'Guia para começar a usar o sistema', '<h3>Bem-vindo ao Sistema da Academia Monstro!</h3><p>Este guia vai te ajudar a começar a usar o sistema de forma eficiente.</p><h4>1. Dashboard</h4><p>Comece explorando o dashboard para ver as estatísticas gerais.</p><h4>2. Modalidades</h4><p>Cadastre as modalidades oferecidas pela academia.</p><h4>3. Perfil</h4><p>Configure seu perfil de usuário.</p>', 'iniciante', 1],
        ['Gerenciando Modalidades', 'Como cadastrar e gerenciar modalidades', '<h3>Gerenciamento de Modalidades</h3><p>Aprenda a cadastrar, editar e excluir modalidades.</p><h4>Cadastrando Nova Modalidade</h4><ol><li>Acesse o menu "Modalidade"</li><li>Clique em "Nova Modalidade"</li><li>Preencha nome e valor</li><li>Clique em "Salvar"</li></ol>', 'modalidades', 2],
        ['Sistema de Logs', 'Entendendo o sistema de auditoria', '<h3>Sistema de Logs</h3><p>O sistema registra todas as ações para auditoria.</p><h4>O que é registrado:</h4><ul><li>Criação de registros</li><li>Edição de dados</li><li>Exclusão de registros</li><li>Acessos ao sistema</li></ul>', 'avançado', 3]
    ];
    
    $stmt = $conn->prepare("INSERT INTO tb_guias (titulo, descricao, conteudo, categoria, ordem) VALUES (?, ?, ?, ?, ?)");
    $inseridos = 0;
    
    foreach ($guias as $guia) {
        try {
            $stmt->execute($guia);
            $inseridos++;
        } catch (Exception $e) {
            // Ignora se já existir
        }
    }
    
    echo "✅ $inseridos guias inseridos com sucesso!\n";
    
    echo "\n🎉 Sistema de FAQ/Ajuda configurado com sucesso!\n";
    echo "📚 Acesse a página de ajuda em: public/ajuda.php\n";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
?> 
<?php
echo "=== CORRIGINDO ESTRUTURA DA TABELA ===\n\n";

try {
    // Conectar ao banco
    $conn = new PDO('mysql:host=localhost;dbname=db_pdo', 'root', '12345678');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Conexão estabelecida\n";
    
    // Verificar estrutura atual
    echo "=== ESTRUTURA ATUAL ===\n";
    $stmt = $conn->query("DESCRIBE tb_modalidades");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($columns as $column) {
        echo "Campo: {$column['Field']} | Tipo: {$column['Type']} | Null: {$column['Null']}\n";
    }
    
    // Corrigir a coluna mensalidade
    echo "\n=== CORRIGINDO COLUNA MENSALIDADE ===\n";
    $sql = "ALTER TABLE tb_modalidades MODIFY COLUMN mensalidade DECIMAL(10,2) NOT NULL";
    $conn->exec($sql);
    echo "✅ Coluna mensalidade corrigida para DECIMAL(10,2)\n";
    
    // Verificar estrutura após correção
    echo "\n=== ESTRUTURA APÓS CORREÇÃO ===\n";
    $stmt = $conn->query("DESCRIBE tb_modalidades");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($columns as $column) {
        echo "Campo: {$column['Field']} | Tipo: {$column['Type']} | Null: {$column['Null']}\n";
    }
    
    // Testar inserção com valor maior
    echo "\n=== TESTE COM VALOR MAIOR ===\n";
    try {
        $sql = "INSERT INTO tb_modalidades (modalidade, mensalidade) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute(['Teste Valor Alto', 1500.00]);
        echo "✅ Inserido com sucesso: Teste Valor Alto - R$ 1500.00\n";
    } catch(PDOException $e) {
        echo "❌ Erro: " . $e->getMessage() . "\n";
    }
    
    echo "\n✅ Estrutura da tabela corrigida com sucesso!\n";
    
} catch(PDOException $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
?> 
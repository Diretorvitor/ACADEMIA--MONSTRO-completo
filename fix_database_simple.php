<?php
echo "=== VERIFICAÇÃO E CORREÇÃO DO BANCO DE DADOS ===\n\n";

try {
    // Conectar ao banco
    $conn = new PDO('mysql:host=localhost;dbname=db_pdo', 'root', '12345678');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Conexão estabelecida\n";
    
    // Verificar se a tabela existe
    $stmt = $conn->query("SHOW TABLES LIKE 'tb_modalidades'");
    if($stmt->rowCount() == 0) {
        echo "❌ Tabela tb_modalidades não existe. Criando...\n";
        
        $sql = "CREATE TABLE tb_modalidades (
            id INT AUTO_INCREMENT PRIMARY KEY,
            modalidade VARCHAR(100) NOT NULL,
            mensalidade DECIMAL(10,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $conn->exec($sql);
        echo "✅ Tabela criada com sucesso\n";
    } else {
        echo "✅ Tabela tb_modalidades existe\n";
    }
    
    // Verificar estrutura da tabela
    echo "\n=== ESTRUTURA ATUAL ===\n";
    $stmt = $conn->query("DESCRIBE tb_modalidades");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($columns as $column) {
        echo "Campo: {$column['Field']} | Tipo: {$column['Type']} | Null: {$column['Null']}\n";
    }
    
    // Testar inserção simples
    echo "\n=== TESTE DE INSERÇÃO ===\n";
    
    // Limpar dados de teste anteriores
    $conn->exec("DELETE FROM tb_modalidades WHERE modalidade LIKE 'Teste%'");
    
    // Testar valores
    $testValues = [
        ['Teste 1', 89.90],
        ['Teste 2', 150.00],
        ['Teste 3', 0.01]
    ];
    
    foreach($testValues as $test) {
        try {
            $sql = "INSERT INTO tb_modalidades (modalidade, mensalidade) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute($test);
            echo "✅ Inserido: {$test[0]} - R$ {$test[1]}\n";
        } catch(PDOException $e) {
            echo "❌ Erro ao inserir {$test[0]} - R$ {$test[1]}: " . $e->getMessage() . "\n";
        }
    }
    
    // Mostrar dados
    echo "\n=== DADOS NA TABELA ===\n";
    $stmt = $conn->query("SELECT * FROM tb_modalidades ORDER BY id DESC LIMIT 5");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach($data as $row) {
        echo "ID: {$row['id']} | {$row['modalidade']} | R$ {$row['mensalidade']}\n";
    }
    
} catch(PDOException $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
?> 
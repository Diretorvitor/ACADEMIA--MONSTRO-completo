<?php
// Script de teste para verificar o banco de dados
session_start();
require_once 'classes/autoload.php';

echo "<h2>Teste do Banco de Dados</h2>";

try {
    $conn = new PDO('mysql:host=localhost;dbname=db_pdo', 'root', '12345678');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✅ Conexão com banco estabelecida</p>";
    
    // Verificar estrutura da tabela
    $stmt = $conn->query("DESCRIBE tb_modalidades");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Estrutura da tabela tb_modalidades:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    foreach($columns as $column) {
        echo "<tr>";
        echo "<td>{$column['Field']}</td>";
        echo "<td>{$column['Type']}</td>";
        echo "<td>{$column['Null']}</td>";
        echo "<td>{$column['Key']}</td>";
        echo "<td>{$column['Default']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Testar inserção de valores
    echo "<h3>Testando inserções:</h3>";
    
    $testValues = [
        ['Teste 1', 89.90],
        ['Teste 2', 150.00],
        ['Teste 3', 999999.99],
        ['Teste 4', 0.01]
    ];
    
    foreach($testValues as $test) {
        try {
            $sql = "INSERT INTO tb_modalidades (modalidade, mensalidade) VALUES (?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute($test);
            echo "<p>✅ Inserido: {$test[0]} - R$ {$test[1]}</p>";
        } catch(PDOException $e) {
            echo "<p>❌ Erro ao inserir {$test[0]} - R$ {$test[1]}: " . $e->getMessage() . "</p>";
        }
    }
    
    // Mostrar dados atuais
    echo "<h3>Dados atuais na tabela:</h3>";
    $stmt = $conn->query("SELECT * FROM tb_modalidades ORDER BY id DESC LIMIT 10");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Modalidade</th><th>Mensalidade</th><th>Criado em</th></tr>";
    foreach($data as $row) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['modalidade']}</td>";
        echo "<td>R$ " . number_format($row['mensalidade'], 2, ',', '.') . "</td>";
        echo "<td>{$row['created_at']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch(PDOException $e) {
    echo "<p>❌ Erro de conexão: " . $e->getMessage() . "</p>";
}
?> 
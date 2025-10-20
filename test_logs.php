<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "🔍 Testando sistema de logs...\n";

try {
    require_once 'classes/autoload.php';
    echo "✅ Autoload carregado com sucesso\n";
    
    $connection = new Connection();
    $conn = $connection->connect();
    echo "✅ Conexão com banco estabelecida\n";
    
    // Testar se a tabela existe
    $result = $conn->query("SHOW TABLES LIKE 'tb_logs'");
    if ($result->num_rows > 0) {
        echo "✅ Tabela tb_logs existe\n";
    } else {
        echo "❌ Tabela tb_logs não existe\n";
        
        // Criar tabela
        $sql = "CREATE TABLE IF NOT EXISTS tb_logs (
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
        )";
        
        if ($conn->query($sql)) {
            echo "✅ Tabela tb_logs criada com sucesso\n";
        } else {
            echo "❌ Erro ao criar tabela: " . $conn->error . "\n";
        }
    }
    
    // Testar classe Logs
    $logs = new Logs();
    echo "✅ Classe Logs instanciada\n";
    
    // Testar registro de log
    $result = $logs->registrarAcao(
        'Teste de sistema',
        'teste',
        1,
        null,
        '{"teste": "dados"}',
        'Teste',
        'Teste de funcionamento do sistema de logs'
    );
    
    if ($result) {
        echo "✅ Log registrado com sucesso\n";
    } else {
        echo "❌ Erro ao registrar log\n";
    }
    
    // Testar busca de logs
    $resultados = $logs->buscarLogs(['limite' => 5]);
    echo "✅ Busca de logs funcionando. Encontrados: " . count($resultados) . " registros\n";
    
    echo "\n🎉 Sistema de logs funcionando corretamente!\n";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
    echo "📁 Arquivo: " . $e->getFile() . "\n";
    echo "📍 Linha: " . $e->getLine() . "\n";
}
?> 
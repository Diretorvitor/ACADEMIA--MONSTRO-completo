<?php
require_once 'classes/autoload.php';

try {
    $conn = Connection::getConnection();
    
    // Criar tabela de logs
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
        echo "✅ Tabela tb_logs criada com sucesso!\n";
    } else {
        echo "❌ Erro ao criar tabela tb_logs: " . $conn->error . "\n";
    }
    
    // Criar índices para melhor performance
    $indexes = [
        "CREATE INDEX idx_logs_data_hora ON tb_logs(data_hora)",
        "CREATE INDEX idx_logs_acao ON tb_logs(acao)",
        "CREATE INDEX idx_logs_usuario ON tb_logs(usuario)"
    ];
    
    foreach ($indexes as $index) {
        if ($conn->query($index)) {
            echo "✅ Índice criado com sucesso!\n";
        } else {
            echo "⚠️ Índice já existe ou erro: " . $conn->error . "\n";
        }
    }
    
    // Inserir log inicial
    $logs = new Logs();
    $logs->registrarAcao(
        'Sistema inicializado',
        'tb_logs',
        null,
        null,
        null,
        'Sistema',
        'Configuração inicial do sistema de logs'
    );
    
    echo "✅ Sistema de logs configurado com sucesso!\n";
    echo "📊 Acesse a página de logs em: public/logs.php\n";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
?> 
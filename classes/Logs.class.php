<?php
require_once 'Connection.class.php';

class Logs {
    private $conn;
    
    public function __construct() {
        $connection = new Connection();
        $this->conn = $connection->connect();
    }
    
    /**
     * Registra uma ação no sistema
     */
    public function registrarAcao($acao, $tabela_afetada = null, $registro_id = null, $dados_anteriores = null, $dados_novos = null, $usuario = 'Sistema', $detalhes = null) {
        try {
            $ip = $this->getClientIP();
            
            $sql = "INSERT INTO tb_logs (usuario, acao, tabela_afetada, registro_id, dados_anteriores, dados_novos, ip_address, detalhes) 
                    VALUES (:usuario, :acao, :tabela_afetada, :registro_id, :dados_anteriores, :dados_novos, :ip_address, :detalhes)";
            
            $stmt = $this->conn->prepare($sql);
            $result = $stmt->execute([
                ':usuario' => $usuario,
                ':acao' => $acao,
                ':tabela_afetada' => $tabela_afetada,
                ':registro_id' => $registro_id,
                ':dados_anteriores' => $dados_anteriores,
                ':dados_novos' => $dados_novos,
                ':ip_address' => $ip,
                ':detalhes' => $detalhes
            ]);
            
            return $result;
        } catch (Exception $e) {
            error_log("Erro ao registrar log: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtém o IP do cliente
     */
    private function getClientIP() {
        $ip_keys = array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR');
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP) !== false) { // Removido o filtro de IP público
                        return $ip;
                    }
                }
            }
        }
        return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    }
    
    /**
     * Busca logs com filtros
     */
    public function buscarLogs($filtros = array()) {
        $sql = "SELECT * FROM tb_logs WHERE 1=1";
        $params = array();
        $types = "";
        
        // Filtro por ação
        if (!empty($filtros['acao'])) {
            $sql .= " AND acao LIKE ?";
            $params[] = "%" . $filtros['acao'] . "%";
            $types .= "s";
        }
        
        // Filtro por usuário
        if (!empty($filtros['usuario'])) {
            $sql .= " AND usuario LIKE ?";
            $params[] = "%" . $filtros['usuario'] . "%";
            $types .= "s";
        }
        
        // Filtro por data
        if (!empty($filtros['data_inicio'])) {
            $sql .= " AND DATE(data_hora) >= ?";
            $params[] = $filtros['data_inicio'];
            $types .= "s";
        }
        
        if (!empty($filtros['data_fim'])) {
            $sql .= " AND DATE(data_hora) <= ?";
            $params[] = $filtros['data_fim'];
            $types .= "s";
        }
        
        // Filtro por tabela
        if (!empty($filtros['tabela'])) {
            $sql .= " AND tabela_afetada = ?";
            $params[] = $filtros['tabela'];
            $types .= "s";
        }
        
        // Filtro por IP
        if (!empty($filtros['ip'])) {
            $sql .= " AND ip_address LIKE ?";
            $params[] = "%" . $filtros['ip'] . "%";
            $types .= "s";
        }
        
        $sql .= " ORDER BY data_hora DESC";
        
        // Limite de resultados
        if (!empty($filtros['limite'])) {
            $sql .= " LIMIT " . intval($filtros['limite']);
        } else {
            $sql .= " LIMIT 100"; // Padrão: 100 registros
        }
        
        try {
            $stmt = $this->conn->prepare($sql);
            
            if (!empty($params)) {
                $stmt->bind_param($types, ...$params);
            }
            
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        } catch (Exception $e) {
            error_log("Erro ao buscar logs: " . $e->getMessage());
            return array();
        }
    }
    
    /**
     * Obtém estatísticas dos logs
     */
    public function getEstatisticas() {
        try {
            $stats = array();
            
            // Total de logs
            $sql = "SELECT COUNT(*) as total FROM tb_logs";
            $result = $this->conn->query($sql);
            $row = $result->fetch(PDO::FETCH_ASSOC);
            $stats['total'] = $row ? $row['total'] : 0;
            
            // Logs hoje
            $sql = "SELECT COUNT(*) as hoje FROM tb_logs WHERE DATE(data_hora) = CURDATE()";
            $result = $this->conn->query($sql);
            $row = $result->fetch(PDO::FETCH_ASSOC);
            $stats['hoje'] = $row ? $row['hoje'] : 0;
            
            // Ações mais comuns
            $sql = "SELECT acao, COUNT(*) as quantidade FROM tb_logs GROUP BY acao ORDER BY quantidade DESC LIMIT 5";
            $result = $this->conn->query($sql);
            $stats['acoes_populares'] = $result->fetchAll(PDO::FETCH_ASSOC);
            
            // Usuários mais ativos
            $sql = "SELECT usuario, COUNT(*) as quantidade FROM tb_logs GROUP BY usuario ORDER BY quantidade DESC LIMIT 5";
            $result = $this->conn->query($sql);
            $stats['usuarios_ativos'] = $result->fetchAll(PDO::FETCH_ASSOC);
            
            // IPs únicos
            $sql = "SELECT COUNT(DISTINCT ip_address) as ips_unicos FROM tb_logs";
            $result = $this->conn->query($sql);
            $row = $result->fetch(PDO::FETCH_ASSOC);
            $stats['ips_unicos'] = $row ? $row['ips_unicos'] : 0;
            
            // IPs mais ativos
            $sql = "SELECT ip_address, COUNT(*) as quantidade FROM tb_logs GROUP BY ip_address ORDER BY quantidade DESC LIMIT 5";
            $result = $this->conn->query($sql);
            $stats['ips_ativos'] = $result->fetchAll(PDO::FETCH_ASSOC);
            
            return $stats;
        } catch (Exception $e) {
            error_log("Erro ao obter estatísticas: " . $e->getMessage());
            return array();
        }
    }
    
    /**
     * Limpa logs antigos (manutenção)
     */
    public function limparLogsAntigos($dias = 30) {
        try {
            $sql = "DELETE FROM tb_logs WHERE data_hora < DATE_SUB(NOW(), INTERVAL ? DAY)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $dias);
            
            $stmt->execute();
            return $stmt->affected_rows;
        } catch (Exception $e) {
            error_log("Erro ao limpar logs antigos: " . $e->getMessage());
            return 0;
        }
    }
}
?> 
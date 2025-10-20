<?php
require_once 'Connection.class.php';

class FAQ {
    private $conn;
    
    public function __construct() {
        $connection = new Connection();
        $this->conn = $connection->connect();
    }
    
    /**
     * Buscar FAQ com filtros
     */
    public function buscarFAQ($filtros = array()) {
        $sql = "SELECT * FROM tb_faq WHERE ativo = 1";
        $params = array();
        
        // Filtro por categoria
        if (!empty($filtros['categoria'])) {
            $sql .= " AND categoria = ?";
            $params[] = $filtros['categoria'];
        }
        
        // Filtro por busca textual
        if (!empty($filtros['busca'])) {
            $sql .= " AND (pergunta LIKE ? OR resposta LIKE ? OR tags LIKE ?)";
            $termo = "%" . $filtros['busca'] . "%";
            $params[] = $termo;
            $params[] = $termo;
            $params[] = $termo;
        }
        
        $sql .= " ORDER BY categoria, pergunta";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro ao buscar FAQ: " . $e->getMessage());
            return array();
        }
    }
    
    /**
     * Buscar por ID
     */
    public function buscarPorId($id) {
        try {
            $sql = "SELECT * FROM tb_faq WHERE id = ? AND ativo = 1";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro ao buscar FAQ por ID: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Incrementar visualizações
     */
    public function incrementarVisualizacao($id) {
        try {
            $sql = "UPDATE tb_faq SET visualizacoes = visualizacoes + 1 WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            error_log("Erro ao incrementar visualização: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Votar se foi útil
     */
    public function votarUtil($id, $util) {
        try {
            $campo = $util ? 'util_sim' : 'util_nao';
            $sql = "UPDATE tb_faq SET $campo = $campo + 1 WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            error_log("Erro ao votar FAQ: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obter categorias
     */
    public function getCategorias() {
        try {
            $sql = "SELECT DISTINCT categoria FROM tb_faq WHERE ativo = 1 ORDER BY categoria";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (Exception $e) {
            error_log("Erro ao buscar categorias: " . $e->getMessage());
            return array();
        }
    }
    
    /**
     * Buscar guias interativos
     */
    public function buscarGuias($filtros = array()) {
        $sql = "SELECT * FROM tb_guias WHERE ativo = 1";
        $params = array();
        
        // Filtro por categoria
        if (!empty($filtros['categoria'])) {
            $sql .= " AND categoria = ?";
            $params[] = $filtros['categoria'];
        }
        
        // Filtro por nível
        if (!empty($filtros['nivel'])) {
            $sql .= " AND nivel = ?";
            $params[] = $filtros['nivel'];
        }
        
        $sql .= " ORDER BY ordem, titulo";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro ao buscar guias: " . $e->getMessage());
            return array();
        }
    }
    
    /**
     * Registrar busca
     */
    public function registrarBusca($termo, $resultados, $usuario = 'Sistema') {
        try {
            $sql = "INSERT INTO tb_busca_ajuda (termo_busca, resultados_encontrados, usuario) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$termo, $resultados, $usuario]);
        } catch (Exception $e) {
            error_log("Erro ao registrar busca: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Busca avançada
     */
    public function buscaAvancada($termo) {
        try {
            $sql = "SELECT *, 
                    (CASE 
                        WHEN pergunta LIKE ? THEN 3
                        WHEN resposta LIKE ? THEN 2
                        WHEN tags LIKE ? THEN 1
                        ELSE 0
                    END) as relevancia
                    FROM tb_faq 
                    WHERE ativo = 1 
                    AND (pergunta LIKE ? OR resposta LIKE ? OR tags LIKE ?)
                    ORDER BY relevancia DESC, visualizacoes DESC";
            
            $termo_like = "%$termo%";
            $params = [$termo_like, $termo_like, $termo_like, $termo_like, $termo_like, $termo_like];
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Erro na busca avançada: " . $e->getMessage());
            return array();
        }
    }
}
?> 
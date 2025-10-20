<?php
require_once 'Connection.class.php';

class Alunos {
    private $conn;
    public function __construct() {
        $connection = new Connection();
        $this->conn = $connection->connect();
    }

    public function listar($filtros = []) {
        $sql = "SELECT a.*, m.modalidade FROM tb_alunos a LEFT JOIN tb_modalidades m ON a.Modalidade = m.id WHERE 1=1";
        $params = [];
        if (!empty($filtros['modalidade_id'])) {
            $sql .= " AND a.Modalidade = ?";
            $params[] = $filtros['modalidade_id'];
        }
        if (!empty($filtros['status'])) {
            $sql .= " AND a.status = ?";
            $params[] = $filtros['status'];
        }
        $sql .= " ORDER BY a.Nome";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM tb_alunos WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criar($dados) {
        $sql = "INSERT INTO tb_alunos (Nome, Email, Modalidade, data_matricula, status) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $dados['nome'],
            $dados['email'],
            $dados['modalidade_id'],
            $dados['data_matricula'] ?? date('Y-m-d'),
            $dados['status'] ?? 'ativo'
        ]);
    }

    public function editar($id, $dados) {
        $sql = "UPDATE tb_alunos SET Nome=?, Email=?, Modalidade=?, status=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            $dados['nome'],
            $dados['email'],
            $dados['modalidade_id'],
            $dados['status'],
            $id
        ]);
    }

    public function excluir($id) {
        $stmt = $this->conn->prepare("DELETE FROM tb_alunos WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function totalPorStatus($status = 'ativo') {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM tb_alunos WHERE status = ?");
        $stmt->execute([$status]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['total'] : 0;
    }

    public function totalPorModalidade($modalidade_id) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM tb_alunos WHERE Modalidade = ?");
        $stmt->execute([$modalidade_id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['total'] : 0;
    }
}

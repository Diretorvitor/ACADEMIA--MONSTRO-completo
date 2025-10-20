<?php
session_start();
require_once '../../classes/autoload.php';

// Receber dados do formulário
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$modalidade_id = intval($_POST['modalidade_id'] ?? 0);
$status = $_POST['status'] ?? 'ativo';
$data_matricula = $_POST['data_matricula'] ?? date('Y-m-d');

// Validação simples
if (empty($nome) || empty($modalidade_id)) {
    $_SESSION['erro'] = 'Preencha todos os campos obrigatórios!';
    header('Location: ../../public/novo-aluno.php' . ($modalidade_id ? '?id=' . $modalidade_id : ''));
    exit;
}

try {
    $conn = (new Connection())->connect();
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $sql = "INSERT INTO tb_alunos (nome, email, telefone, Modalidade, status, data_matricula)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $ok = $stmt->execute([$nome, $email, $telefone, $modalidade_id, $status, $data_matricula]);
    if ($ok) {
        $_SESSION['sucesso'] = 'Aluno cadastrado com sucesso!';
    } else {
        $_SESSION['erro'] = 'Erro ao cadastrar aluno!';
    }
    header('Location: ../../public/alunos.php');
    exit;
} catch (Exception $e) {
    $_SESSION['erro'] = 'Erro ao cadastrar aluno: ' . $e->getMessage();
    header('Location: ../../public/novo-aluno.php' . ($modalidade_id ? '?id=' . $modalidade_id : ''));
    exit;
}
?>

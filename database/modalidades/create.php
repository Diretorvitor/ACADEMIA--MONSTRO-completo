<?php
session_start();
require_once '../../classes/autoload.php';

// Capturar dados do formulário
$modalidade = $_POST['modalidade'] ?? '';
$mensalidade = $_POST['mensalidade'] ?? '';

// Limpar e validar dados
$modalidade = trim(filter_input(INPUT_POST, 'modalidade', FILTER_SANITIZE_SPECIAL_CHARS));
$mensalidade = trim(filter_input(INPUT_POST, 'mensalidade', FILTER_SANITIZE_SPECIAL_CHARS));

// Validação básica
if(empty($modalidade) || empty($mensalidade)) {
    $_SESSION['erro'] = 'Todos os campos são obrigatórios';
    header("Location:../../public/modalidades.php");
    exit;
}

// Validar se mensalidade é um número válido
if(!is_numeric(str_replace(',', '.', $mensalidade))) {
    $_SESSION['erro'] = 'Valor da mensalidade deve ser um número válido';
    header("Location:../../public/modalidades.php");
    exit;
}

$newMod = new Modalidades();
$newMod->dadosDoformulario($modalidade, $mensalidade);
$result = $newMod->create();

// Registrar log da ação
if ($result) {
    $logs = new Logs();
    $logs->registrarAcao(
        'Criou nova modalidade',
        'tb_modalidades',
        $newMod->getLastInsertId(),
        null,
        json_encode(['modalidade' => $modalidade, 'mensalidade' => $mensalidade]),
        'Administrador',
        'Modalidade criada com sucesso'
    );
}
?>


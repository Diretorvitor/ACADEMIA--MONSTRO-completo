<?php  
session_start();

$modalidade = filter_input(INPUT_POST, 'modalidade', FILTER_SANITIZE_SPECIAL_CHARS);
$mensalidade = filter_input(INPUT_POST, 'mensalidade', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
$id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);

if (empty($modalidade) || empty($mensalidade) || empty($id)) {
    $_SESSION['erro'] = 'Preencha todos os campos';
    header("Location:../../public/modalidades.php");
    exit;
}

require_once '../../classes/autoload.php';

// Buscar dados anteriores para o log
$modalidadeObj = new Modalidades();
$dadosAnteriores = $modalidadeObj->buscarPorId($id);

$update = new Modalidades();
$result = $update->update($modalidade, $mensalidade, $id);

// Registrar log da ação
if ($result) {
    $logs = new Logs();
    $logs->registrarAcao(
        'Editou modalidade',
        'tb_modalidades',
        $id,
        json_encode($dadosAnteriores),
        json_encode(['modalidade' => $modalidade, 'mensalidade' => $mensalidade]),
        'Administrador',
        'Modalidade atualizada com sucesso'
    );
}
?>







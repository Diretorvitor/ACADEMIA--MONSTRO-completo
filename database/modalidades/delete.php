<?php

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);


require_once '../../classes/autoload.php';

// Buscar dados antes de deletar para o log
$modalidadeObj = new Modalidades();
$dadosAnteriores = $modalidadeObj->buscarPorId($id);

$deletar = new Modalidades();
$result = $deletar->delete($id);

// Registrar log da ação
if ($result) {
    $logs = new Logs();
    $logs->registrarAcao(
        'Excluiu modalidade',
        'tb_modalidades',
        $id,
        json_encode($dadosAnteriores),
        null,
        'Administrador',
        'Modalidade excluída com sucesso'
    );
}
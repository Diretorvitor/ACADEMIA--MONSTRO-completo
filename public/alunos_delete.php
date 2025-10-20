<?php
session_start();
require_once '../classes/autoload.php';

$id = $_GET['id'] ?? 0;
if (!$id) {
    $_SESSION['erro'] = 'ID do aluno não informado';
    header('Location: alunos.php');
    exit;
}

$alunos = new Alunos();
$aluno = $alunos->buscarPorId($id);

if (!$aluno) {
    $_SESSION['erro'] = 'Aluno não encontrado';
    header('Location: alunos.php');
    exit;
}

// Confirmar exclusão
if (isset($_GET['confirmar']) && $_GET['confirmar'] === 'sim') {
    $dados_anteriores = $aluno;
    $ok = $alunos->excluir($id);
    
    if ($ok) {
        $_SESSION['sucesso'] = 'Aluno excluído com sucesso!';
        
        // Registrar log
        $logs = new Logs();
        $logs->registrarAcao(
            'Excluiu aluno', 
            'tb_alunos', 
            $id, 
            json_encode($dados_anteriores), 
            null, 
            'Administrador', 
            'Exclusão de aluno'
        );
    } else {
        $_SESSION['erro'] = 'Erro ao excluir aluno';
    }
    
    header('Location: alunos.php');
    exit;
}

// Página de confirmação
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Exclusão - Academia Monstro</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../materialize/css/materialize.min.css">
    <style>
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; background-attachment: fixed; }
        .main-content { padding: 20px 0; }
        .card { border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); backdrop-filter: blur(10px); background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); }
        .card-content { color: white; }
        .card-title { color: white !important; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
        .page-title { color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); margin-bottom: 30px; }
        .btn { border-radius: 25px; box-shadow: 0 4px 15px rgba(255,107,107,0.3); }
        .btn:hover { box-shadow: 0 6px 20px rgba(255,107,107,0.4); }
        .btn-red { background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%) !important; }
        .btn-grey { background: linear-gradient(135deg, #666 0%, #555 100%) !important; }
        .aluno-info { background: rgba(255,255,255,0.05); border-radius: 10px; padding: 20px; margin: 20px 0; }
        .warning-icon { color: #ff9800; font-size: 4rem; margin-bottom: 20px; }
    </style>
</head>
<body>
<?php include '../config/header.inc.html'; ?>
<div class="container main-content">
    <h2 class="page-title center-align">
        <i class="material-icons left">warning</i>
        Confirmar Exclusão
    </h2>
    <div class="card">
        <div class="card-content">
            <span class="card-title">
                <i class="material-icons left">delete_forever</i>
                Excluir Aluno
            </span>
            
            <div class="center-align">
                <i class="material-icons warning-icon">warning</i>
                <h4>Você tem certeza que deseja excluir este aluno?</h4>
                <p>Esta ação não pode ser desfeita.</p>
            </div>
            
            <div class="aluno-info">
                <h5>Dados do Aluno:</h5>
                <p><strong>Nome:</strong> <?php echo htmlspecialchars($aluno['nome']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($aluno['email']); ?></p>
                <p><strong>Telefone:</strong> <?php echo htmlspecialchars($aluno['telefone']); ?></p>
                <p><strong>Status:</strong> <?php echo ucfirst($aluno['status']); ?></p>
                <p><strong>Data de Matrícula:</strong> <?php echo date('d/m/Y', strtotime($aluno['data_matricula'])); ?></p>
            </div>
            
            <div class="center-align" style="margin-top: 30px;">
                <a href="?id=<?php echo $id; ?>&confirmar=sim" class="btn btn-red waves-effect waves-light">
                    <i class="material-icons left">delete_forever</i>
                    Sim, Excluir
                </a>
                <a href="alunos.php" class="btn btn-grey waves-effect waves-light" style="margin-left: 10px;">
                    <i class="material-icons left">cancel</i>
                    Cancelar
                </a>
            </div>
        </div>
    </div>
</div>
<script src="../materialize/js/jquery-3.7.1.min.js"></script>
<script src="../materialize/js/materialize.min.js"></script>
</body>
</html> 
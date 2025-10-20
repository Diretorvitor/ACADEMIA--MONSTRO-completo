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

$modalidades = new Modalidades();
$conn = $modalidades->connect();
$sql = 'SELECT id, modalidade FROM tb_modalidades ORDER BY modalidade';
$stmt = $conn->prepare($sql);
$stmt->execute();
$lista_modalidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $modalidade_id = $_POST['modalidade_id'] ?? '';
    $status = $_POST['status'] ?? 'ativo';

    if (empty($nome)) $erros[] = 'Nome é obrigatório';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'Email válido é obrigatório';
    if (empty($modalidade_id)) $erros[] = 'Selecione uma modalidade';

    if (empty($erros)) {
        $dados_anteriores = $aluno;
        $ok = $alunos->editar($id, [
            'nome' => $nome,
            'email' => $email,
            'modalidade_id' => $modalidade_id,
            'status' => $status
        ]);
        if ($ok) {
            $_SESSION['sucesso'] = 'Aluno atualizado com sucesso!';
            // Log
            $logs = new Logs();
            $logs->registrarAcao('Editou aluno', 'tb_alunos', $id, json_encode($dados_anteriores), json_encode(['nome'=>$nome,'email'=>$email,'status'=>$status]), 'Administrador', 'Edição de aluno');
            header('Location: alunos.php');
            exit;
        } else {
            $erros[] = 'Erro ao atualizar aluno.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aluno - Academia Monstro</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../materialize/css/materialize.min.css">
    <style>
        body { background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); min-height: 100vh; background-attachment: fixed; }
        .main-content { padding: 20px 0; }
        .card { border-radius: 15px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); backdrop-filter: blur(10px); background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); }
        .card-content { color: white; }
        .card-title { color: white !important; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
        .page-title { color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); margin-bottom: 30px; }
        .btn { border-radius: 25px; background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); box-shadow: 0 4px 15px rgba(255,107,107,0.3); }
        .btn:hover { background: linear-gradient(135deg, #ee5a24 0%, #ff6b6b 100%); box-shadow: 0 6px 20px rgba(255,107,107,0.4); }
        .input-field input, .input-field select { color: white; border-bottom: 1px solid rgba(255,255,255,0.3); }
        .input-field input:focus, .input-field select:focus { border-bottom: 1px solid #ff6b6b; box-shadow: 0 1px 0 0 #ff6b6b; }
        .input-field label { color: #e0e0e0; }
        .input-field input:focus + label, .input-field select:focus + label { color: #ff6b6b; }
        .erro-mensagem { background: #ffebee; color: #c62828; padding: 10px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #c62828; }
    </style>
</head>
<body>
<?php include '../config/header.inc.html'; ?>
<div class="container main-content">
    <h2 class="page-title center-align">
        <i class="material-icons left">edit</i>
        Editar Aluno
    </h2>
    <div class="card">
        <div class="card-content">
            <span class="card-title"><i class="material-icons left">edit</i>Editar Aluno</span>
            <?php if (!empty($erros)): ?>
                <div class="erro-mensagem">
                    <strong>Erros encontrados:</strong>
                    <ul style="margin: 5px 0 0 20px;">
                        <?php foreach ($erros as $erro): ?>
                            <li><?php echo htmlspecialchars($erro); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="POST" class="row">
                <div class="col s12 m6">
                    <div class="input-field">
                        <input id="nome" name="nome" type="text" value="<?php echo htmlspecialchars($_POST['nome'] ?? $aluno['Nome']); ?>" required>
                        <label for="nome">Nome Completo</label>
                    </div>
                </div>
                <div class="col s12 m6">
                    <div class="input-field">
                        <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $aluno['Email']); ?>" required>
                        <label for="email">Email</label>
                    </div>
                </div>
                <div class="col s12 m6">
                    <div class="input-field">
                        <select name="modalidade_id" id="modalidade_id" required>
                            <option value="">Selecione</option>
                            <?php foreach ($lista_modalidades as $mod): ?>
                                <option value="<?php echo $mod['id']; ?>" <?php echo (($_POST['modalidade_id'] ?? $aluno['Modalidade']) == $mod['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($mod['modalidade']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="modalidade_id">Modalidade</label>
                    </div>
                </div>
                <div class="col s12 m6">
                    <div class="input-field">
                        <input id="data_matricula" name="data_matricula" type="date" value="<?php echo htmlspecialchars($_POST['data_matricula'] ?? $aluno['data_matricula']); ?>" readonly>
                        <label for="data_matricula">Data de Matrícula</label>
                    </div>
                </div>
                <div class="col s12 m6">
                    <div class="input-field">
                        <select name="status" id="status">
                            <option value="ativo" <?php echo (($_POST['status'] ?? $aluno['status']) == 'ativo') ? 'selected' : ''; ?>>Ativo</option>
                            <option value="inativo" <?php echo (($_POST['status'] ?? $aluno['status']) == 'inativo') ? 'selected' : ''; ?>>Inativo</option>
                        </select>
                        <label for="status">Status</label>
                    </div>
                </div>
                <div class="col s12 center-align" style="margin-top: 20px;">
                    <button type="submit" class="btn waves-effect waves-light">
                        <i class="material-icons left">save</i>Salvar
                    </button>
                    <a href="alunos.php" class="btn grey waves-effect waves-light" style="margin-left: 10px;">
                        <i class="material-icons left">arrow_back</i>Voltar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="../materialize/js/jquery-3.7.1.min.js"></script>
<script src="../materialize/js/materialize.min.js"></script>
<script>
    $(document).ready(function(){
        $('select').formSelect();
    });
</script>
</body>
</html> 
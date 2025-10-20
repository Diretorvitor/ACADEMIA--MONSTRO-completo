<?php
session_start();
require_once '../classes/autoload.php';

$alunos = new Alunos();
$modalidades = new Modalidades();

// Filtros
$modalidade_id = $_GET['modalidade_id'] ?? '';
$status = $_GET['status'] ?? '';

$filtros = [];
if (!empty($modalidade_id)) {
    $filtros['modalidade_id'] = $modalidade_id;
}
if (!empty($status)) {
    $filtros['status'] = $status;
}

$lista = $alunos->listar($filtros);

// Buscar modalidades para filtro
function getModalidadesOptions($selected = '') {
    $modalidades = new Modalidades();
    $conn = $modalidades->connect();
    $sql = 'SELECT id, modalidade FROM tb_modalidades ORDER BY modalidade';
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $html = '<option value="">Todas</option>';
    foreach ($result as $mod) {
        $sel = ($selected == $mod['id']) ? 'selected' : '';
        $html .= '<option value="' . $mod['id'] . '" ' . $sel . '>' . htmlspecialchars($mod['modalidade']) . '</option>';
    }
    return $html;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos - Academia Monstro</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../materialize/css/materialize.min.css">
    <style>
        body {
            background: url('../imagens/melhores_fisiculturistas.webp') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            position: relative;
        }
        .main-content { padding: 20px 0; }
        .card { 
            border-radius: 20px; 
            box-shadow: 0 8px 32px rgba(0,0,0,0.3); 
            backdrop-filter: blur(10px); 
            background: rgba(255,255,255,0.08); 
            border: 1px solid rgba(255,255,255,0.2);
            position: relative;
            z-index: auto;
        }
        .card-content { color: white; padding: 30px; }
        .input-field input, .input-field select {
            border-radius: 8px !important;
            background: transparent !important;
            border: 1px solid rgba(255,255,255,0.3) !important;
            color: white !important;
            padding: 6px 10px !important;
            height: 38px !important;
            font-size: 13px !important;
        }
        .input-field input:focus, .input-field select:focus {
            border: 1px solid #ff6b6b !important;
            box-shadow: 0 0 10px rgba(255,107,107,0.3) !important;
            background: rgba(255,255,255,0.05) !important;
        }
        .input-field label {
            color: rgba(255,255,255,0.8) !important;
            font-weight: 500;
            font-size: 12px !important;
            top: -8px !important;
        }
        .card-title { color: white !important; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); }
        .page-title { color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); margin-bottom: 30px; }
        .btn { 
            border-radius: 30px; 
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); 
            box-shadow: 0 4px 15px rgba(255,107,107,0.3); 
            padding: 12px 25px !important;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            text-align: center !important;
        }
        .btn:hover { 
            background: linear-gradient(135deg, #ee5a24 0%, #ff6b6b 100%); 
            box-shadow: 0 6px 20px rgba(255,107,107,0.4); 
            transform: translateY(-2px);
        }
        .btn i {
            margin-right: 5px !important;
            font-size: 18px;
        }
        
        /* Tabela customizada - sem Materialize */
        .alunos-table { 
            background: rgba(0,0,0,0.7); 
            border-radius: 15px; 
            margin-top: 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.3);
            position: relative;
            z-index: auto;
        }
        .alunos-table table { 
            width: 100% !important;
            border-collapse: collapse !important;
            background: transparent !important;
            border: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .alunos-table thead {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%) !important;
        }
        .alunos-table th { 
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%) !important; 
            color: white !important; 
            font-weight: bold !important; 
            padding: 18px 12px !important;
            text-align: center !important;
            font-size: 16px !important;
            border: none !important;
            position: relative;
            z-index: 10;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
            letter-spacing: 0.5px;
        }
        .alunos-table td { 
            color: white !important; 
            border-bottom: 1px solid rgba(255,255,255,0.3) !important; 
            padding: 15px 12px !important;
            text-align: center !important;
            font-size: 15px !important;
            background: transparent !important;
            position: relative;
            z-index: 10;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
            font-weight: 500;
        }
        .alunos-table tr:hover { 
            background: rgba(255,255,255,0.2) !important; 
        }
        .alunos-table tr:nth-child(even) {
            background: rgba(255,255,255,0.1) !important;
        }
        .alunos-table tbody {
            background: transparent !important;
        }
        /* Desabilitar estilos do Materialize para tabelas */
        .alunos-table table.striped,
        .alunos-table table.responsive-table {
            border: none !important;
            background: transparent !important;
        }
        /* Garantir que não há duplicação */
        .alunos-table {
            isolation: isolate;
        }
        .alunos-table * {
            box-sizing: border-box !important;
        }
        /* Reset completo para evitar conflitos */
        .alunos-table table,
        .alunos-table table *,
        .alunos-table thead,
        .alunos-table tbody,
        .alunos-table tr,
        .alunos-table th,
        .alunos-table td {
            border-spacing: 0 !important;
            border-collapse: collapse !important;
        }
        
        .no-alunos { text-align: center; padding: 40px; color: #e0e0e0; font-style: italic; }
        .status-ativo { 
            color: #4caf50; 
            font-weight: bold; 
            text-shadow: 1px 1px 2px rgba(0,0,0,0.8);
            font-size: 14px;
        }
        .status-inativo { 
            color: #f44336; 
            font-weight: bold; 
            text-shadow: 1px 1px 2px rgba(0,0,0,0.8);
            font-size: 14px;
        }
        .btn-small { 
            border-radius: 20px; 
            margin: 0 3px; 
            padding: 0 10px;
            height: 36px;
            line-height: 36px;
            font-size: 13px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
        }
        .btn-small:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        }
        .btn-small i { 
            font-size: 18px; 
            line-height: 36px;
        }
        .dropdown-content {
            z-index: 9999 !important;
        }
        .nav-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center 30%;
            vertical-align: middle;
            margin-right: 8px;
            border: 2px solid #fff;
        }
    </style>
</head>
<body>
<?php require_once '../config/header.inc.php'; ?>
<div class="container main-content">
    <h2 class="page-title center-align">
        <i class="material-icons left">people</i>
        Alunos
    </h2>
    <div class="card">
        <div class="card-content">
            <span class="card-title"><i class="material-icons left">search</i>Buscar Alunos</span>
            <form method="GET" class="row">
                <div class="col s12 m5">
                    <div class="input-field">
                        <select name="modalidade_id" id="modalidade_id" data-container="body">
                            <?php echo getModalidadesOptions($modalidade_id); ?>
                        </select>
                        <label for="modalidade_id">Modalidade</label>
                    </div>
                </div>
                <div class="col s12 m5">
                    <div class="input-field">
                        <select name="status" id="status" data-container="body">
                            <option value="">Todos</option>
                            <option value="ativo" <?php echo $status === 'ativo' ? 'selected' : ''; ?>>Ativo</option>
                            <option value="inativo" <?php echo $status === 'inativo' ? 'selected' : ''; ?>>Inativo</option>
                        </select>
                        <label for="status">Status</label>
                    </div>
                </div>
                <div class="col s12 m2 center-align" style="margin-top: 20px;">
                    <button type="submit" class="btn waves-effect waves-light">
                        <i class="material-icons left">search</i>Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-content">
            <span class="card-title">
                <i class="material-icons left">list</i>Lista de Alunos
                <a href="alunos_add.php" class="btn right waves-effect waves-light">
                    <i class="material-icons left">person_add</i>Novo Aluno
                </a>
            </span>
            <div class="alunos-table" style="position: relative; z-index: 1000;">
                <table style="width: 100%; border-collapse: collapse; background: transparent;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Modalidade</th>
                            <th>Matrícula</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($lista)): ?>
                            <tr><td colspan="7" class="no-alunos">Nenhum aluno encontrado.</td></tr>
                        <?php else: ?>
                            <?php foreach ($lista as $aluno): ?>
                                <tr>
                                    <td><strong><?php echo $aluno['id']; ?></strong></td>
                                    <td style="text-align: left;"><strong><?php echo htmlspecialchars($aluno['Nome']); ?></strong></td>
                                    <td style="text-align: left;"><?php echo htmlspecialchars($aluno['Email']); ?></td>
                                    <td><?php echo htmlspecialchars($aluno['modalidade'] ?? '-'); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($aluno['data_matricula'])); ?></td>
                                    <td class="<?php echo $aluno['status'] === 'ativo' ? 'status-ativo' : 'status-inativo'; ?>">
                                        <?php echo ucfirst($aluno['status']); ?>
                                    </td>
                                    <td>
                                        <a href="alunos_edit.php?id=<?php echo $aluno['id']; ?>" class="btn-small waves-effect waves-light blue" title="Editar"><i class="material-icons">edit</i></a>
                                        <a href="alunos_delete.php?id=<?php echo $aluno['id']; ?>" class="btn-small waves-effect waves-light red" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir este aluno?');"><i class="material-icons">delete</i></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<script src="../materialize/js/jquery-3.7.1.min.js"></script>
<script src="../materialize/js/materialize.min.js"></script>
<script>
    $(document).ready(function(){
        $('select').formSelect({
            dropdownOptions: {
                container: document.body
            }
        });
        
        // Verificar e remover tabelas duplicadas
        var tables = $('.alunos-table table');
        if (tables.length > 1) {
            console.log('Encontradas ' + tables.length + ' tabelas, removendo duplicadas...');
            tables.slice(1).remove(); // Remove todas exceto a primeira
        }
        
        // Garantir que a tabela está visível
        $('.alunos-table').show();
        $('.alunos-table table').show();
        
        // Debug: mostrar informações da tabela
        console.log('Tabela encontrada:', $('.alunos-table table').length);
        console.log('Linhas encontradas:', $('.alunos-table tbody tr').length);
    });
</script>
</body>
</html>

<?php
require_once '../classes/Connection.class.php';

// Buscar modalidades para o select
$conn = (new Connection())->connect();
$modalidades = [];
if ($conn) {
    $stmt = $conn->query('SELECT id, modalidade FROM tb_modalidades ORDER BY modalidade');
    $modalidades = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Se veio id da modalidade via GET, seleciona ela
$modalidade_id = isset($_GET['id']) ? intval($_GET['id']) : '';
?>
<style>
body {
    position: relative;
    min-height: 100vh;
    color: #222 !important;
}
body::before {
    content: '';
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: -2;
    background: url('../imagens/foto academia.webp') center center/cover no-repeat;
    filter: blur(3px) brightness(0.75);
}
input[type="text"], input[type="number"], input[type="email"], input[type="date"], select {
    border-radius: 12px !important;
}
table {
    border-radius: 14px !important;
    overflow: hidden;
}
.form-card-aluno {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 8px 32px rgba(60,0,30,0.10);
    padding: 32px 24px 16px 24px;
    max-width: 600px;
    margin: 32px auto 0 auto;
}
.form-title-aluno {
    color: #222 !important;
    font-size: 2rem;
    font-weight: bold;
    text-align: center;
    margin-bottom: 1.2em;
    letter-spacing: 1px;
    text-shadow: none !important;
}
.btn, .btn-large, .btn-small, .waves-effect {
    border-radius: 12px !important;
}
</style>
<div class="form-card-aluno">
<h4 class="form-title-aluno">CADASTRAR ALUNO</h4>
<form action="../database/alunos/create.php" method="POST" class="row" id="formAddAluno">
    <div class="input-field col s12 m6">
        <input type="text" name="nome" id="nome" maxlength="100" required autofocus>
        <label for="nome">Nome do Aluno</label>
    </div>
    <div class="input-field col s12 m6">
        <input type="email" name="email" id="email" maxlength="100">
        <label for="email">Email</label>
    </div>
    <div class="input-field col s12 m6">
        <input type="text" name="telefone" id="telefone" maxlength="20">
        <label for="telefone">Telefone</label>
    </div>
    <div class="input-field col s12 m6">
        <select name="modalidade_id" id="modalidade_id" required>
            <option value="" disabled selected>Selecione a Modalidade</option>
            <?php foreach ($modalidades as $mod): ?>
                <option value="<?php echo $mod['id']; ?>" <?php if($modalidade_id == $mod['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($mod['modalidade']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <label for="modalidade_id">Modalidade</label>
    </div>
    <div class="input-field col s12 m6">
        <select name="status" id="status" required>
            <option value="ativo" selected>Ativo</option>
            <option value="inativo">Inativo</option>
        </select>
        <label for="status">Status</label>
    </div>
    <div class="input-field col s12 m6">
        <input type="date" name="data_matricula" id="data_matricula" value="<?php echo date('Y-m-d'); ?>">
        <label for="data_matricula" class="active">Data de Matrícula</label>
    </div>
    <div class="input-field col s12">
        <button type="submit" class="btn waves-effect waves-light">
            <i class="material-icons left">person_add</i>Cadastrar
        </button>
        <button type="reset" class="btn red waves-effect waves-light">
            <i class="material-icons left">clear</i>Limpar
        </button>
    </div>
</form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var elems = document.querySelectorAll('select');
    M.FormSelect.init(elems);
    M.updateTextFields();
});
</script>

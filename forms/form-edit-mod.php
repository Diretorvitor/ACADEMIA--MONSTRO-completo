<?php
// Buscar dados diretamente do banco
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
$conn = new PDO('mysql:host=localhost;dbname=db_pdo', 'root', '12345678');
$conn->exec("set names utf8");

$sql = "SELECT * FROM tb_modalidades WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$modalidade = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<style>
input[type="text"], input[type="number"], select {
    border-radius: 12px !important;
}
.btn, .btn-large, .btn-small, .waves-effect {
    border-radius: 12px !important;
}
</style>

<form action="../database/modalidades/update.php" method="post" class="row" id="formEditModalidade">

  <div class="input-field col s12">
    <input type="hidden" name="id" value="<?php echo $modalidade['id']; ?>">
  </div>

  <div class="input-field col s12 m6">
    <input type="text" name="modalidade" id="modalidade" value="<?php echo htmlspecialchars($modalidade['modalidade']); ?>" required>
    <label for="modalidade" class="active">Modalidade</label>
  </div>

  <div class="input-field col s12 m6">
    <input type="number" name="mensalidade" id="mensalidade" value="<?php echo $modalidade['mensalidade']; ?>" step="0.01" min="0" required>
    <label for="mensalidade" class="active">Mensalidade (R$)</label>
  </div>

  <div class="input-field col s12">
    <button type="submit" class="btn waves-effect waves-light">
      <i class="material-icons left">save</i>Salvar Alterações
    </button>
    <a href="modalidades.php" class="btn red waves-effect waves-light">
      <i class="material-icons left">cancel</i>Cancelar
    </a>
  </div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Materialize
    M.updateTextFields();
    
    // Validação do formulário
    document.getElementById('formEditModalidade').addEventListener('submit', function(e) {
        const modalidade = document.getElementById('modalidade').value.trim();
        const mensalidade = document.getElementById('mensalidade').value;
        
        if (!modalidade) {
            e.preventDefault();
            M.toast({html: 'Por favor, preencha o nome da modalidade', classes: 'red'});
            return false;
        }
        
        if (!mensalidade || mensalidade <= 0) {
            e.preventDefault();
            M.toast({html: 'Por favor, informe um valor válido para a mensalidade', classes: 'red'});
            return false;
        }
    });
});
</script>
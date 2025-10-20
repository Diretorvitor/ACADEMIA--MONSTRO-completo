<style>
input[type="text"], input[type="number"], select {
    border-radius: 12px !important;
}
.btn, .btn-large, .btn-small, .waves-effect {
    border-radius: 12px !important;
}
</style>

<form action="../database/modalidades/create.php" method="POST" class="row" id="formAddModalidade">

<div class="input-field col s12 m6">
     <input type="text" name="modalidade" id="modalidade" maxlength="255" required autofocus>
     <label for="modalidade">Digite a Modalidade</label>
</div>

<div class="input-field col s12 m6">
     <input type="number" name="mensalidade" id="mensalidade" step="0.01" min="0" required>
     <label for="mensalidade">Valor da Mensalidade (R$)</label>
</div>

<div class="input-field col s12">
     <button type="submit" class="btn waves-effect waves-light">
         <i class="material-icons left">add</i>Cadastrar
     </button>
     <button type="reset" class="btn red waves-effect waves-light">
         <i class="material-icons left">clear</i>Limpar
     </button>
</div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar Materialize
    M.updateTextFields();
    
    // Validação do formulário
    document.getElementById('formAddModalidade').addEventListener('submit', function(e) {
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







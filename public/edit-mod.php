<?php
session_start();
require_once '../classes/autoload.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Modalidade - Academia Monstro</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../materialize/css/materialize.min.css">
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
.dashboard-title-main {
    color: #fff !important;
    font-size: 2.2rem;
    font-weight: bold;
    text-align: center;
    text-shadow: 0 2px 12px rgba(60,0,30,0.45), 0 1px 0 #000;
    margin-top: 30px;
    margin-bottom: 0.7em;
    letter-spacing: 1px;
}
.card, .card-panel {
    background: #fff !important;
    color: #222 !important;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(60,0,30,0.10);
}
</style>
</head>
<body>
<?php include '../config/header.inc.html'; ?>
<div class="container main-content">
    <h4 class="dashboard-title-main">EDITAR MODALIDADE</h4>
<hr>
<div class="row container">
  <div class="col s12">
    <div class="card">
      <div class="card-content">
        <span class="card-title">
          <i class="material-icons left">edit</i>EDITAR MODALIDADE
        </span>
        <hr>
        <?php
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

        if (!$id) {
            $_SESSION['erro'] = 'ID da modalidade não informado';
            header("Location: modalidades.php");
            exit;
        }

        // Verificar se a modalidade existe
        try {
            $conn = new PDO('mysql:host=localhost;dbname=db_pdo', 'root', '12345678');
            $conn->exec("set names utf8");
            
            $sql = "SELECT COUNT(*) as total FROM tb_modalidades WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $count = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($count['total'] == 0) {
                $_SESSION['erro'] = 'Modalidade não encontrada';
                header("Location: modalidades.php");
                exit;
            }
        } catch (Exception $e) {
            $_SESSION['erro'] = 'Erro ao conectar com o banco de dados';
            header("Location: modalidades.php");
            exit;
        }

        // Incluir o formulário de edição
        include "../forms/form-edit-mod.php";
        ?>
      </div>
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
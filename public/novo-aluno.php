<?php
session_start();
require_once '../classes/autoload.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Aluno - Academia Monstro</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../materialize/css/materialize.min.css">
    <style>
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
</style>
</head>
<body>
<?php include '../config/header.inc.html'; ?>
<div class="container main-content">
    <h4 class="dashboard-title-main">CADASTRAR NOVO ALUNO</h4>
<hr>

<div class="row container">
    <div class="col s12">
        
        <?php require_once '../forms/form-add-aluno.php'; ?>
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
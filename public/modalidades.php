<?php
session_start();
require_once '../classes/autoload.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modalidades - Academia Monstro</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../materialize/css/materialize.min.css">
<style>
.btn, .btn-large, .btn-small, .waves-effect {
    border-radius: 12px !important;
}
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
.container, .row.container {
    background: transparent !important;
}
.card, .card-panel {
    background: #fff !important;
    color: #222 !important;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(60,0,30,0.10);
}
.table-modalidades {
    background: #fff !important;
    color: #222 !important;
    border-radius: 14px;
    overflow: hidden;
}
.table-modalidades th {
    background: #a31545 !important;
    color: #fff !important;
}
.table-modalidades td {
    color: #222 !important;
}
input, select, textarea {
    background: #f7f7f7 !important;
    color: #222 !important;
    border-color: #6d2237 !important;
}
input:focus, select:focus, textarea:focus {
    background: #fff !important;
    color: #222 !important;
    border-color: #a31545 !important;
}
::-webkit-input-placeholder { color: #888 !important; }
::-moz-placeholder { color: #888 !important; }
:-ms-input-placeholder { color: #888 !important; }
::placeholder { color: #888 !important; }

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
.table-modalidades thead {
    background: #43a047;
    color: #fff;
}
.table-modalidades tbody tr:nth-child(even) {
    background: #f5f5f5;
}
.mensalidade-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 500;
    color: #fff;
    background: #1976d2;
    letter-spacing: 0.5px;
}
.acao-icone {
    color: #1976d2;
    margin-right: 8px;
    cursor: pointer;
    vertical-align: middle;
    transition: color 0.2s;
}
.acao-icone.delete {
    color: #e53935;
}
.acao-icone:hover {
    color: #1565c0;
}
.acao-icone.delete:hover {
    color: #b71c1c;
}
@media (max-width: 600px) {
    .table-modalidades th, .table-modalidades td {
        font-size: 0.97rem;
        padding: 8px 4px;
    }
}
.modalidades-subtitulo {
    color: #fff !important;
    font-size: 1.6rem;
    font-weight: bold;
    text-shadow: 0 2px 12px rgba(60,0,30,0.45), 0 1px 0 #000;
    margin-bottom: 0.5em;
    letter-spacing: 0.5px;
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
    <div class="row">
    <div class="col s12">
        <h4 class="dashboard-title-main">Cadastro de Modalidades</h4>
        <hr>
        <?php 
        if(isset($_SESSION['sucesso'])){
            echo "<p class='center green light-2 white-text' style='padding: 10px'>";
            echo $_SESSION['sucesso'];
            echo "</p>";
            unset($_SESSION['sucesso']);
        }elseif (isset($_SESSION['erro'])){
            echo "<p class='center red light-2 white-text' style='padding: 10px'>";
            echo $_SESSION['erro'];
            echo "</p>";
            unset($_SESSION['erro']);
        }
        require_once '../forms/form-add-mod.php';
        ?>
    </div>
</div>      
      
<div class="row container">
    <div class="col s12">
        <h5 class="modalidades-subtitulo">Modalidades Disponíveis</h5>
        <hr>
        <div class="card-panel z-depth-1" style="padding:0;">
        <table class="striped responsive-table table-modalidades">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Modalidade</th>
                    <th>Mensalidade</th>
                    <th colspan="3">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php require_once '../database/modalidades/read.php'; ?> 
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
        $('select').formSelect();
    });
</script>
</body>
</html>


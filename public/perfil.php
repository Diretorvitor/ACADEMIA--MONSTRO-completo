<?php 
session_start();
// Não inclua o header aqui!

// Dados do perfil (da sessão ou padrão)
$nome = $_SESSION['perfil_nome'] ?? 'Admin Academia';
$email = $_SESSION['perfil_email'] ?? 'admin@academia.com';
$foto = $_SESSION['perfil_foto'] ?? '../imagens/admin_saitama.jpg';

// Mostrar mensagem de sucesso se existir
if (isset($_SESSION['sucesso'])) {
    echo '<script>M.toast({html: "' . htmlspecialchars($_SESSION['sucesso']) . '", classes: "green"});</script>';
    unset($_SESSION['sucesso']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil do Usuário - Academia Monstro</title>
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
.perfil-title {
    color: #fff !important;
    font-size: 2.2rem;
    font-weight: bold;
    text-align: center;
    text-shadow: 0 2px 12px rgba(60,0,30,0.45), 0 1px 0 #000;
    margin-top: 30px;
    margin-bottom: 0.7em;
    letter-spacing: 1px;
}
.perfil-card {
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 8px 32px rgba(60,0,30,0.10);
    max-width: 420px;
    margin: 40px auto 0 auto;
    padding: 32px 24px 24px 24px;
    text-align: center;
}
.perfil-avatar {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center 0%;
    margin-bottom: 18px;
    border: 4px solid #a31545;
    box-shadow: 0 2px 12px rgba(60,0,30,0.10);
}
.perfil-nome {
    font-size: 1.4rem;
    font-weight: bold;
    color: #a31545;
    margin-bottom: 6px;
}
.perfil-email {
    font-size: 1.05rem;
    color: #555;
    margin-bottom: 18px;
}
.btn-perfil {
    border-radius: 12px !important;
    margin-top: 10px;
    background: #a31545 !important;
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
<h4 class="perfil-title">PERFIL DO USUÁRIO</h4>
<div class="perfil-card">
    <img src="<?php echo htmlspecialchars($foto); ?>" alt="Avatar" class="perfil-avatar">
    <div class="perfil-nome"><?php echo htmlspecialchars($nome); ?></div>
    <div class="perfil-email"><?php echo htmlspecialchars($email); ?></div>
    <a href="editar-perfil.php" class="btn btn-perfil waves-effect waves-light">
        <i class="material-icons left">edit</i>Editar Perfil
    </a>
</div>
<?php require_once '../config/footer.inc.html'; ?>
<script src="../materialize/js/jquery-3.7.1.min.js"></script>
<script src="../materialize/js/materialize.min.js"></script>
<script>
    $(document).ready(function(){
        $('select').formSelect();
    });
</script>
</body>
</html> 
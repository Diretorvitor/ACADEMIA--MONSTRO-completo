<?php 
session_start();
require_once '../classes/autoload.php';

// Processar formulário de edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha_atual = $_POST['senha_atual'] ?? '';
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirmar_senha = $_POST['confirmar_senha'] ?? '';
    
    $erros = [];
    
    // Validações
    if (empty($nome)) {
        $erros[] = "Nome é obrigatório";
    }
    
    if (empty($email)) {
        $erros[] = "Email é obrigatório";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Email inválido";
    }
    
    // Se forneceu senha, validar
    if (!empty($nova_senha)) {
        if (empty($senha_atual)) {
            $erros[] = "Senha atual é obrigatória para alterar a senha";
        }
        
        if (strlen($nova_senha) < 6) {
            $erros[] = "Nova senha deve ter pelo menos 6 caracteres";
        }
        
        if ($nova_senha !== $confirmar_senha) {
            $erros[] = "Confirmação de senha não confere";
        }
    }
    
    // Processar upload de foto
    $foto_atual = '../imagens/admin_saitama.jpg'; // Foto padrão
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $arquivo = $_FILES['foto'];
        $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
        $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($extensao, $extensoes_permitidas)) {
            $erros[] = "Formato de arquivo não permitido. Use: JPG, PNG ou GIF";
        } elseif ($arquivo['size'] > 5 * 1024 * 1024) { // 5MB
            $erros[] = "Arquivo muito grande. Máximo 5MB";
        } else {
            $novo_nome = 'admin_saitama_' . time() . '.' . $extensao;
            $caminho_destino = '../imagens/' . $novo_nome;
            
            if (move_uploaded_file($arquivo['tmp_name'], $caminho_destino)) {
                $foto_atual = '../imagens/' . $novo_nome;
            } else {
                $erros[] = "Erro ao fazer upload da foto";
            }
        }
    }
    
    // Se não há erros, salvar alterações
    if (empty($erros)) {
        // Aqui você salvaria no banco de dados
        // Por enquanto, vamos simular salvamento
        $_SESSION['perfil_nome'] = $nome;
        $_SESSION['perfil_email'] = $email;
        $_SESSION['perfil_foto'] = $foto_atual;
        
        // Registrar log
        $logs = new Logs();
        $logs->registrarAcao(
            'Editou perfil do usuário',
            'tb_usuarios',
            null,
            null,
            json_encode(['nome' => $nome, 'email' => $email]),
            'Administrador',
            'Perfil atualizado com sucesso'
        );
        
        $_SESSION['sucesso'] = 'Perfil atualizado com sucesso!';
        header("Location: perfil.php");
        exit;
    }
}

// Dados atuais do perfil
$nome_atual = $_SESSION['perfil_nome'] ?? 'Admin Academia';
$email_atual = $_SESSION['perfil_email'] ?? 'admin@academia.com';
$foto_atual = $_SESSION['perfil_foto'] ?? '../imagens/admin_saitama.jpg';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - Academia Monstro</title>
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
        .editar-title {
            color: #fff !important;
            font-size: 2.2rem;
            font-weight: bold;
            text-align: center;
            text-shadow: 0 2px 12px rgba(60,0,30,0.45), 0 1px 0 #000;
            margin-top: 30px;
            margin-bottom: 0.7em;
            letter-spacing: 1px;
        }
        .editar-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 32px rgba(60,0,30,0.10);
            max-width: 500px;
            margin: 40px auto 0 auto;
            padding: 32px 24px 24px 24px;
        }
        .foto-preview {
            width: 80px !important;
            height: 80px !important;
            border-radius: 50% !important;
            object-fit: cover !important;
            object-position: center 0% !important;
            margin: 0 auto 20px auto !important;
            display: block !important;
            border: 4px solid #a31545 !important;
            box-shadow: 0 2px 12px rgba(60,0,30,0.10) !important;
            max-width: 80px !important;
            max-height: 80px !important;
            min-width: 80px !important;
            min-height: 80px !important;
            flex-shrink: 0 !important;
        }
        .input-field input:focus + label,
        .input-field input:focus {
            color: #a31545 !important;
            border-bottom: 1px solid #a31545 !important;
            box-shadow: 0 1px 0 0 #a31545 !important;
        }
        .btn-editar {
            border-radius: 12px !important;
            background: #a31545 !important;
            margin-top: 20px;
        }
        .btn-cancelar {
            border-radius: 12px !important;
            background: #666 !important;
            margin-top: 10px;
        }
        .erro-mensagem {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c62828;
        }
        .file-field {
            margin-bottom: 20px;
        }
        .file-path-wrapper {
            margin-top: 10px;
        }
        
        /* Garantir que a foto não fique maior */
        .foto-preview {
            flex-shrink: 0 !important;
            min-width: 80px !important;
            min-height: 80px !important;
        }
        
        /* Container da foto */
        .foto-container {
            text-align: center;
            margin-bottom: 20px;
        }
        
        /* Prevenir que outros estilos afetem a foto */
        .foto-container img,
        .foto-container .foto-preview {
            width: 80px !important;
            height: 80px !important;
            max-width: 80px !important;
            max-height: 80px !important;
            min-width: 80px !important;
            min-height: 80px !important;
        }
        
        /* Reset para evitar conflitos do Materialize */
        .editar-card .foto-preview {
            width: 80px !important;
            height: 80px !important;
            max-width: 80px !important;
            max-height: 80px !important;
        }
    </style>
</head>
<body>
    <?php require_once '../config/header.inc.php'; ?>
    
    <h4 class="editar-title">EDITAR PERFIL</h4>
    
    <div class="editar-card">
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
        
        <form method="POST" enctype="multipart/form-data">
            <!-- Foto atual -->
            <div class="foto-container">
                <img src="<?php echo htmlspecialchars($foto_atual); ?>" alt="Foto atual" class="foto-preview">
            </div>
            
            <!-- Upload de foto -->
            <div class="file-field input-field">
                <div class="btn btn-small">
                    <span>Foto</span>
                    <input type="file" name="foto" accept="image/*">
                </div>
                <div class="file-path-wrapper">
                    <input class="file-path validate" type="text" placeholder="Escolha uma nova foto (opcional)">
                </div>
                <small class="grey-text">Formatos: JPG, PNG, GIF. Máximo 5MB</small>
            </div>
            
            <!-- Nome -->
            <div class="input-field">
                <input id="nome" name="nome" type="text" value="<?php echo htmlspecialchars($nome_atual); ?>" required>
                <label for="nome">Nome Completo</label>
            </div>
            
            <!-- Email -->
            <div class="input-field">
                <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($email_atual); ?>" required>
                <label for="email">Email</label>
            </div>
            
            <!-- Senha atual -->
            <div class="input-field">
                <input id="senha_atual" name="senha_atual" type="password">
                <label for="senha_atual">Senha Atual (se quiser alterar)</label>
            </div>
            
            <!-- Nova senha -->
            <div class="input-field">
                <input id="nova_senha" name="nova_senha" type="password">
                <label for="nova_senha">Nova Senha (opcional)</label>
            </div>
            
            <!-- Confirmar senha -->
            <div class="input-field">
                <input id="confirmar_senha" name="confirmar_senha" type="password">
                <label for="confirmar_senha">Confirmar Nova Senha</label>
            </div>
            
            <!-- Botões -->
            <div class="center-align">
                <button type="submit" class="btn btn-editar waves-effect waves-light">
                    <i class="material-icons left">save</i>
                    Salvar Alterações
                </button>
                
                <a href="perfil.php" class="btn btn-cancelar waves-effect waves-light">
                    <i class="material-icons left">cancel</i>
                    Cancelar
                </a>
            </div>
        </form>
    </div>
    
    <script src="../materialize/js/jquery-3.7.1.min.js"></script>
    <script src="../materialize/js/materialize.min.js"></script>
    <script>
        $(document).ready(function(){
            // Preview da foto selecionada
            $('input[type="file"]').change(function(){
                var file = this.files[0];
                if (file) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('.foto-preview').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
</body>
</html> 
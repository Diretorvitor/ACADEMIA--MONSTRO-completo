<?php
session_start();
require_once '../classes/autoload.php';

$faq = new FAQ();

// Processar busca
$termo_busca = $_GET['busca'] ?? '';
$categoria = $_GET['categoria'] ?? '';
$tipo = $_GET['tipo'] ?? 'faq';

$filtros = array();
if (!empty($termo_busca)) {
    $filtros['busca'] = $termo_busca;
}
if (!empty($categoria)) {
    $filtros['categoria'] = $categoria;
}

// Buscar dados
$categorias = $faq->getCategorias();
$resultados = array();

if ($tipo === 'faq') {
    $resultados = $faq->buscarFAQ($filtros);
} else {
    $resultados = $faq->buscarGuias($filtros);
}

// Registrar busca se houver termo
if (!empty($termo_busca)) {
    $faq->registrarBusca($termo_busca, count($resultados), 'Administrador');
}

// Registrar log de acesso
$logs = new Logs();
$logs->registrarAcao('Acessou página de ajuda', 'tb_faq', null, null, null, 'Administrador', 'Acesso ao sistema de FAQ/Ajuda');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajuda e FAQ - Academia Monstro</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="../materialize/css/materialize.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            background-attachment: fixed;
        }
        
        .main-content {
            padding: 20px 0;
        }
        
        .card {
            border-radius: 15px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .card-content {
            color: white;
        }
        
        .card-title {
            color: white !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        
        .page-title {
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 30px;
        }
        
        .search-section {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .input-field input, .input-field select {
            color: white;
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .input-field input:focus, .input-field select:focus {
            border-bottom: 1px solid #ff6b6b;
            box-shadow: 0 1px 0 0 #ff6b6b;
        }
        
        .input-field label {
            color: #e0e0e0;
        }
        
        .input-field input:focus + label,
        .input-field select:focus + label {
            color: #ff6b6b;
        }
        
        .btn {
            border-radius: 25px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        
        .btn:hover {
            background: linear-gradient(135deg, #ee5a24 0%, #ff6b6b 100%);
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }
        
        .faq-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #ff6b6b;
            transition: all 0.3s ease;
        }
        
        .faq-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .faq-pergunta {
            font-size: 1.1rem;
            font-weight: bold;
            color: #ff6b6b;
            margin-bottom: 10px;
        }
        
        .faq-resposta {
            color: #e0e0e0;
            line-height: 1.6;
        }
        
        .faq-meta {
            margin-top: 15px;
            font-size: 0.9rem;
            color: #aaa;
        }
        
        .categoria-badge {
            background: #ff6b6b;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-right: 10px;
        }
        
        .tabs {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            margin-bottom: 20px;
        }
        
        .tabs .tab a {
            display: flex !important;
            align-items: center !important;
            justify-content: center;
            gap: 6px;
            font-size: 1.1rem;
        }
        .tabs .tab a .material-icons.left {
            font-size: 22px !important;
            margin-right: 4px !important;
        }
        
        .tabs .tab a:hover {
            color: #ff6b6b;
        }
        
        .tabs .tab a.active {
            color: #ff6b6b;
        }
        
        .tabs .indicator {
            background-color: #ff6b6b;
        }
        
        .no-results {
            text-align: center;
            padding: 40px;
            color: #e0e0e0;
            font-style: italic;
        }
        
        .stats-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            color: white;
            text-align: center;
        }
        
        .stats-number {
            font-size: 2rem;
            font-weight: bold;
            color: #ff6b6b;
        }
        .material-icons.left, .material-icons.tiny, .material-icons.large {
            vertical-align: middle !important;
            margin-right: 6px !important;
        }
        .material-icons.tiny {
            font-size: 18px !important;
        }
        .material-icons.left {
            font-size: 24px !important;
        }
        .material-icons.large {
            font-size: 32px !important;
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
        .dropdown-content {
            z-index: 9999 !important;
        }
    </style>
</head>
<body>
    <?php require_once '../config/header.inc.php'; ?>
    
    <div class="container main-content">
        <h2 class="page-title center-align">
            <i class="material-icons left">help</i>
            Central de Ajuda
        </h2>
        
        <!-- Estatísticas -->
        <div class="row">
            <div class="col s12 m4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo count($resultados); ?></div>
                    <div>Resultados Encontrados</div>
                </div>
            </div>
            <div class="col s12 m4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo count($categorias); ?></div>
                    <div>Categorias</div>
                </div>
            </div>
            <div class="col s12 m4">
                <div class="stats-card">
                    <div class="stats-number"><?php echo $tipo === 'faq' ? 'FAQ' : 'Guias'; ?></div>
                    <div>Tipo de Conteúdo</div>
                </div>
            </div>
        </div>
        
        <!-- Abas -->
        <div class="card">
            <div class="card-content">
                <ul class="tabs">
                    <li class="tab col s6">
                        <a href="?tipo=faq<?php echo !empty($categoria) ? '&categoria=' . urlencode($categoria) : ''; ?><?php echo !empty($termo_busca) ? '&busca=' . urlencode($termo_busca) : ''; ?>" class="<?php echo $tipo === 'faq' ? 'active' : ''; ?>">
                            <i class="material-icons left">question_answer</i>
                            FAQ
                        </a>
                    </li>
                    <li class="tab col s6">
                        <a href="?tipo=guias<?php echo !empty($categoria) ? '&categoria=' . urlencode($categoria) : ''; ?><?php echo !empty($termo_busca) ? '&busca=' . urlencode($termo_busca) : ''; ?>" class="<?php echo $tipo === 'guias' ? 'active' : ''; ?>">
                            <i class="material-icons left">school</i>
                            Guias
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Busca e Filtros -->
        <div class="card">
            <div class="card-content">
                <span class="card-title">
                    <i class="material-icons left">search</i>
                    Buscar Ajuda
                </span>
                
                <form method="GET" class="row">
                    <input type="hidden" name="tipo" value="<?php echo htmlspecialchars($tipo); ?>">
                    
                    <div class="col s12 m6">
                        <div class="input-field">
                            <input type="text" id="busca" name="busca" value="<?php echo htmlspecialchars($termo_busca); ?>">
                            <label for="busca">O que você procura?</label>
                        </div>
                    </div>
                    
                    <div class="col s12 m4">
                        <div class="input-field">
                            <select name="categoria" id="categoria" data-container="body">
                                <option value="">Todas as categorias</option>
                                <?php foreach ($categorias as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $categoria === $cat ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <label for="categoria">Categoria</label>
                        </div>
                    </div>
                    
                    <div class="col s12 m2">
                        <button type="submit" class="btn waves-effect waves-light" style="margin-top: 20px;">
                            <i class="material-icons">search</i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Resultados -->
        <div class="card">
            <div class="card-content">
                <span class="card-title">
                    <i class="material-icons left">list</i>
                    <?php echo $tipo === 'faq' ? 'Perguntas Frequentes' : 'Guias Interativos'; ?>
                </span>
                
                <?php if (empty($resultados)): ?>
                    <div class="no-results">
                        <i class="material-icons large">search_off</i>
                        <p>Nenhum resultado encontrado para sua busca.</p>
                        <p>Tente usar termos diferentes ou navegue pelas categorias.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($resultados as $item): ?>
                        <div class="faq-item">
                            <?php if ($tipo === 'faq'): ?>
                                <div class="faq-pergunta">
                                    <i class="material-icons tiny">help</i>
                                    <?php echo htmlspecialchars($item['pergunta']); ?>
                                </div>
                                <div class="faq-resposta">
                                    <?php echo nl2br(htmlspecialchars($item['resposta'])); ?>
                                </div>
                                <div class="faq-meta">
                                    <span class="categoria-badge"><?php echo htmlspecialchars($item['categoria']); ?></span>
                                    <span><i class="material-icons tiny">visibility</i> <?php echo $item['visualizacoes']; ?> visualizações</span>
                                    <span><i class="material-icons tiny">thumb_up</i> <?php echo $item['util_sim']; ?> úteis</span>
                                    <a href="ver-faq.php?id=<?php echo $item['id']; ?>" class="btn-small waves-effect waves-light" style="margin-left: 10px;">
                                        <i class="material-icons tiny">open_in_new</i> Ver detalhes
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="faq-pergunta">
                                    <i class="material-icons tiny">school</i>
                                    <?php echo htmlspecialchars($item['titulo']); ?>
                                </div>
                                <div class="faq-resposta">
                                    <?php echo htmlspecialchars($item['descricao']); ?>
                                </div>
                                <div class="faq-meta">
                                    <span class="categoria-badge"><?php echo htmlspecialchars($item['nivel']); ?></span>
                                    <a href="ver-guia.php?id=<?php echo $item['id']; ?>" class="btn-small waves-effect waves-light">
                                        <i class="material-icons tiny">open_in_new</i> Ler guia
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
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
        });
    </script>
</body>
</html> 
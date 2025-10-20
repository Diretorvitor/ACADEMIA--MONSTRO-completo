<?php
session_start();
require_once '../classes/autoload.php';

$logs = new Logs();

// Função para verificar se é IP privado
function isPrivateIP($ip) {
    $privateRanges = [
        '10.0.0.0/8',     // 10.0.0.0 - 10.255.255.255
        '172.16.0.0/12',  // 172.16.0.0 - 172.31.255.255
        '192.168.0.0/16', // 192.168.0.0 - 192.168.255.255
        '127.0.0.0/8',    // 127.0.0.0 - 127.255.255.255 (localhost)
        '169.254.0.0/16', // 169.254.0.0 - 169.254.255.255 (link-local)
        '::1/128',        // IPv6 localhost
        'fc00::/7',       // IPv6 unique local
        'fe80::/10'       // IPv6 link-local
    ];
    
    foreach ($privateRanges as $range) {
        if (ipInRange($ip, $range)) {
            return true;
        }
    }
    return false;
}

// Função auxiliar para verificar se IP está em um range
function ipInRange($ip, $range) {
    if (strpos($range, '/') === false) {
        return $ip === $range;
    }
    
    // Para IPv6, usar uma verificação simples
    if (strpos($ip, ':') !== false || strpos($range, ':') !== false) {
        if ($range === '::1/128') {
            return $ip === '::1';
        }
        if ($range === 'fc00::/7') {
            return strpos($ip, 'fc') === 0 || strpos($ip, 'fd') === 0;
        }
        if ($range === 'fe80::/10') {
            return strpos($ip, 'fe8') === 0 || strpos($ip, 'fe9') === 0 || strpos($ip, 'fea') === 0 || strpos($ip, 'feb') === 0;
        }
        return false;
    }
    
    // Para IPv4
    list($range, $netmask) = explode('/', $range, 2);
    $rangeDecimal = ip2long($range);
    $ipDecimal = ip2long($ip);
    
    if ($rangeDecimal === false || $ipDecimal === false) {
        return false;
    }
    
    $wildcardDecimal = pow(2, (32 - $netmask)) - 1;
    $netmaskDecimal = ~$wildcardDecimal;
    
    return (($ipDecimal & $netmaskDecimal) == ($rangeDecimal & $netmaskDecimal));
}

// Processar filtros
$filtros = array();
if (isset($_GET['acao']) && !empty($_GET['acao'])) {
    $filtros['acao'] = $_GET['acao'];
}
if (isset($_GET['usuario']) && !empty($_GET['usuario'])) {
    $filtros['usuario'] = $_GET['usuario'];
}
if (isset($_GET['data_inicio']) && !empty($_GET['data_inicio'])) {
    $filtros['data_inicio'] = $_GET['data_inicio'];
}
if (isset($_GET['data_fim']) && !empty($_GET['data_fim'])) {
    $filtros['data_fim'] = $_GET['data_fim'];
}
if (isset($_GET['tabela']) && !empty($_GET['tabela'])) {
    $filtros['tabela'] = $_GET['tabela'];
}
if (isset($_GET['ip']) && !empty($_GET['ip'])) {
    $filtros['ip'] = $_GET['ip'];
}

// Buscar logs
$resultados = $logs->buscarLogs($filtros);
$estatisticas = $logs->getEstatisticas();

// Registrar acesso à página de logs
$logs->registrarAcao('Visualizou página de logs', 'tb_logs', null, null, null, 'Administrador', 'Acesso à página de logs do sistema');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs do Sistema - Academia Monstro</title>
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
        
        .stats-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            color: white;
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #ff6b6b;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .stats-label {
            font-size: 1rem;
            color: #e0e0e0;
            margin-top: 5px;
        }
        
        .filter-section {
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
        
        .logs-table {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            overflow: hidden;
        }
        
        .logs-table th {
            background: rgba(255, 107, 107, 0.2);
            color: white;
            font-weight: bold;
            border: none;
        }
        
        .logs-table td {
            color: #e0e0e0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .logs-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        
        .action-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .action-create { background: #4caf50; color: white; }
        .action-update { background: #2196f3; color: white; }
        .action-delete { background: #f44336; color: white; }
        .action-view { background: #ff9800; color: white; }
        
        .no-logs {
            text-align: center;
            padding: 40px;
            color: #e0e0e0;
            font-style: italic;
        }
        
        .page-title {
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            margin-bottom: 30px;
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
        
        /* Estilos para os modais */
        .modal {
            border-radius: 15px;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;
            max-height: 80% !important;
            width: 90% !important;
            max-width: 800px !important;
            margin: 0 !important;
        }
        
        .modal .modal-content {
            max-height: calc(90vh - 120px) !important;
            overflow-y: auto !important;
        }
        
        .modal .modal-content {
            color: #333;
        }
        
        .modal .modal-content h4 {
            color: #ff6b6b;
            border-bottom: 2px solid #ff6b6b;
            padding-bottom: 10px;
        }
        
        .modal .modal-content h5 {
            color: #333;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
        }
        
        .modal .modal-content pre {
            background: #f5f5f5;
            padding: 10px;
            border-radius: 5px;
            border-left: 4px solid #ff6b6b;
            font-size: 12px;
            overflow-x: auto;
        }
        
        .modal .modal-content p {
            margin: 8px 0;
            line-height: 1.6;
        }
        
        .modal .modal-content strong {
            color: #ff6b6b;
        }
        
        /* Melhorar aparência dos chips de IP */
        .chip {
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        
        .chip i {
            margin-right: 4px;
        }
        
        /* Botão de detalhes mais redondo */
        .btn-small.modal-trigger {
            border-radius: 50% !important;
            width: 36px !important;
            height: 36px !important;
            padding: 0 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%) !important;
            box-shadow: 0 2px 8px rgba(255, 107, 107, 0.3) !important;
            transition: all 0.3s ease !important;
        }
        
        .btn-small.modal-trigger:hover {
            background: linear-gradient(135deg, #ee5a24 0%, #ff6b6b 100%) !important;
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.4) !important;
            transform: scale(1.1) !important;
        }
        
        .btn-small.modal-trigger i {
            font-size: 18px !important;
            margin: 0 !important;
        }
    </style>
</head>
<body>
    <?php require_once '../config/header.inc.php'; ?>
    
    <div class="container main-content">
        <h2 class="page-title center-align">
            <i class="material-icons left">history</i>
            Logs do Sistema
        </h2>
        
        <!-- Estatísticas -->
        <div class="row">
            <div class="col s12 m3">
                <div class="stats-card center-align">
                    <div class="stats-number"><?php echo $estatisticas['total'] ?? 0; ?></div>
                    <div class="stats-label">Total de Logs</div>
                </div>
            </div>
            <div class="col s12 m3">
                <div class="stats-card center-align">
                    <div class="stats-number"><?php echo $estatisticas['hoje'] ?? 0; ?></div>
                    <div class="stats-label">Logs Hoje</div>
                </div>
            </div>
            <div class="col s12 m3">
                <div class="stats-card center-align">
                    <div class="stats-number"><?php echo count($resultados); ?></div>
                    <div class="stats-label">Resultados</div>
                </div>
            </div>
            <div class="col s12 m3">
                <div class="stats-card center-align">
                    <div class="stats-number"><?php echo count($estatisticas['acoes_populares'] ?? []); ?></div>
                    <div class="stats-label">Tipos de Ação</div>
                </div>
            </div>
            <div class="col s12 m3">
                <div class="stats-card center-align">
                    <div class="stats-number"><?php echo $estatisticas['ips_unicos'] ?? 0; ?></div>
                    <div class="stats-label">IPs Únicos</div>
                </div>
            </div>
        </div>
        
        <!-- Filtros -->
        <div class="card">
            <div class="card-content">
                <span class="card-title">
                    <i class="material-icons left">filter_list</i>
                    Filtros
                </span>
                
                <form method="GET" class="row">
                    <div class="col s12 m3">
                        <div class="input-field">
                            <input type="text" id="acao" name="acao" value="<?php echo $_GET['acao'] ?? ''; ?>">
                            <label for="acao">Ação</label>
                        </div>
                    </div>
                    <div class="col s12 m3">
                        <div class="input-field">
                            <input type="text" id="usuario" name="usuario" value="<?php echo $_GET['usuario'] ?? ''; ?>">
                            <label for="usuario">Usuário</label>
                        </div>
                    </div>
                    <div class="col s12 m2">
                        <div class="input-field">
                            <input type="date" id="data_inicio" name="data_inicio" value="<?php echo $_GET['data_inicio'] ?? ''; ?>">
                            <label for="data_inicio">Data Início</label>
                        </div>
                    </div>
                    <div class="col s12 m2">
                        <div class="input-field">
                            <input type="date" id="data_fim" name="data_fim" value="<?php echo $_GET['data_fim'] ?? ''; ?>">
                            <label for="data_fim">Data Fim</label>
                        </div>
                    </div>
                    <div class="col s12 m2">
                        <div class="input-field">
                            <input type="text" id="ip" name="ip" value="<?php echo $_GET['ip'] ?? ''; ?>" placeholder="Ex: 192.168.1.1">
                            <label for="ip">Endereço IP</label>
                        </div>
                    </div>
                    <div class="col s12 m2">
                        <div class="input-field">
                            <select name="tabela" id="tabela">
                                <option value="">Todas</option>
                                <option value="tb_modalidades" <?php echo (isset($_GET['tabela']) && $_GET['tabela'] == 'tb_modalidades') ? 'selected' : ''; ?>>Modalidades</option>
                                <option value="tb_alunos" <?php echo (isset($_GET['tabela']) && $_GET['tabela'] == 'tb_alunos') ? 'selected' : ''; ?>>Alunos</option>
                                <option value="tb_logs" <?php echo (isset($_GET['tabela']) && $_GET['tabela'] == 'tb_logs') ? 'selected' : ''; ?>>Logs</option>
                            </select>
                            <label for="tabela">Tabela</label>
                        </div>
                    </div>
                    <div class="col s12 center-align" style="margin-top: 20px;">
                        <button type="submit" class="btn waves-effect waves-light">
                            <i class="material-icons left">search</i>
                            Filtrar
                        </button>
                        <a href="logs.php" class="btn waves-effect waves-light red darken-2" style="margin-left: 10px;">
                            <i class="material-icons left">clear</i>
                            Limpar
                        </a>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Tabela de Logs -->
        <div class="card">
            <div class="card-content">
                <span class="card-title">
                    <i class="material-icons left">list</i>
                    Histórico de Ações
                </span>
                
                <?php if (empty($resultados)): ?>
                    <div class="no-logs">
                        <i class="material-icons large">info</i>
                        <p>Nenhum log encontrado com os filtros aplicados.</p>
                    </div>
                <?php else: ?>
                    <div class="logs-table">
                        <table class="striped responsive-table">
                            <thead>
                                <tr>
                                    <th>Data/Hora</th>
                                    <th>Usuário</th>
                                    <th>Ação</th>
                                    <th>Tabela</th>
                                    <th>ID Registro</th>
                                    <th>IP</th>
                                    <th>Detalhes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($resultados as $log): ?>
                                    <tr>
                                        <td><?php echo date('d/m/Y H:i:s', strtotime($log['data_hora'])); ?></td>
                                        <td>
                                            <span class="chip">
                                                <i class="material-icons tiny">person</i>
                                                <?php echo htmlspecialchars($log['usuario']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $actionClass = 'action-view';
                                            if (strpos(strtolower($log['acao']), 'criar') !== false || strpos(strtolower($log['acao']), 'adicionar') !== false) {
                                                $actionClass = 'action-create';
                                            } elseif (strpos(strtolower($log['acao']), 'editar') !== false || strpos(strtolower($log['acao']), 'atualizar') !== false) {
                                                $actionClass = 'action-update';
                                            } elseif (strpos(strtolower($log['acao']), 'excluir') !== false || strpos(strtolower($log['acao']), 'deletar') !== false) {
                                                $actionClass = 'action-delete';
                                            }
                                            ?>
                                            <span class="action-badge <?php echo $actionClass; ?>">
                                                <?php echo htmlspecialchars($log['acao']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($log['tabela_afetada'] ?? '-'); ?></td>
                                        <td><?php echo $log['registro_id'] ?? '-'; ?></td>
                                        <td>
                                            <?php
                                            $ip = $log['ip_address'];
                                            $ipClass = 'grey darken-2';
                                            $ipIcon = 'computer';
                                            $ipLabel = 'IP';
                                            
                                            if ($ip === '127.0.0.1' || $ip === '::1') {
                                                $ipClass = 'green darken-2';
                                                $ipIcon = 'home';
                                                $ipLabel = 'Localhost';
                                            } elseif ($this->isPrivateIP($ip)) {
                                                $ipClass = 'blue darken-2';
                                                $ipIcon = 'router';
                                                $ipLabel = 'Rede Privada';
                                            } else {
                                                $ipClass = 'orange darken-2';
                                                $ipIcon = 'public';
                                                $ipLabel = 'IP Público';
                                            }
                                            ?>
                                            <span class="chip <?php echo $ipClass; ?>" title="<?php echo $ipLabel; ?>">
                                                <i class="material-icons tiny"><?php echo $ipIcon; ?></i>
                                                <?php echo htmlspecialchars($ip); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($log['detalhes']) || !empty($log['dados_anteriores']) || !empty($log['dados_novos'])): ?>
                                                <a href="#modal-<?php echo $log['id']; ?>" class="btn-small waves-effect waves-light modal-trigger">
                                                    <i class="material-icons">info</i>
                                                </a>
                                                
                                                <!-- Modal com detalhes -->
                                                <div id="modal-<?php echo $log['id']; ?>" class="modal">
                                                    <div class="modal-content">
                                                        <h4>Detalhes do Log</h4>
                                                        <div class="row">
                                                            <div class="col s12">
                                                                <h5>Informações Gerais</h5>
                                                                <p><strong>Data/Hora:</strong> <?php echo date('d/m/Y H:i:s', strtotime($log['data_hora'])); ?></p>
                                                                <p><strong>Usuário:</strong> <?php echo htmlspecialchars($log['usuario']); ?></p>
                                                                <p><strong>Ação:</strong> <?php echo htmlspecialchars($log['acao']); ?></p>
                                                                <p><strong>Tabela:</strong> <?php echo htmlspecialchars($log['tabela_afetada'] ?? '-'); ?></p>
                                                                <p><strong>ID do Registro:</strong> <?php echo $log['registro_id'] ?? '-'; ?></p>
                                                                <p><strong>IP:</strong> <?php echo htmlspecialchars($log['ip_address']); ?></p>
                                                            </div>
                                                        </div>
                                                        
                                                        <?php if (!empty($log['detalhes'])): ?>
                                                        <div class="row">
                                                            <div class="col s12">
                                                                <h5>Detalhes</h5>
                                                                <p><?php echo nl2br(htmlspecialchars($log['detalhes'])); ?></p>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($log['dados_anteriores'])): ?>
                                                        <div class="row">
                                                            <div class="col s12 m6">
                                                                <h5>Dados Anteriores</h5>
                                                                <pre><?php echo htmlspecialchars($log['dados_anteriores']); ?></pre>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                        
                                                        <?php if (!empty($log['dados_novos'])): ?>
                                                        <div class="row">
                                                            <div class="col s12 m6">
                                                                <h5>Dados Novos</h5>
                                                                <pre><?php echo htmlspecialchars($log['dados_novos']); ?></pre>
                                                            </div>
                                                        </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <a href="#!" class="modal-close waves-effect waves-green btn-flat">Fechar</a>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Estatísticas de IPs -->
        <?php if (!empty($estatisticas['ips_ativos'])): ?>
        <div class="card">
            <div class="card-content">
                <span class="card-title">
                    <i class="material-icons left">router</i>
                    IPs Mais Ativos
                </span>
                <div class="row">
                    <?php foreach ($estatisticas['ips_ativos'] as $ip_stat): ?>
                        <div class="col s12 m4">
                            <div class="stats-card center-align">
                                <?php
                                $ip = $ip_stat['ip_address'];
                                $ipClass = 'grey darken-2';
                                $ipIcon = 'computer';
                                
                                if ($ip === '127.0.0.1' || $ip === '::1') {
                                    $ipClass = 'green darken-2';
                                    $ipIcon = 'home';
                                } elseif (isPrivateIP($ip)) {
                                    $ipClass = 'blue darken-2';
                                    $ipIcon = 'router';
                                } else {
                                    $ipClass = 'orange darken-2';
                                    $ipIcon = 'public';
                                }
                                ?>
                                <div class="chip <?php echo $ipClass; ?>" style="margin-bottom: 10px;">
                                    <i class="material-icons tiny"><?php echo $ipIcon; ?></i>
                                    <?php echo htmlspecialchars($ip); ?>
                                </div>
                                <div class="stats-number"><?php echo $ip_stat['quantidade']; ?></div>
                                <div class="stats-label">Ações</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <script src="../materialize/js/jquery-3.7.1.min.js"></script>
    <script src="../materialize/js/materialize.min.js"></script>
    <script>
        $(document).ready(function(){
            $('.modal').modal({
                dismissible: true,
                opacity: 0.5,
                inDuration: 300,
                outDuration: 200,
                startingTop: '50%',
                endingTop: '50%'
            });
            $('select').formSelect();
        });
    </script>
</body>
</html> 
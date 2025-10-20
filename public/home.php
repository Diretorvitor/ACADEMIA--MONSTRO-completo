<?php
session_start();
require_once '../classes/autoload.php';

$conn = (new Connection())->connect();
$totalAlunos = $totalModalidades = $alunosAtivos = $alunosInativos = 0;
$dadosGraficos = [];

if ($conn) {
    // Dados básicos
    $totalAlunos = $conn->query('SELECT COUNT(*) FROM tb_alunos')->fetchColumn();
    $totalModalidades = $conn->query('SELECT COUNT(*) FROM tb_modalidades')->fetchColumn();
    $alunosAtivos = $conn->query("SELECT COUNT(*) FROM tb_alunos WHERE status = 'ativo'")->fetchColumn();
    $alunosInativos = $conn->query("SELECT COUNT(*) FROM tb_alunos WHERE status = 'inativo'")->fetchColumn();
    
    // Dados para gráficos
    // 1. Alunos por modalidade
    $stmt = $conn->prepare("
        SELECT m.modalidade, COUNT(a.id) as quantidade 
        FROM tb_modalidades m 
        LEFT JOIN tb_alunos a ON m.id = a.Modalidade 
        GROUP BY m.id, m.modalidade 
        ORDER BY quantidade DESC
    ");
    $stmt->execute();
    $dadosGraficos['alunosPorModalidade'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 2. Evolução mensal (últimos 6 meses) - usando data_matricula
    $stmt = $conn->prepare("
        SELECT 
            DATE_FORMAT(data_matricula, '%Y-%m') as mes,
            COUNT(*) as novos_alunos
        FROM tb_alunos 
        WHERE data_matricula >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(data_matricula, '%Y-%m')
        ORDER BY mes
    ");
    $stmt->execute();
    $dadosGraficos['evolucaoMensal'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 3. Distribuição por status (ativo/inativo)
    $stmt = $conn->prepare("
        SELECT 
            CASE 
                WHEN status = 'ativo' THEN 'Ativos'
                WHEN status = 'inativo' THEN 'Inativos'
                ELSE 'Não definido'
            END as status_aluno,
            COUNT(*) as quantidade
        FROM tb_alunos 
        GROUP BY status
        ORDER BY quantidade DESC
    ");
    $stmt->execute();
    $dadosGraficos['distribuicaoStatus'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 4. Alunos por modalidade (detalhado)
    $stmt = $conn->prepare("
        SELECT 
            m.modalidade,
            COUNT(a.id) as total_alunos,
            SUM(CASE WHEN a.status = 'ativo' THEN 1 ELSE 0 END) as alunos_ativos,
            SUM(CASE WHEN a.status = 'inativo' THEN 1 ELSE 0 END) as alunos_inativos
        FROM tb_modalidades m 
        LEFT JOIN tb_alunos a ON m.id = a.Modalidade
        GROUP BY m.id, m.modalidade
        ORDER BY total_alunos DESC
    ");
    $stmt->execute();
    $dadosGraficos['distribuicaoModalidade'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 5. Top modalidades por receita (simulado)
    $stmt = $conn->prepare("
        SELECT 
            m.modalidade,
            COUNT(a.id) as total_alunos,
            COUNT(a.id) * m.mensalidade as receita_estimada
        FROM tb_modalidades m 
        LEFT JOIN tb_alunos a ON m.id = a.Modalidade AND a.status = 'ativo'
        GROUP BY m.id, m.modalidade, m.mensalidade
        ORDER BY receita_estimada DESC
        LIMIT 5
    ");
    $stmt->execute();
    $dadosGraficos['topModalidades'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // 6. Atividade recente (últimos 7 dias)
    $stmt = $conn->prepare("
        SELECT 
            DATE(data_hora) as data,
            COUNT(*) as acoes
        FROM tb_logs 
        WHERE data_hora >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY DATE(data_hora)
        ORDER BY data
    ");
    $stmt->execute();
    $dadosGraficos['atividadeRecente'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$percentAtivos = $totalAlunos > 0 ? round(($alunosAtivos / $totalAlunos) * 100) : 0;
$percentInativos = 100 - $percentAtivos;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Academia Monstro</title>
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
.container, .row.container {
    background: transparent !important;
}
.card, .card-panel {
    background: #fff !important;
    color: #222 !important;
    border-radius: 16px;
    box-shadow: 0 8px 32px rgba(60,0,30,0.10);
}
.dashboard-card {
    background: #fff !important;
    color: #222 !important;
    box-shadow: 0 8px 32px rgba(60,0,30,0.10);
    border: 1.5px solid #ececec;
}
.table-alunos, .table-modalidades {
    background: #fff !important;
    color: #222 !important;
}
.table-alunos th, .table-modalidades th {
    background: #a31545 !important;
    color: #fff !important;
}
.table-alunos td, .table-modalidades td {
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
.dashboard-row {
    display: flex;
    flex-wrap: wrap;
    gap: 32px;
    justify-content: center;
    margin-top: 32px;
}
.dashboard-card {
    width: 340px;
    height: 240px;
    border-radius: 18px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.12);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    background: #fff;
    transition: box-shadow 0.3s, transform 0.3s, opacity 0.7s, border 0.3s;
    border: 1.5px solid #ececec;
    position: relative;
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInCard 0.8s forwards;
}
.dashboard-card:hover {
    box-shadow: 0 20px 56px rgba(0,0,0,0.28);
    transform: scale(1.06) translateY(-8px) rotateZ(-2deg);
    border: 2.5px solid #1976d2;
    filter: brightness(1.04);
}
@keyframes fadeInCard {
    to {
        opacity: 1;
        transform: none;
    }
}
.dashboard-icon {
    font-size: 3.5rem;
    margin-bottom: 10px;
    color: #1976d2;
    opacity: 0.85;
}
.dashboard-title {
    font-size: 1.1rem;
    font-weight: 500;
    color: #555;
    margin-bottom: 8px;
    letter-spacing: 0.5px;
}
.dashboard-number {
    font-size: 2.8rem;
    font-weight: bold;
    color: #222;
    margin-bottom: 6px;
}
.dashboard-sub {
    font-size: 1rem;
    color: #888;
    margin-top: 4px;
}
.card-blue {
    border-top: 6px solid #1976d2;
}
.card-green {
    border-top: 6px solid #43a047;
}
.card-orange {
    border-top: 6px solid #fb8c00;
}
.mini-bar {
    width: 90%;
    height: 18px;
    background: #eee;
    border-radius: 10px;
    margin: 12px auto 0 auto;
    display: flex;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0,0,0,0.04);
}
.mini-bar-ativos {
    background: linear-gradient(90deg, #43a047 0%, #43a047 <?php echo $percentAtivos; ?>%, #e53935 <?php echo $percentAtivos; ?>%, #e53935 100%);
    height: 100%;
    border-radius: 10px;
    transition: background 0.3s;
}
.percent-label {
    font-size: 1.1rem;
    font-weight: 500;
    margin-top: 8px;
    color: #43a047;
}
.dashboard-title-main {
    color: #fff !important;
    font-size: 2.5rem;
    font-weight: bold;
    text-align: center;
    text-shadow: 0 2px 12px rgba(60,0,30,0.45), 0 1px 0 #000;
    margin-top: 30px;
    margin-bottom: 0.7em;
    letter-spacing: 1px;
}
.btn, .btn-large, .btn-small, .waves-effect {
    border-radius: 12px !important;
    transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.2s;
}
.btn:hover, .btn-large:hover, .btn-small:hover, .waves-effect:hover {
    box-shadow: 0 6px 24px rgba(60,0,30,0.18);
    transform: scale(1.03);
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
.nav-wrapper .material-icons.left {
    font-size: 32px;
    vertical-align: middle;
    margin-right: 8px;
}
@media (max-width: 992px) {
    .dashboard-row {
        flex-direction: column;
        align-items: center;
    }
}
/* Garante que o dropdown do select do Materialize fique acima de tudo */
.dropdown-content {
    z-index: 9999 !important;
}
    /* Dark mode styles */
    body.dark-mode {
        background: #181818 !important;
        color: #eee !important;
    }
    body.dark-mode .card,
    body.dark-mode .card-panel,
    body.dark-mode .dashboard-card {
        background: #232323 !important;
        color: #eee !important;
        border-color: #333 !important;
    }
    body.dark-mode .dashboard-title-main {
        color: #fff !important;
        text-shadow: 0 2px 12px #000, 0 1px 0 #000;
    }
    body.dark-mode .table-alunos th,
    body.dark-mode .table-modalidades th {
        background: #333 !important;
        color: #fff !important;
    }
    body.dark-mode .dashboard-icon {
        color: #90caf9 !important;
    }
    body.dark-mode .mini-bar {
        background: #333 !important;
    }
    body.dark-mode .mini-bar-ativos {
        background: linear-gradient(90deg, #43a047 0%, #43a047 <?php echo $percentAtivos; ?>%, #e53935 <?php echo $percentAtivos; ?>%, #e53935 100%);
    }
    body.dark-mode .btn, body.dark-mode .btn-large, body.dark-mode .btn-small, body.dark-mode .waves-effect {
        background: #333 !important;
        color: #fff !important;
    }
    body.dark-mode input, body.dark-mode select, body.dark-mode textarea {
        background: #232323 !important;
        color: #eee !important;
        border-color: #555 !important;
    }
    body.dark-mode input:focus, body.dark-mode select:focus, body.dark-mode textarea:focus {
        background: #181818 !important;
        color: #fff !important;
        border-color: #90caf9 !important;
    }
    /* Toast custom style */
    .custom-toast {
        font-size: 1.1rem;
        font-weight: 500;
        border-radius: 10px;
        padding: 12px 24px;
    }
    /* Dark mode for toast */
    body.dark-mode .custom-toast {
        background: #232323 !important;
        color: #fff !important;
    }
    /* Dark mode for WhatsApp button */
    body.dark-mode #whatsapp-float {
        background: #232323 !important;
        border: 1px solid #444;
    }
    body.dark-mode .dashboard-title-main,
    body.dark-mode .dashboard-title,
    body.dark-mode .dashboard-number,
    body.dark-mode .dashboard-sub,
    body.dark-mode .percent-label {
        color: #fff !important;
    }
    body.dark-mode .btn, body.dark-mode .btn-large, body.dark-mode .btn-small, body.dark-mode .waves-effect {
        background: #222 !important;
        color: #fff !important;
        border: 1.5px solid #90caf9 !important;
    }
    body.dark-mode .dashboard-card {
        border-color: #444 !important;
    }
    
    /* Estilos para seções de gráficos */
    .charts-section {
        margin-top: 40px;
    }
    
    .chart-card {
        background: #fff !important;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(60,0,30,0.10);
        padding: 20px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    
    .chart-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(60,0,30,0.15);
    }
    
    .chart-title {
        color: #333;
        font-size: 1.3rem;
        font-weight: bold;
        margin-bottom: 15px;
        text-align: center;
        border-bottom: 2px solid #ff6b6b;
        padding-bottom: 10px;
    }
    
    .chart-container {
        position: relative;
        height: 300px;
        margin: 10px 0;
    }
    
    .chart-container.small {
        height: 200px;
    }
    
    .chart-container.large {
        height: 400px;
    }
    
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    
    .metric-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }
    
    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(102, 126, 234, 0.4);
    }
    
    .metric-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 5px;
    }
    
    .metric-label {
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .metric-icon {
        font-size: 2rem;
        margin-bottom: 10px;
        opacity: 0.8;
    }
    
    /* Dark mode para gráficos */
    body.dark-mode .chart-card {
        background: #2d2d2d !important;
        color: #fff !important;
    }
    
    body.dark-mode .chart-title {
        color: #fff !important;
        border-bottom-color: #90caf9 !important;
    }
    
    body.dark-mode .metric-card {
        background: linear-gradient(135deg, #2d2d2d 0%, #1a1a1a 100%) !important;
        border: 1px solid #444 !important;
    }
    </style>
</head>
<body>
<?php
$foto = $_SESSION['perfil_foto'] ?? '../imagens/admin_saitama.jpg';
?>
<?php require_once '../config/header.inc.php'; ?>
<div class="container main-content">
    <h4 class="dashboard-title-main">Dashboard da Academia</h4>
    <div class="dashboard-row">
        <div class="dashboard-card card-blue" aria-label="Total de Alunos">
            <span class="material-icons dashboard-icon" aria-label="Ícone de grupo">group</span>
            <div class="dashboard-title">Total de Alunos</div>
            <div class="dashboard-number"><?php echo $totalAlunos; ?></div>
            <div class="dashboard-sub">Cadastrados</div>
        </div>
        <div class="dashboard-card card-green" aria-label="Total de Modalidades">
            <span class="material-icons dashboard-icon" aria-label="Ícone de academia">fitness_center</span>
            <div class="dashboard-title">Total de Modalidades</div>
            <div class="dashboard-number"><?php echo $totalModalidades; ?></div>
            <div class="dashboard-sub">Ativas</div>
        </div>
        <div class="dashboard-card card-orange" aria-label="Alunos Ativos">
            <span class="material-icons dashboard-icon" aria-label="Ícone de ativo">check_circle</span>
            <div class="dashboard-title">Alunos Ativos</div>
            <div class="dashboard-number"><?php echo $alunosAtivos; ?></div>
            <div class="mini-bar">
                <div class="mini-bar-ativos"></div>
            </div>
            <div class="percent-label">Ativos: <?php echo $percentAtivos; ?>% &nbsp; <span style="color:#e53935;">Inativos: <?php echo $percentInativos; ?>%</span></div>
            <div class="dashboard-sub"><span style="color:#e53935;"><i class="material-icons" style="font-size:1.1rem;vertical-align:middle;" aria-label="Ícone de inativo">cancel</i> <?php echo $alunosInativos; ?> Inativos</span></div>
        </div>
    </div>
    <div class="center-align" style="margin-top: 40px;">
        <a href="alunos.php" class="btn blue waves-effect waves-light" style="margin-right: 10px;" aria-label="Ver Alunos"><i class="material-icons left" aria-label="Ícone de grupo">group</i>Ver Alunos</a>
        <a href="modalidades.php" class="btn green waves-effect waves-light" style="margin-right: 10px;" aria-label="Ver Modalidades"><i class="material-icons left" aria-label="Ícone de academia">fitness_center</i>Ver Modalidades</a>
        <button id="refresh-dashboard" class="btn orange waves-effect waves-light" aria-label="Atualizar Dashboard">
            <i class="material-icons left" aria-label="Ícone de atualizar">refresh</i>Atualizar
        </button>
    </div>
    
    <!-- Seção de Métricas Avançadas -->
    <div class="metrics-grid">
        <div class="metric-card">
            <div class="metric-icon">📈</div>
            <div class="metric-number"><?php echo $totalAlunos > 0 ? round(($alunosAtivos / $totalAlunos) * 100) : 0; ?>%</div>
            <div class="metric-label">Taxa de Retenção</div>
        </div>
        <div class="metric-card">
            <div class="metric-icon">💰</div>
            <div class="metric-number">R$ <?php 
                $receitaTotal = 0;
                foreach ($dadosGraficos['topModalidades'] ?? [] as $modalidade) {
                    $receitaTotal += $modalidade['receita_estimada'];
                }
                echo number_format($receitaTotal, 0, ',', '.');
            ?></div>
            <div class="metric-label">Receita Mensal Estimada</div>
        </div>
        <div class="metric-card">
            <div class="metric-icon">🎯</div>
            <div class="metric-number"><?php echo count($dadosGraficos['alunosPorModalidade'] ?? []); ?></div>
            <div class="metric-label">Modalidades Ativas</div>
        </div>
        <div class="metric-card">
            <div class="metric-icon">📊</div>
            <div class="metric-number"><?php 
                $totalAcoes = 0;
                foreach ($dadosGraficos['atividadeRecente'] ?? [] as $atividade) {
                    $totalAcoes += $atividade['acoes'];
                }
                echo $totalAcoes;
            ?></div>
            <div class="metric-label">Ações nos Últimos 7 Dias</div>
        </div>
    </div>
    
    <!-- Seção de Gráficos Avançados -->
    <div class="charts-section">
        <div class="row">
            <!-- Gráfico 1: Distribuição de Alunos por Modalidade -->
            <div class="col s12 m6">
                <div class="chart-card">
                    <h5 class="chart-title">
                        <i class="material-icons left">pie_chart</i>
                        Alunos por Modalidade
                    </h5>
                    <div class="chart-container">
                        <canvas id="graficoModalidades"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Gráfico 2: Evolução Mensal -->
            <div class="col s12 m6">
                <div class="chart-card">
                    <h5 class="chart-title">
                        <i class="material-icons left">trending_up</i>
                        Evolução Mensal
                    </h5>
                    <div class="chart-container">
                        <canvas id="graficoEvolucao"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Gráfico 3: Distribuição por Status -->
            <div class="col s12 m6">
                <div class="chart-card">
                    <h5 class="chart-title">
                        <i class="material-icons left">check_circle</i>
                        Distribuição por Status
                    </h5>
                    <div class="chart-container small">
                        <canvas id="graficoStatus"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Gráfico 4: Alunos por Modalidade (Detalhado) -->
            <div class="col s12 m6">
                <div class="chart-card">
                    <h5 class="chart-title">
                        <i class="material-icons left">fitness_center</i>
                        Alunos por Modalidade
                    </h5>
                    <div class="chart-container small">
                        <canvas id="graficoModalidadeDetalhado"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- Gráfico 5: Top Modalidades por Receita -->
            <div class="col s12 m8">
                <div class="chart-card">
                    <h5 class="chart-title">
                        <i class="material-icons left">monetization_on</i>
                        Top Modalidades por Receita
                    </h5>
                    <div class="chart-container large">
                        <canvas id="graficoReceita"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Gráfico 6: Atividade Recente -->
            <div class="col s12 m4">
                <div class="chart-card">
                    <h5 class="chart-title">
                        <i class="material-icons left">activity</i>
                        Atividade Recente
                    </h5>
                    <div class="chart-container">
                        <canvas id="graficoAtividade"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gráfico Original: Alunos Ativos/Inativos -->
        <div class="row">
            <div class="col s12">
                <div class="chart-card">
                    <h5 class="chart-title">
                        <i class="material-icons left">donut_large</i>
                        Status dos Alunos
                    </h5>
                    <div class="center-align">
                        <div style="display:inline-block;max-width:300px;width:100%;">
                            <canvas id="graficoAtivos" width="300" height="300" style="max-width:100%;background:#fff;border-radius:16px;box-shadow:0 4px 16px rgba(0,0,0,0.08);"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Botão flutuante do WhatsApp -->
<a href="https://wa.me/556992014559?text=Ol%C3%A1%2C%20preciso%20de%20ajuda%20com%20o%20site!" target="_blank" id="whatsapp-float" title="Atendimento via WhatsApp">
  <img src="../imagens/icon-whatsapp.webp" alt="WhatsApp" style="width:56px;height:56px;display:block;">
</a>
<style>
#whatsapp-float {
  display: block;
  position: fixed;
  bottom: 24px;
  right: 24px;
  z-index: 9999;
  border-radius: 50%;
  box-shadow: 0 4px 16px rgba(0,0,0,0.18);
  transition: box-shadow 0.2s, transform 0.2s;
  /* background: #25D366; */
  padding: 0;
}
#whatsapp-float:hover {
  box-shadow: 0 8px 32px rgba(0,0,0,0.28);
  transform: scale(1.08);
}
#whatsapp-float img {
  width: 44px;
  height: 44px;
  display: block;
}
</style>

<script src="../materialize/js/jquery-3.7.1.min.js"></script>
<script src="../materialize/js/materialize.min.js"></script>
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function(){
        $('select').formSelect();
        // Toast de mensagem global
        window.showToast = function(msg, success = true) {
            M.toast({
                html: '<span class="custom-toast">' + msg + '</span>',
                classes: success ? 'green lighten-1 custom-toast' : 'red lighten-1 custom-toast',
                displayLength: 3500
            });
        };
        // Exibir toast se definido via PHP
        <?php if (!empty($_SESSION['toast_msg'])): ?>
            showToast("<?php echo addslashes($_SESSION['toast_msg']); ?>", <?php echo !empty($_SESSION['toast_success']) ? 'true' : 'false'; ?>);
            <?php unset($_SESSION['toast_msg'], $_SESSION['toast_success']); ?>
        <?php endif; ?>
        // Exemplo de uso: showToast('Bem-vindo ao dashboard!', true);
        // Dark mode toggle
        function setDarkMode(on) {
            if(on) {
                document.body.classList.add('dark-mode');
                localStorage.setItem('darkMode', 'on');
            } else {
                document.body.classList.remove('dark-mode');
                localStorage.setItem('darkMode', 'off');
            }
        }
        $('#toggle-dark').on('click', function(){
            setDarkMode(!document.body.classList.contains('dark-mode'));
        });
        // Carregar preferência do usuário
        if(localStorage.getItem('darkMode') === 'on') {
            setDarkMode(true);
        }
        // Configuração global do Chart.js
        Chart.defaults.color = document.body.classList.contains('dark-mode') ? '#fff' : '#222';
        Chart.defaults.font.family = 'Roboto, sans-serif';
        
        // Cores para os gráficos
        const colors = [
            '#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7',
            '#DDA0DD', '#98D8C8', '#F7DC6F', '#BB8FCE', '#85C1E9'
        ];
        
        // 1. Gráfico de Alunos por Modalidade
        <?php if (!empty($dadosGraficos['alunosPorModalidade'])): ?>
        const ctxModalidades = document.getElementById('graficoModalidades').getContext('2d');
        new Chart(ctxModalidades, {
            type: 'doughnut',
            data: {
                labels: [<?php echo implode(',', array_map(function($item) { return '"' . addslashes($item['modalidade']) . '"'; }, $dadosGraficos['alunosPorModalidade'])); ?>],
                datasets: [{
                    data: [<?php echo implode(',', array_map(function($item) { return $item['quantidade']; }, $dadosGraficos['alunosPorModalidade'])); ?>],
                    backgroundColor: colors.slice(0, <?php echo count($dadosGraficos['alunosPorModalidade']); ?>),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
        <?php endif; ?>
        
        // 2. Gráfico de Evolução Mensal
        <?php if (!empty($dadosGraficos['evolucaoMensal'])): ?>
        const ctxEvolucao = document.getElementById('graficoEvolucao').getContext('2d');
        new Chart(ctxEvolucao, {
            type: 'line',
            data: {
                labels: [<?php echo implode(',', array_map(function($item) { 
                    $mes = date('M/Y', strtotime($item['mes'] . '-01'));
                    return '"' . $mes . '"'; 
                }, $dadosGraficos['evolucaoMensal'])); ?>],
                datasets: [{
                    label: 'Novos Alunos',
                    data: [<?php echo implode(',', array_map(function($item) { return $item['novos_alunos']; }, $dadosGraficos['evolucaoMensal'])); ?>],
                    borderColor: '#FF6B6B',
                    backgroundColor: 'rgba(255, 107, 107, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        <?php endif; ?>
        
        // 3. Gráfico de Distribuição por Status
        <?php if (!empty($dadosGraficos['distribuicaoStatus'])): ?>
        const ctxStatus = document.getElementById('graficoStatus').getContext('2d');
        new Chart(ctxStatus, {
            type: 'bar',
            data: {
                labels: [<?php echo implode(',', array_map(function($item) { return '"' . addslashes($item['status_aluno']) . '"'; }, $dadosGraficos['distribuicaoStatus'])); ?>],
                datasets: [{
                    label: 'Quantidade',
                    data: [<?php echo implode(',', array_map(function($item) { return $item['quantidade']; }, $dadosGraficos['distribuicaoStatus'])); ?>],
                    backgroundColor: ['#43a047', '#e53935', '#ff9800'],
                    borderWidth: 0,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        <?php endif; ?>
        
        // 4. Gráfico de Alunos por Modalidade (Detalhado)
        <?php if (!empty($dadosGraficos['distribuicaoModalidade'])): ?>
        const ctxModalidadeDetalhado = document.getElementById('graficoModalidadeDetalhado').getContext('2d');
        new Chart(ctxModalidadeDetalhado, {
            type: 'bar',
            data: {
                labels: [<?php echo implode(',', array_map(function($item) { return '"' . addslashes($item['modalidade']) . '"'; }, $dadosGraficos['distribuicaoModalidade'])); ?>],
                datasets: [{
                    label: 'Ativos',
                    data: [<?php echo implode(',', array_map(function($item) { return $item['alunos_ativos']; }, $dadosGraficos['distribuicaoModalidade'])); ?>],
                    backgroundColor: '#43a047',
                    borderWidth: 0,
                    borderRadius: 8
                }, {
                    label: 'Inativos',
                    data: [<?php echo implode(',', array_map(function($item) { return $item['alunos_inativos']; }, $dadosGraficos['distribuicaoModalidade'])); ?>],
                    backgroundColor: '#e53935',
                    borderWidth: 0,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            usePointStyle: true
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        <?php endif; ?>
        
        // 5. Gráfico de Top Modalidades por Receita
        <?php if (!empty($dadosGraficos['topModalidades'])): ?>
        const ctxReceita = document.getElementById('graficoReceita').getContext('2d');
        new Chart(ctxReceita, {
            type: 'bar',
            data: {
                labels: [<?php echo implode(',', array_map(function($item) { return '"' . addslashes($item['modalidade']) . '"'; }, $dadosGraficos['topModalidades'])); ?>],
                datasets: [{
                    label: 'Receita Estimada (R$)',
                    data: [<?php echo implode(',', array_map(function($item) { return $item['receita_estimada']; }, $dadosGraficos['topModalidades'])); ?>],
                    backgroundColor: colors.slice(0, <?php echo count($dadosGraficos['topModalidades']); ?>),
                    borderWidth: 0,
                    borderRadius: 8
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        <?php endif; ?>
        
        // 6. Gráfico de Atividade Recente
        <?php if (!empty($dadosGraficos['atividadeRecente'])): ?>
        const ctxAtividade = document.getElementById('graficoAtividade').getContext('2d');
        new Chart(ctxAtividade, {
            type: 'line',
            data: {
                labels: [<?php echo implode(',', array_map(function($item) { 
                    $data = date('d/m', strtotime($item['data']));
                    return '"' . $data . '"'; 
                }, $dadosGraficos['atividadeRecente'])); ?>],
                datasets: [{
                    label: 'Ações',
                    data: [<?php echo implode(',', array_map(function($item) { return $item['acoes']; }, $dadosGraficos['atividadeRecente'])); ?>],
                    borderColor: '#4ECDC4',
                    backgroundColor: 'rgba(78, 205, 196, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
        <?php endif; ?>
        
        // 7. Gráfico Original: Status dos Alunos
        const ctxAtivos = document.getElementById('graficoAtivos').getContext('2d');
        const grafico = new Chart(ctxAtivos, {
            type: 'doughnut',
            data: {
                labels: ['Ativos', 'Inativos'],
                datasets: [{
                    data: [<?php echo $alunosAtivos; ?>, <?php echo $alunosInativos; ?>],
                    backgroundColor: ['#43a047', '#e53935'],
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                cutout: '70%',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });
        
        // Atualizar cores dos gráficos ao alternar dark mode
        $('#toggle-dark').on('click', function(){
            setTimeout(function(){
                const isDark = document.body.classList.contains('dark-mode');
                Chart.defaults.color = isDark ? '#fff' : '#222';
                
                // Atualizar todos os gráficos
                Chart.instances.forEach(chart => {
                    if (chart.options.plugins.legend) {
                        chart.options.plugins.legend.labels.color = isDark ? '#fff' : '#222';
                    }
                    chart.update();
                });
            }, 200);
        });
        
        // Botão de atualizar dashboard
        $('#refresh-dashboard').on('click', function(){
            const btn = $(this);
            const icon = btn.find('i');
            
            // Animação de loading
            btn.prop('disabled', true);
            icon.addClass('rotating');
            
            // Recarregar a página após 1 segundo
            setTimeout(function(){
                location.reload();
            }, 1000);
        });
        
        // Adicionar classe CSS para rotação
        $('<style>')
            .prop('type', 'text/css')
            .html(`
                .rotating {
                    animation: rotate 1s linear infinite;
                }
                @keyframes rotate {
                    from { transform: rotate(0deg); }
                    to { transform: rotate(360deg); }
                }
            `)
            .appendTo('head');
    });
</script>
<?php require_once '../config/footer.inc.html'; ?>
</body>
</html>

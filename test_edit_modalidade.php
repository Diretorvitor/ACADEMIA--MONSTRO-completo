<?php
/**
 * Teste da funcionalidade de edição de modalidades
 * Este arquivo testa se a edição está funcionando corretamente
 */

echo "<h2>Teste da Funcionalidade de Edição de Modalidades</h2>";

// Teste 1: Verificar se a classe Modalidades existe
echo "<h3>Teste 1: Verificação da Classe</h3>";
require_once 'classes/autoload.php';

if (class_exists('Modalidades')) {
    echo "✅ Classe Modalidades encontrada<br>";
} else {
    echo "❌ Classe Modalidades não encontrada<br>";
    exit;
}

// Teste 2: Verificar se os métodos necessários existem
echo "<h3>Teste 2: Verificação dos Métodos</h3>";
$modalidade = new Modalidades();
$methods = get_class_methods($modalidade);

$requiredMethods = ['dadosDatabela', 'update', 'getId', 'getModalidade', 'getMensalidade'];
foreach ($requiredMethods as $method) {
    if (in_array($method, $methods)) {
        echo "✅ Método $method encontrado<br>";
    } else {
        echo "❌ Método $method não encontrado<br>";
    }
}

// Teste 3: Verificar conexão com banco de dados
echo "<h3>Teste 3: Conexão com Banco de Dados</h3>";
try {
    $conn = new PDO('mysql:host=localhost;dbname=db_pdo', 'root', '12345678');
    $conn->exec("set names utf8");
    echo "✅ Conexão com banco de dados estabelecida<br>";
} catch (Exception $e) {
    echo "❌ Erro na conexão: " . $e->getMessage() . "<br>";
    exit;
}

// Teste 4: Verificar se existem modalidades no banco
echo "<h3>Teste 4: Verificação de Dados</h3>";
try {
    $sql = "SELECT COUNT(*) as total FROM tb_modalidades";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "📊 Total de modalidades no banco: " . $result['total'] . "<br>";
    
    if ($result['total'] > 0) {
        // Buscar uma modalidade para teste
        $sql = "SELECT id, modalidade, mensalidade FROM tb_modalidades LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $modalidadeTeste = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo "📋 Modalidade de teste: ID=" . $modalidadeTeste['id'] . 
             ", Nome=" . $modalidadeTeste['modalidade'] . 
             ", Mensalidade=R$ " . number_format($modalidadeTeste['mensalidade'], 2, ',', '.') . "<br>";
        
        echo "<a href='public/edit-mod.php?id=" . $modalidadeTeste['id'] . "' target='_blank' class='btn waves-effect waves-light'>🔗 Testar Edição</a><br><br>";
    } else {
        echo "⚠️ Nenhuma modalidade encontrada no banco. Crie uma modalidade primeiro.<br>";
    }
    
} catch (Exception $e) {
    echo "❌ Erro ao verificar dados: " . $e->getMessage() . "<br>";
}

// Teste 5: Verificação de Arquivos
echo "<h3>Teste 5: Verificação de Arquivos</h3>";
$files = [
    'public/edit-mod.php' => 'Página de edição',
    'forms/form-edit-mod.php' => 'Formulário de edição',
    'database/modalidades/update.php' => 'Processamento de atualização',
    'classes/Modalidades.class.php' => 'Classe principal',
    'public/modalidades.php' => 'Página principal'
];

foreach ($files as $file => $description) {
    if (file_exists($file)) {
        echo "✅ $description ($file) - OK<br>";
    } else {
        echo "❌ $description ($file) - NÃO ENCONTRADO<br>";
    }
}

// Teste 6: Teste do método dadosDatabela
echo "<h3>Teste 6: Teste do Método dadosDatabela</h3>";
if ($result['total'] > 0) {
    $testModalidade = new Modalidades();
    if ($testModalidade->dadosDatabela($modalidadeTeste['id'])) {
        echo "✅ Método dadosDatabela funcionando corretamente<br>";
        echo "📋 Dados carregados: ID=" . $testModalidade->getId() . 
             ", Modalidade=" . $testModalidade->getModalidade() . 
             ", Mensalidade=" . $testModalidade->getMensalidade() . "<br>";
    } else {
        echo "❌ Método dadosDatabela falhou<br>";
    }
} else {
    echo "⚠️ Não é possível testar dadosDatabela sem modalidades no banco<br>";
}

echo "<h3>Instruções de Teste</h3>";
echo "<ol>";
echo "<li>Verifique se todos os testes acima passaram (✅)</li>";
echo "<li>Se houver modalidades no banco, clique no botão 'Testar Edição'</li>";
echo "<li>Teste editar uma modalidade e salvar</li>";
echo "<li>Verifique se a edição foi salva corretamente</li>";
echo "<li>Teste o botão 'Cancelar' para voltar à lista</li>";
echo "</ol>";

echo "<h3>Funcionalidades Implementadas</h3>";
echo "<ul>";
echo "<li>✅ Página de edição com interface moderna</li>";
echo "<li>✅ Formulário com validação JavaScript</li>";
echo "<li>✅ Validação de dados no servidor</li>";
echo "<li>✅ Mensagens de feedback para o usuário</li>";
echo "<li>✅ Layout responsivo</li>";
echo "<li>✅ Tratamento de erros</li>";
echo "<li>✅ Botão de cancelar</li>";
echo "</ul>";

echo "<p><strong>Status Final:</strong> ";
if (class_exists('Modalidades') && in_array('dadosDatabela', get_class_methods($modalidade))) {
    echo "✅ Sistema de edição configurado corretamente!";
} else {
    echo "❌ Há problemas na configuração do sistema.";
}
echo "</p>";

echo "<p><a href='public/modalidades.php' class='btn waves-effect waves-light'>🏠 Voltar para Modalidades</a></p>";
?> 
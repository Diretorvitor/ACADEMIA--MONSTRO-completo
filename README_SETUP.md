# Configuração do Sistema de Academia MONSTRO

## Problemas Identificados e Soluções

### 1. Banco de Dados não existe
O erro "No database selected" indica que o banco `db_pdo` não existe.

### 2. Como resolver:

#### Opção 1: Via phpMyAdmin (Recomendado)
1. Abra o phpMyAdmin: http://localhost/phpmyadmin
2. Faça login com usuário: `root` e senha: `12345678`
3. Clique em "SQL" no menu superior
4. Copie e cole o conteúdo do arquivo `database_setup.sql`
5. Clique em "Executar"

#### Opção 2: Via linha de comando
```bash
mysql -u root -p12345678 < database_setup.sql
```

#### Opção 3: Manual
1. Crie o banco: `CREATE DATABASE db_pdo;`
2. Use o banco: `USE db_pdo;`
3. Crie a tabela:
```sql
CREATE TABLE tb_modalidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    modalidade VARCHAR(100) NOT NULL,
    mensalidade DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 3. Correções feitas no código:

✅ **Connection.class.php**: Corrigida a string de conexão PDO
✅ **Modalidades.class.php**: 
- Adicionado `session_start()`
- Corrigidos os links HTML (removidos espaços extras)
- Implementado método `update()`
- Melhorado tratamento de erros
- Formatação de valores monetários

### 4. Estrutura do banco criada:
- **tb_modalidades**: Para cadastro de modalidades
- **tb_alunos**: Para futuras funcionalidades de alunos

### 5. Teste o sistema:
Após configurar o banco, acesse: http://localhost/CADASTRO%20DA%20ACADEMIA%20%20MONSTRO/public/modalidades.php

### 6. Se ainda houver problemas:
- Verifique se o XAMPP está rodando (Apache + MySQL)
- Confirme se a senha do MySQL está correta
- Verifique se o banco `db_pdo` foi criado com sucesso 

---

## Exemplo de implementação para `create.php`:

```php
<?php
session_start();
require_once '../../classes/autoload.php';

// Receber dados do formulário
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$modalidade_id = intval($_POST['modalidade_id'] ?? 0);
$status = $_POST['status'] ?? 'ativo';
$data_matricula = $_POST['data_matricula'] ?? date('Y-m-d');

// Validação simples
if (empty($nome) || empty($modalidade_id)) {
    $_SESSION['erro'] = 'Preencha todos os campos obrigatórios!';
    header('Location: ../../public/novo-aluno.php' . ($modalidade_id ? '?id=' . $modalidade_id : ''));
    exit;
}

try {
    $conn = (new Connection())->connect();
    $sql = "INSERT INTO tb_alunos (nome, email, telefone, modalidade_id, status, data_matricula)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$nome, $email, $telefone, $modalidade_id, $status, $data_matricula]);
    $_SESSION['sucesso'] = 'Aluno cadastrado com sucesso!';
    header('Location: ../../public/alunos.php');
    exit;
} catch (Exception $e) {
    $_SESSION['erro'] = 'Erro ao cadastrar aluno: ' . $e->getMessage();
    header('Location: ../../public/novo-aluno.php' . ($modalidade_id ? '?id=' . $modalidade_id : ''));
    exit;
}
?>
```

---

**Quer que eu implemente isso para você?**  
Se sim, posso criar ou ajustar o arquivo `database/alunos/create.php` para fazer o cadastro corretamente e redirecionar para a listagem de alunos com mensagem de feedback.  
Só confirmar! 
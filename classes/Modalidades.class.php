<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'crudModalidades.php';

class Modalidades extends Connection implements crudModalidades
{
    private $id, $modalidade, $mensalidade;
    
    //setters: envia dados ou informações para os atributos
    //1 setter para cada atributo
    protected function setId($id)
    {
        $this->id = $id;
    }
    
    //this acessa o atributo da classe
    protected function setModalidade($modalidade)
    {
        $this->modalidade = $modalidade;
    }
     
    protected function setMensalidade($mensalidade)
    {
        $this->mensalidade = $mensalidade;
    }

    // getters recebem infomações dos atributos
    protected function getId()
    {
        return $this->id;
    }   
    
    protected function getModalidade()
    {
        return $this->modalidade;
    }   
    
    protected function getMensalidade()
    {
        return $this->mensalidade;
    }
    
    //metodos específicos
    public function dadosDoformulario($modalidade, $mensalidade)
    {
        $this->setModalidade($modalidade);
        $this->setMensalidade($mensalidade);
    }

    public function dadosDatabela($id){
        $conn = $this->connect();
        
        if(!$conn){
            return false;
        }

        $this->setId($id);
        $_id = $this->getId();
        
        $sql = "SELECT * FROM tb_modalidades WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if(count($result) > 0) {
            foreach($result as $values) {
                $this->setId($values['id']);
                $this->setModalidade($values['modalidade']);
                $this->setMensalidade($values['mensalidade']);
            }
            return true;
        }
        return false;
    }
    
    //metodo para criar uma nova modalidade
    public function create() {
        $mod = trim($this->getModalidade());
        $mens = $this->getMensalidade();

        //Validação antes de tentar Cadastrar
        if(empty($mod) || (empty($mens) && $mens !== '0' && $mens !== 0)) {
            $_SESSION['erro'] = 'Preencha todos os campos';
            header("Location:../../public/modalidades.php");
            return;
        }
        
        // Validar e formatar mensalidade
        $mens = str_replace(',', '.', $mens); // Converte vírgula para ponto
        $mens = preg_replace('/[^0-9.]/', '', $mens); // Remove caracteres não numéricos
        
        if(!is_numeric($mens)) {
            $_SESSION['erro'] = 'Valor da mensalidade deve ser um número válido';
            header("Location:../../public/modalidades.php");
            return;
        }
        
        $mens = (float)$mens;
        
        if($mens < 0 || $mens > 999999.99) {
            $_SESSION['erro'] = 'Valor da mensalidade inválido. Use valores entre 0 e 999.999,99';
            header("Location:../../public/modalidades.php");
            return;
        }
        
        $mens = number_format($mens, 2, '.', ''); // Formata para 2 casas decimais
        
        $conn = $this->connect();
        if(!$conn){
            $_SESSION['erro'] = 'Erro ao conectar com o banco de dados';
            header("Location:../../public/modalidades.php");
            return;
        }
        
        $sql = 'INSERT INTO tb_modalidades (modalidade, mensalidade) VALUES (:mod, :mens)';
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':mod', $mod);
        $stmt->bindParam(':mens', $mens);

        if($stmt->execute()) {
            $_SESSION['sucesso'] = 'Modalidade Cadastrada com Sucesso!';  
            header("Location:../../public/modalidades.php");
            return true;
        } else {
            $_SESSION['erro'] = 'Erro ao cadastrar modalidade!';
            header("Location:../../public/modalidades.php");
            return false;
        }
    }
    
    public function read() 
    {
        try {
            $conn = $this->connect();
            if(!$conn){
                throw new Exception("Erro ao conectar com o banco de dados");
            }
            
            $sql = 'SELECT * FROM tb_modalidades ORDER BY modalidade';
            $stmt = $conn->prepare($sql);
            $stmt->execute();

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $values) {
                $this->setId($values['id']);
                $this->setModalidade($values['modalidade']);
                $this->setMensalidade($values['mensalidade']);

                $_id = $this->getId();
                $_mod = $this->getModalidade();
                $_mens = $this->getMensalidade();          

                echo "<tr style='transition:background 0.2s;'>";
                echo "<td>$_id</td>";
                echo "<td><strong>" . htmlspecialchars($_mod) . "</strong></td>";
                echo "<td><span class='mensalidade-badge'>R$ " . number_format($_mens, 2, ',', '.') . "</span></td>";
                echo "<td><a href='edit-mod.php?id=$_id' class='acao-icone' title='Editar Modalidade'><i class='material-icons'>edit</i></a></td>";
                echo "<td><a href='../database/modalidades/delete.php?id=$_id' class='acao-icone delete' title='Excluir Modalidade' onclick=\"return confirm('Tem certeza que deseja excluir?')\"><i class='material-icons'>delete</i></a></td>";
                echo "<td><a href='novo-aluno.php?id=$_id' class='acao-icone' title='Novo Aluno'><i class='material-icons'>person_add</i></a></td>";
                echo "</tr>";
            }       
        } catch(Exception $e) {
            echo "Erro: " . $e->getMessage();
        }
    }
    
    public function update($modalidade, $mensalidade, $id) {
        //Validação antes de tentar atualizar
        if(empty($modalidade) || (empty($mensalidade) && $mensalidade !== '0' && $mensalidade !== 0)) {
            $_SESSION['erro'] = 'Preencha todos os campos';
            header("Location:../../public/modalidades.php");
            return;
        }
        
        // Validar e formatar mensalidade
        $modalidade = trim($modalidade);
        $mensalidade = str_replace(',', '.', $mensalidade); // Converte vírgula para ponto
        $mensalidade = preg_replace('/[^0-9.]/', '', $mensalidade); // Remove caracteres não numéricos
        
        if(!is_numeric($mensalidade) || $mensalidade < 0 || $mensalidade > 999999.99) {
            $_SESSION['erro'] = 'Valor da mensalidade inválido. Use valores entre 0 e 999.999,99';
            header("Location:../../public/modalidades.php");
            return;
        }
        
        $mensalidade = number_format((float)$mensalidade, 2, '.', ''); // Formata para 2 casas decimais
        
        $conn = $this->connect();
        if(!$conn){
            $_SESSION['erro'] = 'Erro ao conectar com o banco de dados';
            header("Location:../../public/modalidades.php");
            return;
        }
        
        $sql = 'UPDATE tb_modalidades SET modalidade = :modalidade, mensalidade = :mensalidade WHERE id = :id';
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':modalidade', $modalidade);
        $stmt->bindParam(':mensalidade', $mensalidade);
        $stmt->bindParam(':id', $id);

        if($stmt->execute()) {
            $_SESSION['sucesso'] = 'Modalidade Atualizada com Sucesso!';  
            header("Location:../../public/modalidades.php");
            return true;
        } else {
            $_SESSION['erro'] = 'Erro ao atualizar modalidade!';
            header("Location:../../public/modalidades.php");
            return false;
        }
    }
    
    public function delete($id) {
        $conn = $this->connect();
        if(!$conn){
            $_SESSION['erro'] = 'Erro ao conectar com o banco de dados';
            header("Location:../../public/modalidades.php");
            return false;
        }

        // Verificar se há alunos vinculados a esta modalidade
        $sqlCheck = "SELECT COUNT(*) as total FROM tb_alunos WHERE Modalidade = :id";
        $stmtCheck = $conn->prepare($sqlCheck);
        $stmtCheck->bindParam(':id', $id);
        $stmtCheck->execute();
        $result = $stmtCheck->fetch(PDO::FETCH_ASSOC);
        if ($result && $result['total'] > 0) {
            $_SESSION['erro'] = 'Não é possível excluir: existem alunos vinculados a esta modalidade!';
            header("Location:../../public/modalidades.php");
            return false;
        }

        // Se não houver alunos vinculados, pode excluir
        $sql = "DELETE FROM tb_modalidades WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        
        if($stmt->execute()) {
            $_SESSION['sucesso'] = 'Modalidade Excluída com Sucesso!';
            return true;
        } else {
            $_SESSION['erro'] = 'Erro ao excluir modalidade!';
            return false;
        }
    }
    
    /**
     * Busca uma modalidade por ID
     */
    public function buscarPorId($id) {
        $conn = $this->connect();
        if(!$conn){
            return false;
        }
        
        $sql = "SELECT * FROM tb_modalidades WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }
    
    /**
     * Retorna o ID do último registro inserido
     */
    public function getLastInsertId() {
        $conn = $this->connect();
        if(!$conn){
            return false;
        }
        
        return $conn->lastInsertId();
    }
}
?>
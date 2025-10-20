<?php

class Connection
{
    private $servDB = 'mysql:host=localhost;dbname=db_pdo';
    private $user = 'root'; 
    private $pass = '12345678';

    public function connect()
    {
        try {
            $conn = new PDO($this->servDB, $this->user, $this->pass);
            $conn->exec("set names utf8");
            //echo "Conectado com Sucesso";
            return $conn;
        } catch(PDOException $erro) {
            echo $erro->getMessage();
        }
    }
}

<?php

class Database {

    private $dbHost = "localhost";
    private $dbName = "dbname";
    private $dbUser = "root";
    private $dbPass = "";

    private $conn = null;


    public function Connect(){
        if($this->conn == null){
            try {
                $this->conn = new PDO("mysql:host=".$this->$dbHost.";dbname=".$this->dbName, $this->dbUser, $this->dbPass);
            } catch (Exception $ex) {
                echo "Erro na conexão! ".$ex->getMessage();
            }
        }

        return $this->conn;
    }
    
    
}
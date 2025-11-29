<?php
class Config {
    private $pdo = null;
    function __construct()
    {
        try {

            $host = "localhost";
            $username = "root";
            $mdp = "";
            $bd = "GestionImmobiliere";
            $dsn = "mysql:host=$host;dbname=$bd;charset=utf8";
            $this->pdo = new PDO($dsn,$username,$mdp);
            
        }
        catch (PDOException $e) {
            echo ("Erreur de connection: " . $e->getMessage());
        }
    }   
    

    /**
     * Get the value of pdo
     */ 
    public function getPdo()
    {
        return $this->pdo;
    }
}
?>
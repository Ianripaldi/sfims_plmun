<?php



class Messagerdb {
    private $host;
    private $port;
    private $dbname;
    private $username;
    private $password;
    private $charset;


    public function connect() {
    $this->host = "localhost";
    $this->port = "3307";
    $this->dbname = "supply_db";
    $this->username = "root";
    $this->password = "";
    $this->charset = "utf8mb4";

    try {
    $dsn = "mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->dbname . ";charset=". $this->charset;
        $pdo = new PDO($dsn, $this->username, $this->password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e){
    echo "Connection Failed:" .$e->getMessage();
    }
    
    
    }
    }





<?php

class Accounts  {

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
      
      $pdo = new PDO( $dsn, $this->username, $this->password); 
      $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
      $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
      $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

      return $pdo;

    } catch (PDOException $e) {
      error_log($e->getMessage());
      die("Connection Failed. Please check if MySQL is running in XAMPP.");
    }
  }
}


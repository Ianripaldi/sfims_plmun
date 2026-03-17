<?php

class Messenger {
  protected function connect() {
    try {
      $dbUsername = "root";
      $dbPassword = "";
      $host = "localhost";
      $port = "3307"; 
      $dbname = "supply_db";

      $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";
      
      $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
      ];

        if ($options) {
        echo "✅ Database Connected Successfully!";
      }

      return new PDO($dsn, $dbUsername, $dbPassword, $options);
      

    } catch (PDOException $e) {
      error_log($e->getMessage());
      die("Connection Failed. Please check if MySQL is running in XAMPP.");
    }
  }
}


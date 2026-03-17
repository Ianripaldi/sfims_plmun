<?php

class login extends Accounts {

  protected function getUser($email, $IDnumber, $accType, $password){


    $statement = $this->connect()->prepare(
      'SELECT user_id, email, id_number, acc_type, passWord, first_name, last_name
       FROM professor 
       WHERE email = ? AND id_number = ? AND acc_type = ?'
    );

    if(!$statement->execute(array($email, $IDnumber, $accType))){
        $statement = null;
        header("location: /SFIMS/phpfile/login.php?error=statementfailed");
        exit();
    }

    if($statement->rowCount() == 0) {
      $statement = null;
      header("location: /SFIMS/phpfile/login.php?error=accountnotfound");
      exit();
    }

    // Get user data - use fetch() not fetchAll()
    $user = $statement->fetch(PDO::FETCH_ASSOC);
    
    // Verify password
    $checkPwd = password_verify($password, $user["passWord"]);

    if($checkPwd == false) {
      $statement = null;
      header("location: /SFIMS/phpfile/login.php?error=wrongPassword");
      exit();
    }

    // Password is correct! Set session variables
    // DON'T call session_start() here - it's already started in login.includes.php
    $_SESSION['fname'] = $user["first_name"];
    $_SESSION['lname'] = $user["last_name"];
    $_SESSION["user_id"] = $user["user_id"];
    $_SESSION["IDnumber"] = $user["id_number"];
    $_SESSION["role"] = $user["acc_type"];
    $_SESSION["email"] = $user["email"];

    $statement = null;
  }
}
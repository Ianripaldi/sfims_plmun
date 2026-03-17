<?php
session_start(); // Start session at the very top

// Grab data
if(isset($_POST["submit"])){
  $email = $_POST["email"];
  $IDnumber = $_POST["IDnumber"];
  $accType = trim($_POST["accType"]);
  $password = $_POST["password"];

  // Instantiate


  include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/db-handlers/dbh-account.php";
  include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/classes/login.class.php";
  include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/classes/login.cont.class.php";

  $login = new loginContr($email, $IDnumber, $accType, $password);

  // This will validate and set session variables
  $login->loginAccount();

  // If we reach here, login was successful
  // Redirect based on role
  switch ($_SESSION['role']) {
    case 'Admin':
      header("Location: /SFIMS/admin/admin.php");
      exit();
      break;

    case 'Employee':
      header("Location: /SFIMS/employee/employee.php");
      exit();
      break;

    case 'Dean':
      header("Location: /SFIMS/dean/dean.php");
      exit();
      break;

    default:
      header("Location: /SFIMS/phpfile/login.php?error=invalidrole");
      exit();
  }
}
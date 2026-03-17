<?php
session_start();

// Prevent direct access
if (!isset($_POST["submit"])) {
    header("location: /SFIMS/phpfile/signup.php?error=invalidrequest");
    exit();
}
$profile = $_FILES["profile"] ?? null;
$fname       = trim($_POST["fname"]);
$lname       = trim($_POST["lname"]);
$email       = trim($_POST["email"]);
$IDnumber    = trim($_POST["IDnumber"]);
$accType     = $_POST["accType"];
$department  = $_POST["department"];
$program     = !empty($_POST["program"]) ? trim($_POST["program"]) : null;
$major       = !empty($_POST["major"]) ? trim($_POST["major"]) : null;
$password    = $_POST["password"];
$passRepeat  = $_POST["passRepeat"];

// Includes (ABSOLUTE PATH – safest)
include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/db-handlers/dbh-account.php";
include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/classes/signup.class.php";
include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/classes/signup.cont.class.php";

// Instantiate controller
$signup = new SignupContr(
    $profile,
    $fname,
    $lname,
    $email,
    $IDnumber,
    $accType,
    $department,
    $program,
    $major,
    $password,
    $passRepeat
);

// Run signup
$signup->signupAccount();

// Redirect on success
header("location: /SFIMS/phpfile/login.php?error=none");
exit();



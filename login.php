<?php
include("nav-bar.php");
?>



    <div class="wrapper">

    <!--Main-->

    <div class="main">
   
      <form class="login_box" action="/SFIMS/includes/login.inc.php" method="POST">
        <div class="login_header">Supply and Facility Inventory Management System</div>

        <input type="text" class="login_username" placeholder="ID Number" name="IDnumber"><br>
        <label class="employee_number" >PLMun Employee Number</label>

        <input type="email" class="login_email" placeholder="juandelacruz@plmun.edu.ph" name="email"><br>
        <label class="employee_number">Enter Institutional Email</label>

        <input type="password" class="login_password" placeholder="Password" name="password"><br>
        <label class="password">Enter Password</label>

         
       <div class="role">
        <div class="input-login">
          <label for="password">Campus Role</label>
          <select id="Crole" name="accType" class="login_password">
            <option value="">Select your role</option>
            <option>Admin</option>
            <option>Employee</option>
            <option>Dean</option>
          </select>
        </div>


        </div>

       
        <input type="submit" name="submit" value="Submit" class="login_login" id="loginBtn">
        <button class="login_signup" name="signup" type="button"><a href="/SFIMS/phpfile/signup.php">Sign Up</a></button>

        <?php

if(isset($_GET["error"])){
  if ($_GET["error"] == "emptyinput") {
    echo "<p>Fill all finds!</p>";
  }
  elseif ($_GET["error"] == "invalidIDnumber" ) {
    echo "<p>Use your School ID number!</p>";
  }
  elseif ($_GET["error"] == "invalidemail" ) {
    echo "<p>Use your Institutional Email!</p>";
  }
  elseif ($_GET["error"] == "stmtfailed" ) {
    echo "<p>Something Went Wrong, Try Again!</p>";
  }
  elseif ($_GET["error"] == "EmailUsed" ) {
    echo "<p>Institutional Email is alreay used!</p>";
  }
  elseif ($_GET["error"] == "none" ) {
    echo "<p>You are Signed Up!</p>";
  }
  elseif ($_GET["error"] == "shortIDnumber") {
      echo "<p>ID Number must be exactly 8 digits!</p>";
  }
}


?>

</form>

        <img src="/SFIMS/images/undraw_choose_5kz4.svg" alt="id_main" id="id_main" class="image">


  </div>


</body>
</html>
<?php
include("header.php");
?>
<body>

<main class="signup-container">
    <img src="/SFIMS/images/undraw_sign-up_qamz (1).svg" alt="seating" class="seating">
    <form action="/SFIMS/includes/signup.inc.php"
      class="signup-form"
      method="post"
      enctype="multipart/form-data">

      <!-- Profile Upload -->
      <div class="profile-upload">
          <label for="profilePic"> Upload Profile</label>
        <img id="profilePreview" src="/SFIMS/images/h5gnz1ji36o61.webp" alt="Profile Picture">
        <button type="button" id="uploadBtn">+</button>
       <input type="file" id="profilePic" name="profile" accept="image/*" hidden>
      </div>

      <!-- Name Section -->
      <div class="input-row">
        <div class="input-group">
          <input type="text" id="fname" name="fname" placeholder="First Name">
        </div>
        <div class="input-group">
          <input type="text" id="lname" name="lname" placeholder="Last Name">
        </div>
      </div>

      <!-- Email and ID -->
      <div class="input-row">
        <div class="input-group">
          <input type="email" id="email" name="email" placeholder="Institutional Email">
        </div>
        <div class="input-group">
          <input type="text" id="IDnumber" name="IDnumber" placeholder="Enter 8 numbers for ID Number">
        </div>
      </div>

      <!-- Role and Department -->
      <div class="input-row">
        <div class="input-group">
          <select id="Crole" name="accType" placeholder="Campus Role">
            <option value="">Select your role</option>
            <option>Admin</option>
            <option>Employee</option>
            <option>Dean</option>
          </select>
        </div>
        <div class="input-group">
          <select id="department" name="department">
            <option value="">Select Department</option>
          </select>
        </div>
      </div>

      <div class="input-row">
        <div class="input-group">
          <select id="program" name="program" disabled>
            <option value="">Select Program</option>
          </select>
        </div>

        <!-- Major dropdown (hidden by default) -->
        <div class="input-group" id="major-group" style="display: none;">
          <select id="major" name="major">
            <option value="">Select Major</option>
          </select>

        </div>

      </div>

      <div class="input-row">
        <div class="input-group">
          <div class="password-wrapper">
            <input type="password" id="password" name="password" placeholder="Enter your password">
            <i class="fa-solid fa-eye" id="togglePassword"></i>
          </div>
        </div>

        <div class="input-group">
          <input type="password" id="passRepeat" name="passRepeat" placeholder="Repeat password">
        </div>
      </div>

      <div class="action-btn">
          <input type="submit" name="submit" value="Submit" class="submit">
      <button class="cancel">Cancel</button>
      </div>
    


        <p class="term">Must Upload Profile for better documentation </p>

      <p class="terms">All details you provide will be collected and used strictly for academic and university-related
        purposes only.
      </p>

    
      </div>

      <?php

if(isset($_GET["error"])){
  if ($_GET["error"] == "emptyinput") {
    echo "<p>Fill all finds!</p>";
  }
  elseif ($_GET["error"] == "invalidIDnumber" ) {
    echo "<p>Use your School ID number!</p>";
  }
  elseif ($_GET["error"] == "passwordDoesntMatch" ) {
    echo "<p>your Password doesn't match!</p>";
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
  </main>

  <footer></footer>

  <script src="/SFIMS/jsfiles/signup.js"></script>
</body>

</html>
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


?>



<aside class="sidebar">

<div class="profile">
  <div class="prof-pic">
    <img src="/SFIMS/images/h5gnz1ji36o61.webp" alt="Admin profile">
  </div>
  <p>
  <?= htmlspecialchars($_SESSION['fname'] . ' ' . $_SESSION['lname']); ?> 
  </p>
  <p style="font-size:0.9rem; font-weight:600;">
  <?= htmlspecialchars($_SESSION['role']); ?>
</p>
</div>

<nav class="menu-buttons" aria-label="Main menu">
        <a href="/SFIMS/supplies/emp-sup.php">Supplies</a>
          <a href="/SFIMS/employee/employee-pages/em-facility.php">Facilities</a>
          <a href="/SFIMS/reports/reports-emp.php">Reports</a>
          <a href="/SFIMS/checkout/checkout-emp.php">Checkout</a>
          <a href="/SFIMS/employee/employee.php">Home</a>
          
        </nav>




</aside>

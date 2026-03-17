<aside class="sidebar">
  <div class="profile">
    <div class="prof-pic">
      <img src="/SFIMS/images/h5gnz1ji36o61.webp" alt="Profile">
    </div>
    <div class="profile-info">
    <p>
  <?= htmlspecialchars($_SESSION['fname'] . ' ' . $_SESSION['lname']); ?> 
  </p>
      <p class="role"><?= htmlspecialchars($_SESSION['role']); ?></p>
    </div>
  </div>

  <nav class="menu" aria-label="Main menu">
    <ul>
      <?php if ($_SESSION['role'] === 'Admin'): ?>
        <li><a href="/SFIMS/admin/accounts.php"><img class="icon" src="icons/admin.png"> <span>Admin Accounts</span></a></li>
      <?php endif; ?>

      <?php if ($_SESSION['role'] === 'Employee'): ?>
        <li><a href="/SFIMS/employee/dashboard.php"><img class="icon" src="icons/dash.png"> <span>Employee Panel</span></a></li>
      <?php endif; ?>

      <li class="has-submenu">
        <a href="javascript:void(0)" class="submenu-toggle">
          <img class="icon" src="icons/facility.png" alt="">
          <span>Supplies</span>
          <span class="caret">▸</span>
        </a>
        <ul class="sub-menu">
          <li><a href="/SFIMS/Supplies/faculty/Supplies.html">Faculty Supplies</a></li>
          <li><a href="#">Professors Supplies</a></li>
          <li><a href="#">Student Supplies</a></li>
        </ul>
      </li>

      <li class="has-submenu">
        <a href="javascript:void(0)" class="submenu-toggle">
          <img class="icon" src="icons/report.png" alt="">
          <span>Reports</span>
          <span class="caret">▸</span>
        </a>
        <ul class="sub-menu">
          <li><a href="pages/reports.html">General Reports</a></li>
          <li><a href="pages/returns.html">Returns</a></li>
        </ul>
      </li>
    </ul>
  </nav>
</aside>
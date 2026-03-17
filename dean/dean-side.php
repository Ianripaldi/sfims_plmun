<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


?>


  <!-- ================= MAIN LAYOUT ================= -->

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
        <a href="/SFIMS/dean/dean-pages/dean-sup.php">Supplies</a>
          <a href="/SFIMS/dean/dean-pages/dean-fac.php">Facilities</a>
          <a href="/SFIMS/dean/dean-pages/dean-rep.php">Reports</a>
          <a href="/SFIMS/dean/dean-pages/dean-acc.php">Accounts</a>
          <a href="/SFIMS/checkout/checkout-dean.php">Checkout</a>
          
          
        </nav>

        <div class="menu-buttons">
          <a href="/SFIMS/dean/dean-pages/order-sum.php">Department Request</a>
          <a href="/SFIMS/dean/dean-pages/d-stock.php">Stock Status</a>
          <a href="/SFIMS/dean/dean.php">Home</a>
        </div>

        
<div id="messageModal" class="chat-modal">
    <h2>💬  Messages</h2>
    <button onclick="closeCart()" id="closeMess">
    <i class="ri-close-circle-line close"></i>
  </button>



  <div class="message-content">
    <!-- Incoming message -->
    <div class="chat-message received">
      <div class="bubble">
        📦 Order Received
      </div>
      <span class="time">10:21 AM</span>
    </div>

    <!-- Incoming message -->
    <div class="chat-message received">
      <div class="bubble">
        ✅ Report Accepted
      </div>
      <span class="time">10:45 AM</span>
    </div>

    <!-- Outgoing message (example) -->
    <div class="chat-message sent">
      <div class="bubble">
        Thank you!
      </div>
      <span class="time">10:46 AM</span>
    </div>
  </div>

  <div class="chat-input">
    <input type="text" placeholder="Type a message..." />
    <button>➤</button>
  </div>
</div>


<div id="settingModal" class="settings">
    <h2>⚙️  Settings</h2>
    <button onclick="closeCart()" id="closeSetting">
    <i class="ri-close-circle-line close"></i>
  </button>

</div>


      </aside>

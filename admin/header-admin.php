<header class="main-nav">
<a href="/" id="navbar_logo"><img src="/SFIMS/images/PLMUN.png" alt="logo" class="logo"> Pamantasang Lungsod ng
        Muntinlupa</a>
  <div class="searchbar">
    <input type="search" class="searchbar-btn" placeholder="Search...">
    <button type="submit" class="search-submit">
        <img src="/SFIMS/images/loupe.png" class="searchbar-icon" alt="Search">
    </button>
  </div>

  <div class="nav-actions">

  
  
    <button class="nav-item" id="bell-btn">
    <span class="cart-count"></span>
      <img src="/SFIMS/images/notification.png" class="bell-btn"  alt="">
      <span>Notification</span>
    </button>

    <button class="nav-item" id="message-btn">
      <img src="/SFIMS/images/conversation.png" class="message-btn" alt="">
      <span>Messages</span>
    </button>

    
    <button class="nav-item" id="setting-btn">
      <img src="/SFIMS/images/gears.png" class="setting-btn" alt="">
      <span>Settings</span>
      </button>

    <a href="/SFIMS/phpfile/logout.php" class="nav-item logout-link" onclick="return confirm('Are you sure you want to log out?')">
      <img src="/SFIMS/images/exit-door.png" class="logout-btn" alt="">
      <span>Log out</span>
    </a>
  </div>



  
<!--CART-->
  <div id="cartModal" class="cart">
  <!-- Header -->
  <h2>🛒 SFIMS Cart</h2>
  <button onclick="closeCart()" id="close">
    <i class="ri-close-circle-line close"></i>
  </button>

  <!-- Scrollable Content -->
  <div class="cart-content">
    
    <!-- Cart Item 1 -->
    <div class="cart-box">
      <img src="/SFIMS/images/PLMUN.png" alt="" class="order-image">
      <div class="details">
        <span class="item-name">Paper</span>
        <div class="action">
          <span class="quantity-order">Qty: 1</span>
          <button id="increment">+</button>
          <button id="decrement">-</button>
          <button><i class="ri-delete-bin-line cart-delete"></i></button>
        </div>
      </div>
    </div>

    <!-- Cart Item 2 -->
    <div class="cart-box">
      <img src="/SFIMS/images/PLMUN.png" alt="" class="order-image">
      <div class="details">
        <span class="item-name">Marker</span>
        <div class="action">
          <span class="quantity-order">Qty: 2</span>
          <button id="increment">+</button>
          <button id="decrement">-</button>
          <button><i class="ri-delete-bin-line cart-delete"></i></button>
        </div>
      </div>
    </div>

  </div>

  <!-- Footer -->
  <div class="cart-footer">
    <div class="total">Total Items:</div>
    <input type="submit" class="sub-cart" value="Submit">
    
  </div>
</div>

<!--NOTIFICATION-->

<div id="bellModal" class="notif">
  <h2>🔔 Notifications</h2>
  <button id="closeBell" >
    <i class="ri-close-circle-line close"></i>
  </button>

  <div class="cart-content">
    <div class="not-box">
      <span>Order Received</span>
    </div>
    <div class="not-box">
      <span>Report Accepted</span>
    </div>
  </div>
</div>


<!--MESSAGE-->

<!--SETTINGS-->

</div>
</div>
</header>

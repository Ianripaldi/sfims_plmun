<?php
// Make sure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log that we're loading the page
error_log("========== LOADING SUPPLY.MAIN.PHP ==========");

// Include required files ONCE at the top
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-cart.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/cart-class.php';
?>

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

  <button class="nav-item" id="cart-btn">
  <span class="cart-count"></span> 
  <img src="/SFIMS/images/cart3.png" class="bell-btn" alt="">
  <span>Cart</span>
</button>
  
    <button class="nav-item" id="bell-btn">
      <span class="notif-count"></span>
      <img src="/SFIMS/images/notification.png" class="bell-btn" alt="">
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

<!--CART MODAL-->
<div id="cartModal" class="cart">
  <!-- Header -->
  <h2>🛒 SFIMS Cart</h2>
  <button onclick="closeCart()" id="close">
    <i class="ri-close-circle-line close"></i>
  </button>

  <!-- Scrollable Content (Loaded via JavaScript) -->
  <div class="cart-content" id="cart-content">
    <!-- Cart items will be dynamically loaded here -->
    <p class="empty-cart">Loading cart...</p>
  </div>

  <!-- Footer -->
  <div class="cart-footer">
    <div class="total">Total Items: <span id="cart-total">0</span></div>
    <button class="sub-cart" onclick="checkoutAllItems()">Checkout<i class="ri-shopping-cart-fill"></i></button>
  </div>
</div>

<!--NOTIFICATION MODAL-->
<div id="bellModal" class="notif">
  <h2>🔔 Notifications</h2>
  <button id="closeBell">
    <i class="ri-close-circle-line close"></i>
  </button>

  <div class="notif-content">
    <div class="not-box">
      <span>Order Received</span>
    </div>
    <div class="not-box">
      <span>Report Accepted</span>
    </div>
  </div>
</div>

<!--MESSAGE MODAL-->
<div id="messageModal" class="chat-modal">
  <div class="modal-header">
    <h2>💬 Messages</h2>
    <button id="closeMess">
      <i class="ri-close-circle-line close"></i>
    </button>
  </div>

  <div class="message-content">
    <!-- Incoming message -->
    <div class="chat-message received">
      <div class="bubble">📦 Order Received</div>
      <span class="time">10:21 AM</span>
    </div>

    <div class="chat-message received">
      <div class="bubble">✅ Report Accepted</div>
      <span class="time">10:45 AM</span>
    </div>

    <div class="chat-message sent">
      <div class="bubble">Thank you!</div>
      <span class="time">10:46 AM</span>
    </div>
  </div>

  <div class="chat-input">
    <input type="text" placeholder="Type a message..." />
    <button>➤</button>
  </div>
</div>

<!--SETTINGS MODAL-->
<div id="settingModal" class="settings">
  <h2>⚙️ Settings</h2>
  <button id="closeSetting">
    <i class="ri-close-circle-line close"></i>
  </button>

  <div class="settings-content">
    <div class="setting-item">
      <i class="ri-user-line"></i>
      <span>Profile Settings</span>
    </div>
    <div class="setting-item">
      <i class="ri-lock-line"></i>
      <span>Privacy & Security</span>
    </div>
  </div>
</div>

</header>

<script>
// Load cart items when cart is opened
function loadCartItems() {
  fetch('/SFIMS/includes/cart-inc.php?action=get_cart')
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        displayCartItems(data.items);
      } else {
        document.getElementById('cart-content').innerHTML = '<p class="empty-cart">🛒 Your cart is empty</p>';
      }
    })
    .catch(error => {
      console.error('Error loading cart:', error);
      document.getElementById('cart-content').innerHTML = '<p class="empty-cart">Error loading cart</p>';
    });
}

function displayCartItems(items) {
  const cartContent = document.getElementById('cart-content');
  const cartTotal = document.getElementById('cart-total');

  if (!items || items.length === 0) {
    cartContent.innerHTML = '<p class="empty-cart">🛒 Your cart is empty</p>';
    cartTotal.textContent = '0';
    updateCartCount(0);
    return;
  }

  let html = '';
  items.forEach(item => {
    html += `
      <div class="cart-box" data-cart-id="${item.cart_id}">
        <img src="${item.item_image ? '/SFIMS/uploads/items/' + item.item_image : '/SFIMS/images/PLMUN.png'}" 
             alt="${item.item_name}" 
             class="order-image">
        <div class="details">
          <span class="item-name">${item.item_name}</span>
          <span class="item-category">${item.category}</span>
          <div class="action">
            <span class="quantity-order">Qty: ${item.cart_quantity}</span>
            <button onclick="updateItemQuantity(${item.cart_id}, ${item.cart_quantity + 1})">+</button>
            <button onclick="updateItemQuantity(${item.cart_id}, ${item.cart_quantity - 1})">-</button>
            <button onclick="removeFromCart(${item.cart_id})">
              <i class="ri-delete-bin-line cart-delete"></i>
            </button>
          </div>
        </div>
      </div>
    `;
  });

  cartContent.innerHTML = html;
  cartTotal.textContent = items.length;
  updateCartCount(items.length);
}

function updateItemQuantity(cartId, newQuantity) {
  const formData = new FormData();
  formData.append('action', 'update_quantity');
  formData.append('cart_id', cartId);
  formData.append('quantity', newQuantity);

  fetch('/SFIMS/includes/cart-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        loadCartItems();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => console.error('Error:', error));
}

function removeFromCart(cartId) {
  if (confirm('Remove this item from cart?')) {
    const formData = new FormData();
    formData.append('action', 'remove_from_cart');
    formData.append('cart_id', cartId);

    fetch('/SFIMS/includes/cart-inc.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          loadCartItems();
        } else {
          alert('❌ ' + data.message);
        }
      })
      .catch(error => console.error('Error:', error));
  }
}

function checkoutCart() {
  const notes = prompt('Any additional notes for your request? (Optional)', '');
  
  if (notes === null) return;

  const formData = new FormData();
  formData.append('action', 'checkout');
  formData.append('notes', notes || '');

  fetch('/SFIMS/includes/cart-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        loadCartItems();
        closeCart();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Checkout failed');
    });
}


</script>
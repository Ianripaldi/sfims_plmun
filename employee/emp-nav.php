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
      <span class="mess-count"></span>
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


  <div class="notif-cont" id="notif-cont">

    <p class="empty-notif">Loading Nofication...</p>
  </div>

  <!-- Footer -->
  <div class="notif-footer">
    <button class="clear-notif" onclick="deleteAllNotif()">Clear<i class="ri-eraser-fill"></i></button>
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

  <!-- <div class="message-content" id="message-content">
     Incoming message 
    <div class="chat-message received" id="receiver">
        <p class="empty-mess">Loading Messages...</p>
    </div>

    <div class="chat-message received" id="sender">
    </div>

  </div>

  <div class="chat-input">
    <input type="file" accept="image/*,video/*" multiple>
    <input type="text" placeholder="Type a message..." />
    <button>➤</button>
  </div> -->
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


<script>
// Load approved orders as notifications
function loadNotification() {
  fetch('/SFIMS/includes/order-inc.php?action=get_order_status')
    .then(response => response.json())
    .then(data => {
      if (data.success && data.orders && data.orders.length > 0) {
        displayApprovedOrders(data.orders);
      } else {
        document.getElementById('notif-cont').innerHTML = '<p class="no-notif">🚨 Empty Notification </p>';
        updateNotificationCount(0);
      }
    })
    .catch(error => {
      console.error('Error loading notifications:', error);
      document.getElementById('notif-cont').innerHTML = '<p class="no-notif">❌ Error loading notifications</p>';
    });
}

// Display approved orders
function displayApprovedOrders(orders) {
  const notifContent = document.getElementById('notif-cont');

  if (!orders || orders.length === 0) {
    notifContent.innerHTML = '<p class="no-notif">🚨 No Approved Orders</p>';
    updateNotificationCount(0);
    return;
  }

  let html = '';
  orders.forEach(order => {
    html += `
      <div class="notif-box" data-order-id="${order.order_id}">
        <div class="notif-header">
          <span class="order-badge">#${order.order_id}</span>
          <span class="status-badge">${order.status}</span>
            <span class="item-name">${order.item_name}</span>
            <div class= "bot">
            <span class="item-type">${order.item_type}</span>
             <span class="date-info">${formatDate(order.order_date)}</span>
              </div>
             </div>
            <div class="notif-actions">
          <button class="remove-btn" onclick="removeNotification(${order.order_id})">
            <i class="ri-close-line"></i>
          </button>
        </div>
        </div>
      </div>
    `;
  });

  notifContent.innerHTML = html;
  updateNotificationCount(orders.length);
}

// Update notification count badge
function updateNotificationCount(count) {
  const notifBadge = document.querySelector('.notif-count');
  if (notifBadge) {
    notifBadge.textContent = count;
    notifBadge.style.display = count > 0 ? 'flex' : 'none';
  }
}


// View order details
function viewOrderDetails(orderId) {
  window.location.href = `/SFIMS/orders/order-details.php?id=${orderId}`;
}

// Remove notification (just hide it, don't delete order)
function removeNotification(orderId) {
  const notifBox = document.querySelector(`[data-order-id="${orderId}"]`);
  if (notifBox) {
    notifBox.style.transition = 'all 0.3s ease';
    notifBox.style.opacity = '0';
    notifBox.style.transform = 'translateX(100%)';
    
    setTimeout(() => {
      notifBox.remove();
      
      // Update count
      const remaining = document.querySelectorAll('.notif-box').length;
      updateNotificationCount(remaining);
      
      // Show empty state if no notifications left
      if (remaining === 0) {
        document.getElementById('notif-cont').innerHTML = '<p class="no-notif">🚨 No Approved Orders</p>';
      }
    }, 300);
  }
}

// Load notifications on page load
document.addEventListener('DOMContentLoaded', function() {
  loadNotification();
  
  // Refresh notifications every 30 seconds
  setInterval(loadNotification, 30000);
});

// Notification bell click handler
const notifBtn = document.getElementById('notif-btn');
const notifModal = document.getElementById('notifModal');

if (notifBtn && notifModal) {
  notifBtn.addEventListener('click', function() {
    notifModal.classList.toggle('active');
    loadNotification(); // Refresh when opened
  });
}

// Close notification when clicking outside
document.addEventListener('click', function(event) {
  if (notifModal && notifModal.classList.contains('active')) {
    if (!notifModal.contains(event.target) && !notifBtn.contains(event.target)) {
      notifModal.classList.remove('active');
    }
  }
});


function formatDate(dateString) {
  const date = new Date(dateString);
  const now = new Date();
  const diff = Math.floor((now - date) / 1000); // difference in seconds

  if (diff < 60) return 'Just now';
  if (diff < 3600) return `${Math.floor(diff / 60)} minutes ago`;
  if (diff < 86400) return `${Math.floor(diff / 3600)} hours ago`;
  if (diff < 604800) return `${Math.floor(diff / 86400)} days ago`;

  
  return date.toLocaleDateString('en-US', { 
    month: 'short', 
    day: 'numeric', 
    year: 'numeric' 
  });
}
</script>


<script>
function loadMessages() {
  fetch('/SFIMS/includes/messenger-inc.php?action=get_all_message')
    .then(response => response.json())
    .then(data => {
      if (data.success && data.messenger && data.messenger.length > 0) {
        displayAllMessages(data.messenger);
      } else {
        document.getElementById('receiver').innerHTML = '<p class="empty-mess">🚨 Empty Notification </p>';
        updateMessageCount(0);
      }
    })
    .catch(error => {
      console.error('Error loading messages:', error);
      document.getElementById('message-content').innerHTML = '<p class="empty-mess">❌ Error loading Messages</p>';
    });
}

function getMessages(message) {
  const messContent = document.getElementById('message-content');

  if (!messenger || messenger.length === 0) {
    notifContent.innerHTML = '<p class="empty-mess">🚨 No Messages</p>';
    updateMessageCount(0);
    return;
  }

  let html = '';
  messengers.forEach(message => {
    html += `
      <div class="mess-box" data-mess-id="${message.mess_id}">
        <div class="notif-header">
            <span class="message">${message.message}</span>
            <div class= "bot">
            <span class="sender">${message.sender_id}</span>
            <span class="date-info">${formatDate(order.order_date)}</span>
              </div>
            </div>
            <div class="notif-actions">
          <button class="remove-btn" onclick="removeNotification(${order.order_id})">
          <i class="ri-close-line"></i>
          </button>
        </div>
        </div>
      </div>
    `;
  });

  notifContent.innerHTML = html;
  updateNotificationCount(orders.length);
}

</script>
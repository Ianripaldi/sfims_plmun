const cartIcon = document.getElementById("cart-btn");
const cart = document.getElementById("cartModal");
const closeCart = document.getElementById("close");

const notifIcon = document.getElementById("bell-btn");
const notif = document.getElementById("bellModal");
const closeBell = document.getElementById("closeBell");

const messageIcon = document.getElementById("message-btn");
const message = document.getElementById("messageModal");
const closeMess = document.getElementById("closeMess");

const settingIcon = document.getElementById("setting-btn");
const setting = document.getElementById("settingModal");
const closeSetting = document.getElementById("closeSetting");

// helper: close all modals
function closeAll() {
  cart.classList.remove("active");
  notif.classList.remove("active");
  message.classList.remove("active");
  setting.classList.remove("active");
}

// ---- CART ----
cartIcon.addEventListener("click", (e) => {
  e.stopPropagation();

  const isOpen = cart.classList.contains("active");
  closeAll();

  if (!isOpen) {
    cart.classList.add("active");
    loadCartItems();
  }
});

closeCart.addEventListener("click", (e) => {
  e.stopPropagation();
  cart.classList.remove("active");
});

cart.addEventListener("click", (e) => {
  e.stopPropagation();
});

// ---- NOTIFICATION ----
notifIcon.addEventListener("click", (e) => {
  e.stopPropagation();

  const isOpen = notif.classList.contains("active");
  closeAll();

  if (!isOpen) {
    notif.classList.add("active");
    loadCartItems(); // change if needed
  }
});

closeBell.addEventListener("click", (e) => {
  e.stopPropagation();
  notif.classList.remove("active");
});

notif.addEventListener("click", (e) => {
  e.stopPropagation();
});


// ---- Message----
messageIcon.addEventListener("click", (e) => {
  e.stopPropagation();

  const isOpen = message.classList.contains("active");
  closeAll();

  if (!isOpen) {
    message.classList.add("active");
    loadCartItems(); // change if needed
  }
});

closeMess.addEventListener("click", (e) => {
  e.stopPropagation();
  message.classList.remove("active");
});

message.addEventListener("click", (e) => {
  e.stopPropagation();
});


// ---- Settings----

settingIcon.addEventListener("click", (e) => {
  e.stopPropagation();

  const isOpen = setting.classList.contains("active");
  closeAll();

  if (!isOpen) {
    setting.classList.add("active");
    loadCartItems(); // change if needed
  }
});

closeSetting.addEventListener("click", (e) => {
  e.stopPropagation();
  setting.classList.remove("active");
});

setting.addEventListener("click", (e) => {
  e.stopPropagation();
});


// ---- CLICK OUTSIDE ----
document.addEventListener("click", () => {
  closeAll();
});

function showCart(str) {
  if (str = "") {

  }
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
          <span class="item-type">${item.item_type}</span>
          <div class="action">
            <span class="quantity-order">Qty: ${item.quantity}</span>
            <button onclick="updateItemQuantity(${item.cart_id}, ${parseInt(item.quantity) + 1})">+</button>
            <button onclick="updateItemQuantity(${item.cart_id}, ${parseInt(item.quantity) - 1})">-</button>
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

function testAddToCart(itemId) {
  console.log('Testing cart with item ID:', itemId);

  const formData = new FormData();
  formData.append('action', 'add_to_cart');
  formData.append('item_id', itemId);
  formData.append('quantity', 1);

  fetch('/SFIMS/includes/cart-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.text())
    .then(text => {
      console.log('Raw response:', text);
      try {
        const data = JSON.parse(text);
        console.log('Parsed response:', data);
        alert(data.success ? '✅ ' + data.message : '❌ ' + data.message);
      } catch (e) {
        console.error('Parse error:', e);
        alert('Error: ' + text);
      }
    })
    .catch(error => {
      console.error('Fetch error:', error);
    });
}


// Update cart count badge
function updateCartCount(count) {
  const cartCount = document.querySelector('#cart-btn .cart-count');

  console.log('Updating cart count:', count); // Debug
  console.log('Badge element:', cartCount); // Debug

  if (cartCount) {
    if (count > 0) {
      cartCount.textContent = count > 99 ? '99+' : count;
      cartCount.style.display = 'flex'; // Force show
      cartCount.style.visibility = 'visible'; // Force visible
      console.log('Badge should now show:', count); // Debug
    } else {
      cartCount.textContent = '';
      cartCount.style.display = 'none';
    }
  } else {
    console.error('Cart count badge element not found!');
  }
}

// Fetch and update badge
function updateCartBadge() {
  console.log('Fetching cart count from server...');

  fetch('/SFIMS/includes/cart-inc.php?action=get_cart_count')
    .then(response => response.json())
    .then(data => {
      console.log('Server response:', data);
      if (data.success) {
        updateCartCount(data.count);
      } else {
        console.error('Server error:', data.message);
      }
    })
    .catch(error => {
      console.error('Fetch error:', error);
    });
}

// Load on page ready
document.addEventListener('DOMContentLoaded', function () {
  console.log('Page loaded, updating cart badge...');
  updateCartBadge();
});
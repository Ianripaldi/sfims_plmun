// Update quantity
function updateQuantity(cartId, newQuantity) {
  if (newQuantity < 1) {
    alert('Quantity must be at least 1');
    return;
  }

  const formData = new FormData();
  formData.append('action', 'update_quantity');
  formData.append('cart_id', cartId);
  formData.append('quantity', newQuantity);

  fetch('/SFIMS/includes/co-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to update quantity');
    });
}

// Request single item (NO NOTES)
function requestSingleItem(cartId, itemName) {
  if (!confirm(`Submit request for "${itemName}"?`)) return;

  const formData = new FormData();
  formData.append('action', 'request_single');
  formData.append('cart_id', cartId);

  fetch('/SFIMS/includes/co-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Request failed');
    });
}

// Submit all items as requests (NO NOTES)
function checkoutAllItems() {
  if (!confirm('Submit all items as requests?')) return;

  const formData = new FormData();
  formData.append('action', 'checkout_all');

  fetch('/SFIMS/includes/co-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Checkout failed');
    });
}

// Other functions remain the same...
function updateQuantity(cartId, newQuantity) {
  if (newQuantity < 1) {
    alert('Quantity must be at least 1');
    return;
  }

  const formData = new FormData();
  formData.append('action', 'update_quantity');
  formData.append('cart_id', cartId);
  formData.append('quantity', newQuantity);

  fetch('/SFIMS/includes/co-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to update quantity');
    });
}

function removeFromCart(cartId, itemName) {
  if (!confirm(`Remove "${itemName}" from cart?`)) return;

  const formData = new FormData();
  formData.append('action', 'remove_from_cart');
  formData.append('cart_id', cartId);

  fetch('/SFIMS/includes/co-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ Item removed');
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to remove item');
    });
}

function clearAllCart() {
  if (!confirm('Remove all items from cart?')) return;

  const formData = new FormData();
  formData.append('action', 'clear_cart');

  fetch('/SFIMS/includes/co-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ Cart cleared');
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to clear cart');
    });
}

function viewImage(imageSrc) {
  const overlay = document.createElement('div');
  overlay.style.cssText = `
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.9);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  `;

  const img = document.createElement('img');
  img.src = imageSrc;
  img.style.cssText = `
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
    border-radius: 8px;
  `;

  overlay.appendChild(img);
  overlay.onclick = () => overlay.remove();
  document.body.appendChild(overlay);
}

// Remove from cart
function removeFromCart(cartId, itemName) {
  if (!confirm(`Remove "${itemName}" from cart?`)) return;

  const formData = new FormData();
  formData.append('action', 'remove_from_cart');
  formData.append('cart_id', cartId);

  fetch('/SFIMS/includes/co-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ Item removed');
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to remove item');
    });
}

// Clear all cart items
function clearAllCart() {
  if (!confirm('Remove all items from cart?')) return;

  const formData = new FormData();
  formData.append('action', 'clear_cart');

  fetch('/SFIMS/includes/co-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ Cart cleared');
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Failed to clear cart');
    });
}

// Submit all items as requests
function checkoutAllItems() {
  if (!confirm('Submit all items as requests?')) return;

  const notes = prompt('Any additional notes for all requests? (Optional)', '');
  if (notes === null) return;

  const formData = new FormData();
  formData.append('action', 'checkout_all');
  formData.append('notes', notes || '');

  fetch('/SFIMS/includes/co-inc.php', {
    method: 'POST',
    body: formData
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        alert('✅ ' + data.message);
        location.reload();
      } else {
        alert('❌ ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('❌ Checkout failed');
    });
}

// View image in modal
function viewImage(imageSrc) {
  const overlay = document.createElement('div');
  overlay.style.cssText = `
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.9);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
  `;

  const img = document.createElement('img');
  img.src = imageSrc;
  img.style.cssText = `
    max-width: 90%;
    max-height: 90%;
    object-fit: contain;
    border-radius: 8px;
  `;

  overlay.appendChild(img);
  overlay.onclick = () => overlay.remove();
  document.body.appendChild(overlay);
}

// Auto-detect and set active menu item based on current URL
document.addEventListener('DOMContentLoaded', function () {
  const menuLinks = document.querySelectorAll('.co-menu a');
  const currentPath = window.location.pathname;

  menuLinks.forEach(link => {
    // Get the href attribute
    const linkPath = link.getAttribute('href');

    // Check if current page matches this link
    if (currentPath.includes(linkPath) || currentPath === linkPath) {
      link.classList.add('active');
    }

    // Add click event to set active state
    link.addEventListener('click', function () {
      // Remove active from all links
      menuLinks.forEach(l => l.classList.remove('active'));
      // Add active to clicked link
      this.classList.add('active');
    });
  });
});


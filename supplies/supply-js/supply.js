const parents = document.querySelectorAll('.menu .has-submenu');

parents.forEach(parent => {
  const btn = parent.querySelector('a[data-target]');
  const submenu = parent.querySelector('.sub-menu');

  // Accessibility attributes
  btn.setAttribute('role', 'button');
  btn.setAttribute('aria-expanded', 'false');

  btn.addEventListener('click', function (e) {
    e.preventDefault();

    const isOpen = parent.classList.toggle('open');
    // toggle aria and aria-hidden for accessibility
    btn.setAttribute('aria-expanded', String(isOpen));
    if (submenu) submenu.setAttribute('aria-hidden', String(!isOpen));
  });
});


const menu = document.querySelector('#mobile-menu')
const menuLinks = document.querySelector('.navbar_menu')

menu.addEventListener('click', function () {
  menu.classList.toggle('is-active');
  menuLinks.classList.toggle('active');
}); t

// Toggle submenus
document.querySelectorAll('.has-submenu > a').forEach(menu => {
  menu.addEventListener('click', e => {
    e.preventDefault();
    const parent = menu.parentElement;
    parent.classList.toggle('open');
  });
});

function addItems() {
  document.getElementById("popupOverlay").classList.add("active");
  document.getElementById("orderPopup").classList.add("active");
}

function closePopup() {
  document.getElementById("popupOverlay").classList.remove("active");
  document.getElementById("orderPopup").classList.remove("active");
}

// Close when clicking outside
document.getElementById("popupOverlay").addEventListener("click", closePopup);

function previewItemImage(event) {
  const img = document.getElementById("previewImage");
  img.src = URL.createObjectURL(event.target.files[0]);
  img.style.display = "block";
  event.target.previousElementSibling.style.display = "none";
}

// ... (keep your existing code)

// Image viewer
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

// Delete confirmation
function confirmDelete(itemId, itemName) {
  if (confirm(`Are you sure you want to delete "${itemName}"?\n\nThis action cannot be undone.`)) {
    window.location.href = `/SFIMS/includes/delete-item.php?id=${itemId}`;
  }
}

// Edit quantity
function editQuantity(itemId) {
  const newQuantity = prompt('Enter new quantity:');
  if (newQuantity !== null && newQuantity !== '' && !isNaN(newQuantity)) {
    window.location.href = `/SFIMS/includes/update-quantity.php?id=${itemId}&quantity=${newQuantity}`;
  }
}

// Auto-dismiss alerts after 5 seconds
window.addEventListener('DOMContentLoaded', function () {
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.animation = 'slideOut 0.3s ease forwards';
      setTimeout(() => alert.remove(), 300);
    }, 5000);
  });
});

const suppliesSelect = document.getElementById('suppliesSelect');

if (suppliesSelect) {
  suppliesSelect.addEventListener('change', function () {
    const category = this.value;

    if (category === '') {
      // Show all supplies
      window.location.href = '/SFIMS/admin/supply.php';
    } else {
      // Filter by category
      window.location.href = '/SFIMS/admin/supply.php?category=' + encodeURIComponent(category);
    }
  });
}

// Supply filter dropdown handler
document.addEventListener('DOMContentLoaded', function () {

  const suppliesSelect = document.getElementById('suppliesSelect');

  if (suppliesSelect) {
    console.log('✅ Select element found'); // Debug log

    suppliesSelect.addEventListener('change', function (e) {
      console.log('✅ Change event fired'); // Debug log
      console.log('Selected value:', this.value); // Debug log

      const category = this.value;
      const baseUrl = '/SFIMS/admin/supply.php';

      if (category === '' || category === null) {
        // Show all supplies
        window.location.href = baseUrl;
      } else {
        // Filter by category
        window.location.href = baseUrl + '?category=' + encodeURIComponent(category);
      }
    });

    // Test if select is clickable
    suppliesSelect.addEventListener('mousedown', function () {
      console.log('✅ Select clicked'); // Debug log
    });

  } else {
    console.error('❌ Select element NOT found!');
  }

});

document.getElementById('suppliesSelect')?.addEventListener('change', function () {
  window.location.href = this.value;
});


function addToCart(itemId, itemName) {
  if (confirm(`Add "${itemName}" to cart?`)) {
    const formData = new FormData();
    formData.append('action', 'add_to_cart');
    formData.append('item_id', itemId);
    formData.append('quantity', 1);

    fetch('/SFIMS/includes/cart-api.php', {
      method: 'POST',
      body: formData
    })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('✅ ' + data.message);
          updateCartBadge();
        } else {
          alert('❌ ' + data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('❌ Failed to add to cart');
      });
  }
}

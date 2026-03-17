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





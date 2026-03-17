<?php
// Make sure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log that we're loading the page
error_log("========== LOADING CHECKOUT PAGE ==========");

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /SFIMS/phpfile/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Include required files ONCE at the top
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-checkout.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/co-class.php';

try {
    // Instantiate the class
    $requestModel = new Request();
    
    // Get cart items for this user
    $items = $requestModel->getCartItems($user_id);
    error_log("Total cart items fetched: " . count($items));
    
    if (count($items) > 0) {
        error_log("First item: " . print_r($items[0], true));
    } else {
        error_log("No items in cart for user: " . $user_id);
    }
    
} catch (Exception $e) {
    error_log("Error loading cart items: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    $items = [];
}



error_log("Final cart item count: " . count($items));
error_log("=============================================");
?>
<?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
  <div class="alert success">
    ✅ Item successfully added!
  </div>
<?php endif; ?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Supply</title>
  <link rel="stylesheet" href="/SFIMS/dean/dean-css/dean-side.css">
  <link rel="stylesheet" href="/SFIMS/dean/dean-css/dean-nav.css">
  <link rel="stylesheet" href="/SFIMS/checkout/checkout-css/to-received-d.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet"/>
</head>
<body>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/dean/dean-nav.php"); ?>
<div class="layout">


<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/dean/dean-side.php"); ?>
<div class="content">
    <div class="main-layout">
        

<div class="co-menu">
  <a href="/SFIMS/checkout/checkout-dean.php" 
     data-page="checkout"
     class="<?= ($current_section == 'checkout') ? 'active' : '' ?>">
    Checkout
  </a>
  <a href="/SFIMS/checkout/to-receive-d.php" 
     data-page="receive"
     class="<?= ($current_section == 'receive') ? 'active' : '' ?>">
    To Receive
  </a>
  <a href="/SFIMS/dean/dean-pages/dean-rep.php" 
     data-page="return"
     class="<?= ($current_section == 'return') ? 'active' : '' ?>">
    Return
  </a>
</div>
        
     
    <div class="cart-scroll">
        <!-- Cart Table -->
        <table border="1" cellpadding="10" cellspacing="0" class="checkout-table">
            <thead class="co-head">
                <tr class="row">
                    <th class="thead">Image</th>
                    <th class="thead">Item Name</th>
                    <th class="thead">Type</th>
                    <th class="thead">Quantity</th> 
                    <th class="thead">Actions</th>
                </tr>
            </thead>
            <tbody class="t-body">
                <?php if (!empty($items)): ?>
                    <?php foreach ($items as $item): ?>
                        <tr data-cart-id="<?= $item['cart_id'] ?>">
                            <td>
                                <?php if (!empty($item['item_image'])): ?>
                                    <img src="/SFIMS/uploads/items/<?= htmlspecialchars($item['item_image']) ?>" 
                                         alt="<?= htmlspecialchars($item['item_name']) ?>" 
                                         class="item-thumbnail"
                                         onclick="viewImage('/SFIMS/uploads/items/<?= htmlspecialchars($item['item_image']) ?>')">
                                <?php else: ?>
                                    <span class="no-image">No Image</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($item['item_name']) ?></td>
                            <td><?= htmlspecialchars($item['item_type']) ?></td>
                            <td>
                                <div class="quantity-controls">
                                    <button class="qty-btn" onclick="updateQuantity(<?= $item['cart_id'] ?>, <?= $item['quantity'] - 1 ?>)">-</button>
                                    <span class="qty-display"><?= (int)$item['quantity'] ?></span>
                                    <button class="qty-btn" onclick="updateQuantity(<?= $item['cart_id'] ?>, <?= $item['quantity'] + 1 ?>)">+</button>
                                </div>
                            </td>
                            <td>

                                <button class="request-bton"
                                  onclick="requestSingleItem(
                                      <?= $item['cart_id'] ?>,
                                      '<?= htmlspecialchars($item['item_name'], ENT_QUOTES) ?>'
                                  )">
                                  ✓ Request
                                </button>

                                    <button class="remove-btn" onclick="removeFromCart(<?= $item['cart_id'] ?>, '<?= htmlspecialchars($item['item_name'], ENT_QUOTES) ?>')">
                                        🗑️ Remove
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align:center; padding: 40px;">
                            <p style="font-size: 18px; color: #666;">🛒 Your cart is empty</p>
                            <p style="color: #999;">Browse supplies and add items to your cart</p>
                            <a href="/SFIMS/supplies/emp-sup.php" class="browse-btn">Browse Supplies</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
        <!-- Cart Footer with Submit All Button -->
        <?php if (!empty($items)): ?>
            <div class="cart-footer-actions">
                <div class="cart-summary">
                    <p>Total Items: <strong><?= count($items) ?></strong></p>
                    <p>Total Quantity: <strong><?= array_sum(array_column($items, 'quantity')) ?></strong></p>
                </div>
                <div class="footer-buttons">
                    <button class="clear-all-btn" onclick="clearAllCart()">Clear All</button>
                    <button class="submit-all-btn" onclick="checkoutAllItems()">Submit Requests</button>
                </div>
            </div>
        <?php endif; ?>

    </div>
</div>


</div>

<script src="/SFIMS/supplies/supply-js/emp-supp.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/SFIMS/supplies/supply.js"></script>
  <script src="/SFIMS/checkout/checkout-js/checkout.js"></script>

</body>

</html>

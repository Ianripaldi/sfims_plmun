<?php
// Make sure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /SFIMS/phpfile/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Include required files
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-orders.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/cancelled-class.php';

try {
    // Instantiate the class
    $deptOrders = new DeptOrders();
    
    // Get APPROVED orders (changed from pending)
    $orders = $deptOrders->getCancelledOrder();
    error_log("Total approved order items fetched: " . count($orders));
    
    // Debug: Print the orders
    if (!empty($orders)) {
        error_log("First order: " . print_r($orders[0], true));
    }
    
} catch (Exception $e) {
    error_log("Error loading orders: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    $orders = [];
}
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
  <link rel="stylesheet" href="/SFIMS/emp.cssfile/emp-nav.css">
  <link rel="stylesheet" href="/SFIMS/emp.cssfile/emp-side.css">
  <link rel="stylesheet" href="/SFIMS/checkout/checkout-css/to-ship.css">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css" rel="stylesheet"/>
</head>
<body>

<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/employee/emp-nav.php"); ?>

<div class="layout">
  <?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/employee/emp-side.php"); ?>

<div class="content">
    <div class="main-layout">
        
    <div class="co-menu">
  <a href="/SFIMS/checkout/checkout-emp.php" 
     data-page="checkout"
     class="<?= ($current_section == 'checkout') ? 'active' : '' ?>">
    Checkout
  </a>
  <a href="/SFIMS/checkout/to-receive.php" 
     data-page="receive"
     class="<?= ($current_section == 'receive') ? 'active' : '' ?>">
    To Receive
  </a>
  <a href="/SFIMS/checkout/to-ship.php" 
     data-page="approve"
     class="<?= ($current_section == 'approve') ? 'active' : '' ?>">
    To Approve
  </a>
  <a href="/SFIMS/checkout/cancelled-emp.php" 
     data-page="return"
     class="<?= ($current_section == 'return') ? 'active' : '' ?>">
    Cancelled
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
                    <th class="thead">Status</th>
                    <th class="thead">Actions</th>
                </tr>
            </thead>
            <tbody class="t-body">
                <?php if (!empty($orders)): ?>
                  <?php foreach ($orders as $order): ?>
                    <tr data-order-id="<?= $order['req_id'] ?>">
                    <td>
                                <?php if (!empty($order['item_image'])): ?>
                                    <img src="/SFIMS/uploads/items/<?= htmlspecialchars($order['item_image']) ?>" 
                                         alt="<?= htmlspecialchars($order['item_name']) ?>" 
                                         class="item-thumbnail"
                                         onclick="viewImage('/SFIMS/uploads/items/<?= htmlspecialchars($order['item_image']) ?>')">
                                <?php else: ?>
                                    <span class="no-image">No Image</span>
                                <?php endif; ?>
                            </td>
                      <td><?= htmlspecialchars($order['item_name']) ?></td>
                      <td>
                        <span class="badge badge-<?= strtolower($order['item_type']) ?>">
                          <?= htmlspecialchars($order['item_type']) ?>
                        </span>
                      </td>
                      <td><strong><?= (int)$order['total_qty'] ?></strong></td>
                      <td><?= htmlspecialchars($order['status']) ?></td>
                     <td class="action-bx">
                                    <div class="action-td">
                          <button 
                            class="remove-btn" 
                            onclick="denyRequest(<?= $order['order_id'] ?>, '<?= htmlspecialchars($order['item_name'], ENT_QUOTES) ?>')">
                           Remove
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="8" style="text-align:center; padding: 40px;">
                      <div class="empty-state">
                        <i class="ri-inbox-line"></i>
                        <h4>No Pending Requests</h4>
                        <p>All requests have been processed</p>
                      </div>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
    </div>

<script src="/SFIMS/supplies/supply-js/emp-supp.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/SFIMS/supplies/supply.js"></script>
  <script src="/SFIMS/checkout/checkout-js/checkout.js"></script>

</body>

</html>


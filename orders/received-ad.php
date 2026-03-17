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
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/received-class.php';

try {
    // Instantiate the class
    $deptOrders = new DeptOrders();
    
    // Get APPROVED orders (changed from pending)
    $orders = $deptOrders->getDeliveredOrders();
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

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administration</title>
  <link rel="stylesheet" href="/SFIMS/admin/admin-css/admin-sidebar.css">
  <link rel="stylesheet" href="/SFIMS/admin/admin-css/admin-nav.css">
  <link rel="stylesheet" href="/SFIMS/orders/order-css/order-admin.css">
</head>

<body>


<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/admin/header-admin.php"); ?>
<div class="layout">


<?php include($_SERVER['DOCUMENT_ROOT'] . "/SFIMS/admin/admin-sidebar.php"); ?>

<div class="content">
  <div class="main-layout">

  <div class="co-menu">
  <a href="/SFIMS/admin/admin-pages/orderSummary.php" 
     data-page="receive"
     class="<?= ($current_section == 'receive') ? 'active' : '' ?>">
    To Deliver
  </a>
  <a href="/SFIMS/orders/received-ad.php" 
     data-page="approve"
     class="<?= ($current_section == 'approve') ? 'active' : '' ?>">
    Received
  </a>
  <a href="/SFIMS/orders/shipped-ad.php" 
     data-page="approve"
     class="<?= ($current_section == 'approve') ? 'active' : '' ?>">
    Shipped
  </a>
  <a href="/SFIMS/orders/cancelled-ad.php" 
     data-page="return"
     class="<?= ($current_section == 'return') ? 'active' : '' ?>">
    Cancelled
  </a>
</div>

    <div class="row mt-4">
      <div class="col-12">
        <div class="summary-card">

          <div class="table-responsive">
            <table class="summary-table">
              <thead>
                <tr>
                  <th>Requestor</th>
                  <th>Email</th>
                  <th>Program</th>
                  <th>Item Name</th>
                  <th>Item Type</th>
                  <th>Quantity</th>
                  <th>Date</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody class="t-body">
                <?php if (!empty($orders)): ?>
                  <?php foreach ($orders as $order): ?>
                    <tr data-order-id="<?= $order['order_id'] ?>">
                      <td><?= htmlspecialchars($order['first_name'] . ' ' . $order['last_name']) ?></td>
                      <td><?= htmlspecialchars($order['email']) ?></td>
                      <td><?= htmlspecialchars($order['program']) ?></td>
                      <td><?= htmlspecialchars($order['item_name']) ?></td>
                      <td>
                        <span class="badge badge-<?= strtolower($order['item_type']) ?>">
                          <?= htmlspecialchars($order['item_type']) ?>
                        </span>
                      </td>
                      <td><strong><?= (int)$order['total_qty'] ?></strong></td>
                      <td><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
                      <td><?= htmlspecialchars($order['status']) ?></td>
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


      </div>
    </div>

    </div>
    </div>

  </div>
</div>

<script src="/SFIMS/dean/dean-js/request.js"></script>

</div>
<script src="/SFIMS/supplies/supply-js/emp-supp.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/SFIMS/supplies/supply.js"></script>
  <script src="/SFIMS/orders/order-js/order-dean.js"></script>
  <script src="/SFIMS/checkout/checkout-js/checkout.js"></script>


</body>
</html>
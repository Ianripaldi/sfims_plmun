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
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/order-class.php';

try {
    // Instantiate the class
    $deptOrders = new DeptOrders();
    
    // Get APPROVED orders (changed from pending)
    $orders = $deptOrders->getApprovedOrders();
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
                  <th>Order ID</th>
                  <th>Email</th>
                  <th>Department</th>
                  <th>Item Name</th>
                  <th>Item Type</th>
                  <th>Quantity</th>
                  <th>Order Date</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody class="t-body">
                <?php if (!empty($orders)): ?>
                  <?php foreach ($orders as $order): ?>
                    <tr data-order-id="<?= $order['order_id'] ?>">
                      <td><strong>#<?= $order['order_id'] ?></strong></td>
                      <td><?= htmlspecialchars($order['email'] ?? 'N/A') ?></td>
                      <td><?= htmlspecialchars($order['department'] ?? 'N/A') ?></td>
                      <td>
                        <div class="item-info">
                          <strong><?= htmlspecialchars($order['item_name'] ?? 'N/A') ?></strong>
                        </div>
                      </td>
                      <td>
                        <span class="badge badge-<?= strtolower($order['item_type'] ?? 'supply') ?>">
                          <?= htmlspecialchars($order['item_type'] ?? 'N/A') ?>
                        </span>
                      </td>
                      <td>
                        <span class="quantity-badge"><?= (int)($order['total_qty'] ?? 0) ?></span>
                      </td>
                      <td>
                        <span class="date-text"><?= date('M d, Y', strtotime($order['order_date'])) ?></span>
                        <small class="time-text"><?= date('h:i A', strtotime($order['order_date'])) ?></small>
                      </td>
                      <td>
                        <span class="badge badge-approved">
                          <?= htmlspecialchars($order['status']) ?>
                        </span>
                      </td>
                      <td>
                        <div class="action-buttons">
                          <button 
                            class="deliver-btn" 
                            onclick="markAsDelivered(<?= $order['order_id'] ?>, '<?= htmlspecialchars($order['item_name'] ?? '', ENT_QUOTES) ?>')">
                            <i class="ri-truck-line"></i> 📦 Ship Item
                          </button>
                          <button 
                            class="cancel-btn" 
                            onclick="cancelOrder(<?= $order['order_id'] ?>, '<?= htmlspecialchars($order['item_name'] ?? '', ENT_QUOTES) ?>')">
                            <i class="ri-close-line"></i> ❌ Cancel
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="9" style="text-align:center; padding: 40px;">
                      <div class="empty-state">
                        <i class="ri-inbox-line"></i>
                        <h4>No Approved Orders</h4>
                        <p>There are no approved orders at this time</p>
                      </div>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Footer Actions -->
        <?php if (!empty($orders)): ?>
          <div class="request-footer-actions">
            <div class="req-summary">
              <div class="summary-item">
                <span class="summary-label">Total Approved:</span>
                <span class="summary-value"><?= count($orders) ?></span>
              </div>
              <div class="summary-item">
                <span class="summary-label">Total Quantity:</span>
                <span class="summary-value"><?= array_sum(array_column($orders, 'total_qty')) ?></span>
              </div>
            </div>
            <div class="footer-buttons">
              <button class="deliver-all-btn" onclick="deliverAllOrders()">
                <i class="ri-truck-line"></i> 📦 Mark All as Shipped
              </button>
            </div>
          </div>
        <?php endif; ?>

      </div>
    </div>

  </div>
</div>

<script src="/SFIMS/admin/admin-js/order.js"></script>
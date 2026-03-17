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
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-request.php';
include_once $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/req-class.php';

try {
    // Instantiate the class
    $deptRequest = new DeptRequest();
    
    // Get all pending requests
    $requests = $deptRequest->getPendingRequests();
    error_log("Total request items fetched: " . count($requests));
    
} catch (Exception $e) {
    error_log("Error loading requests: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    $requests = [];
}
?>

<div class="content">
  <div class="main-layout">

  <div class="co-menu">
  <a href="/SFIMS/dean/dean-pages/order-sum.php" 
     data-page="receive"
     class="<?= ($current_section == 'receive') ? 'active' : '' ?>">
    To Approve
  </a>
  <a href="/SFIMS/orders/recieved.php" 
     data-page="approve"
     class="<?= ($current_section == 'approve') ? 'active' : '' ?>">
    Received
  </a>
  <a href="/SFIMS/orders/to-ship-d.php" 
     data-page="approve"
     class="<?= ($current_section == 'approve') ? 'active' : '' ?>">
    To Shipped
  </a>
  <a href="/SFIMS/orders/cancelled.php" 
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
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody class="t-body">
                <?php if (!empty($requests)): ?>
                  <?php foreach ($requests as $req): ?>
                    <tr data-req-id="<?= $req['req_id'] ?>">
                      <td><?= htmlspecialchars($req['first_name'] . ' ' . $req['last_name']) ?></td>
                      <td><?= htmlspecialchars($req['email']) ?></td>
                      <td><?= htmlspecialchars($req['program']) ?></td>
                      <td><?= htmlspecialchars($req['item_name']) ?></td>
                      <td>
                        <span class="badge badge-<?= strtolower($req['item_type']) ?>">
                          <?= htmlspecialchars($req['item_type']) ?>
                        </span>
                      </td>
                      <td><strong><?= (int)$req['quantity'] ?></strong></td>
                      <td><?= date('M d, Y', strtotime($req['req_date'])) ?></td>
                      <td>
                        <div class="action-buttons">
                          <button 
                            class="approve-btn" 
                            onclick="approveSingleRequest(<?= $req['req_id'] ?>, '<?= htmlspecialchars($req['item_name'], ENT_QUOTES) ?>')">
                            ✓ Approve
                          </button>
                          <button 
                            class="deny-btn" 
                            onclick="denyRequest(<?= $req['req_id'] ?>, '<?= htmlspecialchars($req['item_name'], ENT_QUOTES) ?>')">
                            ✗ Reject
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

        <!-- Footer Actions -->
        <?php if (!empty($requests)): ?>
          <div class="request-footer-actions">
            <div class="req-summary">
              <p>Total Pending: <strong><?= count($requests) ?></strong></p>
              <p>Total Quantity: <strong><?= array_sum(array_column($requests, 'quantity')) ?></strong></p>
            </div>
            <div class="footer-buttons">
              <button class="approve-all-btn" onclick="approveAllRequests()">
                ✓ Approve All
              </button>
            </div>
          </div>
        <?php endif; ?>

      </div>
    </div>

  </div>
</div>

<script src="/SFIMS/dean/dean-js/request.js"></script>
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

// Include database connection
include $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/dbh-account.php';
include $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/acc-class.php';

// Instantiate account manager
$accountManager = new AccountManager();

// Get filter from URL
$filter = $_GET['user_id'] ?? 'all';

// Fetch accounts based on filter
if ($filter === 'all') {
    $accounts = $accountManager->getAllProfessors();
} else {
    $accounts = $accountManager->getProfessorsByDepartment($filter);
}
?>

<div class="content">
    <div class="main-layout">

      <!-- ===== MAIN CONTENT ===== -->
      <main>
        
        <!-- Department Filter -->
        <div class="filter-section">
          <label class="menu-label">
            <img class="icon" src="/SFIMS/images/account.png" alt=""> Filter by Department
          </label>
          <select class="menu-select" onchange="location.href='?department='+this.value;">
            <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>-- All Departments --</option>
            
          </select>
        </div>

        <div class="accounts-container">
          
          <?php if (!empty($accounts)): ?>
            <?php foreach ($accounts as $account): ?>
              <div class="account-card">
                <div class="account-image">
                  <?php if (!empty($account['profile_pic'])): ?>
                    <img src="/SFIMS/uploads/profiles/<?= htmlspecialchars($account['profile_pic']) ?>" alt="Profile">
                  <?php else: ?>
                    <img src="/SFIMS/images/h5gnz1ji36o61.webp" alt="Default Profile">
                  <?php endif; ?>
                </div>

                <div class="account-content">
                  <div>Name: <strong><?= htmlspecialchars($account['first_name'] . ' ' . $account['last_name']) ?></strong></div>
                  <div>ID Number: <strong><?= htmlspecialchars($account['id_number']) ?></strong></div>
                  <div>Role: <strong><?= htmlspecialchars($account['acc_type']) ?></strong></div>
                  <div>Department: <strong><?= htmlspecialchars($account['department']) ?></strong></div>
                  <div>Program: <strong><?= htmlspecialchars($account['program']) ?></strong></div>
                  <div>Major: <strong><?= htmlspecialchars($account['major']) ?></strong></div>
                  <div>Email: <strong><?= htmlspecialchars($account['email']) ?></strong></div>
                  <div>Status: 
                    <strong class="status-<?= strtolower($account['status'] ?? 'Active') ?>">
                      <?= htmlspecialchars($account['status'] ?? 'Active') ?>
                    </strong>
                  </div>

                  <div class="account-actions">
                    <button class="view" onclick="viewAccount(<?= $account['user_id'] ?>)">View</button>
                    <button class="edit" onclick="editAccount(<?= $account['user_id'] ?>)">Edit</button>
                    <button class="deactivate" onclick="toggleStatus(<?= $account['user_id'] ?>, '<?= $account['status'] ?? 'Active' ?>')">
                      <?= ($account['status'] ?? 'Active') === 'Active' ? 'Deactivate' : 'Activate' ?>
                    </button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          
          <?php else: ?>
            <div class="empty-state">
              <i class="ri-account-circle-line"></i>
              <h3>No Accounts Found</h3>
              <p>There are no accounts in this department</p>
            </div>
          <?php endif; ?>

        </div>

      </main>

    </div>
  </div>


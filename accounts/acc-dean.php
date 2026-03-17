<?php
// Make sure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log that we're loading the page
error_log("========== LOADING SUPPLY.MAIN.PHP ==========");

// Include required files
include $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-supply.php';
include $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/supply.class.php';

try {
    // Instantiate the class
    $supplyModel = new AddItem();
    
    // Get all items
    $items = $supplyModel->getAllItems();
    
    // Debug logging
    error_log("Total items fetched: " . count($items));
    
    if (count($items) > 0) {
        error_log("First item: " . print_r($items[0], true));
    } else {
        error_log("No items returned from database");
    }
    
    // Optional: Filter by category or department from GET parameter
    if (isset($_GET['category']) && !empty($_GET['category'])) {
        $items = $supplyModel->getItemsByCategory($_GET['category']);
        error_log("Filtered by category: " . $_GET['category']);
    } elseif (isset($_GET['department']) && !empty($_GET['department'])) {
        $items = $supplyModel->getItemsByDepartment($_GET['department']);
        error_log("Filtered by department: " . $_GET['department']);
    }
    
} catch (Exception $e) {
    error_log("Error loading items: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    $items = [];
}

error_log("Final item count being passed to view: " . count($items));
error_log("=============================================");
?>

<div class="content">
    <div class="main-layout">

      <!-- ===== ALERT MESSAGES ===== -->
      <?php if (isset($_GET['success']) && $_GET['success'] === 'itemadded'): ?>
        <div class="alert alert-success">
          ✅ Item successfully added to inventory!
        </div>
      <?php endif; ?>

      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-error">
          ❌ 
          <?php 
            switch($_GET['error']) {
              case 'emptyinput': echo 'Please fill all required fields!'; break;
              case 'statementfailed': echo 'Database error occurred.'; break;
              case 'uploadfailed': echo 'Image upload failed.'; break;
              case 'invalidfile': echo 'Invalid file type. Only JPG, PNG, GIF, WEBP allowed.'; break;
              case 'filetoobig': echo 'File too large. Maximum 5MB allowed.'; break;
              case 'directoryfailed': echo 'Could not create upload directory.'; break;
              case 'invalidrequest': echo 'Invalid request.'; break;
              default: echo 'An error occurred. Please try again.';
            }
          ?>
        </div>
      <?php endif; ?>

      <!-- ===== MAIN CONTENT ===== -->
      <main>
      <label class="menu-label">
  <img class="icon" src="icons/account.png" alt=""> Accounts
</label>
<select class="menu-select" onchange="location.href=this.value;">
  <option value="">-- Select Account --</option>
  <option value="pages/admin.html">Administrator</option>
  <option value="pages/depthead.html">Department Head</option>
  <option value="pages/professors.html">Professors</option>
  <option value="pages/engineering.html">Engineering</option>
  <option value="pages/maintenance.html">Maintenance</option>
  <option value="pages/security.html">Security</option>
</select>
    
              <div class="return-content">

                 <div class="account-card">
    <div class="account-image">
      <img id="profile-preview" src="https://via.placeholder.com/100" alt="Profile Picture">
    </div>

    <div class="account-content">
      <div>Name: <strong>Maria Santos</strong></div>
      <div>ID Number: <strong>EMP-1024</strong></div>
      <div>Role: <strong>Inventory Staff</strong></div>
      <div>Department: <strong>Logistics</strong></div>
      <div>Email: <strong>maria.santos@example.com</strong></div>
      <div>Status: <strong>Active</strong></div>

      <div class="account-actions">
        <button class="view">View</button>
        <button class="edit">Edit</button>
        <button class="deactivate">Deactivate</button>
      </div>
    </div>
  </div>


              </div>



      </main>

    </div>
  </div>

</body>
</html>
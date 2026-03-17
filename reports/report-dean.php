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
include $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/db-handlers/db-report.php';
include $_SERVER['DOCUMENT_ROOT'] . '/SFIMS/classes/repo-class.php';



try {
    // Instantiate the class
    $reportModel = new AddReport();
    
    // Get all items
    $report = $reportModel->getAllReport();
    error_log("Total Report fetched: " . count($report));
    
    if (count($report) > 0) {
      error_log("First item: " . print_r($report[0], true));
  } else {
      error_log("No Report returned from database");
  }
  if (isset($_GET['category']) && $_GET['category'] !== 'All') {
    $report = $reportModel->getItemsByCategory($_GET['category']);
}
    
    // Optional: Filter by category or department from GET parameter
    if (isset($_GET['category']) && !empty($_GET['category'])) {
      $report = $reportModel->getReportByCategory($_GET['category']);
        error_log("Filtered by category: " . $_GET['category']);
    } elseif (isset($_GET['department']) && !empty($_GET['department'])) {
      $report = $reportModel->getReportByDepartment($_GET['department']);
        error_log("Filtered by department: " . $_GET['department']);
    }
    
} catch (Exception $e) {
    error_log("Error loading items: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    $report = [];
}

error_log("Final item count being passed to view: " . count($report));

error_log("=============================================");
?>

<div class="content">
    <div class="main-layout">

      <!-- ===== ALERT MESSAGES ===== -->
      <?php if (isset($_GET['success']) && $_GET['success'] === 'reportadded'): ?>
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
  <img class="icon" src="icons/report.png" alt=""> 
</label>


<div class="return-content">

<?php if (!empty($report)): ?>
  <?php foreach ($report as $report): ?>
    <div class="report-card">

      <div class="report-image">
        <?php if (!empty($report['report_image'])): ?>
          <img 
            src="/SFIMS/uploads/items/<?= htmlspecialchars($report['report_image']) ?>"
            alt="<?= htmlspecialchars($report['item_name']) ?>"
            class="report-img"
            onclick="viewImage('/SFIMS/uploads/items/<?= htmlspecialchars($report['report_image']) ?>')"
          >
        <?php else: ?>
          <div class="no-image">No Image</div>
        <?php endif; ?>
      </div>

      <div class="report-content">
        <div class="item_name">Item Name: <strong><?= htmlspecialchars($report['item_name']) ?></strong>
        </div>

        <div class="description"> Description: <strong><?= htmlspecialchars($report['description']) ?></strong>
        </div>

        <div>Quantity: <strong><?= (int)$report['quantity'] ?></strong></div>
        <div>Type: <strong><?= htmlspecialchars($report['item_type']) ?></strong></div>
        <div>Category: <strong><?= htmlspecialchars($report['category']) ?></strong></div>
        <div>Department: <strong><?= strtoupper(htmlspecialchars($report['department'])) ?></strong></div>
        <div>Reason: <strong><?= htmlspecialchars($report['reason']) ?></strong></div>
      </div>
      <div class="report-buttons">
            <button class="Resolve">Resolved</button>
            <button class="Delete">Delete</button>
          </div>
    </div>
  <?php endforeach; ?>
<?php else: ?>
  <p>No reports submitted.</p>
<?php endif; ?>

</div>



      </main>

    </div>
  </div>

  <!-- ADD ITEM BUTTON -->
  <div class="menu-item-activity">
    <button onclick="addReport()">➕ Add Report</button>
  </div>

  <!-- POPUP OVERLAY -->
  <div id="popupOverlay" class="popup-overlay"></div>

  <!-- POPUP MODAL -->
  <div id="orderPopup" class="popup-modal">
    <div class="popup-header">
      <h3>Add Report to Process</h3>
      <span class="close-btn" onclick="closePopup()">×</span>
    </div>

    <form action="/SFIMS/includes/report_inc.php" method="POST" class="popup-body" enctype="multipart/form-data">

      <!-- IMAGE SIDE -->
      <label class="image-upload-box">
        <span>Click to upload image</span>
        <img id="previewImage" style="display:none;">
        <input type="file" name="report_image" accept="image/*" onchange="previewItemImage(event)">
      </label>

      <!-- FORM SIDE -->
      <div class="form-fields">
        <label for="item_name">Item Name</label>
        <input type="text" id="item_name" name="item_name" placeholder="e.g., Whiteboard Marker" required>

        <label for="description">Description</label>
        <input type="text" id="description" name="description" placeholder="e.g., Black permanent marker" required>

        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity" min="1" placeholder="e.g., 50" required>

        <label for="category">Category</label>
        <select id="category" name="category" required>
          <option value="" disabled selected>-- Select Category --</option>
          <option value="Professors">Professors</option>
          <option value="Engineering">Engineering</option>
          <option value="Student">Student</option>
          <option value="IT Supply">IT Supply</option>
          <option value="Faculty">Faculty</option>
          <option value="Security">Security</option>
          <option value="Management">Management</option>
          <option value="Cleaning Materials">Cleaning Materials</option>
        </select>

        <label for="department">Department</label>
<select id="department" name="department" required>
  <option value="" disabled selected>-- Select Department --</option>
  <option value="CITCS">CITCS</option>  <!-- Changed to UPPERCASE -->
  <option value="CTE">CTE</option>
  <option value="CBA">CBA</option>
  <option value="CCJ">CCJ</option>
  <option value="COM">COM</option>
  <option value="IPPG">IPPG</option>
  <option value="CAS">CAS</option>
  <option value="Earning Units">Earning Units</option>
</select>

        <label for="item_type">Item Type</label>
        <select id="item_type" name="item_type" required>
          <option value="" disabled selected>-- Select Type --</option>
          <option value="Facility">Facility</option>
          <option value="Supply">Supply</option>
        </select>

        <label for="reason">Reason</label>
          <select id="reason" name="reason" required>
                <option value="" disabled selected>-- Select Reason --</option>
                <option value="Damage">Damage</option>
                <option value="Return">Return</option>
                <option value="Wrong Item">Wrong Item</option>
                <option value="Incorrect Quantity">Incorrect Quantity</option>
      </select>


        <input type="submit" name="submit" value="Add Report" class="submit">
      </div>
    </form>

  </div>

</div>


</body>
</html>
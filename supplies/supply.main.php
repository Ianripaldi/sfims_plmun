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
    if (isset($_GET['category']) && $_GET['category'] !== 'All') {
      $items = $supplyModel->getItemsByCategory($_GET['category']);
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

        <div class="supply-header">
          <label for="suppliesSelect">
            <span>Filter Supplies</span>
          </label>
          <select id="suppliesSelect" onchange="location = this.value;">
            <option value="/SFIMS/admin/supply.php?categoryw=All">-- All Supplies --</option>
            <option value="/SFIMS/admin/supply.php?category=Faculty">Faculty Supplies</option>
            <option value="/SFIMS/admin/supply.php?category=Professors">Professors Supplies</option>
            <option value="/SFIMS/admin/supply.php?category=Student">Student Supplies</option>
            <option value="/SFIMS/admin/supply.php?category=Security">Security Supplies</option>
            <option value="/SFIMS/admin/supply.php?category=Management">Management Supplies</option>
            <option value="/SFIMS/admin/supply.php?category=Cleaning Materials">Cleaning Materials</option>
            <option value="/SFIMS/admin/supply.php?category=Engineering">Engineering Equipment</option>
            <option value="/SFIMS/admin/supply.php?category=IT Supply">IT Supplies</option>
          </select>
        </div>

        <table border="1" cellpadding="10" cellspacing="0" class="supply-table">
          <thead>
            <tr>
              <th>Item ID</th>
              <th>Image</th>
              <th>Item Name</th>
              <th>Description</th>
              <th>Type</th>
              <th>Category</th>
              <th>Department</th>
              <th>Quantity</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($items)): ?>
              <?php foreach ($items as $item): ?>
                <tr>
                  <td>#<?= htmlspecialchars($item['item_id']) ?></td>
                  <td>
                    <?php if (!empty($item['item_image'])): ?>
                      <img  src="/SFIMS/uploads/items/<?= htmlspecialchars($item['item_image']) ?>" 
                           alt="<?= htmlspecialchars($item['item_name']) ?>" 
                           class="item-thumbnail"
                           onclick="viewImage('/SFIMS/uploads/items/<?= htmlspecialchars($item['item_image']) ?>')">
                    <?php else: ?>
                      <span class="no-image">No Image</span>
                    <?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($item['item_name']) ?></td>
                  <td><?= htmlspecialchars($item['description']) ?></td>
                  <td><?= htmlspecialchars($item['item_type']) ?></td>
                  <td><?= htmlspecialchars($item['category']) ?></td>
                  <td><?= strtoupper(htmlspecialchars($item['department'])) ?></td>
                  <td><strong><?= htmlspecialchars($item['quantity']) ?></strong></td>
                  <td>
                    <button class="request-btn" onclick="editQuantity(<?= $item['item_id'] ?>)">
                      Edit
                    </button>
                    <button class="cart-btn" onclick="confirmDelete(<?= $item['item_id'] ?>, '<?= htmlspecialchars($item['item_name'], ENT_QUOTES) ?>')">
                      Delete
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="9" style="text-align:center; padding: 40px;">
                  <p style="font-size: 18px; color: #666;">📦 No supplies found</p>
                  <p style="color: #999;">Click "Add Item" below to get started</p>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>

      </main>

    </div>
  </div>

  <!-- ADD ITEM BUTTON -->
  <div class="menu-item-activity">
    <button onclick="addItems()">➕ Add Item</button>
  </div>

  <!-- POPUP OVERLAY -->
  <div id="popupOverlay" class="popup-overlay"></div>

  <!-- POPUP MODAL -->
  <div id="orderPopup" class="popup-modal">
    <div class="popup-header">
      <h3>Add Item to Inventory</h3>
      <span class="close-btn" onclick="closePopup()">×</span>
    </div>

    <form action="/SFIMS/includes/supply.inc.php" method="POST" class="popup-body" enctype="multipart/form-data">

      <!-- IMAGE SIDE -->
      <label class="image-upload-box">
        <span>Click to upload image</span>
        <img id="previewImage" style="display:none;">
        <input type="file" name="item_image" accept="image/*" onchange="previewItemImage(event)">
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

        <input type="submit" name="submit" value="Add Item" class="submit">
      </div>
    </form>

  </div>

</div>
</body>
</html>
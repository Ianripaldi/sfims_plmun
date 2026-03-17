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

      <div class="supply-header">
                <label for="suppliesSelect">
                    <span>Filter Facility</span>
                  </label>
                  <select id="suppliesSelect" onchange="location = this.value;">
                          <option value="/SFIMS/admin/supply.php?">-- All Facility --</option>
                            <option value="/SFIMS/admin/supply.php?category=Professors">Laboratories</option>
                            <option value="/SFIMS/admin/supply.php?category=Student">Classrooms</option>
                            <option value="/SFIMS/admin/supply.php?category=Security">Cafeteria</option>
                            <option value="/SFIMS/admin/supply.php?category=Management">Storage Rooms</option>
                            <option value="/SFIMS/admin/supply.php?category=Cleaning Materials">Offices</option>
                            <option value="/SFIMS/admin/supply.php?category=Engineering">Faculties</option>
                            <option value="/SFIMS/admin/supply.php?category=IT Supply">Engineering</option>
                  </select>
                </div>


      <main>

  

        <div class="items">
          <div class="supply-image">
            <img src="/SFIMS/images/Hard-Copy-_-Copy-Paper-70gsm--Substance-20_1080x.jpg" alt="" class="image-supply"
              id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

        <div class="items">
          <div class="supply-image">
            <img src="/" alt="" class="image-supply" id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

        <div class="items">
          <div class="supply-image">
            <img src="/" alt="" class="image-supply" id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

        <div class="items">
          <div class="supply-image">
            <img src="/" alt="" class="image-supply" id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

        <div class="items">
          <div class="supply-image">
            <img src="/" alt="" class="image-supply" id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

        <div class="items">
          <div class="supply-image">
            <img src="/" alt="" class="image-supply" id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

        <div class="items">
          <div class="supply-image">
            <img src="/" alt="" class="image-supply" id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

        <div class="items">
          <div class="supply-image">
            <img src="/" alt="" class="image-supply" id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

        <div class="items">
          <div class="supply-image">
            <img src="/" alt="" class="image-supply" id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

        <div class="items">
          <div class="supply-image">
            <img src="/" alt="" class="image-supply" id="supply-image">
            <div class="item-details">
              <label for="supply-image" class="item-name">Description:</label>
              <label for="supply-image" class="category-item">Category:</label>
              <label for="supply-image" class="Location">Location:</label>
              <label for="supply-image" class="department">Department:</label>
            </div>
            <div class="item-btn">
              <button class="request-btn">Add Request</button>
              <button class="cart-btn">Add to Cart</button>
            </div>
          </div>
        </div>

      </div>
    </div>


      </main>



</body>
</html>
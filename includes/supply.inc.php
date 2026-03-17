<?php
session_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Only process if form is submitted
if (!isset($_POST["submit"])) {
    header("location: /SFIMS/admin/supply.php?error=invalidrequest");
    exit();
}

// Sanitize and grab data
$item_name = trim($_POST["item_name"] ?? '');
$description = trim($_POST["description"] ?? '');
$quantity = intval($_POST["quantity"] ?? 0);
$department = trim($_POST["department"] ?? '');
$category = trim($_POST["category"] ?? '');
$item_type = trim($_POST["item_type"] ?? '');

// Handle file upload WITH RESIZING AND DEBUGGING
$item_image = null;

if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] == UPLOAD_ERR_OK) {
    
    error_log("========== IMAGE UPLOAD START ==========");
    error_log("Original filename: " . $_FILES['item_image']['name']);
    error_log("Original size: " . $_FILES['item_image']['size'] . " bytes");
    error_log("File type: " . $_FILES['item_image']['type']);
    
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $_FILES['item_image']['type'];
    
    if (!in_array($file_type, $allowed_types)) {
        error_log("ERROR: Invalid file type");
        header("location: /SFIMS/admin/supply.php?error=invalidfile");
        exit();
    }
    
    // Check file size (5MB max)
    $max_size = 5 * 1024 * 1024;
    if ($_FILES['item_image']['size'] > $max_size) {
        error_log("ERROR: File too big");
        header("location: /SFIMS/admin/supply.php?error=filetoobig");
        exit();
    }
    
    // Create uploads directory if it doesn't exist
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/uploads/items/";
    error_log("Upload directory: $upload_dir");
    
    if (!is_dir($upload_dir)) {
        error_log("Creating upload directory...");
        if (!mkdir($upload_dir, 0755, true)) {
            error_log("ERROR: Failed to create directory");
            header("location: /SFIMS/admin/supply.php?error=directoryfailed");
            exit();
        }
        error_log("Directory created successfully");
    }
    
    // Generate unique filename
    $file_extension = strtolower(pathinfo($_FILES['item_image']['name'], PATHINFO_EXTENSION));
    $new_filename = uniqid('item_', true) . '_' . time() . '.' . $file_extension;
    $temp_path = $_FILES['item_image']['tmp_name'];
    $final_path = $upload_dir . $new_filename;
    
    error_log("Temp path: $temp_path");
    error_log("Final path: $final_path");
    error_log("New filename: $new_filename");
    
    // Check if image-resize.php exists
    $resizer_path = $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/includes/image-resize.php";
    error_log("Looking for resizer at: $resizer_path");
    
    if (!file_exists($resizer_path)) {
        error_log("ERROR: image-resize.php NOT FOUND at $resizer_path");
        error_log("Falling back to normal upload without resize");
        
        if (move_uploaded_file($temp_path, $final_path)) {
            $item_image = $new_filename;
            error_log("✅ Image uploaded WITHOUT resize: $new_filename");
        } else {
            error_log("ERROR: Failed to move uploaded file");
            header("location: /SFIMS/admin/supply.php?error=uploadfailed");
            exit();
        }
    } else {
        // Include image resizer
        error_log("✅ Found image-resize.php, including it");
        require_once $resizer_path;
        
        // Check if class exists
        if (!class_exists('ImageResizer')) {
            error_log("ERROR: ImageResizer class not found!");
            // Fallback to normal upload
            if (move_uploaded_file($temp_path, $final_path)) {
                $item_image = $new_filename;
                error_log("Image uploaded WITHOUT resize (class missing)");
            }
        } else {
            error_log("✅ ImageResizer class found");
            
            // Check if GD is loaded
            if (!extension_loaded('gd')) {
                error_log("ERROR: GD extension not loaded!");
                // Fallback to normal upload
                if (move_uploaded_file($temp_path, $final_path)) {
                    $item_image = $new_filename;
                    error_log("Image uploaded WITHOUT resize (GD missing)");
                }
            } else {
                error_log("✅ GD extension is loaded");
                
                // Get original image dimensions
                $image_info = getimagesize($temp_path);
                if ($image_info) {
                    error_log("Original dimensions: {$image_info[0]}x{$image_info[1]}");
                }
                
                // Resize image to 500x500 maintaining aspect ratio
                error_log("Attempting to resize to 500x500...");
                $resize_success = ImageResizer::resize($temp_path, $final_path, 100, 100, 85);
                
                if ($resize_success) {
                    $item_image = $new_filename;
                    
                    // Get new image dimensions
                    $new_info = getimagesize($final_path);
                    if ($new_info) {
                        error_log("✅ IMAGE RESIZED SUCCESSFULLY!");
                        error_log("New dimensions: {$new_info[0]}x{$new_info[1]}");
                        error_log("New file size: " . filesize($final_path) . " bytes");
                    }
                } else {
                    error_log("ERROR: Resize failed, trying normal upload");
                    
                    // If resize fails, fallback to original upload
                    if (move_uploaded_file($temp_path, $final_path)) {
                        $item_image = $new_filename;
                        error_log("Image uploaded WITHOUT resize (resize failed)");
                    } else {
                        error_log("ERROR: Image upload completely failed");
                        header("location: /SFIMS/admin/supply.php?error=uploadfailed");
                        exit();
                    }
                }
            }
        }
    }
    
    error_log("========== IMAGE UPLOAD END ==========");
    
} elseif (isset($_FILES['item_image']) && $_FILES['item_image']['error'] != UPLOAD_ERR_NO_FILE) {
    // Handle other upload errors
    error_log("Upload error code: " . $_FILES['item_image']['error']);
    $error_message = '';
    switch ($_FILES['item_image']['error']) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $error_message = 'filetoobig';
            break;
        case UPLOAD_ERR_PARTIAL:
            $error_message = 'partialupload';
            break;
        default:
            $error_message = 'uploadfailed';
    }
    header("location: /SFIMS/admin/supply.php?error=" . $error_message);
    exit();
}

// Include required files
include $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/db-handlers/db-supply.php";
include  $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/classes/supply.class.php";
include  $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/controller/supply.cont.php";

// Instantiate controller
$addItemController = new AddItemContr(
    $item_name, 
    $description, 
    $quantity, 
    $department, 
    $category, 
    $item_type, 
    $item_image
);

// Add item to database
$addItemController->addItem();

// Redirect with success message
header("location: /SFIMS/admin/supply.php?success=itemadded");
exit();



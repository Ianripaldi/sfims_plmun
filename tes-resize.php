<?php
// Check if GD is loaded
echo "<h2>1. GD Extension Check</h2>";
if (extension_loaded('gd')) {
    echo "✅ GD is loaded<br>";
} else {
    echo "❌ GD is NOT loaded - RESIZE WON'T WORK!<br>";
}

// Check if image-resize.php exists
echo "<h2>2. Image Resizer File Check</h2>";
$resizer_path = $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/includes/image-resize.php";
if (file_exists($resizer_path)) {
    echo "✅ image-resize.php exists at: $resizer_path<br>";
    require_once $resizer_path;
    
    if (class_exists('ImageResizer')) {
        echo "✅ ImageResizer class loaded<br>";
    } else {
        echo "❌ ImageResizer class NOT found<br>";
    }
} else {
    echo "❌ image-resize.php NOT FOUND at: $resizer_path<br>";
}

// Test with a sample image
echo "<h2>3. Upload and Test Resize</h2>";
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="test_image" accept="image/*" required>
    <button type="submit">Test Resize</button>
</form>

<?php
if (isset($_FILES['test_image']) && $_FILES['test_image']['error'] == 0) {
    
    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . "/SFIMS/uploads/test/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $temp_path = $_FILES['test_image']['tmp_name'];
    $filename = 'test_' . time() . '.jpg';
    $final_path = $upload_dir . $filename;
    
    echo "<h3>Original Image:</h3>";
    $original_info = getimagesize($temp_path);
    echo "Dimensions: {$original_info[0]}x{$original_info[1]}<br>";
    echo "Size: " . $_FILES['test_image']['size'] . " bytes<br>";
    
    if (class_exists('ImageResizer')) {
        $success = ImageResizer::resize($temp_path, $final_path, 100, 100, 85);
        
        if ($success) {
            echo "<h3>✅ RESIZE SUCCESSFUL!</h3>";
            $new_info = getimagesize($final_path);
            echo "New dimensions: {$new_info[0]}x{$new_info[1]}<br>";
            echo "New size: " . filesize($final_path) . " bytes<br>";
            echo "<img src='/SFIMS/uploads/test/$filename' style='max-width: 500px; border: 2px solid green;'>";
        } else {
            echo "<h3>❌ RESIZE FAILED</h3>";
        }
    } else {
        echo "<h3>❌ ImageResizer class not available</h3>";
    }
}
?>
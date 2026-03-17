<?php
if (extension_loaded('gd')) {
    echo "✅ GD Library is installed<br>";
    echo "<h3>Supported formats:</h3>";
    echo "JPEG: " . (function_exists('imagecreatefromjpeg') ? '✅' : '❌') . "<br>";
    echo "PNG: " . (function_exists('imagecreatefrompng') ? '✅' : '❌') . "<br>";
    echo "GIF: " . (function_exists('imagecreatefromgif') ? '✅' : '❌') . "<br>";
    echo "WEBP: " . (function_exists('imagecreatefromwebp') ? '✅' : '❌') . "<br>";
} else {
    echo "❌ GD Library is NOT installed<br>";
    echo "Enable it in php.ini: extension=gd";
}
?>
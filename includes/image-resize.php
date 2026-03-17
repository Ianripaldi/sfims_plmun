<?php

class ImageResizer {
    
    /**
     * Resize and save image
     * 
     * @param string $source_path - Original uploaded file path
     * @param string $destination_path - Where to save resized image
     * @param int $max_width - Maximum width (default 500px)
     * @param int $max_height - Maximum height (default 500px)
     * @param int $quality - JPEG quality 1-100 (default 85)
     * @return bool - Success or failure
     */
    public static function resize($source_path, $destination_path, $max_width = 500, $max_height = 500, $quality = 85) {
        
        try {
            // Get image info
            $image_info = getimagesize($source_path);
            
            if (!$image_info) {
                error_log("Failed to get image info for: $source_path");
                return false;
            }
            
            list($original_width, $original_height, $image_type) = $image_info;
            
            // Calculate new dimensions while maintaining aspect ratio
            $ratio = min($max_width / $original_width, $max_height / $original_height);
            
            // Don't upscale images
            if ($ratio > 1) {
                $ratio = 1;
            }
            
            $new_width = (int)($original_width * $ratio);
            $new_height = (int)($original_height * $ratio);
            
            // Create source image resource based on type
            switch ($image_type) {
                case IMAGETYPE_JPEG:
                    $source_image = imagecreatefromjpeg($source_path);
                    break;
                case IMAGETYPE_PNG:
                    $source_image = imagecreatefrompng($source_path);
                    break;
                case IMAGETYPE_GIF:
                    $source_image = imagecreatefromgif($source_path);
                    break;
                case IMAGETYPE_WEBP:
                    $source_image = imagecreatefromwebp($source_path);
                    break;
                default:
                    error_log("Unsupported image type: $image_type");
                    return false;
            }
            
            if (!$source_image) {
                error_log("Failed to create image resource");
                return false;
            }
            
            // Create new image with new dimensions
            $new_image = imagecreatetruecolor($new_width, $new_height);
            
            // Preserve transparency for PNG and GIF
            if ($image_type == IMAGETYPE_PNG || $image_type == IMAGETYPE_GIF) {
                imagealphablending($new_image, false);
                imagesavealpha($new_image, true);
                $transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
                imagefilledrectangle($new_image, 0, 0, $new_width, $new_height, $transparent);
            }
            
            // Resize image
            imagecopyresampled(
                $new_image, 
                $source_image, 
                0, 0, 0, 0, 
                $new_width, 
                $new_height, 
                $original_width, 
                $original_height
            );
            
            // Save resized image based on original type
            $result = false;
            switch ($image_type) {
                case IMAGETYPE_JPEG:
                    $result = imagejpeg($new_image, $destination_path, $quality);
                    break;
                case IMAGETYPE_PNG:
                    // PNG quality is 0-9 (0 = no compression, 9 = max compression)
                    $png_quality = (int)(9 - ($quality / 100 * 9));
                    $result = imagepng($new_image, $destination_path, $png_quality);
                    break;
                case IMAGETYPE_GIF:
                    $result = imagegif($new_image, $destination_path);
                    break;
                case IMAGETYPE_WEBP:
                    $result = imagewebp($new_image, $destination_path, $quality);
                    break;
            }
            
            // Free memory
            imagedestroy($source_image);
            imagedestroy($new_image);
            
            return $result;
            
        } catch (Exception $e) {
            error_log("Image resize error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Resize to exact square (crops if needed)
     * 
     * @param string $source_path
     * @param string $destination_path
     * @param int $size - Square size (default 500px)
     * @param int $quality - JPEG quality
     * @return bool
     */
    public static function resizeSquare($source_path, $destination_path, $size = 500, $quality = 85) {
        
        try {
            $image_info = getimagesize($source_path);
            if (!$image_info) return false;
            
            list($original_width, $original_height, $image_type) = $image_info;
            
            // Create source image
            switch ($image_type) {
                case IMAGETYPE_JPEG:
                    $source_image = imagecreatefromjpeg($source_path);
                    break;
                case IMAGETYPE_PNG:
                    $source_image = imagecreatefrompng($source_path);
                    break;
                case IMAGETYPE_GIF:
                    $source_image = imagecreatefromgif($source_path);
                    break;
                case IMAGETYPE_WEBP:
                    $source_image = imagecreatefromwebp($source_path);
                    break;
                default:
                    return false;
            }
            
            if (!$source_image) return false;
            
            // Determine crop dimensions (center crop)
            $crop_size = min($original_width, $original_height);
            $crop_x = (int)(($original_width - $crop_size) / 2);
            $crop_y = (int)(($original_height - $crop_size) / 2);
            
            // Create square image
            $new_image = imagecreatetruecolor($size, $size);
            
            // Preserve transparency
            if ($image_type == IMAGETYPE_PNG || $image_type == IMAGETYPE_GIF) {
                imagealphablending($new_image, false);
                imagesavealpha($new_image, true);
                $transparent = imagecolorallocatealpha($new_image, 255, 255, 255, 127);
                imagefilledrectangle($new_image, 0, 0, $size, $size, $transparent);
            }
            
            // Resize and crop to square
            imagecopyresampled(
                $new_image,
                $source_image,
                0, 0,
                $crop_x, $crop_y,
                $size, $size,
                $crop_size, $crop_size
            );
            
            // Save image
            $result = false;
            switch ($image_type) {
                case IMAGETYPE_JPEG:
                    $result = imagejpeg($new_image, $destination_path, $quality);
                    break;
                case IMAGETYPE_PNG:
                    $png_quality = (int)(9 - ($quality / 100 * 9));
                    $result = imagepng($new_image, $destination_path, $png_quality);
                    break;
                case IMAGETYPE_GIF:
                    $result = imagegif($new_image, $destination_path);
                    break;
                case IMAGETYPE_WEBP:
                    $result = imagewebp($new_image, $destination_path, $quality);
                    break;
            }
            
            imagedestroy($source_image);
            imagedestroy($new_image);
            
            return $result;
            
        } catch (Exception $e) {
            error_log("Square resize error: " . $e->getMessage());
            return false;
        }
    }
}
?>
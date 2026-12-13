<?php
/**
 * Image Processor - image processing helpers
 * Uses PHP GD to create thumbnails and manipulate images
 */

/**
 * Creates a thumbnail of an image, keeping its aspect ratio
 * @param string $source_file Path of the original image
 * @param string $target_dir Target directory
 * @param int $width Thumbnail width
 * @param int $height Thumbnail height
 * @return string|false Relative path of the thumbnail, or false on error
 */
function createThumbnail($source_file, $target_dir, $width, $height) {
    try {
        // The file must exist
        if (!file_exists($source_file)) {
            throw new Exception('Source file does not exist');
        }
        
        // Create the target directory if needed
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        // Read the image information
        $image_info = getimagesize($source_file);
        if ($image_info === false) {
            throw new Exception('Could not read the image');
        }
        
        list($orig_width, $orig_height, $image_type) = $image_info;
        
        // Create the image resource for its type
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                $source_image = imagecreatefromjpeg($source_file);
                break;
            case IMAGETYPE_PNG:
                $source_image = imagecreatefrompng($source_file);
                break;
            case IMAGETYPE_GIF:
                $source_image = imagecreatefromgif($source_file);
                break;
            default:
                throw new Exception('Unsupported image type');
        }
        
        if (!$source_image) {
            throw new Exception('Could not create the image resource');
        }
        
        // Compute the size, keeping the aspect ratio
        $aspect_ratio = $orig_width / $orig_height;
        $thumb_aspect = $width / $height;
        
        if ($aspect_ratio > $thumb_aspect) {
            // The image is wider
            $new_width = $width;
            $new_height = $width / $aspect_ratio;
        } else {
            // The image is taller
            $new_height = $height;
            $new_width = $height * $aspect_ratio;
        }
        
        // Create the thumbnail canvas
        $thumbnail = imagecreatetruecolor($width, $height);
        
        // Keep transparency for PNG and GIF
        if ($image_type == IMAGETYPE_PNG || $image_type == IMAGETYPE_GIF) {
            imagealphablending($thumbnail, false);
            imagesavealpha($thumbnail, true);
            $transparent = imagecolorallocatealpha($thumbnail, 0, 0, 0, 127);
            imagefill($thumbnail, 0, 0, $transparent);
        } else {
            // White background for JPEG
            $white = imagecolorallocate($thumbnail, 255, 255, 255);
            imagefill($thumbnail, 0, 0, $white);
        }
        
        // Center the image in the thumbnail
        // (GD expects integers: implicit float conversion is deprecated since PHP 8.1)
        $new_width = (int)round($new_width);
        $new_height = (int)round($new_height);
        $x = intdiv($width - $new_width, 2);
        $y = intdiv($height - $new_height, 2);
        
        // Resize and copy
        imagecopyresampled(
            $thumbnail,
            $source_image,
            $x, $y,
            0, 0,
            $new_width, $new_height,
            $orig_width, $orig_height
        );
        
        // Build the file name
        $filename = 'thumb_' . basename($source_file);
        $target_file = $target_dir . '/' . $filename;
        
        // Save the thumbnail
        $success = false;
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                $success = imagejpeg($thumbnail, $target_file, 85);
                break;
            case IMAGETYPE_PNG:
                $success = imagepng($thumbnail, $target_file, 8);
                break;
            case IMAGETYPE_GIF:
                $success = imagegif($thumbnail, $target_file);
                break;
        }
        
        // Free memory
        imagedestroy($source_image);
        imagedestroy($thumbnail);
        
        if (!$success) {
            throw new Exception('Could not save the thumbnail');
        }
        
        // Return the relative path
        return 'thumbnails/' . $filename;
        
    } catch (Exception $e) {
        error_log('createThumbnail error: ' . $e->getMessage());
        return false;
    }
}

/**
 * Handles an uploaded image file
 * @param array $file Entry from $_FILES
 * @param string $target_dir Target directory
 * @return array ['success' => bool, 'filename' => string, 'error' => string]
 */
function handleFileUpload($file, $target_dir) {
    try {
        // Create the directory if needed
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0755, true);
        }
        
        // Create the thumbnails subdirectory
        if (!is_dir($target_dir . '/thumbnails')) {
            mkdir($target_dir . '/thumbnails', 0755, true);
        }
        
        // Generate a safe file name
        $filename = generateSafeFilename($file['tmp_name']);
        $target_file = $target_dir . '/' . $filename;
        
        // Move the file
        if (!move_uploaded_file($file['tmp_name'], $target_file)) {
            throw new Exception('Could not move the file to its destination');
        }
        
        // Set permissions
        chmod($target_file, 0644);
        
        return [
            'success' => true,
            'filename' => $filename,
            'error' => ''
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'filename' => '',
            'error' => $e->getMessage()
        ];
    }
}

/**
 * Resizes an image to a given size
 * @param string $source_file Path of the original image
 * @param string $target_file Target path
 * @param int $width Target width
 * @param int $height Target height
 * @param bool $crop Whether to crop the image
 * @return bool
 */
function resizeImage($source_file, $target_file, $width, $height, $crop = false) {
    try {
        // Read the image information
        $image_info = getimagesize($source_file);
        if ($image_info === false) {
            return false;
        }
        
        list($orig_width, $orig_height, $image_type) = $image_info;
        
        // Create the image resource
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                $source_image = imagecreatefromjpeg($source_file);
                break;
            case IMAGETYPE_PNG:
                $source_image = imagecreatefrompng($source_file);
                break;
            case IMAGETYPE_GIF:
                $source_image = imagecreatefromgif($source_file);
                break;
            default:
                return false;
        }
        
        if (!$source_image) {
            return false;
        }
        
        // Compute the size
        if ($crop) {
            $aspect_ratio = $orig_width / $orig_height;
            $target_aspect = $width / $height;
            
            if ($aspect_ratio > $target_aspect) {
                $new_width = $orig_height * $target_aspect;
                $new_height = $orig_height;
                $x = ($orig_width - $new_width) / 2;
                $y = 0;
            } else {
                $new_width = $orig_width;
                $new_height = $orig_width / $target_aspect;
                $x = 0;
                $y = ($orig_height - $new_height) / 2;
            }
            
            $resized = imagecreatetruecolor($width, $height);
            imagecopyresampled($resized, $source_image, 0, 0, (int)$x, (int)$y, $width, $height, (int)$new_width, (int)$new_height);
        } else {
            // No crop: keep the aspect ratio
            $aspect_ratio = $orig_width / $orig_height;
            
            if ($width / $height > $aspect_ratio) {
                $width = (int)round($height * $aspect_ratio);
            } else {
                $height = (int)round($width / $aspect_ratio);
            }
            
            $resized = imagecreatetruecolor($width, $height);
            imagecopyresampled($resized, $source_image, 0, 0, 0, 0, $width, $height, $orig_width, $orig_height);
        }
        
        // Save the resized image
        $success = false;
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                $success = imagejpeg($resized, $target_file, 90);
                break;
            case IMAGETYPE_PNG:
                $success = imagepng($resized, $target_file, 8);
                break;
            case IMAGETYPE_GIF:
                $success = imagegif($resized, $target_file);
                break;
        }
        
        // Free memory
        imagedestroy($source_image);
        imagedestroy($resized);
        
        return $success;
        
    } catch (Exception $e) {
        error_log('resizeImage error: ' . $e->getMessage());
        return false;
    }
}

/**
 * Optimizes a JPEG image by lowering its quality
 * @param string $source_file Image path
 * @param int $quality Quality (0-100)
 * @return bool
 */
function optimizeJpeg($source_file, $quality = 85) {
    $image_info = getimagesize($source_file);
    
    if ($image_info[2] !== IMAGETYPE_JPEG) {
        return false;
    }
    
    $image = imagecreatefromjpeg($source_file);
    if (!$image) {
        return false;
    }
    
    $result = imagejpeg($image, $source_file, $quality);
    imagedestroy($image);
    
    return $result;
}

/**
 * Deletes an image file and its thumbnail
 * @param string $filename File name
 * @param string $directory Directory that holds the file
 * @return bool
 */
function deleteImageFiles($filename, $directory) {
    $success = true;
    
    // Delete the original file
    $original_path = $directory . '/' . $filename;
    if (file_exists($original_path)) {
        $success = $success && unlink($original_path);
    }
    
    // Delete the thumbnail
    $thumbnail_path = $directory . '/thumbnails/thumb_' . $filename;
    if (file_exists($thumbnail_path)) {
        $success = $success && unlink($thumbnail_path);
    }
    
    return $success;
}

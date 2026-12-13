<?php
/**
 * Validation Service - validation helpers
 * Validates image files (size, format...), usernames, passwords and more
 */

/**
 * Validates an image file
 * @param array $file Entry from $_FILES
 * @return array ['valid' => bool, 'error' => string]
 */
function validateImageFile($file) {
    $result = ['valid' => true, 'error' => ''];
    
    // A file must have been received
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['valid' => false, 'error' => 'No file was received'];
    }
    
    // Check upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'Upload error: code ' . $file['error']];
    }
    
    // Maximum size: 5MB
    $max_size = 5 * 1024 * 1024; // 5MB in bytes
    if ($file['size'] > $max_size) {
        return ['valid' => false, 'error' => 'The file is too large (5MB max)'];
    }
    
    // It must be a real image
    $image_info = @getimagesize($file['tmp_name']);
    if ($image_info === false) {
        return ['valid' => false, 'error' => 'The file is not a valid image'];
    }
    
    // Allowed formats
    $allowed_types = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF];
    if (!in_array($image_info[2], $allowed_types)) {
        return ['valid' => false, 'error' => 'Format not allowed. Only JPG, PNG and GIF'];
    }
    
    // Check the MIME type
    $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed_mimes)) {
        return ['valid' => false, 'error' => 'MIME type not allowed'];
    }
    
    // Minimum dimensions
    $min_width = 100;
    $min_height = 100;
    if ($image_info[0] < $min_width || $image_info[1] < $min_height) {
        return ['valid' => false, 'error' => "The image must be at least {$min_width}x{$min_height} pixels"];
    }
    
    // Maximum dimensions
    $max_width = 4000;
    $max_height = 4000;
    if ($image_info[0] > $max_width || $image_info[1] > $max_height) {
        return ['valid' => false, 'error' => "The image must not exceed {$max_width}x{$max_height} pixels"];
    }
    
    return $result;
}

/**
 * Validates a username
 * @param string $login Username
 * @return array ['valid' => bool, 'error' => string]
 */
function validateLogin($login) {
    if (empty($login)) {
        return ['valid' => false, 'error' => 'The username is required'];
    }
    
    if (strlen($login) < 3) {
        return ['valid' => false, 'error' => 'The username must be at least 3 characters long'];
    }
    
    if (strlen($login) > 20) {
        return ['valid' => false, 'error' => 'The username must not exceed 20 characters'];
    }
    
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $login)) {
        return ['valid' => false, 'error' => 'The username can only contain letters, numbers and underscores'];
    }
    
    return ['valid' => true, 'error' => ''];
}

/**
 * Validates a password
 * @param string $password Password
 * @return array ['valid' => bool, 'error' => string]
 */
function validatePassword($password) {
    if (empty($password)) {
        return ['valid' => false, 'error' => 'The password is required'];
    }
    
    if (strlen($password) < 6) {
        return ['valid' => false, 'error' => 'The password must be at least 6 characters long'];
    }
    
    if (strlen($password) > 50) {
        return ['valid' => false, 'error' => 'The password must not exceed 50 characters'];
    }
    
    // Optional: require at least one letter and one number
    // if (!preg_match('/[a-zA-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
    //     return ['valid' => false, 'error' => 'The password must contain letters and numbers'];
    // }
    
    return ['valid' => true, 'error' => ''];
}

/**
 * Validates an email
 * @param string $email Email
 * @return array ['valid' => bool, 'error' => string]
 */
function validateEmail($email) {
    if (empty($email)) {
        return ['valid' => false, 'error' => 'The email is required'];
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'error' => 'The email is not valid'];
    }
    
    return ['valid' => true, 'error' => ''];
}

/**
 * Sanitizes a text string
 * @param string $text Text to sanitize
 * @return string
 */
function sanitizeText($text) {
    // Trim surrounding whitespace
    $text = trim($text);
    
    // Strip HTML tags
    $text = strip_tags($text);
    
    // Convert special characters to HTML entities
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    
    return $text;
}

/**
 * Validates and sanitizes a photo title
 * @param string $title Title
 * @return array ['valid' => bool, 'error' => string, 'sanitized' => string]
 */
function validatePhotoTitle($title) {
    $sanitized = sanitizeText($title);
    
    if (empty($sanitized)) {
        return ['valid' => false, 'error' => 'The title is required', 'sanitized' => ''];
    }
    
    if (strlen($sanitized) > 100) {
        return ['valid' => false, 'error' => 'The title must not exceed 100 characters', 'sanitized' => $sanitized];
    }
    
    return ['valid' => true, 'error' => '', 'sanitized' => $sanitized];
}

/**
 * Validates and sanitizes a photo description
 * @param string $description Description
 * @return array ['valid' => bool, 'error' => string, 'sanitized' => string]
 */
function validatePhotoDescription($description) {
    $sanitized = sanitizeText($description);
    
    if (strlen($sanitized) > 500) {
        return ['valid' => false, 'error' => 'The description must not exceed 500 characters', 'sanitized' => $sanitized];
    }
    
    return ['valid' => true, 'error' => '', 'sanitized' => $sanitized];
}

/**
 * Generates a safe, unique file name
 * @param string $original_name Path of the uploaded file
 * @param int|null $image_type IMAGETYPE_* constant (detected from the file when null)
 * @return string
 */
function generateSafeFilename($original_name, $image_type = null) {
    // The extension comes from the real image type, not from the name sent by the
    // client: a file called "shell.php" with a valid GIF header must never keep ".php"
    $extensions = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif'];
    if ($image_type === null) {
        $info = @getimagesize($original_name);
        $image_type = $info ? $info[2] : null;
    }
    if (!isset($extensions[$image_type])) {
        throw new Exception('Unsupported image type');
    }
    $extension = $extensions[$image_type];
    
    // Generate a unique name
    $unique_name = uniqid('img_', true) . '.' . $extension;
    
    return $unique_name;
}

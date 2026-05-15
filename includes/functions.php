<?php
session_start();

/**
 * Generate URL-friendly slug from name
 */
function generateSlug($name) {
    // Convert to lowercase
    $slug = strtolower($name);
    
    // Remove Polish characters
    $polish = ['ą', 'ć', 'ę', 'ł', 'ń', 'ó', 'ś', 'ź', 'ż'];
    $latin = ['a', 'c', 'e', 'l', 'n', 'o', 's', 'z', 'z'];
    $slug = str_replace($polish, $latin, $slug);
    
    // Remove special characters
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    
    // Remove multiple dashes
    $slug = preg_replace('/-+/', '-', $slug);
    
    // Trim dashes from ends
    $slug = trim($slug, '-');
    
    return $slug;
}

/**
 * Upload image file
 */
function uploadImage($file, $target_dir = 'uploads/') {
    // Create uploads directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $target_file = $target_dir . $filename;
    
    // Check if image file is actual image
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        return false;
    }
    
    // Check file size (max 5MB)
    if ($file['size'] > 5000000) {
        return false;
    }
    
    // Allow certain file formats
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array(strtolower($extension), $allowed_types)) {
        return false;
    }
    
    // Upload file
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $filename;
    } else {
        return false;
    }
}

/**
 * Get current shop from session
 */
function getCurrentShop() {
    if (isset($_SESSION['shop_id'])) {
        require_once __DIR__ . '/db.php';
        return getShopById($_SESSION['shop_id']);
    }
    return null;
}

/**
 * Set current shop in session
 */
function setCurrentShop($shop_id) {
    $_SESSION['shop_id'] = $shop_id;
}

/**
 * Format price for display
 */
function formatPrice($price) {
    return number_format($price, 2, ',', ' ') . ' zł';
}

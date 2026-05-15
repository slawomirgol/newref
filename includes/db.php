<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Get shop by slug
 */
function getShopBySlug($slug) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM shops WHERE slug = ?");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    $shop = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $shop;
}

/**
 * Get shop by ID
 */
function getShopById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM shops WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $shop = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $shop;
}

/**
 * Get all products for a shop
 */
function getShopProducts($shop_id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM products WHERE shop_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $shop_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
    $conn->close();
    return $products;
}

/**
 * Create a new shop
 */
function createShop($name, $slug) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO shops (name, slug) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $slug);
    
    if ($stmt->execute()) {
        $shop_id = $conn->insert_id;
        $stmt->close();
        $conn->close();
        return $shop_id;
    } else {
        $stmt->close();
        $conn->close();
        return false;
    }
}

/**
 * Check if shop name is available
 */
function checkNameAvailability($name) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM shops WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $available = ($row['count'] == 0);
    $stmt->close();
    $conn->close();
    return $available;
}

/**
 * Add a new product
 */
function addProduct($shop_id, $name, $price, $image = null, $description = null) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO products (shop_id, name, price, image, description) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdss", $shop_id, $name, $price, $image, $description);
    
    if ($stmt->execute()) {
        $product_id = $conn->insert_id;
        $stmt->close();
        $conn->close();
        return $product_id;
    } else {
        $stmt->close();
        $conn->close();
        return false;
    }
}

/**
 * Delete a product
 */
function deleteProduct($product_id, $shop_id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ? AND shop_id = ?");
    $stmt->bind_param("ii", $product_id, $shop_id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}

/**
 * Update a product
 */
function updateProduct($product_id, $shop_id, $name, $price, $image = null, $description = null) {
    $conn = getDBConnection();
    
    if ($image !== null) {
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, image = ?, description = ? WHERE id = ? AND shop_id = ?");
        $stmt->bind_param("sdssii", $name, $price, $image, $description, $product_id, $shop_id);
    } else {
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, description = ? WHERE id = ? AND shop_id = ?");
        $stmt->bind_param("sdsii", $name, $price, $description, $product_id, $shop_id);
    }
    
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}

/**
 * Update shop settings (email and phone)
 */
function updateShopSettings($shop_id, $email, $phone) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE shops SET email = ?, phone = ? WHERE id = ?");
    $stmt->bind_param("ssi", $email, $phone, $shop_id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}

/**
 *  USER MANAGEMENT FUNCTIONS
 */

/**
 * Create a new user
 */
function createUser($email, $password_hash) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password_hash);
    
    if ($stmt->execute()) {
        $user_id = $conn->insert_id;
        $stmt->close();
        $conn->close();
        return $user_id;
    } else {
        $stmt->close();
        $conn->close();
        return false;
    }
}

/**
 * Get user by email
 */
function getUserByEmail($email) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user;
}

/**
 * Get user by ID
 */
function getUserById($id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user;
}

/**
 * Verify user password
 */
function verifyUserPassword($email, $password) {
    $user = getUserByEmail($email);
    if (!$user) {
        return false;
    }
    return password_verify($password, $user['password_hash']);
}

/**
 * SHOP VERIFICATION FUNCTIONS
 */

/**
 * Create shop with user association
 */
function createShopWithUser($name, $slug, $user_id = null) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO shops (name, slug, user_id, is_verified) VALUES (?, ?, ?, 0)");
    $stmt->bind_param("ssi", $name, $slug, $user_id);
    
    if ($stmt->execute()) {
        $shop_id = $conn->insert_id;
        $stmt->close();
        $conn->close();
        return $shop_id;
    } else {
        $stmt->close();
        $conn->close();
        return false;
    }
}

/**
 * Verify shop (set is_verified = 1)
 */
function verifyShop($shop_id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE shops SET is_verified = 1 WHERE id = ?");
    $stmt->bind_param("i", $shop_id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}

/**
 * Update shop verification details (email and phone) and mark as verified
 */
function updateShopVerification($shop_id, $email, $phone) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE shops SET email = ?, phone = ?, is_verified = 1 WHERE id = ?");
    $stmt->bind_param("ssi", $email, $phone, $shop_id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}

/**
 * Get unverified shops older than specified minutes
 */
function getUnverifiedShops($minutes = 30) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM shops WHERE is_verified = 0 AND created_at < DATE_SUB(NOW(), INTERVAL ? MINUTE)");
    $stmt->bind_param("i", $minutes);
    $stmt->execute();
    $result = $stmt->get_result();
    $shops = [];
    while ($row = $result->fetch_assoc()) {
        $shops[] = $row;
    }
    $stmt->close();
    $conn->close();
    return $shops;
}

/**
 * ARCHIVE FUNCTIONS
 */

/**
 * Archive deleted user information
 */
function archiveDeletedUser($email, $phone, $shop_name, $reason) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO deleted_users_archive (email, phone, shop_name, reason) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $email, $phone, $shop_name, $reason);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    return $success;
}

/**
 * ADMIN PANEL FUNCTIONS
 */

/**
 * Get all shops with user information
 */
function getAllShops() {
    $conn = getDBConnection();
    $sql = "SELECT s.*, u.email as user_email, 
            (SELECT COUNT(*) FROM products WHERE shop_id = s.id) as product_count
            FROM shops s 
            LEFT JOIN users u ON s.user_id = u.id 
            ORDER BY s.created_at DESC";
    $result = $conn->query($sql);
    $shops = [];
    while ($row = $result->fetch_assoc()) {
        $shops[] = $row;
    }
    $conn->close();
    return $shops;
}

/**
 * Get deleted users archive
 */
function getDeletedUsersArchive() {
    $conn = getDBConnection();
    $sql = "SELECT * FROM deleted_users_archive ORDER BY deleted_at DESC";
    $result = $conn->query($sql);
    $archive = [];
    while ($row = $result->fetch_assoc()) {
        $archive[] = $row;
    }
    $conn->close();
    return $archive;
}

/**
 * Get shop statistics
 */
function getShopStats() {
    $conn = getDBConnection();
    
    $stats = [];
    
    // Total shops
    $result = $conn->query("SELECT COUNT(*) as count FROM shops");
    $stats['total'] = $result->fetch_assoc()['count'];
    
    // Verified shops
    $result = $conn->query("SELECT COUNT(*) as count FROM shops WHERE is_verified = 1");
    $stats['verified'] = $result->fetch_assoc()['count'];
    
    // Unverified shops
    $result = $conn->query("SELECT COUNT(*) as count FROM shops WHERE is_verified = 0");
    $stats['unverified'] = $result->fetch_assoc()['count'];
    
    // Deleted users
    $result = $conn->query("SELECT COUNT(*) as count FROM deleted_users_archive");
    $stats['deleted'] = $result->fetch_assoc()['count'];
    
    // Total users
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    $stats['users'] = $result->fetch_assoc()['count'];
    
    $conn->close();
    return $stats;
}

/**
 * Archive unverified shop data (without deleting the shop)
 * This marks expired unverified shops by archiving their data
 */
function archiveUnverifiedShop($shop_id) {
    $conn = getDBConnection();
    
    // Get shop details first
    $shop = getShopById($shop_id);
    if (!$shop) {
        $conn->close();
        return false;
    }
    
    // Archive the shop owner's data
    // Shop stays in database but is marked as expired
    $success = archiveDeletedUser(
        $shop['email'], 
        $shop['phone'], 
        $shop['name'], 
        'unverified_timeout'
    );
    
    $conn->close();
    return $success;
}

/**
 * Permanently delete shop (admin only)
 * This function completely removes the shop from database
 */
function deleteShopPermanently($shop_id) {
    $conn = getDBConnection();
    
    // Get shop details first for archiving
    $shop = getShopById($shop_id);
    if (!$shop) {
        $conn->close();
        return false;
    }
    
    // Archive if not already archived
    if ($shop['email'] || $shop['phone']) {
        archiveDeletedUser(
            $shop['email'], 
            $shop['phone'], 
            $shop['name'], 
            'admin_delete'
        );
    }
    
    // Delete shop permanently (products will be deleted automatically due to CASCADE)
    $stmt = $conn->prepare("DELETE FROM shops WHERE id = ?");
    $stmt->bind_param("i", $shop_id);
    $success = $stmt->execute();
    $stmt->close();
    $conn->close();
    
    return $success;
}

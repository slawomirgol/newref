<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

if (!isset($_POST['name']) || empty(trim($_POST['name']))) {
    echo json_encode(['error' => 'Shop name is required']);
    exit;
}

$name = trim($_POST['name']);

// Check if name is available
if (!checkNameAvailability($name)) {
    echo json_encode(['error' => 'This shop name is already taken']);
    exit;
}

// Generate slug
$slug = generateSlug($name);

// Get user ID if logged in
$user_id = $_SESSION['user_id'] ?? null;

// Create shop (associated with user if logged in)
$shop_id = $user_id ? createShopWithUser($name, $slug, $user_id) : createShop($name, $slug);

if (!$shop_id) {
    echo json_encode(['error' => 'Failed to create shop']);
    exit;
}

// Create default "Wirtualna Kawa" product
$product_id = addProduct(
    $shop_id, 
    'Wirtualna Kawa', 
    50.00, 
    'assets/images/default-coffee.jpg', 
    'Pyszna wirtualna kawa dla Twojego sklepu'
);

// Set session
setCurrentShop($shop_id);

echo json_encode([
    'success' => true,
    'shop_id' => $shop_id,
    'slug' => $slug,
    'redirect' => 'admin.php?shop=' . $slug
]);

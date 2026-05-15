<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

$shop_id = isset($_SESSION['shop_id']) ? $_SESSION['shop_id'] : null;

if (!$shop_id) {
    echo json_encode(['error' => 'No shop session']);
    exit;
}

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
$description = isset($_POST['description']) ? trim($_POST['description']) : '';

if (!$product_id || !$name || $price <= 0) {
    echo json_encode(['error' => 'Invalid product data']);
    exit;
}

// Update product
$success = updateProduct($product_id, $shop_id, $name, $price, null, $description);

if ($success) {
    echo json_encode([
        'success' => true,
        'message' => 'Produkt zaktualizowany pomyślnie'
    ]);
} else {
    echo json_encode(['error' => 'Nie udało się zaktualizować produktu']);
}

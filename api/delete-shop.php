<?php
/**
 * API: Delete Shop (Admin Only)
 * 
 * Permanently deletes a shop from the database.
 * Should only be accessible from admin panel (slawek.php)
 */

session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

if (!isset($_POST['shop_id']) || empty($_POST['shop_id'])) {
    echo json_encode(['error' => 'Shop ID is required']);
    exit;
}

$shop_id = intval($_POST['shop_id']);

// Delete shop permanently
if (deleteShopPermanently($shop_id)) {
    echo json_encode([
        'success' => true,
        'message' => 'Sklep został trwale usunięty'
    ]);
} else {
    echo json_encode(['error' => 'Failed to delete shop']);
}

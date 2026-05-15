<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['error' => 'Invalid request method']);
    exit;
}

if (!isset($_GET['name']) || empty(trim($_GET['name']))) {
    echo json_encode(['error' => 'Name is required']);
    exit;
}

$name = trim($_GET['name']);

// Check if name is available
$available = checkNameAvailability($name);

echo json_encode([
    'available' => $available,
    'name' => $name
]);

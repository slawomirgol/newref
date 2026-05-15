<?php
require_once __DIR__ . '/../config/database.php';

$conn = getDBConnection();

// Update all product images to use correct path
$sql = "UPDATE products SET image = 'assets/images/default-coffee.jpg' WHERE image LIKE '%coffee%'";
if ($conn->query($sql)) {
    echo "Zaktualizowano obrazy produktów<br>";
} else {
    echo "Błąd: " . $conn->error . "<br>";
}

$conn->close();

echo "Aktualizacja zakończona!";
?>

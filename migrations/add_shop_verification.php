<?php
// Migration script to add email and phone fields to shops table
// Run this file to add verification fields

$host = 'localhost';
$user = 'srv36521_newref';
$pass = 'PV6G8LMMqUDqYgZ5LD8x';
$dbname = 'srv36521_newref';

// Connect to MySQL
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if email column exists, if not add it
$result = $conn->query("SHOW COLUMNS FROM shops LIKE 'email'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD COLUMN email VARCHAR(255) NULL AFTER avatar";
    if ($conn->query($sql) === TRUE) {
        echo "Email field added successfully\n";
    } else {
        echo "Error adding email field: " . $conn->error . "\n";
    }
} else {
    echo "Email field already exists\n";
}

// Check if phone column exists, if not add it
$result = $conn->query("SHOW COLUMNS FROM shops LIKE 'phone'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD COLUMN phone VARCHAR(50) NULL AFTER email";
    if ($conn->query($sql) === TRUE) {
        echo "Phone field added successfully\n";
    } else {
        echo "Error adding phone field: " . $conn->error . "\n";
    }
} else {
    echo "Phone field already exists\n";
}

// Check if is_verified column exists, if not add it
$result = $conn->query("SHOW COLUMNS FROM shops LIKE 'is_verified'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD COLUMN is_verified BOOLEAN DEFAULT FALSE AFTER phone";
    if ($conn->query($sql) === TRUE) {
        echo "Is_verified field added successfully\n";
    } else {
        echo "Error adding is_verified field: " . $conn->error . "\n";
    }
} else {
    echo "Is_verified field already exists\n";
}

$conn->close();
echo "\nMigration completed!\n";

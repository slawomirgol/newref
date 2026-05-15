<?php
// Test database connection using existing config
require_once __DIR__ . '/../config/database.php';

$conn = getDBConnection();
echo "Database connection successful!\n";
echo "Running migration...\n\n";

// 1. Create users table
echo "Creating 'users' table...\n";
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✓ Table 'users' created successfully\n";
} else {
    echo "✗ Error creating table 'users': " . $conn->error . "\n";
}

// 2. Create deleted_users_archive table
echo "\nCreating 'deleted_users_archive' table...\n";
$sql = "CREATE TABLE IF NOT EXISTS deleted_users_archive (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) NULL,
    phone VARCHAR(20) NULL,
    shop_name VARCHAR(255) NOT NULL,
    deleted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reason VARCHAR(255) NOT NULL,
    INDEX idx_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($conn->query($sql) === TRUE) {
    echo "✓ Table 'deleted_users_archive' created successfully\n";
} else {
    echo "✗ Error creating table 'deleted_users_archive': " . $conn->error . "\n";
}

// 3. Check and add new columns to shops table
echo "\nExtending 'shops' table...\n";

// Check if user_id column exists
$result = $conn->query("SHOW COLUMNS FROM shops LIKE 'user_id'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD COLUMN user_id INT NULL AFTER id";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Added column 'user_id'\n";
    } else {
        echo "✗ Error adding 'user_id': " . $conn->error . "\n";
    }
} else {
    echo "✓ Column 'user_id' already exists\n";
}

// Check if email column exists
$result = $conn->query("SHOW COLUMNS FROM shops LIKE 'email'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD COLUMN email VARCHAR(255) NULL AFTER avatar";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Added column 'email'\n";
    } else {
        echo "✗ Error adding 'email': " . $conn->error . "\n";
    }
} else {
    echo "✓ Column 'email' already exists\n";
}

// Check if phone column exists
$result = $conn->query("SHOW COLUMNS FROM shops LIKE 'phone'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD COLUMN phone VARCHAR(20) NULL AFTER email";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Added column 'phone'\n";
    } else {
        echo "✗ Error adding 'phone': " . $conn->error . "\n";
    }
} else {
    echo "✓ Column 'phone' already exists\n";
}

// Check if is_verified column exists
$result = $conn->query("SHOW COLUMNS FROM shops LIKE 'is_verified'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD COLUMN is_verified TINYINT(1) DEFAULT 0 AFTER phone";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Added column 'is_verified'\n";
    } else {
        echo "✗ Error adding 'is_verified': " . $conn->error . "\n";
    }
} else {
    echo "✓ Column 'is_verified' already exists\n";
}

// 4. Add foreign key constraint (check if exists first)
echo "\nAdding foreign key constraint...\n";
$result = $conn->query("SELECT * FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS 
                        WHERE CONSTRAINT_NAME = 'fk_shop_user' 
                        AND TABLE_NAME = 'shops'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD CONSTRAINT fk_shop_user 
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Foreign key constraint added\n";
    } else {
        echo "✗ Error adding foreign key: " . $conn->error . "\n";
    }
} else {
    echo "✓ Foreign key constraint already exists\n";
}

// 5. Add indexes (check if exists first)
echo "\nAdding indexes...\n";
$result = $conn->query("SHOW INDEX FROM shops WHERE Key_name = 'idx_user_id'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD INDEX idx_user_id (user_id)";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Added index on 'user_id'\n";
    } else {
        echo "✗ Error adding index on 'user_id': " . $conn->error . "\n";
    }
} else {
    echo "✓ Index on 'user_id' already exists\n";
}

$result = $conn->query("SHOW INDEX FROM shops WHERE Key_name = 'idx_is_verified'");
if ($result->num_rows == 0) {
    $sql = "ALTER TABLE shops ADD INDEX idx_is_verified (is_verified)";
    if ($conn->query($sql) === TRUE) {
        echo "✓ Added index on 'is_verified'\n";
    } else {
        echo "✗ Error adding index on 'is_verified': " . $conn->error . "\n";
    }
} else {
    echo "✓ Index on 'is_verified' already exists\n";
}

// 6. Auto-verify existing shops
echo "\nAuto-verifying existing shops...\n";
$sql = "UPDATE shops SET is_verified = 1 WHERE is_verified = 0";
$result = $conn->query($sql);
if ($result === TRUE) {
    $affected = $conn->affected_rows;
    echo "✓ Auto-verified $affected existing shop(s)\n";
} else {
    echo "✗ Error auto-verifying shops: " . $conn->error . "\n";
}

$conn->close();

echo "\n========================================\n";
echo "Migration completed successfully!\n";
echo "========================================\n";

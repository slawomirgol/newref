<?php
/**
 * CRON Script: Cleanup Unverified Shops
 * 
 * This script should be run every 5-10 minutes via CRON job.
 * It finds and deletes shops that are unverified (is_verified = 0) 
 * and older than 30 minutes.
 * 
 * Before deletion, it archives the shop owner's contact information 
 * to the deleted_users_archive table.
 * 
 * Example CRON setup:
 * */5 * * * * /usr/bin/php /path/to/newref/cron/cleanup-unverified-shops.php >> /path/to/logs/cleanup.log 2>&1
 */

// Include database functions
require_once __DIR__ . '/../includes/db.php';

// Log start
echo "[" . date('Y-m-d H:i:s') . "] Starting cleanup of unverified shops...\n";

// Get unverified shops older than 30 minutes
$unverified_shops = getUnverifiedShops(30);

if (empty($unverified_shops)) {
    echo "[" . date('Y-m-d H:i:s') . "] No unverified shops to delete.\n";
    exit(0);
}

echo "[" . date('Y-m-d H:i:s') . "] Found " . count($unverified_shops) . " unverified shop(s) to delete.\n";

$deleted_count = 0;
$failed_count = 0;

foreach ($unverified_shops as $shop) {
    echo "[" . date('Y-m-d H:i:s') . "] Processing shop: {$shop['name']} (ID: {$shop['id']}, Created: {$shop['created_at']})\n";
    
    // Archive shop data (shop remains in database but name is freed)
    if (archiveUnverifiedShop($shop['id'])) {
        $deleted_count++;
        echo "[" . date('Y-m-d H:i:s') . "] ✓ Successfully archived shop: {$shop['name']} - Name is now available for reuse\n";
    } else {
        $failed_count++;
        echo "[" . date('Y-m-d H:i:s') . "] ✗ Failed to archive shop: {$shop['name']}\n";
    }
}

// Log summary
echo "[" . date('Y-m-d H:i:s') . "] Cleanup completed:\n";
echo "[" . date('Y-m-d H:i:s') . "]   - Archived: {$deleted_count} shop(s)\n";
echo "[" . date('Y-m-d H:i:s') . "]   - Failed: {$failed_count} shop(s)\n";
echo "[" . date('Y-m-d H:i:s') . "]   - Shops archived but kept in database for admin review\n";
echo "[" . date('Y-m-d H:i:s') . "] Done.\n";

exit(0);

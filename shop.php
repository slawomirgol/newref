<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Get shop from URL parameter
if (!isset($_GET['shop'])) {
    header('Location: index.php');
    exit;
}

$shop = getShopBySlug($_GET['shop']);

if (!$shop) {
    header('Location: index.php');
    exit;
}

// Get products
$products = getShopProducts($shop['id']);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($shop['name']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="storefront">
        <!-- Header with Avatar -->
        <header class="storefront-header">
            <img 
                src="assets/images/default-avatar.jpg" 
                alt="<?php echo htmlspecialchars($shop['name']); ?>"
                class="shop-avatar"
            >
            <h1><?php echo htmlspecialchars($shop['name']); ?></h1>
        </header>
        
        <!-- Products Gallery (Instagram-style) -->
        <div class="products-gallery">
            <?php if (empty($products)): ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: var(--space-3xl); color: var(--color-text-secondary);">
                    <p style="font-size: var(--font-size-xl);">Ten sklep nie ma jeszcze produktów</p>
                </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                    <a href="product.php?shop=<?php echo urlencode($shop['slug']); ?>&id=<?php echo $product['id']; ?>" class="gallery-item">
                        <img 
                            src="<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'assets/images/placeholder.jpg'; ?>" 
                            alt="<?php echo htmlspecialchars($product['name']); ?>"
                        >
                        <div class="gallery-item-overlay">
                            <div class="gallery-item-name"><?php echo htmlspecialchars($product['name']); ?></div>
                            <div class="gallery-item-price"><?php echo formatPrice($product['price']); ?></div>
                            <button class="btn btn-primary btn-sm buy-now-btn" onclick="event.preventDefault(); buyNow(<?php echo $product['id']; ?>);">
                                Kup teraz
                            </button>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
    <script src="assets/js/shop.js"></script>
</body>
</html>

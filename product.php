<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Get shop and product from URL parameters
if (!isset($_GET['shop']) || !isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$shop = getShopBySlug($_GET['shop']);
$product_id = (int)$_GET['id'];

if (!$shop) {
    header('Location: index.php');
    exit;
}

// Get product
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ? AND shop_id = ?");
$stmt->bind_param("ii", $product_id, $shop['id']);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$product) {
    header('Location: shop.php?shop=' . urlencode($shop['slug']));
    exit;
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - <?php echo htmlspecialchars($shop['name']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="product-detail-page">
        <div class="product-detail-container">
            <!-- Back button -->
            <a href="shop.php?shop=<?php echo urlencode($shop['slug']); ?>" class="back-btn">
                <i class="fas fa-arrow-left"></i> Powrót do sklepu
            </a>
            
            <div class="product-detail-grid">
                <!-- Product Image -->
                <div class="product-detail-image">
                    <img 
                        src="<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'assets/images/placeholder.jpg'; ?>" 
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                    >
                </div>
                
                <!-- Product Info -->
                <div class="product-detail-info">
                    <div class="shop-badge">
                        <img src="assets/images/default-avatar.jpg" alt="Shop" class="shop-badge-avatar">
                        <span><?php echo htmlspecialchars($shop['name']); ?></span>
                    </div>
                    
                    <h1 class="product-detail-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                    
                    <?php if (!empty($product['description'])): ?>
                        <p class="product-detail-description"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    <?php endif; ?>
                    
                    <div class="product-detail-price"><?php echo formatPrice($product['price']); ?></div>
                    
                    <div class="product-detail-actions">
                        <button class="btn btn-primary btn-lg" onclick="addToCart(<?php echo $product['id']; ?>)">
                            <i class="fas fa-shopping-cart"></i> Dodaj do koszyka
                        </button>
                        <button class="btn btn-lg" style="background: var(--color-success); color: white;" onclick="buyNow(<?php echo $product['id']; ?>)">
                            <i class="fas fa-bolt"></i> Kup teraz
                        </button>
                    </div>
                    
                    <!-- Purchase success notification -->
                    <div id="purchase-notification" class="purchase-notification hidden">
                        <i class="fas fa-check-circle"></i>
                        <span id="notification-text"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
    <script src="assets/js/shop.js"></script>
</body>
</html>

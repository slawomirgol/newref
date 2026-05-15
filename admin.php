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

// Set session
setCurrentShop($shop['id']);

// Get products
$products = getShopProducts($shop['id']);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($shop['name']); ?> - Panel Admina</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="admin-panel">
        <!-- Sidebar -->
        <aside class="sidebar">
            <button id="sidebar-toggle" class="sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <nav>
                <ul class="sidebar-menu">
                    <li>
                        <a href="#" class="active">
                            <i class="fas fa-home"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-box"></i>
                            <span>Produkty</span>
                        </a>
                    </li>
                    <li>
                        <a href="settings.php?shop=<?php echo urlencode($shop['slug']); ?>">
                            <i class="fas fa-cog"></i>
                            <span>Ustawienia</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <h1 class="shop-name"><?php echo htmlspecialchars($shop['name']); ?></h1>
                <a href="shop.php?shop=<?php echo urlencode($shop['slug']); ?>" class="btn btn-primary" target="_blank">
                    <i class="fas fa-store"></i> Zobacz swój sklep
                </a>
            </div>
            
            <?php if ($shop['is_verified'] == 0): ?>
            <!-- Warning Banner -->
            <div class="warning-banner">
                <div class="warning-content">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div class="warning-text">
                        <strong>Uwaga!</strong> Twój sklep będzie aktywny tylko przez następne 30 minut.
                        <br>
                        <strong style="color: white; font-size: var(--font-size-lg); text-shadow: 0 2px 4px rgba(0,0,0,0.2);">UZUPEŁNIJ SWOJE DANE</strong>, 
                        aby zachować swój sklep na stałe!
                    </div>
                    <a href="settings.php?shop=<?php echo urlencode($shop['slug']); ?>" class="btn btn-warning">
                        <i class="fas fa-cog"></i> Przejdź do ustawień
                    </a>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Products Grid -->
            <h2 style="margin-bottom: var(--space-lg);">Twoje produkty</h2>
            
            <div class="products-grid">
                <?php if (empty($products)): ?>
                    <p style="grid-column: 1 / -1; text-align: center; color: var(--color-text-secondary);">
                        Nie masz jeszcze żadnych produktów. Wkrótce możliwość dodawania!
                    </p>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <img 
                                src="<?php echo !empty($product['image']) ? htmlspecialchars($product['image']) : 'assets/images/placeholder.jpg'; ?>" 
                                alt="<?php echo htmlspecialchars($product['name']); ?>"
                                class="product-image"
                            >
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <?php if (!empty($product['description'])): ?>
                                    <p style="color: var(--color-text-secondary); font-size: var(--font-size-sm); margin-bottom: var(--space-sm);">
                                        <?php echo htmlspecialchars($product['description']); ?>
                                    </p>
                                <?php endif; ?>
                                <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                                <div class="product-actions">
                                    <button class="btn btn-sm btn-primary" onclick="openEditModal(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo addslashes($product['description'] ?? ''); ?>')">
                                        <i class="fas fa-edit"></i> Edytuj
                                    </button>
                                    <button class="btn btn-sm" style="background: var(--color-error); color: white;">
                                        <i class="fas fa-trash"></i> Usuń
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <!-- Add Product Card -->
                <div class="product-card" style="display: flex; align-items: center; justify-content: center; min-height: 300px; cursor: pointer; border: 2px dashed var(--color-bg-tertiary);">
                    <div style="text-align: center;">
                        <i class="fas fa-plus" style="font-size: 48px; color: var(--color-primary); margin-bottom: var(--space-md);"></i>
                        <p style="font-size: var(--font-size-lg); font-weight: 600;">Dodaj produkt</p>
                        <p style="font-size: var(--font-size-sm); color: var(--color-text-secondary);">Wkrótce dostępne!</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Edit Product Modal -->
    <div id="edit-modal" class="modal hidden">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edytuj produkt</h2>
                <button class="modal-close" onclick="closeEditModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="edit-product-form">
                <input type="hidden" id="edit-product-id" name="product_id">
                
                <div class="form-group">
                    <label for="edit-name" class="form-label">Nazwa produktu</label>
                    <input type="text" id="edit-name" name="name" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label for="edit-price" class="form-label">Cena (zł)</label>
                    <input type="number" id="edit-price" name="price" class="form-input" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="edit-description" class="form-label">Opis</label>
                    <textarea id="edit-description" name="description" class="form-input" rows="4"></textarea>
                </div>
                
                <div style="display: flex; gap: var(--space-md); margin-top: var(--space-lg);">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        Zapisz zmiany
                    </button>
                    <button type="button" class="btn" style="flex: 1; background: var(--color-bg-tertiary);" onclick="closeEditModal()">
                        Anuluj
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
    <script src="assets/js/admin.js"></script>
</body>
</html>

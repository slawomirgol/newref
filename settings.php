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

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    // Validate input
    if (empty($email) || empty($phone)) {
        $error_message = 'Wszystkie pola są wymagane.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Podaj prawidłowy adres email.';
    } elseif (strlen($phone) < 9) {
        $error_message = 'Numer telefonu musi mieć minimum 9 cyfr.';
    } else {
        // Update shop verification details and mark as verified
        if (updateShopVerification($shop['id'], $email, $phone)) {
            $success_message = 'Gratulacje! Twój sklep został zweryfikowany i jest teraz bezpieczny!';
            // Refresh shop data
            $shop = getShopById($shop['id']);
        } else {
            $error_message = 'Wystąpił błąd podczas zapisywania ustawień.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($shop['name']); ?> - Ustawienia</title>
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
                        <a href="admin.php?shop=<?php echo urlencode($shop['slug']); ?>">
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
                        <a href="settings.php?shop=<?php echo urlencode($shop['slug']); ?>" class="active">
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
                <h1 class="shop-name"><?php echo htmlspecialchars($shop['name']); ?> - Ustawienia</h1>
                <a href="shop.php?shop=<?php echo urlencode($shop['slug']); ?>" class="btn btn-primary" target="_blank">
                    <i class="fas fa-store"></i> Zobacz swój sklep
                </a>
            </div>
            
            <!-- Settings Form -->
            <div class="settings-container">
                <div class="settings-header">
                    <i class="fas fa-shield-alt"></i>
                    <div>
                        <h2>Weryfikacja sklepu</h2>
                        <p>Uzupełnij poniższe dane, aby zachować swój sklep na stałe.</p>
                    </div>
                </div>
                
                <?php if ($success_message): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?php echo htmlspecialchars($success_message); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error_message): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="settings-form">
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Adres email
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="form-input" 
                            value="<?php echo htmlspecialchars($shop['email'] ?? ''); ?>"
                            placeholder="twoj@email.pl"
                            required
                        >
                        <small class="form-help">Używamy tego adresu do weryfikacji i komunikacji.</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone" class="form-label">
                            <i class="fas fa-phone"></i> Numer telefonu
                        </label>
                        <input 
                            type="tel" 
                            id="phone" 
                            name="phone" 
                            class="form-input" 
                            value="<?php echo htmlspecialchars($shop['phone'] ?? ''); ?>"
                            placeholder="+48 123 456 789"
                            required
                        >
                        <small class="form-help">Numer kontaktowy na potrzeby weryfikacji.</small>
                    </div>
                    
                    <div class="form-actions">
                        <?php if ($shop['is_verified'] == 0): ?>
                        <button type="submit" class="btn btn-primary btn-large">
                            <i class="fas fa-save"></i> Zapisz i Zweryfikuj Sklep
                        </button>
                        <?php else: ?>
                        <button type="button" class="btn btn-large" style="background: var(--color-bg-tertiary); cursor: not-allowed;" disabled>
                            <i class="fas fa-check"></i> Sklep Zweryfikowany
                        </button>
                        <?php endif; ?>
                        <a href="admin.php?shop=<?php echo urlencode($shop['slug']); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Powrót do panelu
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>

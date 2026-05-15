<?php
require_once __DIR__ . '/includes/functions.php';
$isLoggedIn = isset($_SESSION['user_id']);
$userEmail = $_SESSION['user_email'] ?? '';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stwórz ekspresowo sklep - Darmowy</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Hamburger Menu -->
    <div class="hamburger-menu">
        <button id="menu-toggle" class="menu-toggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <nav id="dropdown-menu" class="dropdown-menu hidden">
            <ul class="menu-list">
                <?php if ($isLoggedIn): ?>
                    <li>
                        <a href="#" style="pointer-events: none; opacity: 0.7;">
                            <i class="fas fa-user"></i>
                            <span><?php echo htmlspecialchars($userEmail); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="logout.php">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Wyloguj się</span>
                        </a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="login.php">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Zaloguj się</span>
                        </a>
                    </li>
                    <li>
                        <a href="register.php">
                            <i class="fas fa-user-plus"></i>
                            <span>Zarejestruj się</span>
                        </a>
                    </li>
                <?php endif; ?>
                <li>
                    <a href="#about">
                        <i class="fas fa-info-circle"></i>
                        <span>O projekcie</span>
                    </a>
                </li>
                <li>
                    <a href="#help">
                        <i class="fas fa-question-circle"></i>
                        <span>Pomoc</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    
    <div class="landing-page">
        <div class="hero">
            <h1>Stwórz ekspresowo sklep.<br>Darmowy.</h1>
            <p>Uruchom swój sklep internetowy w kilka sekund. <?php echo $isLoggedIn ? 'Twoje sklepy są zabezpieczone.' : 'Bez logowania, bez opłat, bez komplikacji.'; ?></p>
            <a href="create-shop.php" class="btn btn-primary btn-lg">Stwórz sklep</a>
        </div>
    </div>
    
    <script src="assets/js/main.js"></script>
</body>
</html>

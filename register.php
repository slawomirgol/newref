<?php
require_once __DIR__ . '/includes/functions.php';
$error = '';
$success = '';

// Check if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/db.php';
    
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Wszystkie pola są wymagane';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Nieprawidłowy adres email';
    } elseif (strlen($password) < 6) {
        $error = 'Hasło musi mieć minimum 6 znaków';
    } elseif ($password !== $confirm_password) {
        $error = 'Hasła nie są zgodne';
    } else {
        // Check if user already exists
        if (getUserByEmail($email)) {
            $error = 'Użytkownik z tym adresem email już istnieje';
        } else {
            // Create user
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $user_id = createUser($email, $password_hash);
            
            if ($user_id) {
                // Log in the user
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_email'] = $email;
                header('Location: index.php');
                exit;
            } else {
                $error = 'Wystąpił błąd podczas rejestracji. Spróbuj ponownie.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rejestracja - Express Shop Builder</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>Rejestracja</h1>
            <p class="auth-subtitle">Utwórz konto, aby zarządzać swoimi sklepami</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form">
                <div class="form-group">
                    <label for="email">Adres Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required 
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        placeholder="twoj@email.com"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Hasło</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        minlength="6"
                        placeholder="Minimum 6 znaków"
                    >
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Potwierdź Hasło</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        required 
                        minlength="6"
                        placeholder="Wpisz hasło ponownie"
                    >
                </div>
                
                <button type="submit" class="btn btn-primary btn-full">
                    Zarejestruj się
                </button>
            </form>
            
            <p class="auth-footer">
                Masz już konto? <a href="login.php">Zaloguj się</a>
            </p>
        </div>
    </div>
</body>
</html>

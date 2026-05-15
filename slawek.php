<?php
/**
 * Admin Panel - slawek.php
 * 
 * Simple admin panel for viewing all shops, statistics, and deleted users archive.
 * Protected by password authentication.
 */

session_start();

// Simple password protection (hardcoded for now)
$ADMIN_PASSWORD = 'admin123'; // TODO: Move to config and hash

// Check if logged in
$is_admin_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle login
if (isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        $is_admin_logged_in = true;
    } else {
        $login_error = 'Nieprawidłowe hasło';
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: slawek.php');
    exit;
}

// If not logged in, show login form
if (!$is_admin_logged_in) {
    ?>
    <!DOCTYPE html>
    <html lang="pl">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Panel Administracyjny - Logowanie</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
        <div class="auth-container">
            <div class="auth-card">
                <h1>Panel Administracyjny</h1>
                <p class="auth-subtitle">Wprowadź hasło aby uzyskać dostęp</p>
                
                <?php if (isset($login_error)): ?>
                    <div class="alert alert-error">
                        <?php echo htmlspecialchars($login_error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label for="admin_password">Hasło</label>
                        <input 
                            type="password" 
                            id="admin_password" 
                            name="admin_password" 
                            class="form-input"
                            required
                            autofocus
                        >
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full">
                        Zaloguj się
                    </button>
                </form>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// User is logged in - show admin panel
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

// Get data
$stats = getShopStats();
$all_shops = getAllShops();
$shops_to_delete = getUnverifiedShops(30); // Shops older than 30 min and unverified
$deleted_archive = getDeletedUsersArchive();
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administracyjny</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: var(--space-lg);
            margin-bottom: var(--space-2xl);
        }
        
        .stat-card {
            background: var(--color-bg);
            padding: var(--space-lg);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            text-align: center;
        }
        
        .stat-value {
            font-size: var(--font-size-3xl);
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: var(--space-xs);
        }
        
        .stat-label {
            font-size: var(--font-size-base);
            color: var(--color-text-secondary);
        }
        
        .data-table {
            width: 100%;
            background: var(--color-bg);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            margin-bottom: var(--space-2xl);
        }
        
        .data-table table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th {
            background: var(--color-bg-secondary);
            padding: var(--space-md);
            text-align: left;
            font-weight: 600;
            color: var(--color-text);
            border-bottom: 2px solid var(--color-bg-tertiary);
        }
        
        .data-table td {
            padding: var(--space-md);
            border-bottom: 1px solid var(--color-bg-secondary);
        }
        
        .data-table tr:last-child td {
            border-bottom: none;
        }
        
        .data-table tr:hover {
            background: var(--color-bg-secondary);
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: var(--radius-full);
            font-size: var(--font-size-sm);
            font-weight: 600;
        }
        
        .badge-success {
            background: var(--color-success);
            color: white;
        }
        
        .badge-warning {
            background: var(--color-warning);
            color: white;
        }
        
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--space-lg);
        }
    </style>
</head>
<body style="background: var(--color-bg-secondary); padding: var(--space-xl);">
    <div style="max-width: 1400px; margin: 0 auto;">
        <!-- Header -->
        <div style="background: var(--color-bg); padding: var(--space-xl); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); margin-bottom: var(--space-xl);">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h1 style="margin-bottom: var(--space-xs);">
                        <i class="fas fa-shield-alt" style="color: var(--color-primary);"></i>
                        Panel Administracyjny
                    </h1>
                    <p style="color: var(--color-text-secondary); margin: 0;">
                        Zarządzanie sklepami i użytkownikami
                    </p>
                </div>
                <a href="?logout=1" class="btn" style="background: var(--color-error); color: white;">
                    <i class="fas fa-sign-out-alt"></i> Wyloguj
                </a>
            </div>
        </div>
        
        <!-- Statistics -->
        <h2 style="margin-bottom: var(--space-lg);">
            <i class="fas fa-chart-bar"></i> Statystyki
        </h2>
        <div class="admin-stats">
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['total']; ?></div>
                <div class="stat-label">Wszystkie sklepy</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: var(--color-success);"><?php echo $stats['verified']; ?></div>
                <div class="stat-label">Zweryfikowane</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: var(--color-warning);"><?php echo $stats['unverified']; ?></div>
                <div class="stat-label">Niezweryfikowane</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: var(--color-error);"><?php echo $stats['deleted']; ?></div>
                <div class="stat-label">Usunięte (archiwum)</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?php echo $stats['users']; ?></div>
                <div class="stat-label">Użytkownicy</div>
            </div>
        </div>
        
        <!-- All Shops -->
        <div class="section-header">
            <h2>
                <i class="fas fa-store"></i> Wszystkie Sklepy
            </h2>
        </div>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nazwa</th>
                        <th>Slug</th>
                        <th>Email</th>
                        <th>Telefon</th>
                        <th>Status</th>
                        <th>Produkty</th>
                        <th>Utworzono</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($all_shops)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--color-text-secondary);">
                                Brak sklepów w systemie
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($all_shops as $shop): ?>
                            <tr>
                                <td><?php echo $shop['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($shop['name']); ?></strong>
                                </td>
                                <td>
                                    <a href="shop.php?shop=<?php echo urlencode($shop['slug']); ?>" target="_blank" style="color: var(--color-primary);">
                                        <?php echo htmlspecialchars($shop['slug']); ?>
                                    </a>
                                </td>
                                <td><?php echo $shop['email'] ? htmlspecialchars($shop['email']) : '-'; ?></td>
                                <td><?php echo $shop['phone'] ? htmlspecialchars($shop['phone']) : '-'; ?></td>
                                <td>
                                    <?php if ($shop['is_verified']): ?>
                                        <span class="badge badge-success">Zweryfikowany</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Niezweryfikowany</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $shop['product_count']; ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($shop['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Shops to Delete (Expired Unverified) -->
        <div class="section-header">
            <h2>
                <i class="fas fa-trash-alt"></i> Sklepy do Usunięcia
            </h2>
            <small style="color: var(--color-text-secondary);">Niezweryfikowane sklepy starsze niż 30 minut</small>
        </div>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nazwa</th>
                        <th>Slug</th>
                        <th>Email</th>
                        <th>Telefon</th>
                        <th>Data utworzenia</th>
                        <th>Wiek (min)</th>
                        <th>Akcje</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($shops_to_delete)): ?>
                        <tr>
                            <td colspan="8" style="text-align: center; color: var(--color-text-secondary);">
                                <i class="fas fa-check-circle" style="color: var(--color-success);"></i>
                                Brak sklepów do usunięcia
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($shops_to_delete as $shop): ?>
                            <?php 
                                $created = new DateTime($shop['created_at']);
                                $now = new DateTime();
                                $age_minutes = $now->diff($created)->format('%i');
                                $age_hours = $now->diff($created)->format('%h');
                                if ($age_hours > 0) {
                                    $age_display = ($age_hours * 60) + $age_minutes . ' min';
                                } else {
                                    $age_display = $age_minutes . ' min';
                                }
                            ?>
                            <tr id="shop-row-<?php echo $shop['id']; ?>">
                                <td><?php echo $shop['id']; ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($shop['name']); ?></strong>
                                </td>
                                <td>
                                    <a href="shop.php?shop=<?php echo urlencode($shop['slug']); ?>" target="_blank" style="color: var(--color-primary);">
                                        <?php echo htmlspecialchars($shop['slug']); ?>
                                    </a>
                                </td>
                                <td><?php echo $shop['email'] ? htmlspecialchars($shop['email']) : '-'; ?></td>
                                <td><?php echo $shop['phone'] ? htmlspecialchars($shop['phone']) : '-'; ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($shop['created_at'])); ?></td>
                                <td>
                                    <span style="color: var(--color-error); font-weight: 600;">
                                        <?php echo $age_display; ?>
                                    </span>
                                </td>
                                <td>
                                    <button 
                                        class="btn" 
                                        style="background: var(--color-error); color: white; padding: 6px 12px; font-size: var(--font-size-sm);"
                                        onclick="deleteShop(<?php echo $shop['id']; ?>, '<?php echo addslashes($shop['name']); ?>')"
                                    >
                                        <i class="fas fa-trash"></i> Usuń
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Deleted Users Archive -->
        <div class="section-header">
            <h2>
                <i class="fas fa-archive"></i> Archiwum Usuniętych Użytkowników
            </h2>
        </div>
        <div class="data-table">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Telefon</th>
                        <th>Nazwa Sklepu</th>
                        <th>Powód</th>
                        <th>Data Usunięcia</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($deleted_archive)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; color: var(--color-text-secondary);">
                                Brak usuniętych użytkowników w archiwum
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($deleted_archive as $deleted): ?>
                            <tr>
                                <td><?php echo $deleted['id']; ?></td>
                                <td><?php echo $deleted['email'] ? htmlspecialchars($deleted['email']) : '-'; ?></td>
                                <td><?php echo $deleted['phone'] ? htmlspecialchars($deleted['phone']) : '-'; ?></td>
                                <td><?php echo htmlspecialchars($deleted['shop_name']); ?></td>
                                <td><?php echo htmlspecialchars($deleted['reason']); ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($deleted['deleted_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
    function deleteShop(shopId, shopName) {
        if (!confirm(`Czy na pewno chcesz trwale usunąć sklep "${shopName}"?\n\nTa akcja jest nieodwracalna!`)) {
            return;
        }
        
        const formData = new FormData();
        formData.append('shop_id', shopId);
        
        fetch('api/delete-shop.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove row from table
                const row = document.getElementById(`shop-row-${shopId}`);
                if (row) {
                    row.style.opacity = '0.5';
                    row.style.transition = 'opacity 0.3s';
                    setTimeout(() => {
                        row.remove();
                        
                        // Check if table is empty
                        const tbody = row.closest('tbody');
                        if (tbody && tbody.querySelectorAll('tr').length === 0) {
                            location.reload(); // Reload to update stats
                        }
                    }, 300);
                }
                alert(data.message || 'Sklep został usunięty');
            } else {
                alert('Błąd: ' + (data.error || 'Nie udało się usunąć sklepu'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Wystąpił błąd podczas usuwania sklepu');
        });
    }
    </script>
</body>
</html>

// Shop-specific JavaScript functions

/**
 * Buy Now - immediate purchase with animation
 */
function buyNow(productId) {
    // Show animation
    showPurchaseNotification('Gratulacje! Zakup pomyślnie zrealizowany! 🎉');

    // Add some visual effects
    const notification = document.getElementById('purchase-notification');
    if (notification) {
        notification.style.background = 'var(--color-success)';
    }
}

/**
 * Add to Cart - with animation
 */
function addToCart(productId) {
    // Show animation
    showPurchaseNotification('Produkt dodany do koszyka! 🛒');

    // Add cart animation effect
    const notification = document.getElementById('purchase-notification');
    if (notification) {
        notification.style.background = 'var(--color-primary)';
    }
}

/**
 * Show purchase notification with animation
 */
function showPurchaseNotification(message) {
    const notification = document.getElementById('purchase-notification');
    const text = document.getElementById('notification-text');

    if (notification && text) {
        text.textContent = message;
        notification.classList.remove('hidden');
        notification.classList.add('show');

        // Hide after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                notification.classList.add('hidden');
            }, 300);
        }, 3000);
    } else {
        // Fallback for storefront page (no notification div)
        alert(message);
    }
}

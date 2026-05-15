// Admin panel JavaScript functions

/**
 * Open edit modal with product data
 */
function openEditModal(productId, name, price, description) {
    document.getElementById('edit-product-id').value = productId;
    document.getElementById('edit-name').value = name;
    document.getElementById('edit-price').value = price;
    document.getElementById('edit-description').value = description || '';

    document.getElementById('edit-modal').classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Prevent scrolling
}

/**
 * Close edit modal
 */
function closeEditModal() {
    document.getElementById('edit-modal').classList.add('hidden');
    document.body.style.overflow = ''; // Restore scrolling
}

/**
 * Handle edit form submission
 */
if (document.getElementById('edit-product-form')) {
    document.getElementById('edit-product-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('api/update-product.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload page to show updates
                    window.location.reload();
                } else {
                    alert(data.error || 'Nie udało się zaktualizować produktu');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Wystąpił błąd podczas aktualizacji produktu');
            });
    });
}

// Close modal when clicking outside
document.addEventListener('click', function (e) {
    const modal = document.getElementById('edit-modal');
    if (e.target === modal) {
        closeEditModal();
    }
});

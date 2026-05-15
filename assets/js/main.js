// Main JavaScript for Express Shop Builder

// Debounce function to limit API calls
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Check shop name availability
let checkingName = false;

function checkNameAvailability(name) {
    const indicator = document.getElementById('availability-indicator');

    if (!name || name.length < 2) {
        indicator.className = 'availability-indicator';
        indicator.innerHTML = '';
        return;
    }

    // Show loading
    indicator.className = 'availability-indicator checking';
    indicator.innerHTML = '<div class="spinner"></div>';

    checkingName = true;

    fetch(`api/check-name.php?name=${encodeURIComponent(name)}`)
        .then(response => response.json())
        .then(data => {
            checkingName = false;

            if (data.available) {
                indicator.className = 'availability-indicator available';
                indicator.innerHTML = '✓';
                document.getElementById('submit-btn').disabled = false;
            } else {
                indicator.className = 'availability-indicator taken';
                indicator.innerHTML = '✗';
                document.getElementById('submit-btn').disabled = true;
            }
        })
        .catch(error => {
            console.error('Error checking name:', error);
            checkingName = false;
            indicator.className = 'availability-indicator';
            indicator.innerHTML = '';
        });
}

// Debounced version for input event
const debouncedCheckName = debounce(checkNameAvailability, 300);

// Initialize shop name checker if on create page
if (document.getElementById('shop-name')) {
    document.getElementById('shop-name').addEventListener('input', function (e) {
        debouncedCheckName(e.target.value);
    });
}

// Handle shop creation form
if (document.getElementById('create-shop-form')) {
    document.getElementById('create-shop-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const name = document.getElementById('shop-name').value.trim();
        const submitBtn = document.getElementById('submit-btn');

        if (!name || checkingName) {
            return;
        }

        // Disable button and show loading
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="spinner" style="margin: 0 auto;"></div>';

        const formData = new FormData();
        formData.append('name', name);

        fetch('api/create-shop.php', {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to admin panel
                    window.location.href = data.redirect;
                } else {
                    alert(data.error || 'Failed to create shop');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Stwórz sklep';
                }
            })
            .catch(error => {
                console.error('Error creating shop:', error);
                alert('An error occurred. Please try again.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Stwórz sklep';
            });
    });
}

// Sidebar toggle for admin panel
if (document.getElementById('sidebar-toggle')) {
    document.getElementById('sidebar-toggle').addEventListener('click', function () {
        const sidebar = document.querySelector('.sidebar');
        sidebar.classList.toggle('collapsed');

        // Save state to localStorage
        localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed'));
    });

    // Restore sidebar state
    if (localStorage.getItem('sidebar-collapsed') === 'true') {
        document.querySelector('.sidebar').classList.add('collapsed');
    }
}

// Smooth scrolling
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Hamburger menu toggle for landing page
if (document.getElementById('menu-toggle')) {
    const menuToggle = document.getElementById('menu-toggle');
    const dropdownMenu = document.getElementById('dropdown-menu');

    menuToggle.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdownMenu.classList.toggle('hidden');
    });

    // Close menu when clicking outside
    document.addEventListener('click', function (e) {
        if (!dropdownMenu.classList.contains('hidden')) {
            if (!menuToggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
            }
        }
    });

    // Close menu when clicking on a menu item
    dropdownMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function () {
            dropdownMenu.classList.add('hidden');
        });
    });
}


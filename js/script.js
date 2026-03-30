/**
 * E-Store JavaScript
 * Main functionality for the e-commerce website
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize cart on page load
    updateCartCount();

    // Add to Cart Button Functionality
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const productId = this.dataset.productId;
            const productName = this.dataset.productName;
            const quantity = this.dataset.quantity || 1;
            
            // Add to cart via AJAX
            addToCartAjax(productId, productName, quantity);
        });
    });

    // Cart Page: Quantity Plus Buttons
    document.querySelectorAll('.qty-plus').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('.cart-item');
            const input = row.querySelector('.qty-input');
            const productId = row.dataset.productId;
            const newQty = parseInt(input.value) + 1;
            input.value = newQty;
            updateCartQuantityAjax(productId, newQty);
        });
    });

    // Cart Page: Quantity Minus Buttons
    document.querySelectorAll('.qty-minus').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('.cart-item');
            const input = row.querySelector('.qty-input');
            const productId = row.dataset.productId;
            let newQty = parseInt(input.value) - 1;
            if (newQty < 1) newQty = 1;
            input.value = newQty;
            updateCartQuantityAjax(productId, newQty);
        });
    });

    // Cart Page: Quantity Input Change
    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', function() {
            const row = this.closest('.cart-item');
            const productId = row.dataset.productId;
            let qty = parseInt(this.value);
            if (qty < 1) {
                qty = 1;
                this.value = 1;
            }
            updateCartQuantityAjax(productId, qty);
        });
    });

    // Cart Page: Remove Item Buttons
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const row = this.closest('.cart-item');
            const productId = row.dataset.productId;
            removeFromCartAjax(productId);
        });
    });
});


/**
 * Add item to cart via AJAX (server-side session)
 */
function addToCartAjax(productId, productName, quantity = 1) {
    fetch('php/cart-handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'action=add&product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            updateCartCount();
        } else {
            showToast(data.message || 'Failed to add item to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error adding item to cart', 'error');
    });
}

/**
 * Remove item from cart via AJAX
 */
function removeFromCartAjax(productId) {
    fetch('php/cart-handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'action=remove&product_id=' + productId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            updateCartCount();
            // Reload cart display if on cart page
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

/**
 * Update cart quantity via AJAX
 */
function updateCartQuantityAjax(productId, quantity) {
    if (quantity < 1) {
        removeFromCartAjax(productId);
        return;
    }
    
    fetch('php/cart-handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'action=update&product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount();
            // Reload cart display if on cart page
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

/**
 * Remove item from cart (legacy - for compatibility)
 */
function removeFromCart(productId) {
    removeFromCartAjax(productId);
}

/**
 * Get cart from server
 */
function getCart() {
    // Cart is now managed on server-side
    // This function kept for compatibility
    return {};
}

/**
 * Update cart count in navbar
 */
function updateCartCount() {
    fetch('php/cart-handler.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'action=get_count'
    })
    .then(response => response.json())
    .then(data => {
        const cartCountElement = document.getElementById('cart-count');
        if (cartCountElement) {
            cartCountElement.textContent = data.count || 0;
        }
    })
    .catch(error => {
        console.error('Error updating cart count:', error);
    });
}

/**
 * Clear entire cart
 */
function clearCart() {
    localStorage.removeItem('estore_cart');
    updateCartCount();
}

/**
 * Show toast notification
 */
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast ${type}`;
    toast.textContent = message;
    toast.style.position = 'fixed';
    toast.style.bottom = '20px';
    toast.style.right = '20px';
    toast.style.zIndex = '9999';
    toast.style.backgroundColor = '#fff';
    toast.style.padding = '1rem';
    toast.style.borderRadius = '0.4rem';
    toast.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.15)';
    
    if (type === 'success') {
        toast.style.borderLeft = '4px solid #28a745';
        toast.style.color = '#155724';
    } else if (type === 'error') {
        toast.style.borderLeft = '4px solid #dc3545';
        toast.style.color = '#721c24';
    }
    
    document.body.appendChild(toast);
    
    // Auto remove toast after 3 seconds
    setTimeout(() => {
        toast.style.transition = 'opacity 0.3s ease';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

/**
 * Format currency
 */
function formatCurrency(value) {
    return '$' + parseFloat(value).toFixed(2);
}

/**
 * Validate email
 */
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Validate phone number
 */
function validatePhone(phone) {
    const phoneRegex = /^[\d\s\-\(\)\+]{10,}$/;
    return phoneRegex.test(phone);
}

/**
 * Scroll to top
 */
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

/**
 * Debounce function for search
 */
function debounce(func, delay) {
    let timeoutId;
    return function(...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => {
            func.apply(this, args);
        }, delay);
    };
}

/**
 * Handle search functionality
 */
const searchInput = document.querySelector('input[name="search"]');
if (searchInput) {
    searchInput.addEventListener('input', debounce(function(e) {
        // Could add live search suggestions here
        console.log('Searching for:', e.target.value);
    }, 300));
}

/**
 * Key features for enhanced UX
 */

// Smooth page transitions
document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        
        // Don't prevent default for external links or fragments
        if (href && !href.startsWith('http') && !href.startsWith('#')) {
            // Could add page transition animation here
        }
    });
});

// Prevent form double submission
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';
        }
    });
});

// Handle quantity input validation
document.querySelectorAll('input[type="number"][min]').forEach(input => {
    input.addEventListener('change', function() {
        const min = parseInt(this.min) || 1;
        if (parseInt(this.value) < min) {
            this.value = min;
        }
    });
});

/**
 * Export cart functionality (for printing or sharing)
 */
function exportCart() {
    const cart = getCart();
    const cartData = JSON.stringify(cart, null, 2);
    const blob = new Blob([cartData], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'cart-' + new Date().getTime() + '.json';
    a.click();
    URL.revokeObjectURL(url);
}

/**
 * Print cart
 */
function printCart() {
    const cart = getCart();
    const printContent = generateCartHTML(cart);
    
    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write(printContent);
    printWindow.document.close();
    printWindow.print();
}

/**
 * Generate HTML for cart printing
 */
function generateCartHTML(cart) {
    let html = '<html><head><title>Cart</title>';
    html += '<style>body { font-family: Arial; margin: 20px; }';
    html += 'table { width: 100%; border-collapse: collapse; }';
    html += 'th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }';
    html += 'th { background-color: #f5f5f5; }</style></head><body>';
    html += '<h1>Shopping Cart</h1>';
    html += '<table><tr><th>Product</th><th>Quantity</th></tr>';
    
    for (let id in cart) {
        html += '<tr><td>' + cart[id].name + '</td><td>' + cart[id].quantity + '</td></tr>';
    }
    
    html += '</table></body></html>';
    return html;
}

/**
 * Geolocation-based shipping (optional feature)
 */
function getShippingBasedOnLocation(callback) {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            callback(lat, lng);
        }, function(error) {
            console.log('Geolocation error:', error);
        });
    }
}

/**
 * Product comparison functionality (optional)
 */
function initCompareProducts() {
    const compareButtons = document.querySelectorAll('.compare-btn');
    let compareList = JSON.parse(localStorage.getItem('compare_products')) || [];
    
    compareButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            
            if (compareList.includes(productId)) {
                compareList = compareList.filter(id => id !== productId);
                this.classList.remove('active');
            } else {
                if (compareList.length < 3) {
                    compareList.push(productId);
                    this.classList.add('active');
                } else {
                    showToast('You can compare up to 3 products', 'error');
                }
            }
            
            localStorage.setItem('compare_products', JSON.stringify(compareList));
        });
    });
}

/**
 * Wishlist functionality (optional)
 */
function initWishlist() {
    const wishlistButtons = document.querySelectorAll('.wishlist-btn');
    let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];
    
    wishlistButtons.forEach(btn => {
        const productId = btn.dataset.productId;
        
        if (wishlist.includes(productId)) {
            btn.classList.add('active');
        }
        
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (wishlist.includes(productId)) {
                wishlist = wishlist.filter(id => id !== productId);
                this.classList.remove('active');
                showToast('Removed from wishlist', 'success');
            } else {
                wishlist.push(productId);
                this.classList.add('active');
                showToast('Added to wishlist', 'success');
            }
            
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
        });
    });
}

/**
 * Dark mode toggle (optional feature)
 */
function initDarkMode() {
    const darkModeToggle = document.getElementById('dark-mode-toggle');
    
    if (darkModeToggle) {
        const darkMode = localStorage.getItem('dark_mode') === 'true';
        
        if (darkMode) {
            document.body.classList.add('dark-mode');
            darkModeToggle.checked = true;
        }
        
        darkModeToggle.addEventListener('change', function() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('dark_mode', this.checked);
        });
    }
}

/**
 * Initialize all features when DOM is ready
 */
function initializeAllFeatures() {
    initCompareProducts();
    initWishlist();
    initDarkMode();
}

// Run initialization when DOM is loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeAllFeatures);
} else {
    initializeAllFeatures();
}

/**
 * Console message for developers
 */
console.log('%cE-Store', 'font-size: 24px; font-weight: bold; color: #007bff;');
console.log('Welcome to E-Store! This is a demo e-commerce website.');
console.log('For development purposes only.');

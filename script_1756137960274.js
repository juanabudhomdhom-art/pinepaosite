// PinePau - JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    // Initialize cart from localStorage
    initCart();
    
    // Initialize product filtering
    initProductFilter();
    
    // Initialize image lazy loading
    initLazyLoading();
    
    // Initialize touch events for mobile
    initTouchEvents();
    
    // Initialize service worker for PWA (optional)
    initServiceWorker();
    
    // Close nav on link click (mobile UX)
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            const navLinks = document.getElementById('navLinks');
            if (navLinks) navLinks.classList.remove('show');
        });
    });
});

// Cart functionality
let cart = [];
let cartOpen = false;

// Initialize cart from localStorage
function initCart() {
    const savedCart = localStorage.getItem('pinepauCart');
    if (savedCart) {
        cart = JSON.parse(savedCart);
        updateCartBadge();
    }
}

// Add product to cart
function addToCart(nama, harga, foto) {
    // Haptic feedback on mobile
    if ('vibrate' in navigator) {
        navigator.vibrate(50);
    }
    
    let idx = cart.findIndex(item => item.nama === nama);
    if (idx > -1) {
        cart[idx].qty++;
    } else {
        cart.push({nama, harga, qty: 1, foto});
    }
    
    // Save to localStorage
    localStorage.setItem('pinepauCart', JSON.stringify(cart));
    
    updateCartBadge();
    renderCart();
    
    // Show notification
    showNotification('Produk ditambahkan ke keranjang!');
    
    // Show cart if it's not already open
    if (!cartOpen) {
        showCart();
    }
    
    // Visual feedback
    const btn = event.currentTarget;
    btn.classList.add('active');
    setTimeout(() => {
        btn.classList.remove('active');
    }, 300);
}

// Show notification
function showNotification(message) {
    // Create notification element if it doesn't exist
    let notification = document.getElementById('notification');
    if (!notification) {
        notification = document.createElement('div');
        notification.id = 'notification';
        notification.className = 'notification';
        document.body.appendChild(notification);
    }
    
    notification.textContent = message;
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// Update cart badge
function updateCartBadge() {
    const totalItems = cart.reduce((total, item) => total + item.qty, 0);
    const cartBadge = document.getElementById('cartBadge');
    if (cartBadge) {
        cartBadge.textContent = totalItems;
    }
}

// Toggle cart visibility
function toggleCart() {
    if (cartOpen) {
        closeCart();
    } else {
        showCart();
    }
}

// Show cart panel
function showCart() {
    const cartPanel = document.getElementById('cartPanel');
    if (cartPanel) {
        cartPanel.classList.add('active');
        cartOpen = true;
        renderCart();
    }
}

// Close cart panel
function closeCart() {
    const cartPanel = document.getElementById('cartPanel');
    if (cartPanel) {
        cartPanel.classList.remove('active');
        cartOpen = false;
    }
}

// Render cart contents
function renderCart() {
    const cartList = document.getElementById('cartList');
    const cartTotal = document.getElementById('cartTotal');
    
    if (!cartList || !cartTotal) return;
    
    if (cart.length === 0) {
        cartList.innerHTML = '<div class="empty-cart">Keranjang kosong</div>';
        cartTotal.textContent = '';
        return;
    }
    
    let listHTML = '';
    let total = 0;
    
    cart.forEach((item, i) => {
        const itemTotal = item.harga * item.qty;
        total += itemTotal;
        
        listHTML += `
            <div class="cart-item">
                <div class="cart-item-info">
                    <div class="cart-item-name">${escapeHtml(item.nama)}</div>
                    <div class="cart-item-price">Rp ${item.harga.toLocaleString('id-ID')}</div>
                </div>
                <div class="cart-item-controls">
                    <button class="qty-btn" onclick="changeQty(${i}, -1)">-</button>
                    <span class="cart-item-qty">${item.qty}</span>
                    <button class="qty-btn" onclick="changeQty(${i}, 1)">+</button>
                </div>
            </div>
        `;
    });
    
    cartList.innerHTML = listHTML;
    cartTotal.textContent = `Total: Rp ${total.toLocaleString('id-ID')}`;
}

// Change item quantity in cart
function changeQty(index, change) {
    cart[index].qty += change;
    
    if (cart[index].qty <= 0) {
        cart.splice(index, 1);
    }
    
    // Save to localStorage
    localStorage.setItem('pinepauCart', JSON.stringify(cart));
    
    updateCartBadge();
    renderCart();
}

// Clear entire cart
function clearCart() {
    if (cart.length === 0) return;
    
    if (confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
        cart = [];
        localStorage.removeItem('pinepauCart');
        updateCartBadge();
        renderCart();
        showNotification('Keranjang dikosongkan');
    }
}

// Checkout via WhatsApp
function checkoutCart() {
    if (cart.length === 0) {
        showNotification('Keranjang kosong! Silakan tambahkan produk terlebih dahulu.');
        return;
    }
    
    let pesan = 'Halo, saya ingin memesan bakpau:%0A%0A';
    cart.forEach(item => {
        pesan += `- ${item.nama} x${item.qty} @Rp ${item.harga.toLocaleString('id-ID')}%0A`;
    });
    
    const total = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);
    pesan += `%0ATotal: Rp ${total.toLocaleString('id-ID')}%0A%0ATerima kasih!`;
    
    window.open('https://wa.me/6285795573451?text=' + pesan, '_blank');
}

// Initialize product filtering
function initProductFilter() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const productCards = document.querySelectorAll('.product-card');
    
    if (filterButtons.length === 0) return;
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Filter products
            productCards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                
                if (category === 'all' || cardCategory === category) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 50);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
}

// Initialize lazy loading for images
function initLazyLoading() {
    if ('IntersectionObserver' in window) {
        const lazyImages = document.querySelectorAll('.product-image');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => {
            if (!img.classList.contains('loaded')) {
                imageObserver.observe(img);
            }
        });
    } else {
        // Fallback for browsers without IntersectionObserver
        const lazyImages = document.querySelectorAll('.product-image');
        lazyImages.forEach(img => {
            img.src = img.dataset.src || img.src;
            img.classList.add('loaded');
        });
    }
}

// Initialize touch events for mobile
function initTouchEvents() {
    const cartPanel = document.getElementById('cartPanel');
    if (!cartPanel) return;
    
    let startY = 0;
    let initialY = 0;
    
    cartPanel.addEventListener('touchstart', function(e) {
        startY = e.touches[0].clientY;
        initialY = parseInt(getComputedStyle(cartPanel).getPropertyValue('transform').split(',')[5] || 0);
    }, { passive: true });
    
    cartPanel.addEventListener('touchmove', function(e) {
        if (!cartOpen) return;
        
        const currentY = e.touches[0].clientY;
        const diff = currentY - startY;
        
        if (diff > 0) {
            cartPanel.style.transform = `translateY(${diff}px)`;
        }
    }, { passive: true });
    
    cartPanel.addEventListener('touchend', function(e) {
        if (!cartOpen) return;
        
        const currentY = e.changedTouches[0].clientY;
        const diff = currentY - startY;
        
        if (diff > 100) {
            closeCart();
        } else {
            cartPanel.style.transform = 'translateY(0)';
        }
    }, { passive: true });
}

// Initialize service worker for PWA (optional)
function initServiceWorker() {
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
            navigator.serviceWorker.register('/sw.js')
                .then(function(registration) {
                    console.log('ServiceWorker registration successful with scope: ', registration.scope);
                })
                .catch(function(error) {
                    console.log('ServiceWorker registration failed: ', error);
                });
        });
    }
}

// --- Navigation toggle for mobile ---
function toggleNav() {
    const navLinks = document.getElementById('navLinks');
    if (navLinks) {
        navLinks.classList.toggle('show');
    }
}

// Utility function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Utility function to format currency
function formatCurrency(amount) {
    return 'Rp ' + amount.toLocaleString('id-ID');
}

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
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

// Add to cart button event delegation
document.addEventListener('click', function(e) {
    if (e.target.matches('.btn-add, .btn-add *')) {
        const btn = e.target.closest('.btn-add');
        const card = btn.closest('.product-card');
        const name = card.querySelector('.product-title').textContent;
        const price = parseFloat(card.querySelector('.product-price').textContent.replace(/[^\d]/g, ''));
        const image = card.querySelector('.product-image').src;
        
        addToCart(name, price, image);
    }
});

// Keyboard navigation support
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && cartOpen) {
        closeCart();
    }
});

// Performance monitoring
window.addEventListener('load', function() {
    // Log page load time
    if ('performance' in window) {
        const loadTime = performance.timing.loadEventEnd - performance.timing.navigationStart;
        console.log('Page load time: ' + loadTime + 'ms');
    }
});

// Offline detection
window.addEventListener('online', function() {
    showNotification('Koneksi internet pulih');
});

window.addEventListener('offline', function() {
    showNotification('Anda sedang offline. Beberapa fitur mungkin terbatas.');
});

// Add animation to product cards on scroll
if ('IntersectionObserver' in window) {
    const animatedElements = document.querySelectorAll('.product-card, .feature-item');
    
    const animationObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, { threshold: 0.1 });
    
    animatedElements.forEach(el => {
        animationObserver.observe(el);
    });
}
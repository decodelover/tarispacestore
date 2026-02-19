/**
 * Syre Bijouteries - Main JavaScript
 * Interactive features and utility functions
 */

// Format price to Nigerian Naira
function formatPrice(price) {
    return '₦' + new Intl.NumberFormat('en-NG').format(price);
}

// Add to cart function
function addToCart(productId, productName, quantity = 1) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/hairProject/includes/addToCart.php';
    
    form.innerHTML = `
        <input type="hidden" name="product_id" value="${productId}">
        <input type="hidden" name="quantity" value="${quantity}">
        <input type="hidden" name="redirect_url" value="${window.location.href}">
    `;
    
    document.body.appendChild(form);
    form.submit();
}

// Remove from cart function
function removeFromCart(productId) {
    if (confirm('Remove this item from cart?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/hairProject/includes/removeCart.php';
        
        form.innerHTML = `<input type="hidden" name="product_id" value="${productId}">`;
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Clear cart function
function clearCart() {
    if (confirm('Clear entire cart? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/hairProject/includes/clearCart.php';
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Update quantity
function updateQuantity(productId, newQuantity) {
    if (newQuantity < 1) {
        removeFromCart(productId);
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/hairProject/includes/updateCart.php';
    
    form.innerHTML = `
        <input type="hidden" name="product_id" value="${productId}">
        <input type="hidden" name="quantity" value="${newQuantity}">
    `;
    
    document.body.appendChild(form);
    form.submit();
}

// Show notification
function showNotification(message, type = 'success', duration = 5000) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = `
        <span>${message}</span>
        <button type="button" onclick="this.parentElement.style.display='none';" style="border: none; background: none; cursor: pointer; font-size: 1.5rem; line-height: 1;">×</button>
    `;
    
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.remove();
    }, duration);
}

// Toggle password visibility
function togglePasswordVisibility(inputId) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }
}

// Validate email
function validateEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

// Validate phone number
function validatePhone(phone) {
    const regex = /^[0-9+\-\s()]+$/;
    return regex.test(phone) && phone.replace(/\D/g, '').length >= 10;
}

// Format currency input
function formatCurrencyInput(value) {
    return value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Smooth scroll
function smoothScroll(target) {
    const element = document.querySelector(target);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
}

// Debounce function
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

// Search products (debounced)
const searchProducts = debounce(function(query) {
    if (query.length < 2) return;
    
    fetch('/hairProject/api/search.php?q=' + encodeURIComponent(query))
        .then(response => response.json())
        .then(data => {
            console.log('Search results:', data);
        })
        .catch(error => console.error('Search error:', error));
}, 500);

// Star rating display
function displayStarRating(rating, elementId = null) {
    let stars = '';
    const fullStars = Math.floor(rating);
    const hasHalfStar = rating % 1 >= 0.5;
    
    for (let i = 0; i < 5; i++) {
        if (i < fullStars) {
            stars += '<i class="bi bi-star-fill gold-secondary"></i>';
        } else if (i === fullStars && hasHalfStar) {
            stars += '<i class="bi bi-star-half gold-secondary"></i>';
        } else {
            stars += '<i class="bi bi-star gold-secondary" style="opacity: 0.3;"></i>';
        }
    }
    
    if (elementId) {
        document.getElementById(elementId).innerHTML = stars;
    }
    return stars;
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
});

// Handle form submission with loading state
function handleFormSubmit(formId, submitBtnId = null) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    form.addEventListener('submit', function() {
        if (submitBtnId) {
            const btn = document.getElementById(submitBtnId);
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner"></span> Processing...';
            }
        }
    });
}

// Initialize tooltips (Bootstrap)
document.addEventListener('DOMContentLoaded', function() {
    // Initialize any tooltips
    const tooltips = document.querySelectorAll('[data-toggle="tooltip"]');
    tooltips.forEach(tooltip => {
        tooltip.title = tooltip.getAttribute('data-title');
    });
    
    // Close alerts on click
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        const closeBtn = alert.querySelector('button');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                alert.remove();
            });
        }
    });
});

// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileNav = document.getElementById('mobile-nav');
    
    if (mobileMenuBtn && mobileNav) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileNav.classList.toggle('hidden');
        });
        
        // Close menu when a link is clicked
        const navLinks = mobileNav.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileNav.classList.add('hidden');
            });
        });
    }
});

// Lazy load images
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('img[data-src]');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            });
        });
        
        images.forEach(img => imageObserver.observe(img));
    } else {
        images.forEach(img => {
            img.src = img.dataset.src;
        });
    }
});

// Export functions for use in HTML
window.syreBijouteries = {
    formatPrice,
    addToCart,
    removeFromCart,
    clearCart,
    updateQuantity,
    showNotification,
    togglePasswordVisibility,
    validateEmail,
    validatePhone,
    smoothScroll,
    displayStarRating,
    openModal,
    closeModal,
    handleFormSubmit,
    countUp,
    updateCountdown,
    initAnimations
};

/**
 * ========== ENHANCED FEATURES ==========
 */

// Count up animation for statistics
function countUp(element, target, duration = 2000) {
    let current = 0;
    const increment = target / (duration / 16);
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target.toLocaleString();
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current).toLocaleString();
        }
    }, 16);
}

// Countdown timer for flash sales
function updateCountdown() {
    const countdownElements = document.querySelectorAll('[data-countdown]');
    
    countdownElements.forEach(element => {
        const endDate = new Date(element.dataset.countdown).getTime();
        
        setInterval(() => {
            const now = new Date().getTime();
            const distance = endDate - now;
            
            if (distance > 0) {
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                element.innerHTML = `
                    <div class="countdown-item">
                        <span class="countdown-value">${days}</span>
                        <span class="countdown-label">Days</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-value">${hours}</span>
                        <span class="countdown-label">Hours</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-value">${minutes}</span>
                        <span class="countdown-label">Mins</span>
                    </div>
                    <div class="countdown-item">
                        <span class="countdown-value">${seconds}</span>
                        <span class="countdown-label">Secs</span>
                    </div>
                `;
            } else {
                element.innerHTML = '<p class="text-center text-red-500">Sale Ended!</p>';
            }
        }, 1000);
    });
}

// Initialize all animations on page load
function initAnimations() {
    // Intersection Observer for fade-in animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fadeIn');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all elements with data-animate attribute
    document.querySelectorAll('[data-animate]').forEach(el => {
        el.style.opacity = '0';
        observer.observe(el);
    });
    
    // Initialize tooltips
    initTooltips();
    
    // Initialize sticky header
    initStickyHeader();
}

// Tooltip initialization
function initTooltips() {
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(tooltip => {
        tooltip.addEventListener('mouseenter', (e) => {
            const text = e.target.dataset.tooltip;
            const tip = document.createElement('div');
            tip.className = 'tooltip-popup';
            tip.textContent = text;
            document.body.appendChild(tip);
            
            const rect = e.target.getBoundingClientRect();
            tip.style.left = (rect.left + rect.width / 2 - tip.offsetWidth / 2) + 'px';
            tip.style.top = (rect.top - tip.offsetHeight - 10) + 'px';
        });
        
        tooltip.addEventListener('mouseleave', () => {
            const tip = document.querySelector('.tooltip-popup');
            if (tip) tip.remove();
        });
    });
}

// Sticky header on scroll
function initStickyHeader() {
    const header = document.querySelector('header');
    if (!header) return;
    
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll <= 0) {
            header.classList.remove('sticky-header');
        } else {
            header.classList.add('sticky-header');
        }
        
        lastScroll = currentScroll;
    });
}

// Add to wishlist
function addToWishlist(productId, productName) {
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    
    if (!wishlist.includes(productId)) {
        wishlist.push(productId);
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        showNotification(`${productName} added to wishlist!`, 'success');
    } else {
        wishlist.splice(wishlist.indexOf(productId), 1);
        localStorage.setItem('wishlist', JSON.stringify(wishlist));
        showNotification(`${productName} removed from wishlist!`, 'info');
    }
    
    updateWishlistUI();
}

// Update wishlist UI
function updateWishlistUI() {
    const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    const buttons = document.querySelectorAll('[data-wishlist-btn]');
    
    buttons.forEach(btn => {
        const productId = btn.dataset.productId;
        if (wishlist.includes(parseInt(productId))) {
            btn.classList.add('active');
            btn.innerHTML = '<i class="bi bi-heart-fill"></i>';
        } else {
            btn.classList.remove('active');
            btn.innerHTML = '<i class="bi bi-heart"></i>';
        }
    });
}

// Lazy load images
function lazyLoadImages() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    initAnimations();
    updateCountdown();
    lazyLoadImages();
    updateWishlistUI();
});



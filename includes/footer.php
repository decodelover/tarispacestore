<?php
$footerSiteName = getSiteDisplayName(SITE_NAME);
[$footerSiteNamePrimary, $footerSiteNameSecondary] = getSiteNameParts(SITE_NAME);
$footerDescription = getSetting('site_description', 'Premium luxury watches, smartwatches, and accessories for the discerning individual. Elegance on your wrist.');
$footerEmail = getSetting('site_email', ADMIN_EMAIL);
$footerPhone = getSetting('site_phone', '+2348000000000');
$footerPhoneHref = formatPhoneLink($footerPhone);
$footerAddress = getSetting('site_address', 'Lagos, Nigeria');
$whatsAppNumber = getSetting('social_whatsapp', $footerPhone);
$whatsAppLink = formatWhatsAppLink($whatsAppNumber);
$footerSocialLinks = [
    'facebook' => getSetting('social_facebook', ''),
    'instagram' => getSetting('social_instagram', ''),
    'twitter-x' => getSetting('social_twitter', ''),
    'whatsapp' => $whatsAppLink,
    'tiktok' => getSetting('social_tiktok', ''),
    'youtube' => getSetting('social_youtube', '')
];

$footerCategories = [];
$footerCategoriesResult = @$conn->query("SELECT category FROM products WHERE status = 'active' AND category IS NOT NULL AND category != '' GROUP BY category ORDER BY COUNT(*) DESC, category ASC LIMIT 6");
if ($footerCategoriesResult instanceof mysqli_result) {
    while ($row = $footerCategoriesResult->fetch_assoc()) {
        $footerCategories[] = $row['category'];
    }
}

if (empty($footerCategories)) {
    $footerCategories = ['Smart Watches', 'Luxury Watches', 'Classic Watches', 'Sports Watches', 'Accessories'];
}
?>
</main>

<!-- Newsletter Section -->
<section class="bg-gradient-to-br from-gray-900 via-black to-gray-900 py-12 md:py-14 relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0">
        <div class="absolute top-10 left-10 w-72 h-72 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-blob" style="animation-delay: 2s;"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <span class="inline-block px-4 py-2 bg-gold-500/20 text-gold-400 rounded-full text-sm font-medium mb-4">
                <i class="bi bi-envelope-heart mr-2"></i>Newsletter
            </span>
            <h2 class="text-2xl md:text-3xl font-playfair font-bold text-white mb-4">
                Stay Updated with <span class="gradient-text"><?php echo htmlspecialchars($footerSiteName); ?></span>
            </h2>
            <p class="text-gray-400 mb-5">
                Subscribe to get exclusive offers, new arrivals, and watch care tips delivered to your inbox.
            </p>
            
            <form action="subscribe.php" method="POST" class="flex flex-col sm:flex-row gap-4 justify-center">
                <div class="relative flex-1 max-w-md">
                    <i class="bi bi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="email" name="email" required placeholder="Enter your email address" 
                           class="w-full pl-12 pr-4 py-3 rounded-full bg-white/10 border border-white/20 text-white placeholder-gray-400 focus:border-gold-500 focus:outline-none transition">
                </div>
                <button type="submit" class="px-8 py-3 bg-gradient-to-r from-gold-500 to-gold-400 text-black font-semibold rounded-full hover:shadow-lg hover:shadow-gold-500/30 transition transform hover:-translate-y-1">
                    Subscribe <i class="bi bi-arrow-right ml-2"></i>
                </button>
            </form>
            
            <p class="text-gray-500 text-sm mt-4">
                <i class="bi bi-shield-check mr-1"></i> We respect your privacy. Unsubscribe anytime.
            </p>
        </div>
    </div>
</section>

<!-- Main Footer -->
<footer class="bg-black text-white pt-10 pb-6">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
            <!-- Brand Column -->
            <div data-aos="fade-up" data-aos-delay="100">
                <a href="index.php" class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full flex items-center justify-center">
                        <span class="text-white font-playfair font-bold text-xl"><?php echo strtoupper(substr($footerSiteNamePrimary, 0, 1)); ?></span>
                    </div>
                    <span class="text-2xl font-playfair font-bold"><?php echo htmlspecialchars($footerSiteNamePrimary); ?><?php if ($footerSiteNameSecondary !== ''): ?><span class="text-gold-400"><?php echo htmlspecialchars(' ' . $footerSiteNameSecondary); ?></span><?php endif; ?></span>
                </a>
                <p class="text-gray-400 mb-4 leading-relaxed">
                    <?php echo htmlspecialchars($footerDescription); ?>
                </p>
                <div class="flex gap-3">
                    <?php foreach ($footerSocialLinks as $icon => $url): ?>
                        <?php if (!empty($url)): ?>
                            <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" rel="noopener noreferrer" class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold-500 transition group">
                                <i class="bi bi-<?php echo $icon; ?> text-gray-400 group-hover:text-white transition"></i>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div data-aos="fade-up" data-aos-delay="200" class="hidden">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <span class="w-8 h-[2px] bg-gold-500"></span> Quick Links
                </h4>
                <ul class="space-y-2">
                    <li>
                        <a href="index.php" class="text-gray-400 hover:text-gold-400 transition flex items-center gap-2 group">
                            <i class="bi bi-chevron-right text-gold-500 text-sm group-hover:translate-x-1 transition-transform"></i>
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="products.php" class="text-gray-400 hover:text-gold-400 transition flex items-center gap-2 group">
                            <i class="bi bi-chevron-right text-gold-500 text-sm group-hover:translate-x-1 transition-transform"></i>
                            Shop All Products
                        </a>
                    </li>
                    <li>
                        <a href="about.php" class="text-gray-400 hover:text-gold-400 transition flex items-center gap-2 group">
                            <i class="bi bi-chevron-right text-gold-500 text-sm group-hover:translate-x-1 transition-transform"></i>
                            About Us
                        </a>
                    </li>
                    <li>
                        <a href="gallery.php" class="text-gray-400 hover:text-gold-400 transition flex items-center gap-2 group">
                            <i class="bi bi-chevron-right text-gold-500 text-sm group-hover:translate-x-1 transition-transform"></i>
                            Gallery
                        </a>
                    </li>
                    <li>
                        <a href="testimonial.php" class="text-gray-400 hover:text-gold-400 transition flex items-center gap-2 group">
                            <i class="bi bi-chevron-right text-gold-500 text-sm group-hover:translate-x-1 transition-transform"></i>
                            Customer Reviews
                        </a>
                    </li>
                    <li>
                        <a href="contact.php" class="text-gray-400 hover:text-gold-400 transition flex items-center gap-2 group">
                            <i class="bi bi-chevron-right text-gold-500 text-sm group-hover:translate-x-1 transition-transform"></i>
                            Contact Us
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Shop Categories -->
            <div data-aos="fade-up" data-aos-delay="300" class="hidden">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <span class="w-8 h-[2px] bg-gold-500"></span> Categories
                </h4>
                <ul class="space-y-2">
                    <?php foreach ($footerCategories as $footerCategory): ?>
                        <li>
                            <a href="products.php?category=<?php echo urlencode($footerCategory); ?>" class="text-gray-400 hover:text-gold-400 transition flex items-center gap-2 group">
                                <i class="bi bi-chevron-right text-gold-500 text-sm group-hover:translate-x-1 transition-transform"></i>
                                <?php echo htmlspecialchars($footerCategory); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li>
                        <a href="products.php?featured=1" class="text-gray-400 hover:text-gold-400 transition flex items-center gap-2 group">
                            <i class="bi bi-chevron-right text-gold-500 text-sm group-hover:translate-x-1 transition-transform"></i>
                            Best Sellers
                        </a>
                    </li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div data-aos="fade-up" data-aos-delay="400">
                <h4 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <span class="w-8 h-[2px] bg-gold-500"></span> Contact Us
                </h4>
                <ul class="space-y-3">
                    <li class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-gold-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-geo-alt text-gold-400"></i>
                        </div>
                        <div>
                            <p class="font-medium text-white">Location</p>
                            <p class="text-gray-400 text-sm"><?php echo nl2br(htmlspecialchars($footerAddress)); ?></p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-gold-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-telephone text-gold-400"></i>
                        </div>
                        <div>
                            <p class="font-medium text-white">Phone</p>
                            <a href="tel:<?php echo htmlspecialchars($footerPhoneHref); ?>" class="text-gray-400 text-sm hover:text-gold-400 transition"><?php echo htmlspecialchars($footerPhone); ?></a>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-gold-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-envelope text-gold-400"></i>
                        </div>
                        <div>
                            <p class="font-medium text-white">Email</p>
                            <a href="mailto:<?php echo htmlspecialchars($footerEmail); ?>" class="text-gray-400 text-sm hover:text-gold-400 transition"><?php echo htmlspecialchars($footerEmail); ?></a>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-gold-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-clock text-gold-400"></i>
                        </div>
                        <div>
                            <p class="font-medium text-white">Hours</p>
                            <p class="text-gray-400 text-sm">Mon - Sat: 9AM - 8PM<br>Sunday: 12PM - 6PM</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Payment Methods & Trust Badges -->
        <div class="border-t border-white/10 pt-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-6">
                    <span class="text-gray-500 text-sm">We Accept:</span>
                    <div class="flex items-center gap-4">
                        <img src="https://raw.githubusercontent.com/simple-icons/simple-icons/develop/icons/visa.svg" alt="Visa" class="h-6 opacity-50 hover:opacity-100 transition invert">
                        <img src="https://raw.githubusercontent.com/simple-icons/simple-icons/develop/icons/mastercard.svg" alt="Mastercard" class="h-6 opacity-50 hover:opacity-100 transition invert">
                        <i class="bi bi-credit-card text-2xl text-gray-500 hover:text-gold-400 transition"></i>
                        <i class="bi bi-bank text-2xl text-gray-500 hover:text-gold-400 transition"></i>
                    </div>
                </div>
                
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-2 text-gray-500 text-sm">
                        <i class="bi bi-shield-check text-gold-400"></i> Secure Checkout
                    </div>
                    <div class="flex items-center gap-2 text-gray-500 text-sm">
                        <i class="bi bi-truck text-gold-400"></i> Fast Delivery
                    </div>
                    <div class="flex items-center gap-2 text-gray-500 text-sm">
                        <i class="bi bi-arrow-repeat text-gold-400"></i> Easy Returns
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="border-t border-white/10 pt-6 text-center">
            <p class="text-gray-500 text-sm">
                &copy; <?php echo date('Y'); ?> <span class="text-gold-400"><?php echo htmlspecialchars($footerSiteName); ?></span>. All rights reserved.
            </p>
            <div class="flex justify-center flex-wrap gap-4 md:gap-6 mt-3 text-sm">
                <a href="privacy.php" class="text-gray-500 hover:text-gold-400 transition">Privacy Policy</a>
                <a href="terms.php" class="text-gray-500 hover:text-gold-400 transition">Terms of Service</a>
                <a href="refund.php" class="text-gray-500 hover:text-gold-400 transition">Refund Policy</a>
                <a href="faq.php" class="text-gray-500 hover:text-gold-400 transition">FAQ</a>
            </div>
        </div>
    </div>
</footer>

<!-- Scroll to Top Button -->
<button id="scroll-top" onclick="window.scrollTo({top: 0, behavior: 'smooth'})" 
        class="fixed bottom-24 md:bottom-6 right-4 md:right-6 w-12 h-12 bg-gold-500 text-white rounded-full shadow-lg opacity-0 invisible transition-all duration-300 hover:bg-gold-600 hover:scale-110 z-50">
    <i class="bi bi-arrow-up"></i>
</button>

<!-- WhatsApp Float Button -->
<a href="<?php echo htmlspecialchars($whatsAppLink); ?>" target="_blank" 
   class="fixed bottom-24 md:bottom-6 left-4 md:left-6 w-14 h-14 bg-green-500 text-white rounded-full shadow-lg flex items-center justify-center hover:bg-green-600 transition transform hover:scale-110 z-50 animate-bounce-slow">
    <i class="bi bi-whatsapp text-2xl"></i>
</a>

<!-- AOS Animation Library -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    // Initialize AOS
    AOS.init({
        duration: 800,
        easing: 'ease-out',
        once: true,
        offset: 100
    });
    
    // Scroll to Top Button Visibility
    window.addEventListener('scroll', function() {
        const scrollTop = document.getElementById('scroll-top');
        if (window.scrollY > 500) {
            scrollTop.classList.remove('opacity-0', 'invisible');
            scrollTop.classList.add('opacity-100', 'visible');
        } else {
            scrollTop.classList.add('opacity-0', 'invisible');
            scrollTop.classList.remove('opacity-100', 'visible');
        }
    });
    
    // Add to Cart Animation
    function addToCart(productId, productName, productPrice, productImage) {
        // Add to session via AJAX
        fetch('ajax/add_to_cart.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ product_id: productId, quantity: 1 })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show success notification
                showNotification('Added to cart!', 'success');
                // Update cart count
                updateCartCount(data.cartCount);
            } else {
                showNotification(data.message || 'Error adding to cart', 'error');
            }
        })
        .catch(error => {
            showNotification('Error adding to cart', 'error');
        });
    }
    
    // Add to Wishlist
    function addToWishlist(productId, productName) {
        let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
        
        if (!wishlist.includes(productId)) {
            wishlist.push(productId);
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
            showNotification('Added to wishlist!', 'success');
            updateWishlistCount();
        } else {
            wishlist = wishlist.filter(id => id !== productId);
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
            showNotification('Removed from wishlist', 'info');
            updateWishlistCount();
        }
    }
    
    // Show Notification Toast
    function showNotification(message, type = 'success') {
        const toast = document.createElement('div');
        const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
        const icon = type === 'success' ? 'bi-check-circle' : type === 'error' ? 'bi-x-circle' : 'bi-info-circle';
        
        toast.className = `fixed top-24 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-2xl flex items-center gap-3 z-[70] animate-slide-down`;
        toast.innerHTML = `<i class="bi ${icon}"></i> ${message}`;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-x-full');
            toast.classList.remove('animate-slide-down');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
    
    // Update Cart Count
    function updateCartCount(count) {
        const cartBadges = document.querySelectorAll('[data-cart-count]');
        cartBadges.forEach(badge => {
            if (count > 0) {
                badge.textContent = count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        });
    }
    
    // Quick View Modal
    function quickView(productId) {
        // Implement quick view modal logic
        console.log('Quick view for product:', productId);
    }
    
    // Lazy Load Images
    document.addEventListener('DOMContentLoaded', function() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('opacity-0');
                    observer.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    });
</script>

</body>
</html>

<?php
$footerSiteName = getSiteDisplayName(SITE_NAME);
[$footerSiteNamePrimary, $footerSiteNameSecondary] = getSiteNameParts(SITE_NAME);
$footerDescription = getSetting('site_description', 'Premium jewelry store for watches, rings, earrings, glasses, and chains.');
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
$allowedFooterCategories = getStoreCategoryOptions();
$footerCategoriesResult = @$conn->query("SELECT category FROM products WHERE status = 'active' AND category IS NOT NULL AND category != '' GROUP BY category ORDER BY COUNT(*) DESC, category ASC LIMIT 6");
if ($footerCategoriesResult instanceof mysqli_result) {
    while ($row = $footerCategoriesResult->fetch_assoc()) {
        if (in_array($row['category'], $allowedFooterCategories, true)) {
            $footerCategories[] = $row['category'];
        }
    }
}

if (empty($footerCategories)) {
    $footerCategories = $allowedFooterCategories;
}
?>
</main>

<!-- Main Footer -->
<footer class="bg-black text-white pt-6 pb-4">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pb-5 border-b border-white/10">
            <!-- Brand Column -->
            <div data-aos="fade-up" data-aos-delay="100" class="space-y-3">
                <a href="index.php" class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full flex items-center justify-center">
                        <span class="text-white font-playfair font-bold text-lg"><?php echo strtoupper(substr($footerSiteNamePrimary, 0, 1)); ?></span>
                    </div>
                    <span class="text-lg font-playfair font-bold"><?php echo htmlspecialchars($footerSiteNamePrimary); ?><?php if ($footerSiteNameSecondary !== ''): ?><span class="text-gold-400"><?php echo htmlspecialchars(' ' . $footerSiteNameSecondary); ?></span><?php endif; ?></span>
                </a>
                <p class="hidden md:block text-gray-400 text-sm leading-relaxed max-w-md">
                    <?php echo htmlspecialchars($footerDescription); ?>
                </p>
                <div class="flex gap-3">
                    <?php foreach ($footerSocialLinks as $icon => $url): ?>
                        <?php if (!empty($url)): ?>
                            <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" rel="noopener noreferrer" class="w-8 h-8 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold-500 transition group">
                                <i class="bi bi-<?php echo $icon; ?> text-gray-400 group-hover:text-white transition"></i>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Quick Links -->
            <div data-aos="fade-up" data-aos-delay="200">
                <h4 class="text-base font-semibold mb-3">Quick Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="index.php" class="text-gray-400 hover:text-gold-400 transition">Home</a></li>
                    <li><a href="products.php" class="text-gray-400 hover:text-gold-400 transition">Shop</a></li>
                    <li><a href="about.php" class="text-gray-400 hover:text-gold-400 transition">About</a></li>
                    <li><a href="contact.php" class="text-gray-400 hover:text-gold-400 transition">Contact</a></li>
                </ul>
            </div>

            <!-- Shop + Contact -->
            <div data-aos="fade-up" data-aos-delay="300">
                <h4 class="text-base font-semibold mb-3">Shop & Contact</h4>
                <ul class="space-y-2 text-sm">
                    <?php foreach (array_slice($footerCategories, 0, 3) as $footerCategory): ?>
                        <li>
                            <a href="products.php?category=<?php echo urlencode($footerCategory); ?>" class="text-gray-400 hover:text-gold-400 transition">
                                <?php echo htmlspecialchars($footerCategory); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <li><a href="tel:<?php echo htmlspecialchars($footerPhoneHref); ?>" class="text-gray-400 hover:text-gold-400 transition"><?php echo htmlspecialchars($footerPhone); ?></a></li>
                    <li><a href="mailto:<?php echo htmlspecialchars($footerEmail); ?>" class="text-gray-400 hover:text-gold-400 transition"><?php echo htmlspecialchars($footerEmail); ?></a></li>
                    <li><span class="text-gray-500 text-xs"><?php echo nl2br(htmlspecialchars($footerAddress)); ?></span></li>
                </ul>
            </div>
        </div>

        <div class="pt-4 flex flex-col md:flex-row items-center justify-between gap-2 text-center md:text-left">
            <p class="text-gray-500 text-xs">&copy; <?php echo date('Y'); ?> <span class="text-gold-400"><?php echo htmlspecialchars($footerSiteName); ?></span>. All rights reserved.</p>
            <div class="flex justify-center flex-wrap gap-3 text-xs">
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

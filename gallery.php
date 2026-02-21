<?php
/**
 * Syre Bijouteries - Gallery Page
 * Showcase of Premium Store Collection
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Gallery';

function categoryToSlug($value) {
    $slug = strtolower(trim((string) $value));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

function getGalleryProductImage($product) {
    if (!empty($product['main_image'])) {
        if (filter_var($product['main_image'], FILTER_VALIDATE_URL)) {
            return $product['main_image'];
        }
        return SITE_URL . '/uploads/products/' . $product['main_image'];
    }

    return 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&q=80';
}

// Get products for gallery
$featured_products = $conn->query("SELECT * FROM products WHERE status = 'active' ORDER BY featured DESC, views DESC, created_at DESC LIMIT 24");

// Dynamic categories for filtering
$categories = ['all' => 'All Collections'];
$categoriesResult = $conn->query("SELECT DISTINCT category FROM products WHERE status = 'active' AND category IS NOT NULL AND category != '' ORDER BY category ASC");
if ($categoriesResult) {
    while ($row = $categoriesResult->fetch_assoc()) {
        $categories[categoryToSlug($row['category'])] = $row['category'];
    }
}

$instagramUrl = getSetting('social_instagram', '');

include __DIR__ . '/includes/header.php';
?>

<!-- Gallery Hero Section -->
<section class="site-hero-bg relative bg-gradient-to-br from-gray-900 via-black to-gray-900 py-20 overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-gold-400/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto">
            <span class="inline-block px-4 py-2 bg-gold-500/20 text-gold-400 rounded-full text-sm font-medium mb-4" data-aos="fade-up">
                <i class="bi bi-collection mr-2"></i>Gallery
            </span>
            <h1 class="text-4xl md:text-5xl font-playfair font-bold text-white mb-6" data-aos="fade-up" data-aos-delay="100">
                Our <span class="text-gold-400">Store Collection</span>
            </h1>
            <p class="text-gray-400 text-lg" data-aos="fade-up" data-aos-delay="200">
                Explore our curated selection of jewelry and lifestyle accessories. Each product in our gallery is selected for craftsmanship, quality, and style.
            </p>
        </div>
    </div>
</section>

<!-- Category Filter Tabs -->
<section class="bg-gray-50 py-8 sticky top-0 z-40 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-center gap-3 flex-wrap">
            <?php foreach ($categories as $slug => $name): ?>
            <button 
                onclick="filterGallery('<?php echo $slug; ?>')"
                class="gallery-filter-btn px-5 py-2.5 rounded-full text-sm font-medium transition-all duration-300 <?php echo $slug === 'all' ? 'bg-gold-500 text-white shadow-lg shadow-gold-500/30' : 'bg-white text-gray-600 hover:bg-gold-50 hover:text-gold-600 border border-gray-200'; ?>"
                data-filter="<?php echo $slug; ?>">
                <?php echo $name; ?>
            </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Main Gallery Grid -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <!-- Gallery Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
            <div class="text-center p-6 bg-gray-50 rounded-2xl" data-aos="fade-up">
                <div class="text-3xl font-bold text-gold-600 mb-2">
                    <?php echo $featured_products ? $featured_products->num_rows : 0; ?>+
                </div>
                <p class="text-gray-600">Featured Pieces</p>
            </div>
            <div class="text-center p-6 bg-gray-50 rounded-2xl" data-aos="fade-up" data-aos-delay="100">
                <div class="text-3xl font-bold text-gold-600 mb-2"><?php echo max(0, count($categories) - 1); ?></div>
                <p class="text-gray-600">Categories</p>
            </div>
            <div class="text-center p-6 bg-gray-50 rounded-2xl" data-aos="fade-up" data-aos-delay="200">
                <div class="text-3xl font-bold text-gold-600 mb-2">50+</div>
                <p class="text-gray-600">Top Brands</p>
            </div>
            <div class="text-center p-6 bg-gray-50 rounded-2xl" data-aos="fade-up" data-aos-delay="300">
                <div class="text-3xl font-bold text-gold-600 mb-2">100%</div>
                <p class="text-gray-600">Authentic</p>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="gallery-grid">
            <?php if ($featured_products && $featured_products->num_rows > 0): ?>
                <?php while ($product = $featured_products->fetch_assoc()): ?>
                <div class="gallery-item group relative overflow-hidden rounded-2xl bg-gray-100 aspect-square" 
                     data-category="<?php echo htmlspecialchars(categoryToSlug($product['category'] ?? 'all')); ?>"
                     data-aos="zoom-in">
                    <!-- Product Image -->
                    <img src="<?php echo getGalleryProductImage($product); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    
                    <!-- Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            <p class="text-gold-400 text-sm font-medium mb-1"><?php echo htmlspecialchars($product['brand'] ?? 'Premium'); ?></p>
                            <h3 class="text-white font-semibold text-lg mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p class="text-white font-bold text-xl mb-4"><?php echo formatPrice($product['sale_price'] ?: $product['price']); ?></p>
                            
                            <div class="flex gap-3">
                                <a href="<?php echo SITE_URL; ?>/product-detail.php?<?php echo !empty($product['slug']) ? 'slug=' . urlencode($product['slug']) : 'id=' . (int) $product['id']; ?>" 
                                   class="flex-1 py-2.5 bg-gold-500 text-white text-center rounded-lg font-medium hover:bg-gold-600 transition">
                                    View Details
                                </a>
                                <button onclick="quickAddToCart(<?php echo $product['id']; ?>)" 
                                        class="w-12 h-10 bg-white/20 backdrop-blur-sm rounded-lg flex items-center justify-center hover:bg-white/30 transition">
                                    <i class="bi bi-cart-plus text-white text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick View Button -->
                    <button onclick='openLightbox(<?php echo json_encode(getGalleryProductImage($product)); ?>, <?php echo json_encode($product['name']); ?>)'
                            class="absolute top-4 right-4 w-10 h-10 bg-white/90 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transform scale-75 group-hover:scale-100 transition-all duration-300 hover:bg-gold-500 hover:text-white">
                        <i class="bi bi-zoom-in"></i>
                    </button>
                    
                    <!-- Featured Badge -->
                    <?php if ($product['featured']): ?>
                    <div class="absolute top-4 left-4 px-3 py-1 bg-gold-500 text-white text-xs font-medium rounded-full">
                        Featured
                    </div>
                    <?php endif; ?>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
            <!-- Empty State -->
            <div class="col-span-full text-center py-20">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="bi bi-images text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Gallery Coming Soon</h3>
                <p class="text-gray-500 mb-6">We're curating our collection. Check back soon!</p>
                <a href="<?php echo SITE_URL; ?>/products.php" class="inline-flex items-center gap-2 px-6 py-3 bg-gold-500 text-white rounded-lg hover:bg-gold-600 transition">
                    Browse Products <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <?php endif; ?>
        </div>

        <!-- Load More Button (If needed) -->
        <div class="text-center mt-12" id="load-more-container">
            <a href="<?php echo SITE_URL; ?>/products.php" 
               class="inline-flex items-center gap-2 px-8 py-4 bg-gray-900 text-white rounded-full font-medium hover:bg-gold-500 transition-all duration-300 shadow-lg hover:shadow-gold-500/30">
                View All Products
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Instagram-Style CTA -->
<section class="py-16 bg-gradient-to-br from-gray-900 to-black relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-10 left-10 w-72 h-72 bg-gold-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-2xl mx-auto">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-gold-500/20 rounded-full mb-6" data-aos="fade-up">
                <i class="bi bi-instagram text-gold-400 text-xl"></i>
                <span class="text-gold-400 font-medium">Follow Us</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-playfair font-bold text-white mb-4" data-aos="fade-up" data-aos-delay="100">
                Stay Connected with <span class="text-gold-400">Syre Bijouteries</span>
            </h2>
            <p class="text-gray-400 mb-8" data-aos="fade-up" data-aos-delay="200">
                Follow us on Instagram for the latest arrivals, styling tips, and exclusive behind-the-scenes content.
            </p>
            <a href="<?php echo !empty($instagramUrl) ? htmlspecialchars($instagramUrl) : '#'; ?>" <?php echo !empty($instagramUrl) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?> class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-purple-500 via-pink-500 to-orange-500 text-white rounded-full font-semibold hover:shadow-lg hover:shadow-pink-500/30 transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-instagram text-xl"></i>
                @SyreBijouteries
            </a>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 z-50 bg-black/95 hidden items-center justify-center p-4" onclick="closeLightbox(event)">
    <button onclick="closeLightbox(event)" class="absolute top-6 right-6 w-12 h-12 bg-white/10 rounded-full flex items-center justify-center text-white hover:bg-white/20 transition">
        <i class="bi bi-x-lg text-2xl"></i>
    </button>
    <div class="max-w-4xl max-h-[90vh] relative" onclick="event.stopPropagation()">
        <img id="lightbox-image" src="" alt="" class="max-w-full max-h-[80vh] object-contain rounded-xl">
        <p id="lightbox-caption" class="text-white text-center mt-4 text-lg font-medium"></p>
    </div>
</div>

<script>
// Filter Gallery
function filterGallery(category) {
    const items = document.querySelectorAll('.gallery-item');
    const buttons = document.querySelectorAll('.gallery-filter-btn');
    
    // Update active button
    buttons.forEach(btn => {
        if (btn.dataset.filter === category) {
            btn.classList.add('bg-gold-500', 'text-white', 'shadow-lg', 'shadow-gold-500/30');
            btn.classList.remove('bg-white', 'text-gray-600', 'border', 'border-gray-200');
        } else {
            btn.classList.remove('bg-gold-500', 'text-white', 'shadow-lg', 'shadow-gold-500/30');
            btn.classList.add('bg-white', 'text-gray-600', 'border', 'border-gray-200');
        }
    });
    
    // Filter items
    items.forEach(item => {
        const itemCategory = item.dataset.category;
        if (category === 'all' || itemCategory === category) {
            item.style.display = 'block';
            item.classList.add('animate-fadeIn');
        } else {
            item.style.display = 'none';
        }
    });
}

// Lightbox Functions
function openLightbox(src, caption) {
    const lightbox = document.getElementById('lightbox');
    const image = document.getElementById('lightbox-image');
    const captionEl = document.getElementById('lightbox-caption');
    
    image.src = src;
    captionEl.textContent = caption;
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeLightbox(event) {
    if (event) event.stopPropagation();
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
    document.body.style.overflow = '';
}

// Quick Add to Cart
function quickAddToCart(productId) {
    fetch('<?php echo SITE_URL; ?>/ajax/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=1'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update cart count in header
            const cartCountEl = document.querySelector('.cart-count');
            if (cartCountEl) {
                cartCountEl.textContent = data.cartCount;
            }
            
            // Show success notification
            showNotification('Added to cart!', 'success');
        } else {
            showNotification(data.message || 'Please login to add items to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Something went wrong', 'error');
    });
}

// Simple notification
function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed bottom-6 right-6 px-6 py-4 rounded-xl shadow-2xl z-50 transform translate-y-full transition-transform duration-300 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white font-medium`;
    notification.innerHTML = `<i class="bi ${type === 'success' ? 'bi-check-circle' : 'bi-exclamation-circle'} mr-2"></i>${message}`;
    document.body.appendChild(notification);
    
    setTimeout(() => notification.style.transform = 'translateY(0)', 100);
    setTimeout(() => {
        notification.style.transform = 'translateY(100%)';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Keyboard navigation for lightbox
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});
</script>

<style>
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}
.animate-fadeIn {
    animation: fadeIn 0.3s ease-out;
}
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>

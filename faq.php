<?php
/**
 * Syre Bijouteries - FAQ Page
 */
$pageTitle = 'Frequently Asked Questions';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="site-hero-bg relative bg-gradient-to-br from-gray-900 via-black to-gray-800 py-16 overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-gold-400/10 rounded-full blur-3xl animate-blob animation-delay-300"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <nav class="flex justify-center items-center gap-2 text-sm mb-6 text-gray-400">
                <a href="index.php" class="hover:text-gold-400 transition">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gold-400">FAQ</span>
            </nav>
            
            <h1 class="text-4xl md:text-5xl font-playfair font-bold text-white mb-4">
                Frequently Asked <span class="bg-gradient-to-r from-gold-400 to-gold-500 bg-clip-text text-transparent">Questions</span>
            </h1>
            <p class="text-gray-400 text-lg">
                Find answers to common questions about our products, orders, and policies.
            </p>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-8 bg-white border-b border-gray-100">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">
            <div class="relative">
                <input type="text" id="faq-search" placeholder="Search for answers..." 
                       class="w-full px-6 py-4 pl-14 rounded-full border-2 border-gray-200 focus:border-gold-500 focus:outline-none transition text-lg">
                <i class="bi bi-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-400 text-xl"></i>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Categories -->
<section class="py-8 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-center gap-3">
            <button onclick="filterFAQ('all')" class="faq-filter active px-6 py-3 rounded-full bg-gold-500 text-white font-medium transition hover:bg-gold-600" data-category="all">
                <i class="bi bi-grid mr-2"></i>All
            </button>
            <button onclick="filterFAQ('orders')" class="faq-filter px-6 py-3 rounded-full bg-white text-gray-700 font-medium transition hover:bg-gold-50 border border-gray-200" data-category="orders">
                <i class="bi bi-bag mr-2"></i>Orders & Shipping
            </button>
            <button onclick="filterFAQ('products')" class="faq-filter px-6 py-3 rounded-full bg-white text-gray-700 font-medium transition hover:bg-gold-50 border border-gray-200" data-category="products">
                <i class="bi bi-gem mr-2"></i>Products
            </button>
            <button onclick="filterFAQ('payment')" class="faq-filter px-6 py-3 rounded-full bg-white text-gray-700 font-medium transition hover:bg-gold-50 border border-gray-200" data-category="payment">
                <i class="bi bi-credit-card mr-2"></i>Payment
            </button>
            <button onclick="filterFAQ('returns')" class="faq-filter px-6 py-3 rounded-full bg-white text-gray-700 font-medium transition hover:bg-gold-50 border border-gray-200" data-category="returns">
                <i class="bi bi-arrow-repeat mr-2"></i>Returns & Refunds
            </button>
            <button onclick="filterFAQ('care')" class="faq-filter px-6 py-3 rounded-full bg-white text-gray-700 font-medium transition hover:bg-gold-50 border border-gray-200" data-category="care">
                <i class="bi bi-tools mr-2"></i>Product Care
            </button>
        </div>
    </div>
</section>

<!-- FAQ Content -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            
            <!-- Orders & Shipping FAQs -->
            <div class="mb-12" data-aos="fade-up">
                <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                        <i class="bi bi-bag"></i>
                    </span>
                    Orders & Shipping
                </h2>
                
                <div class="space-y-4 faq-items">
                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="orders">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">How long does shipping take?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                <strong>Within Lagos:</strong> 1-2 business days<br>
                                <strong>Outside Lagos:</strong> 3-5 business days<br><br>
                                Orders are processed within 1 business day after payment confirmation. All products are carefully inspected and secured in premium packaging before shipping.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="orders">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">Do you offer free shipping?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                Yes! We offer <strong>FREE insured shipping</strong> on all orders above ₦500,000 within Nigeria. All shipments include insurance coverage for your peace of mind.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products FAQs -->
            <div class="mb-12" data-aos="fade-up" data-aos-delay="100">
                <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                        <i class="bi bi-gem"></i>
                    </span>
                    Products
                </h2>
                
                <div class="space-y-4 faq-items">
                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="products">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">Are your products authentic and quality-checked?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                Yes. All products are quality-checked and sourced from trusted distributors. Eligible items include authenticity details, original packaging, and warranty support.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="products">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">What warranty do your products come with?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                <strong>Watches (Men/Women/Unisex - Classic/Luxury/Smart):</strong> Up to 2-year manufacturer warranty<br>
                                <strong>Jewelry & Accessories:</strong> 6-12 month store warranty (where applicable)<br>
                                <strong>Eyewear & Fashion Pieces:</strong> Product-specific warranty coverage
                            </p>
                        </div>
                    </div>

                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="products">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">How do I choose the right size and fit?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                <strong>Rings:</strong> Follow our size chart and measurement guide.<br>
                                <strong>Glasses, Chains, and Earrings:</strong> Product dimensions are listed on each product page.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment FAQs -->
            <div class="mb-12" data-aos="fade-up" data-aos-delay="200">
                <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                        <i class="bi bi-credit-card"></i>
                    </span>
                    Payment
                </h2>
                
                <div class="space-y-4 faq-items">
                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="payment">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">What payment methods do you accept?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                We accept Bank Transfer, Debit/Credit Cards (Visa, Mastercard), Mobile Banking, and Pay on Delivery (Lagos only).
                            </p>
                        </div>
                    </div>

                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="payment">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">Do you offer installment payments?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                Yes. For premium orders above NGN 1,000,000, we offer flexible 3-month and 6-month payment plans. Contact us for details.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Returns FAQs -->
            <div class="mb-12" data-aos="fade-up" data-aos-delay="300">
                <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                        <i class="bi bi-arrow-repeat"></i>
                    </span>
                    Returns & Refunds
                </h2>
                
                <div class="space-y-4 faq-items">
                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="returns">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">What is your return policy?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                We offer a <strong>14-day return policy</strong>. Items must be unused, in original packaging, and returned with all tags attached.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="returns">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">How do I initiate a return?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                Contact us at returns@syrebijouteries.com with your order number and reason for return. We'll arrange secure pickup and process your refund within 5-7 business days.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Care FAQs -->
            <div class="mb-12" data-aos="fade-up" data-aos-delay="400">
                <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-12 h-12 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                        <i class="bi bi-tools"></i>
                    </span>
                    Product Care
                </h2>
                
                <div class="space-y-4 faq-items">
                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="care">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">How should I care for jewelry and accessories?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                Store jewelry in a dry pouch, avoid harsh chemicals, and wipe with a soft cloth after use. Keep accessories away from prolonged moisture and perfumes.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="care">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">Can I wear these products in water?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                Most jewelry and fashion accessories are not designed for swimming.<br>
                                Remove earrings, rings, chains, and glasses before bathing or swimming.<br>
                                For watches, follow the product page water-resistance guidance (Classic/Luxury/Smart models vary).<br>
                                Always dry products immediately if exposed to moisture.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden" data-category="care">
                        <button class="faq-toggle w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition" onclick="toggleFAQ(this)">
                            <span class="font-semibold text-gray-900 pr-4">Do you offer product maintenance services?</span>
                            <i class="bi bi-plus-lg text-gold-500 text-xl flex-shrink-0 transition-transform"></i>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-600 leading-relaxed">
                                Yes. We offer support for resizing, strap replacement, basic polishing, and care recommendations depending on product type.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Still Have Questions CTA -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center" data-aos="fade-up">
            <div class="bg-gradient-to-r from-gold-500 to-gold-400 rounded-3xl p-10 md:p-12">
                <h2 class="text-3xl font-playfair font-bold text-black mb-4">Still Have Questions?</h2>
                <p class="text-black/80 mb-8">
                    Our product specialists are here to help. Reach out to us via any of these channels.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="contact.php" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-black text-gold-400 font-semibold rounded-full hover:bg-gray-900 transition">
                        <i class="bi bi-envelope"></i>
                        Contact Us
                    </a>
                    <a href="https://wa.me/2348000000000" target="_blank" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-green-500 text-white font-semibold rounded-full hover:bg-green-600 transition">
                        <i class="bi bi-whatsapp"></i>
                        WhatsApp Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('i');
    document.querySelectorAll('.faq-content').forEach(item => {
        if (item !== content) {
            item.classList.add('hidden');
            item.previousElementSibling.querySelector('i').classList.remove('rotate-45');
        }
    });
    content.classList.toggle('hidden');
    icon.classList.toggle('rotate-45');
}

function filterFAQ(category) {
    document.querySelectorAll('.faq-filter').forEach(btn => {
        if (btn.dataset.category === category) {
            btn.classList.remove('bg-white', 'text-gray-700', 'border', 'border-gray-200');
            btn.classList.add('bg-gold-500', 'text-white');
        } else {
            btn.classList.add('bg-white', 'text-gray-700', 'border', 'border-gray-200');
            btn.classList.remove('bg-gold-500', 'text-white');
        }
    });
    document.querySelectorAll('.faq-item').forEach(item => {
        item.style.display = (category === 'all' || item.dataset.category === category) ? 'block' : 'none';
    });
}

document.getElementById('faq-search').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    document.querySelectorAll('.faq-item').forEach(item => {
        item.style.display = item.textContent.toLowerCase().includes(searchTerm) ? 'block' : 'none';
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>

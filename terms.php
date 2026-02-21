<?php
/**
 * Syre Bijouteries - Terms of Service Page
 */
$pageTitle = 'Terms of Service';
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
                <span class="text-gold-400">Terms of Service</span>
            </nav>
            
            <h1 class="text-4xl md:text-5xl font-playfair font-bold text-white mb-4">
                Terms of <span class="bg-gradient-to-r from-gold-400 to-gold-500 bg-clip-text text-transparent">Service</span>
            </h1>
            <p class="text-gray-400 text-lg">
                Please read these terms carefully before using our website and services.
            </p>
            <p class="text-gray-500 mt-4 text-sm">
                <i class="bi bi-calendar3 mr-2"></i>Last Updated: January 21, 2026
            </p>
        </div>
    </div>
</section>

<!-- Terms Content -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12" data-aos="fade-up">
                
                <!-- Agreement -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-file-text"></i>
                        </span>
                        Agreement to Terms
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        By accessing or using the Syre Bijouteries website ("Site") and purchasing our products, you agree to be bound by these Terms of Service ("Terms"). If you do not agree to these Terms, please do not use our Site or services. These Terms constitute a legally binding agreement between you and Syre Bijouteries.
                    </p>
                </div>

                <!-- Eligibility -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-person-check"></i>
                        </span>
                        Eligibility
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        To use our Site and make purchases, you must:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4 mt-2">
                        <li>Be at least 18 years of age</li>
                        <li>Have the legal capacity to enter into a binding agreement</li>
                        <li>Provide accurate and complete information when creating an account or placing an order</li>
                        <li>Be a resident of Nigeria or a country where we offer shipping</li>
                    </ul>
                </div>

                <!-- Account Registration -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-person-plus"></i>
                        </span>
                        Account Registration
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        When you create an account with us, you agree to:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                        <li>Provide accurate, current, and complete information</li>
                        <li>Maintain and update your information as needed</li>
                        <li>Keep your password confidential and secure</li>
                        <li>Accept responsibility for all activities under your account</li>
                        <li>Notify us immediately of any unauthorized access</li>
                    </ul>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        We reserve the right to suspend or terminate accounts that violate these Terms or engage in fraudulent activity.
                    </p>
                </div>

                <!-- Products & Orders -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-bag"></i>
                        </span>
                        Products & Orders
                    </h2>
                    
                    <h3 class="text-lg font-semibold text-gray-800 mt-6 mb-3">Product Information</h3>
                    <p class="text-gray-600 leading-relaxed">
                        We strive to display our products as accurately as possible. However, colors may vary slightly due to monitor settings and photography. Product descriptions are for informational purposes and do not constitute a warranty. Product specifications are provided by manufacturers and suppliers.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800 mt-6 mb-3">Pricing</h3>
                    <p class="text-gray-600 leading-relaxed">
                        All prices are listed in Nigerian Naira (₦) and are subject to change without notice. We are not responsible for pricing errors. If we discover an error, we will notify you and offer to cancel the order or provide the correct price.
                    </p>

                    <h3 class="text-lg font-semibold text-gray-800 mt-6 mb-3">Order Acceptance</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Placing an order constitutes an offer to purchase. We reserve the right to accept or decline any order for any reason, including:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4 mt-2">
                        <li>Product availability issues</li>
                        <li>Pricing or description errors</li>
                        <li>Suspected fraudulent activity</li>
                        <li>Quantity limits on certain products</li>
                    </ul>
                </div>

                <!-- Payment -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-credit-card"></i>
                        </span>
                        Payment Terms
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        We accept the following payment methods:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                        <li>Bank transfer (Mobile/Internet banking)</li>
                        <li>Debit/Credit cards (Visa, Mastercard)</li>
                        <li>Payment on delivery (select locations)</li>
                    </ul>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        Full payment is required before order processing and shipment. For bank transfers, orders are processed after payment confirmation. Payment information is processed securely through our trusted payment partners.
                    </p>
                </div>

                <!-- Shipping & Delivery -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-truck"></i>
                        </span>
                        Shipping & Delivery
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        We offer shipping across Nigeria with the following terms:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                        <li><strong>Processing Time:</strong> 1-2 business days after payment confirmation</li>
                        <li><strong>Delivery Time:</strong> 2-5 business days within Lagos; 3-7 business days outside Lagos</li>
                        <li><strong>Free Shipping:</strong> Orders above ₦100,000 qualify for free delivery within Nigeria</li>
                        <li><strong>Tracking:</strong> A tracking number will be provided via email/SMS once shipped</li>
                    </ul>
                    <p class="text-gray-600 leading-relaxed mt-4">
                        Delivery times are estimates and may vary due to factors beyond our control. We are not liable for delays caused by courier services, weather, or unforeseen circumstances.
                    </p>
                </div>

                <!-- Returns & Refunds -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-arrow-repeat"></i>
                        </span>
                        Returns & Refunds
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        We want you to be completely satisfied with your purchase. Please review our return policy:
                    </p>
                    
                    <h3 class="text-lg font-semibold text-gray-800 mt-4 mb-2">Eligible Returns</h3>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                        <li>Items must be returned within 7 days of delivery</li>
                        <li>Products must be unused, unwashed, and in original packaging</li>
                        <li>Original tags and packaging must be intact</li>
                        <li>Proof of purchase required (order number or receipt)</li>
                    </ul>

                    <h3 class="text-lg font-semibold text-gray-800 mt-4 mb-2">Non-Returnable Items</h3>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                        <li>Used, worn, or altered products</li>
                        <li>Items without original packaging</li>
                        <li>Customized or special orders</li>
                        <li>Sale items (final sale)</li>
                    </ul>

                    <h3 class="text-lg font-semibold text-gray-800 mt-4 mb-2">Refund Process</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Once we receive and inspect your return, we will process your refund within 5-7 business days. Refunds will be issued to the original payment method. Shipping fees are non-refundable.
                    </p>
                </div>

                <!-- Intellectual Property -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-c-circle"></i>
                        </span>
                        Intellectual Property
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        All content on this Site, including but not limited to text, graphics, logos, images, product descriptions, and software, is the property of Syre Bijouteries and is protected by copyright and other intellectual property laws. You may not reproduce, distribute, modify, or create derivative works without our express written consent.
                    </p>
                </div>

                <!-- Prohibited Activities -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-x-circle"></i>
                        </span>
                        Prohibited Activities
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        You agree not to:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                        <li>Use the Site for any unlawful purpose</li>
                        <li>Attempt to gain unauthorized access to our systems</li>
                        <li>Transmit viruses or malicious code</li>
                        <li>Scrape or harvest data from our Site</li>
                        <li>Submit false or misleading information</li>
                        <li>Engage in fraudulent transactions</li>
                        <li>Resell our products commercially without authorization</li>
                    </ul>
                </div>

                <!-- Limitation of Liability -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-exclamation-triangle"></i>
                        </span>
                        Limitation of Liability
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        To the fullest extent permitted by law, Syre Bijouteries shall not be liable for any indirect, incidental, special, consequential, or punitive damages arising from your use of the Site or products. Our total liability shall not exceed the amount paid for the specific product or service in question.
                    </p>
                </div>

                <!-- Governing Law -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-bank"></i>
                        </span>
                        Governing Law
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        These Terms shall be governed by and construed in accordance with the laws of the Federal Republic of Nigeria. Any disputes arising from these Terms shall be subject to the exclusive jurisdiction of the courts of Lagos, Nigeria.
                    </p>
                </div>

                <!-- Changes to Terms -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-pencil-square"></i>
                        </span>
                        Changes to Terms
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        We reserve the right to modify these Terms at any time. Changes will be effective immediately upon posting to the Site. Your continued use of the Site following any changes constitutes acceptance of the new Terms. We encourage you to review these Terms periodically.
                    </p>
                </div>

                <!-- Contact -->
                <div class="bg-gold-50 rounded-xl p-6 border border-gold-200">
                    <h2 class="text-xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <i class="bi bi-envelope text-gold-600"></i>
                        Questions?
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        If you have any questions about these Terms of Service, please contact us:
                    </p>
                    <div class="space-y-2 text-gray-600">
                        <p><strong>Email:</strong> <a href="mailto:legal@syrebijouteries.com" class="text-gold-600 hover:text-gold-700">legal@syrebijouteries.com</a></p>
                        <p><strong>Phone:</strong> <a href="tel:+2348000000000" class="text-gold-600 hover:text-gold-700">+234 800 000 0000</a></p>
                        <p><strong>Address:</strong> 45 Victoria Island, Lagos, Nigeria</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>


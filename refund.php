<?php
/**
 * Syre Bijouteries - Refund Policy Page
 */
$pageTitle = 'Refund Policy';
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
                <span class="text-gold-400">Refund Policy</span>
            </nav>
            
            <h1 class="text-4xl md:text-5xl font-playfair font-bold text-white mb-4">
                Refund <span class="bg-gradient-to-r from-gold-400 to-gold-500 bg-clip-text text-transparent">Policy</span>
            </h1>
            <p class="text-gray-400 text-lg">
                We want you to be completely satisfied with your purchase. Read our refund policy below.
            </p>
            <p class="text-gray-500 mt-4 text-sm">
                <i class="bi bi-calendar3 mr-2"></i>Last Updated: January 21, 2026
            </p>
        </div>
    </div>
</section>

<!-- Refund Policy Content -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            
            <!-- Quick Summary Cards -->
            <div class="grid md:grid-cols-3 gap-6 mb-12" data-aos="fade-up">
                <div class="bg-white rounded-2xl p-6 text-center shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-gold-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-calendar-check text-3xl text-gold-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">7-Day Returns</h3>
                    <p class="text-gray-600 text-sm">Return eligible items within 7 days of delivery</p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 text-center shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-gold-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-clock-history text-3xl text-gold-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">5-7 Day Processing</h3>
                    <p class="text-gray-600 text-sm">Refunds processed within 5-7 business days</p>
                </div>
                
                <div class="bg-white rounded-2xl p-6 text-center shadow-lg border border-gray-100">
                    <div class="w-16 h-16 bg-gold-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-shield-check text-3xl text-gold-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Quality Guarantee</h3>
                    <p class="text-gray-600 text-sm">100% satisfaction guaranteed on all products</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12" data-aos="fade-up">
                
                <!-- Our Commitment -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-heart"></i>
                        </span>
                        Our Commitment to You
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        At Syre Bijouteries, customer satisfaction is our top priority. We stand behind the quality of our products and want you to be completely happy with your purchase. If you're not satisfied for any reason, we're here to make it right.
                    </p>
                </div>

                <!-- Eligibility -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-check-circle"></i>
                        </span>
                        Eligible Returns
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        To be eligible for a return and refund, items must meet ALL of the following criteria:
                    </p>
                    
                    <div class="bg-green-50 border border-green-200 rounded-xl p-6 mb-4">
                        <h3 class="font-semibold text-green-800 mb-3 flex items-center gap-2">
                            <i class="bi bi-check-circle-fill"></i> Return Requirements
                        </h3>
                        <ul class="space-y-2 text-green-700">
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check text-lg"></i>
                                <span>Returned within <strong>7 days</strong> of delivery date</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check text-lg"></i>
                                <span>Item is <strong>unused, unworn, and unaltered</strong></span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check text-lg"></i>
                                <span><strong>Original packaging</strong> is intact and undamaged</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check text-lg"></i>
                                <span>All <strong>tags and labels</strong> are still attached</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-check text-lg"></i>
                                <span><strong>Proof of purchase</strong> (order number or receipt) is provided</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Non-Returnable Items -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-x-circle"></i>
                        </span>
                        Non-Returnable Items
                    </h2>
                    
                    <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                        <h3 class="font-semibold text-red-800 mb-3 flex items-center gap-2">
                            <i class="bi bi-exclamation-circle-fill"></i> The following items CANNOT be returned:
                        </h3>
                        <ul class="space-y-2 text-red-700">
                            <li class="flex items-start gap-2">
                                <i class="bi bi-x text-lg"></i>
                                <span>Items that have been <strong>worn or used</strong></span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-x text-lg"></i>
                                <span>Items that have been <strong>resized, modified, or tampered with</strong></span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-x text-lg"></i>
                                <span>Items <strong>without original packaging</strong> or tags</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-x text-lg"></i>
                                <span><strong>Sale or clearance items</strong> (marked as Final Sale)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-x text-lg"></i>
                                <span><strong>Customized or special orders</strong> made to your specifications</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-x text-lg"></i>
                                <span><strong>Earrings and personal wear items</strong> (hygiene reasons)</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <i class="bi bi-x text-lg"></i>
                                <span>Items returned <strong>after 7 days</strong> from delivery date</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- How to Return -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-box-arrow-left"></i>
                        </span>
                        How to Initiate a Return
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="flex gap-4">
                            <div class="w-10 h-10 bg-gold-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">1</div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Contact Customer Service</h4>
                                <p class="text-gray-600">Email us at <a href="mailto:returns@syrebijouteries.com" class="text-gold-600 hover:text-gold-700">returns@syrebijouteries.com</a> or message us on WhatsApp with your order number and reason for return.</p>
                            </div>
                        </div>
                        
                        <div class="flex gap-4">
                            <div class="w-10 h-10 bg-gold-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">2</div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Receive Return Authorization</h4>
                                <p class="text-gray-600">We'll review your request and send you a Return Authorization Number (RAN) within 24-48 hours if approved.</p>
                            </div>
                        </div>
                        
                        <div class="flex gap-4">
                            <div class="w-10 h-10 bg-gold-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">3</div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Pack and Ship</h4>
                                <p class="text-gray-600">Pack the item securely in its original packaging. Include the RAN number and ship to the address provided. Keep your tracking number!</p>
                            </div>
                        </div>
                        
                        <div class="flex gap-4">
                            <div class="w-10 h-10 bg-gold-500 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0">4</div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Inspection & Refund</h4>
                                <p class="text-gray-600">Once we receive and inspect the item (1-2 business days), we'll process your refund within 5-7 business days.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Refund Methods -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-cash-stack"></i>
                        </span>
                        Refund Methods
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Refunds will be issued to the <strong>original payment method</strong> used for the purchase:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 ml-4">
                        <li><strong>Bank Transfer Orders:</strong> Refund will be sent to the same bank account</li>
                        <li><strong>Card Payments:</strong> Refund will be credited to the original card (may take 5-10 business days to appear)</li>
                        <li><strong>Pay on Delivery:</strong> Refund will be processed via bank transfer</li>
                    </ul>
                </div>

                <!-- Shipping Costs -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-truck"></i>
                        </span>
                        Shipping Costs
                    </h2>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
                        <p class="text-gray-700">
                            <strong>Please Note:</strong>
                        </p>
                        <ul class="list-disc list-inside text-gray-600 space-y-2 mt-2">
                            <li>Original shipping fees paid are <strong>non-refundable</strong></li>
                            <li>Customer is responsible for <strong>return shipping costs</strong></li>
                            <li>If the return is due to our error (wrong item, defective product), we will cover return shipping</li>
                            <li>We recommend using a trackable shipping service for returns</li>
                        </ul>
                    </div>
                </div>

                <!-- Defective Products -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-exclamation-diamond"></i>
                        </span>
                        Defective or Incorrect Items
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        If you receive a defective product or an item different from what you ordered:
                    </p>
                    <ul class="list-disc list-inside text-gray-600 space-y-2 mt-2 ml-4">
                        <li>Contact us <strong>within 48 hours</strong> of delivery</li>
                        <li>Provide photos/videos of the issue</li>
                        <li>Do NOT wear, resize, or alter the item</li>
                        <li>We will arrange for a <strong>free return pickup</strong> or replacement</li>
                        <li>Full refund OR replacement will be issued upon verification</li>
                    </ul>
                </div>

                <!-- Exchanges -->
                <div class="mb-10">
                    <h2 class="text-2xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <span class="w-10 h-10 bg-gold-100 rounded-full flex items-center justify-center text-gold-600">
                            <i class="bi bi-arrow-left-right"></i>
                        </span>
                        Exchanges
                    </h2>
                    <p class="text-gray-600 leading-relaxed">
                        Want to exchange for a different item? The fastest way is to:
                    </p>
                    <ol class="list-decimal list-inside text-gray-600 space-y-2 mt-2 ml-4">
                        <li>Return the original item following our return process</li>
                        <li>Place a new order for the item you want</li>
                        <li>Once your return is processed, you'll receive your refund</li>
                    </ol>
                    <p class="text-gray-600 mt-4">
                        This ensures you get your new item faster without waiting for the return to be processed first.
                    </p>
                </div>

                <!-- Contact -->
                <div class="bg-gold-50 rounded-xl p-6 border border-gold-200">
                    <h2 class="text-xl font-playfair font-bold text-gray-900 mb-4 flex items-center gap-3">
                        <i class="bi bi-question-circle text-gold-600"></i>
                        Questions About Returns?
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Our customer service team is here to help with any questions about returns or refunds.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="mailto:returns@syrebijouteries.com" class="inline-flex items-center gap-2 px-6 py-3 bg-gold-500 text-white rounded-full hover:bg-gold-600 transition">
                            <i class="bi bi-envelope"></i>
                            returns@syrebijouteries.com
                        </a>
                        <a href="https://wa.me/2348000000000" class="inline-flex items-center gap-2 px-6 py-3 bg-green-500 text-white rounded-full hover:bg-green-600 transition">
                            <i class="bi bi-whatsapp"></i>
                            WhatsApp Us
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>


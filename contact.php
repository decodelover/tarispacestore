<?php
$pageTitle = 'Contact Us';
require_once 'includes/config.php';
require_once 'includes/functions.php';

$success = false;
$errors = [];
$contactPhone = getSetting('site_phone', '+2348000000000');
$contactPhoneHref = formatPhoneLink($contactPhone);
$contactEmail = getSetting('site_email', ADMIN_EMAIL);
$contactAddress = getSetting('site_address', 'Lagos, Nigeria');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    // Validate inputs
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($message)) $errors[] = 'Message is required';
    
    if (empty($errors)) {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
        
        if ($stmt->execute()) {
            $success = true;
            // Clear form
            $name = $email = $phone = $subject = $message = '';
        } else {
            $errors[] = 'Something went wrong. Please try again.';
        }
    }
}

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-gray-900 via-black to-gray-800 py-24 overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-gold-400/10 rounded-full blur-3xl animate-blob animation-delay-300"></div>
    </div>
    
    <!-- Floating Icons -->
    <div class="absolute inset-0 overflow-hidden">
        <i class="bi bi-envelope-heart text-gold-500/20 text-4xl absolute top-20 left-[10%] floating"></i>
        <i class="bi bi-telephone text-gold-500/20 text-3xl absolute bottom-32 right-[15%] floating floating-delay-1"></i>
        <i class="bi bi-chat-heart text-gold-500/20 text-5xl absolute top-1/2 left-[5%] floating floating-delay-2"></i>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <!-- Breadcrumb -->
            <nav class="flex justify-center items-center gap-2 text-sm mb-6 text-gray-400">
                <a href="index.php" class="hover:text-gold-400 transition">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gold-400">Contact Us</span>
            </nav>
            
            <span class="inline-block px-4 py-2 bg-gold-500/20 text-gold-400 rounded-full text-sm font-medium mb-6">
                <i class="bi bi-headset mr-2"></i>Get In Touch
            </span>
            
            <h1 class="text-4xl md:text-6xl font-playfair font-bold text-white mb-6">
                We'd Love to <span class="gradient-text">Hear From You</span>
            </h1>
            <p class="text-gray-400 text-xl">
                Have questions, feedback, or just want to say hi? We're here to help!
            </p>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="py-12 bg-white -mt-12 relative z-20">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <!-- Phone -->
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center hover:shadow-2xl transition transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-telephone-fill text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-playfair font-bold text-gray-900 mb-2">Call Us</h3>
                <p class="text-gray-500 text-sm mb-4">We're available Mon-Sat, 9AM-8PM</p>
                <a href="tel:<?php echo htmlspecialchars($contactPhoneHref); ?>" class="text-gold-500 font-semibold text-lg hover:text-gold-600 transition">
                    <?php echo htmlspecialchars($contactPhone); ?>
                </a>
            </div>
            
            <!-- Email -->
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center hover:shadow-2xl transition transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-envelope-fill text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-playfair font-bold text-gray-900 mb-2">Email Us</h3>
                <p class="text-gray-500 text-sm mb-4">We'll respond within 24 hours</p>
                <a href="mailto:<?php echo htmlspecialchars($contactEmail); ?>" class="text-gold-500 font-semibold text-lg hover:text-gold-600 transition">
                    <?php echo htmlspecialchars($contactEmail); ?>
                </a>
            </div>
            
            <!-- Location -->
            <div class="bg-white rounded-2xl shadow-xl p-8 text-center hover:shadow-2xl transition transform hover:-translate-y-2" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-geo-alt-fill text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-playfair font-bold text-gray-900 mb-2">Visit Us</h3>
                <p class="text-gray-500 text-sm mb-4">Our main showroom location</p>
                <p class="text-gold-500 font-semibold">
                    <?php echo nl2br(htmlspecialchars($contactAddress)); ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Map -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
            <!-- Contact Form -->
            <div class="bg-white rounded-3xl shadow-xl p-8 lg:p-10" data-aos="fade-right">
                <div class="mb-8">
                    <span class="text-gold-500 font-semibold uppercase tracking-wider text-sm">Send a Message</span>
                    <h2 class="text-3xl font-playfair font-bold text-gray-900 mt-2">
                        Let's Start a <span class="gradient-text">Conversation</span>
                    </h2>
                </div>
                
                <?php if ($success): ?>
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 animate-slide-down">
                        <div class="flex items-center gap-3">
                            <i class="bi bi-check-circle-fill text-xl"></i>
                            <div>
                                <p class="font-semibold">Message Sent Successfully!</p>
                                <p class="text-sm">We'll get back to you as soon as possible.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($errors)): ?>
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 animate-slide-down">
                        <div class="flex items-start gap-3">
                            <i class="bi bi-exclamation-circle-fill text-xl mt-0.5"></i>
                            <div>
                                <p class="font-semibold">Please fix the following errors:</p>
                                <ul class="text-sm mt-1 list-disc list-inside">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?php echo $error; ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                            <div class="relative">
                                <i class="bi bi-person absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="text" name="name" value="<?php echo htmlspecialchars($name ?? ''); ?>" required
                                       placeholder="Enter your name"
                                       class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-gold-500 focus:outline-none transition">
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                            <div class="relative">
                                <i class="bi bi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required
                                       placeholder="Enter your email"
                                       class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-gold-500 focus:outline-none transition">
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                            <div class="relative">
                                <i class="bi bi-telephone absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone ?? ''); ?>"
                                       placeholder="Enter your phone"
                                       class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-gold-500 focus:outline-none transition">
                            </div>
                        </div>
                        
                        <!-- Subject -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                            <div class="relative">
                                <i class="bi bi-tag absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                                <select name="subject" 
                                        class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-gold-500 focus:outline-none transition appearance-none bg-white cursor-pointer">
                                    <option value="">Select a subject</option>
                                    <option value="general" <?php echo ($subject ?? '') === 'general' ? 'selected' : ''; ?>>General Inquiry</option>
                                    <option value="order" <?php echo ($subject ?? '') === 'order' ? 'selected' : ''; ?>>Order Support</option>
                                    <option value="product" <?php echo ($subject ?? '') === 'product' ? 'selected' : ''; ?>>Product Question</option>
                                    <option value="feedback" <?php echo ($subject ?? '') === 'feedback' ? 'selected' : ''; ?>>Feedback</option>
                                    <option value="partnership" <?php echo ($subject ?? '') === 'partnership' ? 'selected' : ''; ?>>Partnership</option>
                                    <option value="other" <?php echo ($subject ?? '') === 'other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Message -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Your Message *</label>
                        <div class="relative">
                            <textarea name="message" rows="5" required
                                      placeholder="Tell us how we can help..."
                                      class="w-full px-4 py-4 border-2 border-gray-200 rounded-xl focus:border-gold-500 focus:outline-none transition resize-none"><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="w-full flex items-center justify-center gap-2 py-4 bg-gold-500 text-white rounded-full font-semibold hover:bg-gold-600 transition btn-glow">
                        <i class="bi bi-send-fill"></i> Send Message
                    </button>
                    
                    <p class="text-center text-sm text-gray-500">
                        <i class="bi bi-shield-check text-green-500 mr-1"></i>
                        Your information is secure and will never be shared.
                    </p>
                </form>
            </div>
            
            <!-- Map & Additional Info -->
            <div class="space-y-8" data-aos="fade-left">
                <!-- Map -->
                <div class="bg-white rounded-3xl shadow-xl overflow-hidden h-80">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d253682.63239770907!2d3.1438721999999997!3d6.548055299999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8b2ae68280c1%3A0xdc9e87a367c3d9cb!2sLagos%2C%20Nigeria!5e0!3m2!1sen!2sus!4v1704293894621!5m2!1sen!2sus" 
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <!-- Business Hours -->
                <div class="bg-white rounded-3xl shadow-xl p-8">
                    <h3 class="text-xl font-playfair font-bold text-gray-900 mb-6 flex items-center gap-2">
                        <i class="bi bi-clock text-gold-500"></i> Business Hours
                    </h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                            <span class="text-gray-600">Monday - Friday</span>
                            <span class="font-semibold text-gray-900">9:00 AM - 8:00 PM</span>
                        </div>
                        <div class="flex justify-between items-center pb-3 border-b border-gray-100">
                            <span class="text-gray-600">Saturday</span>
                            <span class="font-semibold text-gray-900">10:00 AM - 6:00 PM</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Sunday</span>
                            <span class="font-semibold text-gray-900">12:00 PM - 5:00 PM</span>
                        </div>
                    </div>
                </div>
                
                <!-- Social Media -->
                <div class="bg-gradient-to-br from-gray-900 to-black text-white rounded-3xl shadow-xl p-8">
                    <h3 class="text-xl font-playfair font-bold mb-4">Connect With Us</h3>
                    <p class="text-gray-400 mb-6">Follow us on social media for the latest updates, tips, and exclusive offers!</p>
                    <div class="flex gap-4">
                        <a href="#" class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold-500 transition group">
                            <i class="bi bi-facebook text-xl text-gray-400 group-hover:text-white transition"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold-500 transition group">
                            <i class="bi bi-instagram text-xl text-gray-400 group-hover:text-white transition"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold-500 transition group">
                            <i class="bi bi-twitter-x text-xl text-gray-400 group-hover:text-white transition"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold-500 transition group">
                            <i class="bi bi-whatsapp text-xl text-gray-400 group-hover:text-white transition"></i>
                        </a>
                        <a href="#" class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-gold-500 transition group">
                            <i class="bi bi-tiktok text-xl text-gray-400 group-hover:text-white transition"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="text-gold-500 font-semibold uppercase tracking-wider text-sm">Got Questions?</span>
            <h2 class="text-4xl font-playfair font-bold text-gray-900 mt-2">
                Frequently Asked <span class="gradient-text">Questions</span>
            </h2>
        </div>
        
        <div class="max-w-3xl mx-auto space-y-4" data-aos="fade-up">
            <!-- FAQ Item 1 -->
            <div class="bg-gray-50 rounded-2xl overflow-hidden">
                <button onclick="toggleFaq(this)" class="w-full flex justify-between items-center p-6 text-left hover:bg-gray-100 transition">
                    <span class="font-semibold text-gray-900">How long does shipping take?</span>
                    <i class="bi bi-plus-lg text-gold-500 text-xl transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6">
                    <p class="text-gray-600">We typically ship within 1-2 business days. Delivery takes 2-5 business days within Lagos and 3-7 business days to other states in Nigeria. International shipping takes 7-14 business days.</p>
                </div>
            </div>
            
            <!-- FAQ Item 2 -->
            <div class="bg-gray-50 rounded-2xl overflow-hidden">
                <button onclick="toggleFaq(this)" class="w-full flex justify-between items-center p-6 text-left hover:bg-gray-100 transition">
                    <span class="font-semibold text-gray-900">What is your return policy?</span>
                    <i class="bi bi-plus-lg text-gold-500 text-xl transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6">
                    <p class="text-gray-600">We offer a 30-day return policy for unworn, unused items in their original packaging. Custom-made items are non-returnable. Please contact us within 30 days of receiving your order to initiate a return.</p>
                </div>
            </div>
            
            <!-- FAQ Item 3 -->
            <div class="bg-gray-50 rounded-2xl overflow-hidden">
                <button onclick="toggleFaq(this)" class="w-full flex justify-between items-center p-6 text-left hover:bg-gray-100 transition">
                    <span class="font-semibold text-gray-900">Are your watches authentic?</span>
                    <i class="bi bi-plus-lg text-gold-500 text-xl transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6">
                    <p class="text-gray-600">Yes! All our timepieces are 100% authentic and sourced directly from authorized distributors. Each watch comes with a certificate of authenticity, original manufacturer warranty, and full documentation.</p>
                </div>
            </div>
            
            <!-- FAQ Item 4 -->
            <div class="bg-gray-50 rounded-2xl overflow-hidden">
                <button onclick="toggleFaq(this)" class="w-full flex justify-between items-center p-6 text-left hover:bg-gray-100 transition">
                    <span class="font-semibold text-gray-900">Do you offer wholesale pricing?</span>
                    <i class="bi bi-plus-lg text-gold-500 text-xl transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6">
                    <p class="text-gray-600">Yes, we offer special wholesale pricing for retailers, boutiques, and resellers. Contact our sales team at wholesale@syrebijouteries.com or fill out our partnership inquiry form for more information.</p>
                </div>
            </div>
            
            <!-- FAQ Item 5 -->
            <div class="bg-gray-50 rounded-2xl overflow-hidden">
                <button onclick="toggleFaq(this)" class="w-full flex justify-between items-center p-6 text-left hover:bg-gray-100 transition">
                    <span class="font-semibold text-gray-900">How do I track my order?</span>
                    <i class="bi bi-plus-lg text-gold-500 text-xl transition-transform"></i>
                </button>
                <div class="faq-content hidden px-6 pb-6">
                    <p class="text-gray-600">Once your order ships, you'll receive an email with tracking information. You can also track your order by logging into your account and viewing your order history, or by contacting our customer service team.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function toggleFaq(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('i');
    
    content.classList.toggle('hidden');
    icon.classList.toggle('bi-plus-lg');
    icon.classList.toggle('bi-dash-lg');
    icon.classList.toggle('rotate-180');
}
</script>

<?php require_once 'includes/footer.php'; ?>

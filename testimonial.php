<?php
$pageTitle = 'Customer Reviews';
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Get approved testimonials
$testimonials = getApprovedTestimonials();

// Handle testimonial submission
$submitted = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_testimonial'])) {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $review = sanitize($_POST['review'] ?? '');
    
    if (empty($name)) $errors[] = 'Name is required';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if (empty($review)) $errors[] = 'Review is required';
    if ($rating < 1 || $rating > 5) $errors[] = 'Rating must be between 1 and 5';
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO testimonials (name, email, rating, message, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
        $stmt->bind_param("ssis", $name, $email, $rating, $review);
        
        if ($stmt->execute()) {
            $submitted = true;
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
    
    <!-- Floating Stars -->
    <div class="absolute inset-0 overflow-hidden">
        <i class="bi bi-star-fill text-gold-500/30 text-3xl absolute top-20 left-[10%] floating"></i>
        <i class="bi bi-star-fill text-gold-500/20 text-2xl absolute bottom-32 right-[15%] floating floating-delay-1"></i>
        <i class="bi bi-star-fill text-gold-500/25 text-4xl absolute top-1/2 left-[5%] floating floating-delay-2"></i>
        <i class="bi bi-star-fill text-gold-500/30 text-2xl absolute top-1/3 right-[10%] floating floating-delay-3"></i>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <!-- Breadcrumb -->
            <nav class="flex justify-center items-center gap-2 text-sm mb-6 text-gray-400">
                <a href="index.php" class="hover:text-gold-400 transition">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gold-400">Reviews</span>
            </nav>
            
            <span class="inline-block px-4 py-2 bg-gold-500/20 text-gold-400 rounded-full text-sm font-medium mb-6">
                <i class="bi bi-heart-fill mr-2"></i>Customer Love
            </span>
            
            <h1 class="text-4xl md:text-6xl font-playfair font-bold text-white mb-6">
                What Our Customers <span class="gradient-text">Say</span>
            </h1>
            <p class="text-gray-400 text-xl">
                Real reviews from real customers who love their Syre Bijouteries timepieces
            </p>
            
            <!-- Stats -->
            <div class="flex flex-wrap justify-center gap-8 mt-10">
                <div class="text-center">
                    <div class="flex items-center justify-center gap-1 text-yellow-400 mb-1">
                        <?php for($i = 0; $i < 5; $i++): ?>
                            <i class="bi bi-star-fill"></i>
                        <?php endfor; ?>
                    </div>
                    <p class="text-white font-bold text-2xl">4.9/5</p>
                    <p class="text-gray-400 text-sm">Average Rating</p>
                </div>
                <div class="text-center">
                    <p class="text-white font-bold text-3xl">10,000+</p>
                    <p class="text-gray-400 text-sm">Happy Customers</p>
                </div>
                <div class="text-center">
                    <p class="text-white font-bold text-3xl">98%</p>
                    <p class="text-gray-400 text-sm">Would Recommend</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Grid -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <?php if (empty($testimonials)): ?>
            <!-- Demo Testimonials -->
            <?php
            $demoTestimonials = [
                [
                    'name' => 'Chukwuemeka Adeyemi',
                    'rating' => 5,
                    'message' => 'Absolutely love my new Syre Pro Elite Smartwatch! The quality is amazing and the features are exactly what I needed. Will definitely be ordering again!',
                    'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100',
                    'location' => 'Lagos'
                ],
                [
                    'name' => 'Emeka Okonkwo',
                    'rating' => 5,
                    'message' => 'I\'ve tried many watch vendors but Syre Bijouteries is by far the best! The customer service is excellent and the timepieces are top-notch quality.',
                    'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100',
                    'location' => 'Abuja'
                ],
                [
                    'name' => 'Adaora Nwosu',
                    'rating' => 5,
                    'message' => 'My Chrono Master looks so elegant! I get compliments everywhere I go. The shipping was fast and the watch came exactly as described.',
                    'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100',
                    'location' => 'Port Harcourt'
                ],
                [
                    'name' => 'Olumide Bakare',
                    'rating' => 4,
                    'message' => 'Great quality watches at reasonable prices. The automatic movement is smooth and the customer support team was very helpful with sizing.',
                    'image' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100',
                    'location' => 'Ibadan'
                ],
                [
                    'name' => 'Blessing Okoro',
                    'rating' => 5,
                    'message' => 'This is my 3rd purchase from Syre Bijouteries and they never disappoint. The watches are always authentic and the 2-year warranty gives me peace of mind.',
                    'image' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=100',
                    'location' => 'Enugu'
                ],
                [
                    'name' => 'Tunde Eze',
                    'rating' => 5,
                    'message' => 'I ordered the Royal Heritage collection watch for my wedding anniversary and my wife loved it! Thank you Syre Bijouteries for making our day special.',
                    'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=100',
                    'location' => 'Owerri'
                ]
            ];
            ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($demoTestimonials as $index => $testimonial): ?>
                <div class="testimonial-card bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition" 
                     data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
                    <!-- Quote Icon -->
                    <div class="w-12 h-12 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full flex items-center justify-center mb-6 -mt-12 shadow-lg">
                        <i class="bi bi-quote text-white text-xl"></i>
                    </div>
                    
                    <!-- Rating -->
                    <div class="flex items-center gap-1 mb-4">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star-fill <?php echo $i <= $testimonial['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    
                    <!-- Review -->
                    <p class="text-gray-600 leading-relaxed mb-6 italic">
                        "<?php echo $testimonial['message']; ?>"
                    </p>
                    
                    <!-- Customer Info -->
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <img src="<?php echo $testimonial['image']; ?>" 
                             alt="<?php echo $testimonial['name']; ?>"
                             class="w-14 h-14 rounded-full object-cover border-2 border-gold-400">
                        <div>
                            <h4 class="font-semibold text-gray-900"><?php echo $testimonial['name']; ?></h4>
                            <p class="text-sm text-gray-500">
                                <i class="bi bi-geo-alt text-gold-500"></i> <?php echo $testimonial['location']; ?>
                            </p>
                        </div>
                        <div class="ml-auto">
                            <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-semibold rounded-full">
                                <i class="bi bi-patch-check-fill mr-1"></i>Verified
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($testimonials as $index => $testimonial): ?>
                <div class="testimonial-card bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition" 
                     data-aos="fade-up" data-aos-delay="<?php echo ($index % 3) * 100; ?>">
                    <div class="w-12 h-12 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full flex items-center justify-center mb-6 -mt-12 shadow-lg">
                        <i class="bi bi-quote text-white text-xl"></i>
                    </div>
                    
                    <div class="flex items-center gap-1 mb-4">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <i class="bi bi-star-fill <?php echo $i <= $testimonial['rating'] ? 'text-yellow-400' : 'text-gray-300'; ?>"></i>
                        <?php endfor; ?>
                    </div>
                    
                    <p class="text-gray-600 leading-relaxed mb-6 italic">
                        "<?php echo htmlspecialchars($testimonial['message']); ?>"
                    </p>
                    
                    <div class="flex items-center gap-4 pt-6 border-t border-gray-100">
                        <div class="w-14 h-14 bg-gold-100 rounded-full flex items-center justify-center text-gold-600 font-bold text-xl">
                            <?php echo strtoupper(substr($testimonial['name'], 0, 1)); ?>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900"><?php echo htmlspecialchars($testimonial['name']); ?></h4>
                            <p class="text-sm text-gray-500">
                                <?php echo date('M d, Y', strtotime($testimonial['created_at'])); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Video Testimonials -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-12" data-aos="fade-up">
            <span class="text-gold-500 font-semibold uppercase tracking-wider text-sm">Real Stories</span>
            <h2 class="text-4xl font-playfair font-bold text-gray-900 mt-2">
                Video <span class="gradient-text">Testimonials</span>
            </h2>
            <p class="text-gray-500 mt-4">Watch real customers share their transformation stories</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Video Placeholder 1 -->
            <div class="relative rounded-2xl overflow-hidden aspect-video bg-gray-100 group cursor-pointer shadow-lg" data-aos="fade-up" data-aos-delay="100">
                <img src="https://images.unsplash.com/photo-1547996160-81dfa63595aa?w=600" alt="Video Thumbnail" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition flex items-center justify-center">
                    <div class="w-16 h-16 bg-gold-500 rounded-full flex items-center justify-center group-hover:scale-110 transition">
                        <i class="bi bi-play-fill text-3xl text-white ml-1"></i>
                    </div>
                </div>
                <div class="absolute bottom-4 left-4 right-4">
                    <p class="text-white font-semibold">My Wedding Watch Selection</p>
                    <p class="text-gray-300 text-sm">2:45</p>
                </div>
            </div>
            
            <!-- Video Placeholder 2 -->
            <div class="relative rounded-2xl overflow-hidden aspect-video bg-gray-100 group cursor-pointer shadow-lg" data-aos="fade-up" data-aos-delay="200">
                <img src="https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?w=600" alt="Video Thumbnail" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition flex items-center justify-center">
                    <div class="w-16 h-16 bg-gold-500 rounded-full flex items-center justify-center group-hover:scale-110 transition">
                        <i class="bi bi-play-fill text-3xl text-white ml-1"></i>
                    </div>
                </div>
                <div class="absolute bottom-4 left-4 right-4">
                    <p class="text-white font-semibold">First Smart Watch Unboxing</p>
                    <p class="text-gray-300 text-sm">4:12</p>
                </div>
            </div>
            
            <!-- Video Placeholder 3 -->
            <div class="relative rounded-2xl overflow-hidden aspect-video bg-gray-100 group cursor-pointer shadow-lg" data-aos="fade-up" data-aos-delay="300">
                <img src="https://images.unsplash.com/photo-1434056886845-ddd6f819d5e0?w=600" alt="Video Thumbnail" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition flex items-center justify-center">
                    <div class="w-16 h-16 bg-gold-500 rounded-full flex items-center justify-center group-hover:scale-110 transition">
                        <i class="bi bi-play-fill text-3xl text-white ml-1"></i>
                    </div>
                </div>
                <div class="absolute bottom-4 left-4 right-4">
                    <p class="text-white font-semibold">6 Month Watch Review</p>
                    <p class="text-gray-300 text-sm">3:28</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Submit Review Form -->
<section class="py-20 bg-gradient-to-br from-gray-900 via-black to-gray-800 relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-gold-400/10 rounded-full blur-3xl animate-blob animation-delay-300"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-2xl mx-auto">
            <div class="text-center mb-10" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-gold-500/20 text-gold-400 rounded-full text-sm font-medium mb-4">
                    <i class="bi bi-pencil-square mr-2"></i>Share Your Experience
                </span>
                <h2 class="text-4xl font-playfair font-bold text-white">
                    Leave a <span class="gradient-text">Review</span>
                </h2>
                <p class="text-gray-400 mt-4">We'd love to hear about your experience with our products!</p>
            </div>
            
            <?php if ($submitted): ?>
                <div class="bg-green-500/20 border border-green-500/30 text-green-400 p-6 rounded-2xl text-center animate-fade-in" data-aos="zoom-in">
                    <i class="bi bi-check-circle-fill text-4xl mb-4"></i>
                    <h3 class="text-xl font-semibold mb-2">Thank You!</h3>
                    <p>Your review has been submitted and is pending approval.</p>
                </div>
            <?php else: ?>
                <?php if (!empty($errors)): ?>
                    <div class="bg-red-500/20 border border-red-500/30 text-red-400 p-4 rounded-xl mb-6">
                        <ul class="list-disc list-inside">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="bg-white/5 backdrop-blur rounded-3xl p-8" data-aos="fade-up">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-white font-medium mb-2">Your Name *</label>
                            <input type="text" name="name" required 
                                   placeholder="Enter your name"
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:border-gold-500 focus:outline-none transition">
                        </div>
                        <div>
                            <label class="block text-white font-medium mb-2">Email Address *</label>
                            <input type="email" name="email" required 
                                   placeholder="Enter your email"
                                   class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:border-gold-500 focus:outline-none transition">
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-white font-medium mb-2">Your Rating *</label>
                        <div class="flex gap-2" id="rating-stars">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <button type="button" onclick="setRating(<?php echo $i; ?>)" 
                                        class="text-3xl text-gray-500 hover:text-yellow-400 transition" data-star="<?php echo $i; ?>">
                                    <i class="bi bi-star-fill"></i>
                                </button>
                            <?php endfor; ?>
                        </div>
                        <input type="hidden" name="rating" id="rating-input" value="5">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-white font-medium mb-2">Your Review *</label>
                        <textarea name="review" rows="5" required 
                                  placeholder="Share your experience with us..."
                                  class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:border-gold-500 focus:outline-none transition resize-none"></textarea>
                    </div>
                    
                    <button type="submit" name="submit_testimonial" 
                            class="w-full py-4 bg-gold-500 text-black rounded-full font-semibold hover:bg-gold-400 transition btn-glow">
                        <i class="bi bi-send-fill mr-2"></i> Submit Review
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
function setRating(rating) {
    document.getElementById('rating-input').value = rating;
    
    document.querySelectorAll('#rating-stars button').forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('text-gray-500');
            star.classList.add('text-yellow-400');
        } else {
            star.classList.add('text-gray-500');
            star.classList.remove('text-yellow-400');
        }
    });
}

// Set initial rating
setRating(5);
</script>

<?php require_once 'includes/footer.php'; ?>

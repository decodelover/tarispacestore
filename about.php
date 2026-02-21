<?php
$pageTitle = 'About Us';
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="site-hero-bg relative bg-gradient-to-br from-gray-900 via-black to-gray-800 py-24 overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-gold-400/10 rounded-full blur-3xl animate-blob animation-delay-300"></div>
        <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-gold-300/10 rounded-full blur-3xl animate-blob animation-delay-500"></div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <i class="bi bi-star-fill text-gold-500/20 text-4xl absolute top-20 left-[10%] floating"></i>
        <i class="bi bi-heart-fill text-gold-500/20 text-3xl absolute bottom-32 right-[15%] floating floating-delay-1"></i>
        <i class="bi bi-gem text-gold-500/20 text-5xl absolute top-1/2 left-[5%] floating floating-delay-2"></i>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center max-w-4xl mx-auto" data-aos="fade-up">
            <!-- Breadcrumb -->
            <nav class="flex justify-center items-center gap-2 text-sm mb-6 text-gray-400">
                <a href="index.php" class="hover:text-gold-400 transition">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gold-400">About Us</span>
            </nav>
            
            <span class="inline-block px-4 py-2 bg-gold-500/20 text-gold-400 rounded-full text-sm font-medium mb-6">
                <i class="bi bi-info-circle mr-2"></i>Our Story
            </span>
            
            <h1 class="text-4xl md:text-6xl font-playfair font-bold text-white mb-6">
                Crafting Excellence, <br>
                <span class="gradient-text">One Collection at a Time</span>
            </h1>
            <p class="text-gray-400 text-xl max-w-2xl mx-auto">
                Discover the passion, dedication, and expertise that make Syre Bijouteries a premier destination for jewelry and lifestyle accessories.
            </p>
        </div>
    </div>
</section>

<!-- About Content -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- Image Grid -->
            <div class="relative" data-aos="fade-right">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-4">
                        <div class="rounded-2xl overflow-hidden shadow-2xl img-zoom">
                            <img src="https://images.unsplash.com/photo-1523170335258-f5ed11844a49?w=400" 
                                 alt="Luxury jewelry" class="w-full h-64 object-cover">
                        </div>
                        <div class="rounded-2xl overflow-hidden shadow-2xl img-zoom">
                            <img src="https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=400" 
                                 alt="Modern accessories" class="w-full h-48 object-cover">
                        </div>
                    </div>
                    <div class="space-y-4 pt-8">
                        <div class="rounded-2xl overflow-hidden shadow-2xl img-zoom">
                            <img src="https://images.unsplash.com/photo-1522312346375-d1a52e2b99b3?w=400" 
                                 alt="Jewelry collection" class="w-full h-48 object-cover">
                        </div>
                        <div class="rounded-2xl overflow-hidden shadow-2xl img-zoom">
                            <img src="https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400" 
                                 alt="Jewelry craftsmanship" class="w-full h-64 object-cover">
                        </div>
                    </div>
                </div>
                
                <!-- Experience Badge -->
                <div class="absolute -bottom-6 -right-6 bg-gold-500 text-white px-8 py-6 rounded-2xl shadow-2xl" data-aos="zoom-in" data-aos-delay="300">
                    <p class="text-4xl font-playfair font-bold">10+</p>
                    <p class="text-sm">Years of Excellence</p>
                </div>
            </div>
            
            <!-- Content -->
            <div data-aos="fade-left">
                <span class="text-gold-500 font-semibold uppercase tracking-wider text-sm">Who We Are</span>
                <h2 class="text-4xl font-playfair font-bold text-gray-900 mt-2 mb-6">
                    Your Partner in <span class="gradient-text">Style Excellence</span>
                </h2>
                
                <p class="text-gray-600 text-lg leading-relaxed mb-6">
                    Founded in 2014, Syre Bijouteries has grown from a small boutique to become one of Nigeria's most trusted destinations for premium jewelry and accessories. Our journey began with a simple mission: to bring world-class style essentials to the discerning African market.
                </p>
                
                <p class="text-gray-600 leading-relaxed mb-8">
                    We source our products directly from trusted manufacturers and artisans, ensuring that every item meets rigorous quality standards. Our team carefully curates each collection to bring you modern trends and timeless classics that complement your lifestyle.
                </p>
                
                <!-- Features -->
                <div class="grid grid-cols-2 gap-6">
                    <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-gold-50 transition">
                        <div class="w-12 h-12 bg-gold-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-patch-check-fill text-gold-500 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">100% Authentic</h4>
                            <p class="text-sm text-gray-500">Guaranteed genuine products</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-gold-50 transition">
                        <div class="w-12 h-12 bg-gold-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-award-fill text-gold-500 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Premium Quality</h4>
                            <p class="text-sm text-gray-500">Only the best materials</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-gold-50 transition">
                        <div class="w-12 h-12 bg-gold-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-people-fill text-gold-500 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Expert Team</h4>
                            <p class="text-sm text-gray-500">Professional guidance</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-gold-50 transition">
                        <div class="w-12 h-12 bg-gold-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-heart-fill text-gold-500 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Customer Love</h4>
                            <p class="text-sm text-gray-500">10,000+ happy customers</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <span class="text-gold-500 font-semibold uppercase tracking-wider text-sm">Our Purpose</span>
            <h2 class="text-4xl font-playfair font-bold text-gray-900 mt-2">
                Mission & <span class="gradient-text">Vision</span>
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Mission -->
            <div class="bg-white rounded-3xl p-10 shadow-xl hover:shadow-2xl transition" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-gradient-to-br from-gold-500 to-gold-400 rounded-2xl flex items-center justify-center mb-6">
                    <i class="bi bi-bullseye text-white text-3xl"></i>
                </div>
                <h3 class="text-2xl font-playfair font-bold text-gray-900 mb-4">Our Mission</h3>
                <p class="text-gray-600 leading-relaxed">
                    To provide discerning customers with access to premium quality jewelry and accessories that reflect their style and status. We believe that the right pieces can transform not just how you look, but how you present yourself to the world.
                </p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-3 text-gray-600">
                        <i class="bi bi-check-circle-fill text-gold-500"></i>
                        Provide affordable luxury products
                    </li>
                    <li class="flex items-center gap-3 text-gray-600">
                        <i class="bi bi-check-circle-fill text-gold-500"></i>
                        Offer expert style guidance and support
                    </li>
                    <li class="flex items-center gap-3 text-gray-600">
                        <i class="bi bi-check-circle-fill text-gold-500"></i>
                        Build a community of fashion enthusiasts
                    </li>
                </ul>
            </div>
            
            <!-- Vision -->
            <div class="bg-gradient-to-br from-gray-900 to-black text-white rounded-3xl p-10 shadow-xl hover:shadow-2xl transition" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mb-6">
                    <i class="bi bi-eye text-gold-400 text-3xl"></i>
                </div>
                <h3 class="text-2xl font-playfair font-bold mb-4">Our Vision</h3>
                <p class="text-gray-400 leading-relaxed">
                    To become Africa's leading lifestyle store, recognized globally for quality, innovation, and customer satisfaction. We envision a world where premium jewelry and accessories are accessible to everyone who appreciates fine craftsmanship.
                </p>
                <ul class="mt-6 space-y-3">
                    <li class="flex items-center gap-3 text-gray-400">
                        <i class="bi bi-star-fill text-gold-400"></i>
                        Expand across Africa and beyond
                    </li>
                    <li class="flex items-center gap-3 text-gray-400">
                        <i class="bi bi-star-fill text-gold-400"></i>
                        Pioneer modern lifestyle solutions
                    </li>
                    <li class="flex items-center gap-3 text-gray-400">
                        <i class="bi bi-star-fill text-gold-400"></i>
                        Set industry standards for quality
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Stats Counter -->
<section class="py-20 bg-gradient-to-br from-gold-500 to-gold-600">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center" data-aos="zoom-in" data-aos-delay="100">
                <div class="text-5xl md:text-6xl font-playfair font-bold text-white mb-2" data-counter="10000">10,000+</div>
                <p class="text-white/80">Happy Customers</p>
            </div>
            <div class="text-center" data-aos="zoom-in" data-aos-delay="200">
                <div class="text-5xl md:text-6xl font-playfair font-bold text-white mb-2" data-counter="500">500+</div>
                <p class="text-white/80">Products Available</p>
            </div>
            <div class="text-center" data-aos="zoom-in" data-aos-delay="300">
                <div class="text-5xl md:text-6xl font-playfair font-bold text-white mb-2" data-counter="10">10+</div>
                <p class="text-white/80">Years Experience</p>
            </div>
            <div class="text-center" data-aos="zoom-in" data-aos-delay="400">
                <div class="text-5xl md:text-6xl font-playfair font-bold text-white mb-2" data-counter="36">36</div>
                <p class="text-white/80">States Covered</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <span class="text-gold-500 font-semibold uppercase tracking-wider text-sm">What We Stand For</span>
            <h2 class="text-4xl font-playfair font-bold text-gray-900 mt-2">
                Our Core <span class="gradient-text">Values</span>
            </h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="text-center p-8 rounded-2xl hover:bg-gray-50 transition group" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-gold-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-gold-500 group-hover:text-white transition">
                    <i class="bi bi-gem text-gold-500 text-3xl group-hover:text-white transition"></i>
                </div>
                <h3 class="text-xl font-playfair font-bold text-gray-900 mb-3">Quality First</h3>
                <p class="text-gray-500">We never compromise on quality. Every product undergoes rigorous testing before reaching our customers.</p>
            </div>
            
            <div class="text-center p-8 rounded-2xl hover:bg-gray-50 transition group" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-gold-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-gold-500 group-hover:text-white transition">
                    <i class="bi bi-hand-thumbs-up text-gold-500 text-3xl group-hover:text-white transition"></i>
                </div>
                <h3 class="text-xl font-playfair font-bold text-gray-900 mb-3">Customer Focus</h3>
                <p class="text-gray-500">Our customers are at the heart of everything we do. Their satisfaction drives our continuous improvement.</p>
            </div>
            
            <div class="text-center p-8 rounded-2xl hover:bg-gray-50 transition group" data-aos="fade-up" data-aos-delay="300">
                <div class="w-20 h-20 bg-gold-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-gold-500 group-hover:text-white transition">
                    <i class="bi bi-lightbulb text-gold-500 text-3xl group-hover:text-white transition"></i>
                </div>
                <h3 class="text-xl font-playfair font-bold text-gray-900 mb-3">Innovation</h3>
                <p class="text-gray-500">We stay ahead of trends, constantly bringing new and innovative products to enhance your style.</p>
            </div>
            
            <div class="text-center p-8 rounded-2xl hover:bg-gray-50 transition group" data-aos="fade-up" data-aos-delay="400">
                <div class="w-20 h-20 bg-gold-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-gold-500 group-hover:text-white transition">
                    <i class="bi bi-shield-check text-gold-500 text-3xl group-hover:text-white transition"></i>
                </div>
                <h3 class="text-xl font-playfair font-bold text-gray-900 mb-3">Integrity</h3>
                <p class="text-gray-500">We conduct our business with honesty, transparency, and ethical practices at all times.</p>
            </div>
            
            <div class="text-center p-8 rounded-2xl hover:bg-gray-50 transition group" data-aos="fade-up" data-aos-delay="500">
                <div class="w-20 h-20 bg-gold-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-gold-500 group-hover:text-white transition">
                    <i class="bi bi-people text-gold-500 text-3xl group-hover:text-white transition"></i>
                </div>
                <h3 class="text-xl font-playfair font-bold text-gray-900 mb-3">Community</h3>
                <p class="text-gray-500">We believe in building a supportive community that celebrates and empowers women.</p>
            </div>
            
            <div class="text-center p-8 rounded-2xl hover:bg-gray-50 transition group" data-aos="fade-up" data-aos-delay="600">
                <div class="w-20 h-20 bg-gold-500/10 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-gold-500 group-hover:text-white transition">
                    <i class="bi bi-recycle text-gold-500 text-3xl group-hover:text-white transition"></i>
                </div>
                <h3 class="text-xl font-playfair font-bold text-gray-900 mb-3">Sustainability</h3>
                <p class="text-gray-500">We're committed to sustainable practices that protect our planet for future generations.</p>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <span class="text-gold-500 font-semibold uppercase tracking-wider text-sm">The People Behind</span>
            <h2 class="text-4xl font-playfair font-bold text-gray-900 mt-2">
                Meet Our <span class="gradient-text">Team</span>
            </h2>
            <p class="text-gray-500 mt-4">Passionate experts dedicated to making you look and feel your best</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Team Member 1 -->
            <div class="group" data-aos="fade-up" data-aos-delay="100">
                <div class="relative rounded-2xl overflow-hidden mb-4">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=300" 
                         alt="Syre Adeleke" class="w-full h-80 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-3">
                            <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-gold-500 hover:text-white transition">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-gold-500 hover:text-white transition">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-gold-500 hover:text-white transition">
                                <i class="bi bi-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <h4 class="text-xl font-playfair font-bold text-gray-900">Syre Adeleke</h4>
                <p class="text-gold-500">Founder & CEO</p>
            </div>
            
            <!-- Team Member 2 -->
            <div class="group" data-aos="fade-up" data-aos-delay="200">
                <div class="relative rounded-2xl overflow-hidden mb-4">
                    <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?w=300" 
                         alt="Sarah Williams" class="w-full h-80 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-3">
                            <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-gold-500 hover:text-white transition">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-gold-500 hover:text-white transition">
                                <i class="bi bi-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <h4 class="text-xl font-playfair font-bold text-gray-900">Sarah Williams</h4>
                <p class="text-gold-500">Creative Director</p>
            </div>
            
            <!-- Team Member 3 -->
            <div class="group" data-aos="fade-up" data-aos-delay="300">
                <div class="relative rounded-2xl overflow-hidden mb-4">
                    <img src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=300" 
                         alt="Michelle Brown" class="w-full h-80 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-3">
                            <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-gold-500 hover:text-white transition">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-gold-500 hover:text-white transition">
                                <i class="bi bi-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <h4 class="text-xl font-playfair font-bold text-gray-900">Michelle Brown</h4>
                <p class="text-gold-500">Head Stylist</p>
            </div>
            
            <!-- Team Member 4 -->
            <div class="group" data-aos="fade-up" data-aos-delay="400">
                <div class="relative rounded-2xl overflow-hidden mb-4">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300" 
                         alt="David Chen" class="w-full h-80 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                        <div class="absolute bottom-4 left-0 right-0 flex justify-center gap-3">
                            <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-gold-500 hover:text-white transition">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="#" class="w-10 h-10 bg-white rounded-full flex items-center justify-center hover:bg-gold-500 hover:text-white transition">
                                <i class="bi bi-linkedin"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <h4 class="text-xl font-playfair font-bold text-gray-900">David Chen</h4>
                <p class="text-gold-500">Operations Manager</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-br from-gray-900 via-black to-gray-800 relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gold-500/10 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-gold-400/10 rounded-full blur-3xl animate-blob animation-delay-300"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
            <h2 class="text-4xl md:text-5xl font-playfair font-bold text-white mb-6">
                Ready to Elevate Your <span class="gradient-text">Style?</span>
            </h2>
            <p class="text-gray-400 text-xl mb-10">
                Join thousands of satisfied customers who trust Syre Bijouteries for premium jewelry and accessories.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="products.php" class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-gold-500 text-black rounded-full font-semibold hover:bg-gold-400 transition btn-glow">
                    <i class="bi bi-shop"></i> Shop Now
                </a>
                <a href="contact.php" class="inline-flex items-center justify-center gap-2 px-8 py-4 border-2 border-white/30 text-white rounded-full font-semibold hover:bg-white/10 transition">
                    <i class="bi bi-envelope"></i> Contact Us
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>



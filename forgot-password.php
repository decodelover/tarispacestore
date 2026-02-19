<?php
/**
 * Syre Bijouteries - Forgot Password Page
 * Modern Tailwind CSS Design
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/mailer.php';

// If already logged in, redirect
if (isLoggedIn()) {
    redirect(SITE_URL . '/user/dashboard.php');
}

// Handle reset request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = sanitize($_POST['email']);
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setMessage('error', 'Please enter a valid email address');
    } else {
        // Check if email exists
        $stmt = $conn->prepare("SELECT id, first_name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Generate reset token
            $reset_token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Delete any existing reset tokens for this email
            $delete_stmt = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
            $delete_stmt->bind_param("s", $email);
            $delete_stmt->execute();
            
            // Store new token in database
            $insert_stmt = $conn->prepare("INSERT INTO password_resets (email, token, user_type, expires_at) VALUES (?, ?, 'user', ?)");
            $insert_stmt->bind_param("sss", $email, $reset_token, $expiry);
            
            if ($insert_stmt->execute()) {
                // Send password reset email
                $reset_link = SITE_URL . '/reset-password.php?token=' . $reset_token;
                if (sendPasswordResetEmail($email, $user['first_name'], $reset_link)) {
                    setMessage('success', 'Password reset instructions have been sent to your email.');
                } else {
                    setMessage('success', 'If an account exists with this email, you will receive password reset instructions.');
                }
            } else {
                setMessage('error', 'Something went wrong. Please try again.');
            }
        } else {
            // Don't reveal if email exists or not for security
            setMessage('success', 'If an account exists with this email, you will receive password reset instructions.');
        }
    }
    redirect('forgot-password.php');
}

$pageTitle = 'Forgot Password';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Forgot Password Page -->
<section class="min-h-screen relative overflow-hidden bg-gradient-to-br from-gray-50 via-white to-gray-100">
    <!-- Background Decorations -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-20 right-10 w-72 h-72 bg-gold-500/20 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-20 left-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-blob" style="animation-delay: 2s;"></div>
    </div>
    
    <!-- Floating Icons -->
    <div class="absolute top-1/4 left-10 hidden lg:block animate-float opacity-20">
        <i class="bi bi-shield-lock text-gold-500 text-6xl"></i>
    </div>
    <div class="absolute bottom-1/4 right-10 hidden lg:block animate-float opacity-20" style="animation-delay: 2s;">
        <i class="bi bi-key text-gold-400 text-5xl"></i>
    </div>

    <div class="relative z-10 flex items-center justify-center min-h-screen px-4 py-12">
        <div class="w-full max-w-md">
            <!-- Logo & Header -->
            <div class="text-center mb-8" data-aos="fade-down">
                <a href="<?php echo SITE_URL; ?>/index.php" class="inline-flex items-center gap-3 mb-6 group">
                    <div class="w-14 h-14 bg-gradient-to-br from-gold-500 to-gold-400 rounded-2xl flex items-center justify-center shadow-lg shadow-gold-500/30 group-hover:shadow-gold-500/50 transition-shadow">
                        <span class="text-white font-playfair font-bold text-2xl">S</span>
                    </div>
                    <span class="text-3xl font-playfair font-bold">Syre<span class="text-gold-500">Bijouteries</span></span>
                </a>
                
                <div class="w-16 h-16 bg-gold-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-envelope-paper text-gold-600 text-3xl"></i>
                </div>
                
                <h1 class="text-3xl font-playfair font-bold text-gray-900 mb-2">Forgot Password?</h1>
                <p class="text-gray-600">No worries! Enter your email and we'll send you reset instructions.</p>
            </div>

            <!-- Reset Form Card -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl shadow-gray-200/50 p-8 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <form method="POST" class="space-y-6">
                    <!-- Email Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="bi bi-envelope mr-2 text-gold-500"></i>Email Address
                        </label>
                        <div class="relative">
                            <input type="email" name="email" required
                                class="w-full px-4 py-4 rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all duration-300 outline-none"
                                placeholder="Enter your registered email">
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                        class="w-full py-4 px-6 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl shadow-lg shadow-gold-500/30 hover:shadow-xl hover:shadow-gold-500/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="bi bi-send text-lg"></i>
                        Send Reset Link
                    </button>
                </form>
            </div>

            <!-- Back to Login -->
            <div class="text-center mt-8" data-aos="fade-up" data-aos-delay="200">
                <a href="<?php echo SITE_URL; ?>/login.php" class="inline-flex items-center gap-2 text-gold-600 hover:text-gold-700 font-medium transition">
                    <i class="bi bi-arrow-left"></i>
                    Back to Login
                </a>
            </div>

            <!-- Help Text -->
            <div class="text-center mt-6 p-4 bg-gray-50 rounded-xl" data-aos="fade-up" data-aos-delay="250">
                <p class="text-gray-600 text-sm">
                    <i class="bi bi-info-circle mr-1"></i>
                    If you don't receive an email within a few minutes, check your spam folder or 
                    <a href="<?php echo SITE_URL; ?>/contact.php" class="text-gold-600 hover:text-gold-700">contact support</a>.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>



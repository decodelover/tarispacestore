<?php
/**
 * Syre Bijouteries - Email Verification Page
 * Allows users to enter 6-digit verification code
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/mailer.php';

// If already logged in, redirect
if (isLoggedIn()) {
    redirect(SITE_URL . '/user/dashboard.php');
}

// Check if we have a pending verification
$pendingEmail = $_SESSION['pending_verification_email'] ?? '';
$pendingName = $_SESSION['pending_verification_name'] ?? '';

if (empty($pendingEmail)) {
    setMessage('error', 'No pending email verification. Please register first.');
    redirect(SITE_URL . '/register.php');
}

// Handle verification code submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['resend'])) {
        // Resend verification code
        if (resendVerificationCode($pendingEmail)) {
            setMessage('success', 'A new verification code has been sent to your email.');
        } else {
            setMessage('error', 'Failed to resend verification code. Please try again.');
        }
        redirect(SITE_URL . '/verify-email.php');
    } else {
        // Verify the code
        $code = '';
        for ($i = 1; $i <= 6; $i++) {
            $code .= sanitize($_POST["digit{$i}"] ?? '');
        }
        
        if (strlen($code) !== 6) {
            setMessage('error', 'Please enter a valid 6-digit code.');
        } else {
            $userId = verifyEmailCode($pendingEmail, $code);
            
            if ($userId) {
                // Clear pending verification session
                unset($_SESSION['pending_verification_email']);
                unset($_SESSION['pending_verification_name']);
                
                // Get user data
                $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->bind_param("i", $userId);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
                
                // Create welcome notification
                $welcome_title = $conn->real_escape_string("Welcome to Syre Bijouteries!");
                $welcome_message = $conn->real_escape_string("Your email has been verified. Thank you for joining us! Browse our collection of premium jewelry and accessories and enjoy exclusive offers.");
                $notif_query = "INSERT INTO user_notifications (user_id, type, title, message, link) 
                               VALUES ($userId, 'system', '$welcome_title', '$welcome_message', 'products.php')";
                $conn->query($notif_query);
                
                // Send welcome email
                sendWelcomeEmail($user['email'], $user['first_name']);
                
                // Auto-login the user
                $_SESSION['user_id'] = $userId;
                $_SESSION['user_type'] = 'customer';
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                
                setMessage('success', 'Email verified successfully! Welcome to Syre Bijouteries, ' . $user['first_name'] . '!');
                redirect(SITE_URL . '/user/dashboard.php');
            } else {
                setMessage('error', 'Invalid or expired verification code. Please try again or request a new code.');
            }
        }
        redirect(SITE_URL . '/verify-email.php');
    }
}

$pageTitle = 'Verify Email';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Verify Email Page -->
<section class="min-h-screen relative overflow-hidden bg-gradient-to-br from-gray-50 via-white to-gray-100">
    <!-- Background Decorations -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-10 left-10 w-80 h-80 bg-gold-500/15 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-blob" style="animation-delay: 3s;"></div>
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
            </div>

            <!-- Verification Card -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl shadow-gray-200/50 p-8 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <!-- Email Icon -->
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-gold-500/20 to-gold-400/20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="bi bi-envelope-check text-4xl text-gold-500"></i>
                    </div>
                    <h1 class="text-2xl font-playfair font-bold text-gray-900 mb-2">Verify Your Email</h1>
                    <p class="text-gray-600 text-sm">
                        We sent a 6-digit code to<br>
                        <strong class="text-gray-800"><?php echo htmlspecialchars($pendingEmail); ?></strong>
                    </p>
                </div>

                <!-- Verification Form -->
                <form method="POST" id="verification-form" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3 text-center">Enter Verification Code</label>
                        <div class="flex justify-center gap-2" id="code-inputs">
                            <?php for ($i = 1; $i <= 6; $i++): ?>
                            <input type="text" 
                                   name="digit<?php echo $i; ?>" 
                                   id="digit<?php echo $i; ?>"
                                   maxlength="1" 
                                   pattern="[0-9]"
                                   inputmode="numeric"
                                   autocomplete="one-time-code"
                                   class="w-12 h-14 text-center text-2xl font-bold rounded-xl border-2 border-gray-200 bg-gray-50 focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 focus:bg-white transition-all outline-none"
                                   required>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                        class="w-full py-4 px-6 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl shadow-lg shadow-gold-500/30 hover:shadow-xl hover:shadow-gold-500/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="bi bi-check-circle text-lg"></i>
                        Verify Email
                    </button>
                </form>

                <!-- Resend Code -->
                <div class="mt-6 text-center">
                    <p class="text-gray-600 text-sm mb-3">Didn't receive the code?</p>
                    <form method="POST" class="inline">
                        <input type="hidden" name="resend" value="1">
                        <button type="submit" class="text-gold-600 hover:text-gold-700 font-semibold transition inline-flex items-center gap-2">
                            <i class="bi bi-arrow-repeat"></i>
                            Resend Code
                        </button>
                    </form>
                </div>

                <!-- Timer Notice -->
                <div class="mt-4 text-center">
                    <p class="text-gray-500 text-xs">
                        <i class="bi bi-clock mr-1"></i>
                        Code expires in 30 minutes
                    </p>
                </div>
            </div>

            <!-- Back to Register -->
            <div class="text-center mt-6" data-aos="fade-up" data-aos-delay="200">
                <a href="<?php echo SITE_URL; ?>/register.php" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gold-500 transition-colors">
                    <i class="bi bi-arrow-left"></i>
                    Back to Register
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Auto-focus and auto-tab between digit inputs
document.addEventListener('DOMContentLoaded', function() {
    const inputs = document.querySelectorAll('#code-inputs input');
    
    inputs[0].focus();
    
    inputs.forEach((input, index) => {
        // Handle input
        input.addEventListener('input', function(e) {
            // Only allow numbers
            this.value = this.value.replace(/[^0-9]/g, '');
            
            if (this.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
        
        // Handle backspace
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value === '' && index > 0) {
                inputs[index - 1].focus();
            }
        });
        
        // Handle paste
        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = e.clipboardData.getData('text').replace(/[^0-9]/g, '').slice(0, 6);
            
            pastedData.split('').forEach((char, i) => {
                if (inputs[i]) {
                    inputs[i].value = char;
                }
            });
            
            // Focus last filled input or next empty
            const nextIndex = Math.min(pastedData.length, inputs.length - 1);
            inputs[nextIndex].focus();
        });
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>



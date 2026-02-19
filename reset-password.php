<?php
/**
 * Syre Bijouteries - Reset Password Page
 * Modern Tailwind CSS Design
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/mailer.php';

// If already logged in, redirect
if (isLoggedIn()) {
    redirect(SITE_URL . '/user/dashboard.php');
}

$token = isset($_GET['token']) ? sanitize($_GET['token']) : '';
$validToken = false;
$tokenEmail = '';

// Validate token
if (!empty($token)) {
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND user_type = 'user' AND expires_at > NOW() AND used = 0");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $validToken = true;
        $tokenData = $result->fetch_assoc();
        $tokenEmail = $tokenData['email'];
    }
}

// Handle password reset
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $reset_token = sanitize($_POST['token']);
    
    // Validate token again
    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND user_type = 'user' AND expires_at > NOW() AND used = 0");
    $stmt->bind_param("s", $reset_token);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if (!$result || $result->num_rows === 0) {
        setMessage('error', 'Invalid or expired reset link. Please request a new one.');
        redirect('forgot-password.php');
    }
    
    $tokenData = $result->fetch_assoc();
    $email = $tokenData['email'];
    
    // Validate password
    if (strlen($password) < 8) {
        setMessage('error', 'Password must be at least 8 characters long.');
        redirect('reset-password.php?token=' . $reset_token);
    }
    
    if ($password !== $confirm_password) {
        setMessage('error', 'Passwords do not match.');
        redirect('reset-password.php?token=' . $reset_token);
    }
    
    // Update password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
    $update_stmt->bind_param("ss", $hashed_password, $email);
    
    if ($update_stmt->execute()) {
        // Mark token as used
        $mark_stmt = $conn->prepare("UPDATE password_resets SET used = 1 WHERE token = ?");
        $mark_stmt->bind_param("s", $reset_token);
        $mark_stmt->execute();
        
        setMessage('success', 'Your password has been reset successfully. You can now login with your new password.');
        redirect('login.php');
    } else {
        setMessage('error', 'Something went wrong. Please try again.');
        redirect('reset-password.php?token=' . $reset_token);
    }
}

$pageTitle = 'Reset Password';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Reset Password Page -->
<section class="min-h-screen relative overflow-hidden bg-gradient-to-br from-gray-50 via-white to-gray-100">
    <!-- Background Decorations -->
    <div class="absolute inset-0 z-0">
        <div class="absolute top-20 right-10 w-72 h-72 bg-gold-500/20 rounded-full blur-3xl animate-blob"></div>
        <div class="absolute bottom-20 left-10 w-96 h-96 bg-gold-400/10 rounded-full blur-3xl animate-blob" style="animation-delay: 2s;"></div>
    </div>
    
    <!-- Floating Icons -->
    <div class="absolute top-1/4 left-10 hidden lg:block animate-float opacity-20">
        <i class="bi bi-key text-gold-500 text-6xl"></i>
    </div>
    <div class="absolute bottom-1/4 right-10 hidden lg:block animate-float opacity-20" style="animation-delay: 2s;">
        <i class="bi bi-shield-lock text-gold-400 text-5xl"></i>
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
                
                <?php if ($validToken): ?>
                <div class="w-16 h-16 bg-gold-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-key-fill text-gold-600 text-3xl"></i>
                </div>
                <h1 class="text-3xl font-playfair font-bold text-gray-900 mb-2">Create New Password</h1>
                <p class="text-gray-600">Enter your new password below to regain access to your account.</p>
                <?php else: ?>
                <div class="w-16 h-16 bg-red-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-exclamation-triangle text-red-600 text-3xl"></i>
                </div>
                <h1 class="text-3xl font-playfair font-bold text-gray-900 mb-2">Invalid or Expired Link</h1>
                <p class="text-gray-600">This password reset link is invalid or has expired.</p>
                <?php endif; ?>
            </div>

            <?php if ($validToken): ?>
            <!-- Reset Form Card -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl shadow-gray-200/50 p-8 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <form method="POST" class="space-y-6" id="resetForm">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    
                    <!-- New Password Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="bi bi-lock mr-2 text-gold-500"></i>New Password
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required minlength="8"
                                class="w-full px-4 py-4 rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all duration-300 outline-none pr-12"
                                placeholder="Min. 8 characters">
                            <button type="button" onclick="togglePassword('password')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gold-500 transition">
                                <i class="bi bi-eye text-lg" id="password-icon"></i>
                            </button>
                        </div>
                        
                        <!-- Password Strength Indicator -->
                        <div class="mt-3 space-y-2">
                            <div class="flex gap-1">
                                <div class="h-1 flex-1 rounded-full bg-gray-200 overflow-hidden">
                                    <div id="strength-bar" class="h-full w-0 transition-all duration-300"></div>
                                </div>
                            </div>
                            <p id="strength-text" class="text-xs text-gray-500">Password strength</p>
                        </div>
                    </div>

                    <!-- Confirm Password Field -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="bi bi-lock-fill mr-2 text-gold-500"></i>Confirm Password
                        </label>
                        <div class="relative">
                            <input type="password" name="confirm_password" id="confirm_password" required
                                class="w-full px-4 py-4 rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-gold-500 focus:ring-2 focus:ring-gold-500/20 transition-all duration-300 outline-none pr-12"
                                placeholder="Re-enter your password">
                            <button type="button" onclick="togglePassword('confirm_password')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gold-500 transition">
                                <i class="bi bi-eye text-lg" id="confirm_password-icon"></i>
                            </button>
                        </div>
                        <p id="match-indicator" class="text-xs mt-2 hidden"></p>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submitBtn" disabled
                        class="w-full py-4 px-6 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl shadow-lg shadow-gold-500/30 hover:shadow-xl hover:shadow-gold-500/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                        <i class="bi bi-check-circle text-lg"></i>
                        Reset Password
                    </button>
                </form>
            </div>
            <?php else: ?>
            <!-- Error Card -->
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-2xl shadow-gray-200/50 p-8 border border-gray-100 text-center" data-aos="fade-up" data-aos-delay="100">
                <p class="text-gray-600 mb-6">Please request a new password reset link.</p>
                <a href="<?php echo SITE_URL; ?>/forgot-password.php" 
                    class="inline-flex items-center justify-center gap-2 w-full py-4 px-6 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl shadow-lg shadow-gold-500/30 hover:shadow-xl hover:shadow-gold-500/40 hover:-translate-y-0.5 transition-all duration-300">
                    <i class="bi bi-envelope text-lg"></i>
                    Request New Link
                </a>
            </div>
            <?php endif; ?>

            <!-- Back to Login -->
            <div class="text-center mt-8" data-aos="fade-up" data-aos-delay="200">
                <a href="<?php echo SITE_URL; ?>/login.php" class="inline-flex items-center gap-2 text-gold-600 hover:text-gold-700 font-medium transition">
                    <i class="bi bi-arrow-left"></i>
                    Back to Login
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

// Password strength checker
document.getElementById('password')?.addEventListener('input', function() {
    const password = this.value;
    const strengthBar = document.getElementById('strength-bar');
    const strengthText = document.getElementById('strength-text');
    
    let strength = 0;
    let label = '';
    let color = '';
    
    if (password.length >= 8) strength += 25;
    if (password.length >= 12) strength += 15;
    if (/[a-z]/.test(password)) strength += 15;
    if (/[A-Z]/.test(password)) strength += 15;
    if (/[0-9]/.test(password)) strength += 15;
    if (/[^a-zA-Z0-9]/.test(password)) strength += 15;
    
    if (strength <= 25) {
        label = 'Weak';
        color = 'bg-red-500';
    } else if (strength <= 50) {
        label = 'Fair';
        color = 'bg-orange-500';
    } else if (strength <= 75) {
        label = 'Good';
        color = 'bg-yellow-500';
    } else {
        label = 'Strong';
        color = 'bg-green-500';
    }
    
    strengthBar.style.width = strength + '%';
    strengthBar.className = `h-full transition-all duration-300 ${color}`;
    strengthText.textContent = label + ' password';
    
    checkMatch();
});

// Check password match
function checkMatch() {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    const indicator = document.getElementById('match-indicator');
    const submitBtn = document.getElementById('submitBtn');
    
    if (confirm.length === 0) {
        indicator.classList.add('hidden');
        submitBtn.disabled = true;
        return;
    }
    
    indicator.classList.remove('hidden');
    
    if (password === confirm && password.length >= 8) {
        indicator.textContent = '✓ Passwords match';
        indicator.className = 'text-xs mt-2 text-green-600';
        submitBtn.disabled = false;
    } else if (password !== confirm) {
        indicator.textContent = '✗ Passwords do not match';
        indicator.className = 'text-xs mt-2 text-red-600';
        submitBtn.disabled = true;
    } else {
        indicator.textContent = 'Password must be at least 8 characters';
        indicator.className = 'text-xs mt-2 text-orange-600';
        submitBtn.disabled = true;
    }
}

document.getElementById('confirm_password')?.addEventListener('input', checkMatch);
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

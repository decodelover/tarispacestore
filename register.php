<?php
/**
 * Syre Bijouteries - User Registration Page
 * Registers customers only (separate from admin)
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/mailer.php';

// If already logged in, redirect
if (isLoggedIn()) {
    redirect(SITE_URL . '/user/dashboard.php');
}

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = sanitize($_POST['first_name'] ?? '');
    $lastName = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
        setMessage('error', 'Please fill in all required fields');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setMessage('error', 'Please enter a valid email address');
    } elseif (strlen($password) < 6) {
        setMessage('error', 'Password must be at least 6 characters long');
    } elseif ($password !== $confirm_password) {
        setMessage('error', 'Passwords do not match');
    } else {
        // Check if email already exists in USERS table
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $check_result = $stmt->get_result();

        if ($check_result && $check_result->num_rows > 0) {
            setMessage('error', 'This email is already registered');
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Insert user into USERS table with first_name and last_name
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, password, status, email_verified) VALUES (?, ?, ?, ?, ?, 'active', 0)");
            $stmt->bind_param("sssss", $firstName, $lastName, $email, $phone, $hashed_password);

            if ($stmt->execute()) {
                $new_user_id = $conn->insert_id;

                // Generate 6-digit verification code
                $verificationCode = generateVerificationCode();

                // Save verification code to database
                if (saveVerificationCode($new_user_id, $email, $verificationCode)) {
                    // Send verification email
                    if (sendVerificationEmail($email, $firstName, $verificationCode)) {
                        // Store email in session for verification page
                        $_SESSION['pending_verification_email'] = $email;
                        $_SESSION['pending_verification_name'] = $firstName;

                        setMessage('success', 'Registration successful! Please check your email for a verification code.');
                        redirect(SITE_URL . '/verify-email.php');
                    } else {
                        // Email failed but account created - allow manual verification
                        $_SESSION['pending_verification_email'] = $email;
                        $_SESSION['pending_verification_name'] = $firstName;

                        setMessage('warning', 'Account created but we could not send the verification email. Please try resending.');
                        redirect(SITE_URL . '/verify-email.php');
                    }
                } else {
                    setMessage('error', 'Error setting up email verification. Please try again.');
                }
            } else {
                setMessage('error', 'Error creating account. Please try again.');
            }
        }
    }

    redirect(SITE_URL . '/register.php');
}

$siteName = getSiteDisplayName(SITE_NAME);
$pageTitle = 'Create Account';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<section class="relative overflow-hidden bg-slate-950 py-12 md:py-16">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-20 left-10 h-72 w-72 rounded-full bg-gold-500/20 blur-3xl"></div>
        <div class="absolute -bottom-16 right-8 h-80 w-80 rounded-full bg-emerald-500/10 blur-3xl"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="mx-auto grid max-w-6xl overflow-hidden rounded-3xl border border-white/10 bg-white/95 shadow-2xl shadow-black/20 lg:grid-cols-[1.1fr_0.9fr]" data-aos="fade-up">
            <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-10 text-white">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Create Account</p>
                    <h1 class="mt-5 font-playfair text-4xl leading-tight">Join a premium shopping experience.</h1>
                    <p class="mt-4 text-slate-300">Create your account to save favorites, track orders, and receive priority updates on new products.</p>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/5 px-4 py-3">
                        <i class="bi bi-bag-check text-gold-300"></i>
                        <span class="text-sm text-slate-200">Order history and faster checkout</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/5 px-4 py-3">
                        <i class="bi bi-envelope-check text-gold-300"></i>
                        <span class="text-sm text-slate-200">Email verification and account protection</span>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8 md:p-10">
                <div class="mb-7 text-center lg:text-left">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="inline-flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-gold-500 to-gold-400 text-xl font-bold text-white shadow-lg shadow-gold-500/30">S</span>
                        <span class="font-playfair text-2xl font-bold text-slate-900"><?php echo htmlspecialchars($siteName); ?></span>
                    </a>
                    <h2 class="mt-5 text-2xl font-semibold text-slate-900">Create account</h2>
                    <p class="mt-2 text-sm text-slate-600">Fill in your details to get started.</p>
                </div>

                <form method="POST" class="space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">First name</label>
                            <input type="text" name="first_name" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="First name">
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Last name</label>
                            <input type="text" name="last_name" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="Last name">
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Email address</label>
                        <input type="email" name="email" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="you@example.com">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Phone number <span class="text-slate-400">(optional)</span></label>
                        <input type="tel" name="phone" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="08012345678">
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" required minlength="6" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 pr-12 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="Min 6 characters">
                                <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                                    <i class="bi bi-eye" id="password-icon"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Confirm password</label>
                            <div class="relative">
                                <input type="password" id="confirm_password" name="confirm_password" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 pr-12 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="Confirm password">
                                <button type="button" onclick="togglePassword('confirm_password')" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                                    <i class="bi bi-eye" id="confirm_password-icon"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex gap-1">
                            <div class="h-1 flex-1 rounded bg-slate-200 password-bar" id="bar1"></div>
                            <div class="h-1 flex-1 rounded bg-slate-200 password-bar" id="bar2"></div>
                            <div class="h-1 flex-1 rounded bg-slate-200 password-bar" id="bar3"></div>
                            <div class="h-1 flex-1 rounded bg-slate-200 password-bar" id="bar4"></div>
                        </div>
                        <p class="text-xs text-slate-500" id="password-hint">Use 6+ characters with letters and numbers</p>
                    </div>

                    <label for="terms" class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600">
                        <input type="checkbox" required id="terms" class="mt-0.5 h-4 w-4 rounded border-slate-300 text-gold-500 focus:ring-gold-500">
                        <span>
                            I agree to the
                            <a href="<?php echo SITE_URL; ?>/terms.php" class="font-medium text-gold-700 hover:text-gold-800">Terms of Service</a>
                            and
                            <a href="<?php echo SITE_URL; ?>/privacy.php" class="font-medium text-gold-700 hover:text-gold-800">Privacy Policy</a>.
                        </span>
                    </label>

                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3.5 font-semibold text-slate-900 shadow-lg shadow-gold-500/30 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-gold-500/40">
                        <i class="bi bi-person-plus"></i>
                        Create Account
                    </button>
                </form>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                    Already have an account?
                    <a href="<?php echo SITE_URL; ?>/login.php" class="ml-1 font-semibold text-gold-700 hover:text-gold-800">Sign in here</a>
                </div>

                <a href="<?php echo SITE_URL; ?>/index.php" class="mt-5 inline-flex items-center gap-2 text-sm text-slate-500 hover:text-gold-700">
                    <i class="bi bi-arrow-left"></i>
                    Back to home
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + '-icon');

    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

const passwordInput = document.getElementById('password');
if (passwordInput) {
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        const bars = [
            document.getElementById('bar1'),
            document.getElementById('bar2'),
            document.getElementById('bar3'),
            document.getElementById('bar4')
        ];
        const hint = document.getElementById('password-hint');

        let strength = 0;
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password) && /[a-z]/.test(password)) strength++;
        if (/[0-9]/.test(password) || /[^A-Za-z0-9]/.test(password)) strength++;

        bars.forEach((bar, index) => {
            bar.classList.remove('bg-red-500', 'bg-yellow-500', 'bg-green-500', 'bg-slate-200');
            if (index < strength) {
                if (strength <= 1) bar.classList.add('bg-red-500');
                else if (strength <= 2) bar.classList.add('bg-yellow-500');
                else bar.classList.add('bg-green-500');
            } else {
                bar.classList.add('bg-slate-200');
            }
        });

        const hints = ['Very weak', 'Weak', 'Good', 'Strong'];
        hint.textContent = password.length > 0 ? hints[Math.min(strength, 3)] : 'Use 6+ characters with letters and numbers';
    });
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

<?php
/**
 * Syre Bijouteries - User Login Page
 * Only for customers (separate from admin login)
 */

require_once __DIR__ . '/includes/config.php';

// If already logged in as customer, redirect to user dashboard
if (isLoggedIn()) {
    redirect(SITE_URL . '/user/dashboard.php');
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        setMessage('error', 'Please enter both email and password');
    } else {
        // Query USERS table only (customers, not admins)
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Get user's full name
                $fullName = ($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '');
                $fullName = trim($fullName) ?: 'User';

                // Set USER session variables (separate from admin)
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_type'] = 'customer';
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $fullName;

                setMessage('success', 'Welcome back, ' . htmlspecialchars($user['first_name'] ?? 'User') . '!');
                redirect(SITE_URL . '/user/dashboard.php');
            } else {
                setMessage('error', 'Invalid email or password');
            }
        } else {
            setMessage('error', 'Invalid email or password');
        }
    }

    redirect(SITE_URL . '/login.php');
}

$siteName = getSiteDisplayName(SITE_NAME);
$pageTitle = 'Login';
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<section class="relative overflow-hidden bg-slate-950 py-12 md:py-16">
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-24 -left-20 h-72 w-72 rounded-full bg-gold-500/20 blur-3xl"></div>
        <div class="absolute -bottom-24 -right-20 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="mx-auto grid max-w-6xl overflow-hidden rounded-3xl border border-white/10 bg-white/95 shadow-2xl shadow-black/20 lg:grid-cols-[1.05fr_0.95fr]" data-aos="fade-up">
            <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-10 text-white">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Member Access</p>
                    <h1 class="mt-5 font-playfair text-4xl leading-tight">Welcome back to your premium watch account.</h1>
                    <p class="mt-4 text-slate-300">Track orders, manage your profile, and continue shopping with a faster checkout experience.</p>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/5 px-4 py-3">
                        <i class="bi bi-shield-check text-gold-300"></i>
                        <span class="text-sm text-slate-200">Secure sign-in with encrypted sessions</span>
                    </div>
                    <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/5 px-4 py-3">
                        <i class="bi bi-lightning-charge text-gold-300"></i>
                        <span class="text-sm text-slate-200">Faster repeat checkout and order history</span>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-8 md:p-10">
                <div class="mb-8 text-center lg:text-left">
                    <a href="<?php echo SITE_URL; ?>/index.php" class="inline-flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-gold-500 to-gold-400 text-xl font-bold text-white shadow-lg shadow-gold-500/30">S</span>
                        <span class="font-playfair text-2xl font-bold text-slate-900"><?php echo htmlspecialchars($siteName); ?></span>
                    </a>
                    <h2 class="mt-6 text-2xl font-semibold text-slate-900">Sign in</h2>
                    <p class="mt-2 text-sm text-slate-600">Use your customer account credentials to continue.</p>
                </div>

                <form method="POST" class="space-y-5">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Email address</label>
                        <div class="relative">
                            <i class="bi bi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="email" name="email" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3.5 pl-11 pr-4 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="you@example.com">
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                        <div class="relative">
                            <i class="bi bi-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                            <input type="password" id="password" name="password" required class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3.5 pl-11 pr-12 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="Enter your password">
                            <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                                <i class="bi bi-eye text-lg" id="password-icon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-gold-500 focus:ring-gold-500">
                            Remember me
                        </label>
                        <a href="forgot-password.php" class="text-sm font-medium text-gold-700 hover:text-gold-800">Forgot password?</a>
                    </div>

                    <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3.5 font-semibold text-slate-900 shadow-lg shadow-gold-500/30 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-gold-500/40">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Sign In
                    </button>
                </form>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                    New here?
                    <a href="<?php echo SITE_URL; ?>/register.php" class="ml-1 font-semibold text-gold-700 hover:text-gold-800">Create your account</a>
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
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>

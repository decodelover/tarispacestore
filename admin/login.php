<?php
/**
 * Admin Login - Syre Bijouteries
 * Secure admin authentication (uses separate admins table)
 */
require_once __DIR__ . '/../includes/config.php';

// Redirect if already logged in as admin
if (isAdminLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        // Query the ADMINS table (separate from users)
        $stmt = $conn->prepare("SELECT id, name, email, password, role, status FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            if ($admin['status'] !== 'active') {
                $error = 'Your account has been suspended. Please contact support.';
            } elseif (password_verify($password, $admin['password'])) {
                // Set ADMIN session variables (separate from user sessions)
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['admin_role'] = $admin['role'];
                $_SESSION['admin_type'] = 'admin';

                // Update last login
                $conn->query("UPDATE admins SET last_login = NOW() WHERE id = {$admin['id']}");

                // Log the login activity
                logAdminActivity($conn, $admin['id'], 'admin_login', 'Admin logged in successfully');

                setMessage('success', 'Welcome back, ' . $admin['name'] . '!');
                redirect('index.php');
            } else {
                $error = 'Invalid email or password';
            }
        } else {
            $error = 'Invalid email or password';
        }
    }
}

$siteName = getSiteDisplayName(SITE_NAME);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo htmlspecialchars($siteName); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gold: {
                            50: '#fefce8',
                            100: '#fef9c3',
                            200: '#fef08a',
                            300: '#FFD700',
                            400: '#FFD700',
                            500: '#D4AF37',
                            600: '#B4941F',
                            700: '#92741B',
                            800: '#785E17',
                            900: '#5c4813'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        playfair: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-950 text-slate-900">
    <div class="relative min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-28 left-14 h-80 w-80 rounded-full bg-gold-500/20 blur-3xl"></div>
            <div class="absolute -bottom-20 right-10 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl"></div>
        </div>

        <div class="relative z-10 mx-auto flex min-h-screen max-w-6xl items-center px-4 py-8 sm:px-6">
            <div class="grid w-full overflow-hidden rounded-3xl border border-white/10 bg-white/95 shadow-2xl shadow-black/30 lg:grid-cols-[1.05fr_0.95fr]">
                <aside class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-10 text-white">
                    <div>
                        <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Admin Access</p>
                        <h1 class="mt-5 text-4xl font-playfair leading-tight">Control center for store operations.</h1>
                        <p class="mt-4 text-slate-300">Manage products, orders, users, and settings from a secure administration space.</p>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/5 px-4 py-3">
                            <i class="bi bi-shield-lock text-gold-300"></i>
                            <span class="text-sm text-slate-200">Role-based admin sessions</span>
                        </div>
                        <div class="flex items-center gap-3 rounded-2xl border border-white/15 bg-white/5 px-4 py-3">
                            <i class="bi bi-activity text-gold-300"></i>
                            <span class="text-sm text-slate-200">Activity logs and monitoring</span>
                        </div>
                    </div>
                </aside>

                <main class="p-6 sm:p-8 md:p-10">
                    <div class="mb-8 text-center lg:text-left">
                        <a href="<?php echo SITE_URL; ?>" class="inline-flex items-center gap-3">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-gold-500 to-gold-400 text-xl font-bold text-white shadow-lg shadow-gold-500/30">S</span>
                            <span class="font-playfair text-2xl font-bold text-slate-900"><?php echo htmlspecialchars($siteName); ?></span>
                        </a>
                        <h2 class="mt-6 text-2xl font-semibold text-slate-900">Admin sign in</h2>
                        <p class="mt-2 text-sm text-slate-600">Use your admin credentials to access the dashboard.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                            <div class="flex items-start gap-2">
                                <i class="bi bi-exclamation-circle mt-0.5"></i>
                                <span><?php echo htmlspecialchars($error); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="space-y-5">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Email address</label>
                            <div class="relative">
                                <i class="bi bi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required placeholder="admin@example.com" class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3.5 pl-11 pr-4 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15">
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Password</label>
                            <div class="relative">
                                <i class="bi bi-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                                <input type="password" name="password" id="password" required placeholder="Enter your password" class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3.5 pl-11 pr-12 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15">
                                <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-xl p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-600">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-gold-500 focus:ring-gold-500">
                                Remember me
                            </label>
                            <a href="<?php echo SITE_URL; ?>/forgot-password.php" class="text-sm font-medium text-gold-700 hover:text-gold-800">Forgot password?</a>
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3.5 font-semibold text-slate-900 shadow-lg shadow-gold-500/30 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-gold-500/40">
                            <i class="bi bi-box-arrow-in-right"></i>
                            Sign In
                        </button>
                    </form>

                    <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                        Authorized administrators only.
                        <a href="<?php echo SITE_URL; ?>" class="ml-1 font-medium text-gold-700 hover:text-gold-800">Back to website</a>
                    </div>

                    <p class="mt-5 text-xs text-slate-500">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteName); ?>. All rights reserved.</p>
                </main>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                password.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
    </script>
</body>
</html>

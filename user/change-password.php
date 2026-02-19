<?php
/**
 * Syre Bijouteries - Change Password Page
 * Professional and mobile-friendly security settings
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$userId = (int)$_SESSION['user_id'];
$user = getUserById($userId);
$user = is_array($user) ? $user : [];
$pageTitle = 'Change Password';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($current_password === '' || $new_password === '' || $confirm_password === '') {
        setMessage('error', 'Please fill in all fields');
    } elseif (empty($user['password']) || !password_verify($current_password, $user['password'])) {
        setMessage('error', 'Current password is incorrect');
    } elseif (strlen($new_password) < 6) {
        setMessage('error', 'New password must be at least 6 characters');
    } elseif ($new_password !== $confirm_password) {
        setMessage('error', 'New passwords do not match');
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $update_sql = "UPDATE users SET password = '$hashed_password', updated_at = NOW() WHERE id = $userId";

        if ($conn->query($update_sql)) {
            setMessage('success', 'Password changed successfully!');
            redirect('change-password.php');
        } else {
            setMessage('error', 'Error changing password. Please try again.');
        }
    }
}

$user = getUserById($userId);
$user = is_array($user) ? $user : [];

$lastUpdated = !empty($user['updated_at']) ? date('M d, Y', strtotime($user['updated_at'])) : 'Unknown';
$memberSince = !empty($user['created_at']) ? date('M Y', strtotime($user['created_at'])) : 'Recent';

$profileFields = ['first_name', 'last_name', 'email', 'phone', 'address', 'city', 'state'];
$completedFields = 0;
foreach ($profileFields as $field) {
    if (!empty($user[$field])) {
        $completedFields++;
    }
}
$profileCompletion = (int)round(($completedFields / count($profileFields)) * 100);
$profileCompletion = max(0, min(100, $profileCompletion));
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="relative overflow-hidden bg-slate-950 pt-6 pb-8 md:pt-10 md:pb-12">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-10 top-0 h-56 w-56 rounded-full bg-gold-500/20 blur-3xl"></div>
        <div class="absolute -bottom-10 right-0 h-72 w-72 rounded-full bg-emerald-500/15 blur-3xl"></div>
    </div>

    <div class="container relative z-10 mx-auto px-4">
        <div class="rounded-[28px] border border-white/10 bg-white/5 p-4 shadow-2xl shadow-black/20 backdrop-blur-sm sm:p-6 md:p-8" data-aos="fade-up">
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Security Settings</p>
                    <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">
                        Protect your <span class="text-gold-300">account</span>
                    </h1>
                    <p class="mt-3 max-w-xl text-sm text-slate-300 sm:text-base">
                        Update your password regularly to keep your account secure and your personal data safe.
                    </p>

                    <div class="mt-4 hidden flex-wrap gap-2 sm:flex">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-shield-lock text-gold-300"></i> Password updated: <?php echo htmlspecialchars($lastUpdated); ?>
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-calendar-event text-gold-300"></i> Member since <?php echo htmlspecialchars($memberSince); ?>
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2 sm:hidden">
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Status</p>
                            <p class="mt-1 text-base font-semibold text-white">Active</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Profile</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $profileCompletion; ?>%</p>
                        </div>
                    </div>
                </div>

                <div class="hidden rounded-2xl border border-white/15 bg-slate-900/65 p-4 sm:block sm:p-5">
                    <p class="text-xs uppercase tracking-[0.14em] text-slate-300">Quick Security Check</p>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="text-xs text-slate-300">Profile Completion</p>
                            <p class="mt-1 text-xl font-bold text-white"><?php echo $profileCompletion; ?>%</p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="text-xs text-slate-300">Security Status</p>
                            <p class="mt-1 text-xl font-bold text-white">Active</p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-xl border border-white/10 bg-white/5 p-3">
                        <div class="mb-2 flex items-center justify-between text-xs">
                            <span class="text-slate-300">Profile Readiness</span>
                            <span class="font-semibold text-white"><?php echo $profileCompletion; ?>%</span>
                        </div>
                        <div class="h-2 rounded-full bg-white/10">
                            <div class="h-2 rounded-full bg-gradient-to-r from-gold-500 to-gold-300" style="width: <?php echo $profileCompletion; ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-8 md:py-10">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-4 lg:gap-8">
            <?php include __DIR__ . '/includes/sidebar.php'; ?>

            <div class="lg:col-span-3">
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.15fr_0.85fr]">
                    <form method="POST" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" data-aos="fade-up">
                        <div class="border-b border-slate-100 p-5">
                            <h2 class="text-lg font-semibold text-slate-900">Update Password</h2>
                            <p class="mt-1 text-sm text-slate-500">Use a unique and strong password to secure your account.</p>
                        </div>

                        <div class="space-y-5 p-5">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Current Password</label>
                                <div class="relative">
                                    <input type="password" name="current_password" id="current_password" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 pr-12 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="Enter current password">
                                    <button type="button" onclick="togglePassword('current_password')" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                                        <i class="bi bi-eye" id="current_password-icon"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">New Password</label>
                                <div class="relative">
                                    <input type="password" name="new_password" id="new_password" required minlength="6" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 pr-12 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="At least 6 characters">
                                    <button type="button" onclick="togglePassword('new_password')" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                                        <i class="bi bi-eye" id="new_password-icon"></i>
                                    </button>
                                </div>

                                <div class="mt-2 space-y-2">
                                    <div class="flex gap-1">
                                        <div class="h-1 flex-1 rounded bg-slate-200" id="bar1"></div>
                                        <div class="h-1 flex-1 rounded bg-slate-200" id="bar2"></div>
                                        <div class="h-1 flex-1 rounded bg-slate-200" id="bar3"></div>
                                        <div class="h-1 flex-1 rounded bg-slate-200" id="bar4"></div>
                                    </div>
                                    <p class="text-xs text-slate-500" id="password-hint">Use 6+ characters with letters and numbers</p>
                                </div>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Confirm New Password</label>
                                <div class="relative">
                                    <input type="password" name="confirm_password" id="confirm_password" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 pr-12 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="Confirm new password">
                                    <button type="button" onclick="togglePassword('confirm_password')" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                                        <i class="bi bi-eye" id="confirm_password-icon"></i>
                                    </button>
                                </div>
                                <p class="mt-1 text-xs" id="match-hint"></p>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 bg-slate-50 p-5">
                            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3 font-semibold text-slate-900 shadow-lg shadow-gold-500/20 transition hover:-translate-y-0.5">
                                <i class="bi bi-shield-check"></i> Update Password
                            </button>
                        </div>
                    </form>

                    <div class="hidden space-y-4 xl:block" data-aos="fade-up" data-aos-delay="80">
                        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                            <h3 class="text-sm font-semibold text-amber-800">Password Security Tips</h3>
                            <ul class="mt-3 space-y-2 text-sm text-amber-700">
                                <li class="flex items-start gap-2"><i class="bi bi-check-circle mt-0.5"></i><span>Use at least 8 characters when possible.</span></li>
                                <li class="flex items-start gap-2"><i class="bi bi-check-circle mt-0.5"></i><span>Mix uppercase, lowercase, numbers, and symbols.</span></li>
                                <li class="flex items-start gap-2"><i class="bi bi-check-circle mt-0.5"></i><span>Avoid reusing passwords from other websites.</span></li>
                                <li class="flex items-start gap-2"><i class="bi bi-check-circle mt-0.5"></i><span>Use a password manager for strong unique passwords.</span></li>
                            </ul>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <h3 class="text-sm font-semibold text-slate-900">Need to update profile details?</h3>
                            <p class="mt-2 text-sm text-slate-600">Keep your contact info current so delivery and support teams can reach you quickly.</p>
                            <a href="profile.php" class="mt-3 inline-flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-gold-500 hover:text-gold-700">
                                <i class="bi bi-person"></i> Go to Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(inputId + '-icon');
    if (!input || !icon) return;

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

const newPasswordInput = document.getElementById('new_password');
const confirmPasswordInput = document.getElementById('confirm_password');

if (newPasswordInput) {
    newPasswordInput.addEventListener('input', function() {
        const password = this.value;
        const bars = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];
        const hint = document.getElementById('password-hint');

        let strength = 0;
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password) && /[a-z]/.test(password)) strength++;
        if (/[0-9]/.test(password) || /[^A-Za-z0-9]/.test(password)) strength++;

        bars.forEach((bar, index) => {
            if (!bar) return;
            bar.className = 'h-1 flex-1 rounded';
            if (index < strength) {
                if (strength <= 1) bar.classList.add('bg-red-500');
                else if (strength <= 2) bar.classList.add('bg-yellow-500');
                else bar.classList.add('bg-emerald-500');
            } else {
                bar.classList.add('bg-slate-200');
            }
        });

        if (hint) {
            const hints = ['Very weak', 'Weak', 'Good', 'Strong'];
            hint.textContent = password.length > 0 ? hints[Math.min(strength, 3)] : 'Use 6+ characters with letters and numbers';
        }
    });
}

if (confirmPasswordInput) {
    confirmPasswordInput.addEventListener('input', function() {
        const hint = document.getElementById('match-hint');
        if (!hint || !newPasswordInput) return;

        if (this.value.length === 0) {
            hint.textContent = '';
            hint.className = 'mt-1 text-xs';
            return;
        }

        if (newPasswordInput.value === this.value) {
            hint.textContent = 'Passwords match';
            hint.className = 'mt-1 text-xs text-emerald-600';
        } else {
            hint.textContent = 'Passwords do not match';
            hint.className = 'mt-1 text-xs text-red-500';
        }
    });
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<?php
/**
 * Syre Bijouteries - User Profile Page
 * Professional and mobile-friendly profile settings
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$userId = (int)$_SESSION['user_id'];
$user = getUserById($userId);
$user = is_array($user) ? $user : [];
$pageTitle = 'Profile Settings';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitize($_POST['first_name'] ?? '');
    $last_name = sanitize($_POST['last_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');

    if (empty($first_name) || empty($last_name)) {
        setMessage('error', 'First name and last name are required');
    } else {
        $stmt = $conn->prepare("UPDATE users SET 
            first_name = ?,
            last_name = ?,
            phone = ?,
            address = ?,
            city = ?,
            state = ?,
            updated_at = NOW()
            WHERE id = ?");
        $stmt->bind_param("ssssssi", $first_name, $last_name, $phone, $address, $city, $state, $userId);

        if ($stmt->execute()) {
            $_SESSION['user_name'] = trim($first_name . ' ' . $last_name);
            setMessage('success', 'Profile updated successfully!');
            redirect('profile.php');
        } else {
            setMessage('error', 'Error updating profile. Please try again.');
        }
    }
}

// Refresh user after updates or initial load
$user = getUserById($userId);
$user = is_array($user) ? $user : [];

$fullName = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''));
$fullName = $fullName !== '' ? $fullName : 'User';

$initials = '';
if (!empty($user['first_name'])) {
    $initials .= strtoupper(substr($user['first_name'], 0, 1));
}
if (!empty($user['last_name'])) {
    $initials .= strtoupper(substr($user['last_name'], 0, 1));
}
if ($initials === '') {
    $initials = 'U';
}

$profileFields = ['first_name', 'last_name', 'email', 'phone', 'address', 'city', 'state'];
$completedFields = 0;
foreach ($profileFields as $field) {
    if (!empty($user[$field])) {
        $completedFields++;
    }
}
$profileCompletion = (int)round(($completedFields / count($profileFields)) * 100);
$profileCompletion = max(0, min(100, $profileCompletion));

$addressCount = 0;
$addressResult = $conn->query("SELECT COUNT(*) as total FROM user_addresses WHERE user_id = $userId");
if ($addressResult) {
    $addressCount = (int)($addressResult->fetch_assoc()['total'] ?? 0);
}

$ordersCount = 0;
$ordersResult = $conn->query("SELECT COUNT(*) as total FROM orders WHERE user_id = $userId");
if ($ordersResult) {
    $ordersCount = (int)($ordersResult->fetch_assoc()['total'] ?? 0);
}

$memberSince = !empty($user['created_at']) ? date('F Y', strtotime($user['created_at'])) : 'Recently';

$states = ['Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa', 'Benue', 'Borno', 'Cross River', 'Delta', 'Ebonyi', 'Edo', 'Ekiti', 'Enugu', 'FCT', 'Gombe', 'Imo', 'Jigawa', 'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara', 'Lagos', 'Nasarawa', 'Niger', 'Ogun', 'Ondo', 'Osun', 'Oyo', 'Plateau', 'Rivers', 'Sokoto', 'Taraba', 'Yobe', 'Zamfara'];
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="relative overflow-hidden bg-slate-950 pt-6 pb-8 md:pt-10 md:pb-12">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-10 top-0 h-56 w-56 rounded-full bg-gold-500/20 blur-3xl"></div>
        <div class="absolute -bottom-10 right-0 h-72 w-72 rounded-full bg-teal-500/15 blur-3xl"></div>
    </div>

    <div class="container relative z-10 mx-auto px-4">
        <div class="rounded-[28px] border border-white/10 bg-white/5 p-4 shadow-2xl shadow-black/20 backdrop-blur-sm sm:p-6 md:p-8" data-aos="fade-up">
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Account Settings</p>
                    <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">
                        Keep your profile <span class="text-gold-300">up to date</span>
                    </h1>
                    <p class="mt-3 max-w-xl text-sm text-slate-300 sm:text-base">
                        Your profile data helps us process orders faster, confirm deliveries accurately, and support you better.
                    </p>

                    <div class="mt-4 hidden flex-wrap gap-2 sm:flex">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-person text-gold-300"></i> <?php echo htmlspecialchars($fullName); ?>
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-calendar-event text-gold-300"></i> Member since <?php echo htmlspecialchars($memberSince); ?>
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2 sm:hidden">
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Orders</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $ordersCount; ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Profile</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $profileCompletion; ?>%</p>
                        </div>
                    </div>
                </div>

                <div class="hidden rounded-2xl border border-white/15 bg-slate-900/65 p-4 sm:block sm:p-5">
                    <div class="mb-4 flex items-center gap-3">
                        <span class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-gold-500 to-gold-400 text-xl font-bold text-white shadow-lg shadow-gold-500/30">
                            <?php echo htmlspecialchars($initials); ?>
                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-white"><?php echo htmlspecialchars($fullName); ?></p>
                            <p class="truncate text-xs text-slate-300"><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="text-xs text-slate-300">Orders</p>
                            <p class="mt-1 text-xl font-bold text-white"><?php echo $ordersCount; ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                            <p class="text-xs text-slate-300">Addresses</p>
                            <p class="mt-1 text-xl font-bold text-white"><?php echo $addressCount; ?></p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-xl border border-white/10 bg-white/5 p-3">
                        <div class="mb-2 flex items-center justify-between text-xs">
                            <span class="text-slate-300">Profile Completion</span>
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

            <div class="space-y-5 lg:col-span-3 md:space-y-6">
                <form method="POST" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" data-aos="fade-up">
                    <div class="border-b border-slate-100 p-5">
                        <h2 class="text-lg font-semibold text-slate-900">Personal Information</h2>
                        <p class="mt-1 text-sm text-slate-500">Update your basic account and contact details.</p>
                    </div>

                    <div class="space-y-5 p-5">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">First Name <span class="text-red-500">*</span></label>
                                <input type="text" name="first_name" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15">
                            </div>
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">Last Name <span class="text-red-500">*</span></label>
                                <input type="text" name="last_name" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15">
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Email Address</label>
                            <input type="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled class="w-full cursor-not-allowed rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-slate-500">
                            <p class="mt-1 text-xs text-slate-500">Email changes are locked for account security.</p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-slate-700">Phone Number</label>
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="08012345678">
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <h3 class="text-sm font-semibold text-slate-900">Shipping Address</h3>
                            <div class="mt-3 space-y-4">
                                <div>
                                    <label class="mb-2 block text-sm font-medium text-slate-700">Street Address</label>
                                    <input type="text" name="address" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:ring-4 focus:ring-gold-500/15" placeholder="House number, street, area">
                                </div>

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-slate-700">City</label>
                                        <input type="text" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:ring-4 focus:ring-gold-500/15" placeholder="City">
                                    </div>
                                    <div>
                                        <label class="mb-2 block text-sm font-medium text-slate-700">State</label>
                                        <select name="state" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:ring-4 focus:ring-gold-500/15">
                                            <option value="">Select State</option>
                                            <?php foreach ($states as $state): ?>
                                                <option value="<?php echo $state; ?>" <?php echo (($user['state'] ?? '') === $state) ? 'selected' : ''; ?>>
                                                    <?php echo $state; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 bg-slate-50 p-5">
                        <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3 font-semibold text-slate-900 shadow-lg shadow-gold-500/20 transition hover:-translate-y-0.5">
                            <i class="bi bi-check-lg"></i> Save Changes
                        </button>
                        <a href="change-password.php" class="inline-flex items-center gap-2 rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-gold-500 hover:text-gold-700">
                            <i class="bi bi-key"></i> Change Password
                        </a>
                    </div>
                </form>

                <div class="rounded-2xl border border-red-200 bg-red-50 p-4" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="text-sm font-semibold text-red-700">Danger Zone</h3>
                    <p class="mt-1 text-sm text-red-600">Delete your account permanently. This action cannot be undone.</p>
                    <button type="button" class="mt-3 inline-flex items-center gap-2 rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-100" onclick="if(confirm('Are you sure you want to delete your account? This cannot be undone.')) { window.location='delete-account.php'; }">
                        <i class="bi bi-trash"></i> Delete Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

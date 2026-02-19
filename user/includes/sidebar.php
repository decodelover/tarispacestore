<?php
/**
 * Syre Bijouteries - User Dashboard Sidebar
 * Shared navigation component for user pages
 */

// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF']);

// Get counts for badges
$wishlist_count = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;

// Get unread notifications count
$notif_count_sql = "SELECT COUNT(*) as count FROM user_notifications WHERE user_id = " . ($_SESSION['user_id'] ?? 0) . " AND is_read = 0";
$notif_result = $conn->query($notif_count_sql);
$unread_notifications = $notif_result ? (int)($notif_result->fetch_assoc()['count'] ?? 0) : 0;

$sidebarUser = (isset($user) && is_array($user)) ? $user : [];
$userName = isset($sidebarUser['first_name'])
    ? ($sidebarUser['first_name'] . ' ' . ($sidebarUser['last_name'] ?? ''))
    : ($sidebarUser['name'] ?? ($_SESSION['user_name'] ?? 'User'));
$userName = trim($userName);
$userEmail = $sidebarUser['email'] ?? ($_SESSION['user_email'] ?? '');

$sidebarInitials = '';
foreach (explode(' ', $userName) as $part) {
    if ($part !== '') {
        $sidebarInitials .= strtoupper(substr($part, 0, 1));
    }
}
$sidebarInitials = substr($sidebarInitials, 0, 2);
if ($sidebarInitials === '') {
    $sidebarInitials = 'U';
}
?>

<style>
@media (max-width: 1023px) {
    .ios-account-panel {
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(148, 163, 184, 0.28);
        border-radius: 22px;
        backdrop-filter: blur(14px) saturate(140%);
        -webkit-backdrop-filter: blur(14px) saturate(140%);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.08);
    }

    .ios-account-nav-scroll {
        display: flex;
        gap: 0.55rem;
        overflow-x: auto;
        padding: 0.1rem 0.1rem 0.35rem;
        scrollbar-width: none;
    }

    .ios-account-nav-scroll::-webkit-scrollbar {
        display: none;
    }

    .ios-account-pill {
        min-width: 92px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background: linear-gradient(180deg, #ffffff, #f8fafc);
        padding: 0.55rem 0.6rem;
        text-align: center;
        font-size: 0.68rem;
        font-weight: 600;
        color: #334155;
        box-shadow: 0 5px 14px rgba(15, 23, 42, 0.06);
    }

    .ios-account-pill i {
        display: block;
        margin: 0 auto 0.2rem;
        font-size: 0.95rem;
    }

    .ios-account-pill-active {
        border-color: #c9a227;
        background: linear-gradient(180deg, #fff8e1, #fef3c7);
        color: #7a4a00;
    }

    .ios-account-ghost-link {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        background: linear-gradient(180deg, #ffffff, #f8fafc);
        padding: 0.55rem 0.7rem;
        font-size: 0.74rem;
        font-weight: 600;
        color: #475569;
    }
}
</style>

<aside class="space-y-4 lg:col-span-1">
    <div class="space-y-2.5 lg:hidden" data-aos="fade-up">
        <div class="ios-account-panel p-3.5">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-gold-500 to-gold-400 text-sm font-bold text-white shadow-sm">
                    <?php echo htmlspecialchars($sidebarInitials); ?>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[13px] font-semibold text-slate-900"><?php echo htmlspecialchars($userName); ?></p>
                    <p class="truncate text-[11px] text-slate-500"><?php echo htmlspecialchars($userEmail); ?></p>
                </div>
                <a href="profile.php" class="rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-semibold text-slate-700">Edit</a>
            </div>
        </div>

        <div class="ios-account-panel p-2.5">
            <div class="ios-account-nav-scroll">
                <a href="dashboard.php" class="ios-account-pill <?php echo $current_page === 'dashboard.php' ? 'ios-account-pill-active' : ''; ?>">
                    <i class="bi bi-speedometer2"></i>Home
                </a>
                <a href="orders.php" class="ios-account-pill <?php echo in_array($current_page, ['orders.php', 'order-detail.php'], true) ? 'ios-account-pill-active' : ''; ?>">
                    <i class="bi bi-bag"></i>Orders
                </a>
                <a href="notifications.php" class="ios-account-pill <?php echo $current_page === 'notifications.php' ? 'ios-account-pill-active' : ''; ?>">
                    <i class="bi bi-bell"></i>Alerts
                </a>
                <a href="<?php echo SITE_URL; ?>/wishlist.php" class="ios-account-pill">
                    <i class="bi bi-heart"></i>Wishlist
                </a>
                <a href="profile.php" class="ios-account-pill <?php echo $current_page === 'profile.php' ? 'ios-account-pill-active' : ''; ?>">
                    <i class="bi bi-person"></i>Profile
                </a>
            </div>

            <div class="mt-2 grid grid-cols-2 gap-2">
                <a href="addresses.php" class="ios-account-ghost-link text-center <?php echo $current_page === 'addresses.php' ? 'border-gold-300 bg-gold-50 text-gold-700' : ''; ?>">
                    <i class="bi bi-geo-alt mr-1"></i> Addresses
                </a>
                <a href="change-password.php" class="ios-account-ghost-link text-center <?php echo $current_page === 'change-password.php' ? 'border-gold-300 bg-gold-50 text-gold-700' : ''; ?>">
                    <i class="bi bi-shield-lock mr-1"></i> Security
                </a>
            </div>
        </div>

        <a href="<?php echo SITE_URL; ?>/logout.php" class="ios-account-panel inline-flex w-full items-center justify-center gap-2 px-4 py-2.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>

    <div class="hidden overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:block" data-aos="fade-right">
        <div class="border-b border-slate-100 bg-gradient-to-br from-slate-900 to-slate-800 p-5 text-white">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-gold-500 to-gold-400 text-lg font-bold text-white shadow-lg shadow-gold-500/30">
                    <?php echo htmlspecialchars($sidebarInitials); ?>
                </div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold"><?php echo htmlspecialchars($userName); ?></p>
                    <p class="truncate text-xs text-slate-300"><?php echo htmlspecialchars($userEmail); ?></p>
                </div>
            </div>
            <a href="profile.php" class="mt-4 inline-flex items-center gap-2 rounded-lg border border-white/20 bg-white/10 px-3 py-2 text-xs font-semibold text-white hover:bg-white/15">
                <i class="bi bi-pencil-square"></i> Edit Profile
            </a>
        </div>

        <nav class="space-y-1 p-4">
            <a href="dashboard.php" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition <?php echo $current_page === 'dashboard.php' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100'; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="orders.php" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition <?php echo in_array($current_page, ['orders.php', 'order-detail.php'], true) ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100'; ?>">
                <i class="bi bi-bag"></i> My Orders
            </a>

            <a href="<?php echo SITE_URL; ?>/wishlist.php" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                <i class="bi bi-heart"></i> Wishlist
                <?php if ($wishlist_count > 0): ?>
                    <span class="ml-auto rounded-full bg-pink-100 px-2 py-0.5 text-xs font-semibold text-pink-600"><?php echo $wishlist_count; ?></span>
                <?php endif; ?>
            </a>

            <a href="notifications.php" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition <?php echo $current_page === 'notifications.php' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100'; ?>">
                <i class="bi bi-bell"></i> Notifications
                <?php if ($unread_notifications > 0): ?>
                    <span class="ml-auto rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-600"><?php echo $unread_notifications; ?></span>
                <?php endif; ?>
            </a>

            <p class="px-4 pt-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-400">Account</p>

            <a href="profile.php" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition <?php echo $current_page === 'profile.php' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100'; ?>">
                <i class="bi bi-person"></i> Profile Settings
            </a>

            <a href="addresses.php" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition <?php echo $current_page === 'addresses.php' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100'; ?>">
                <i class="bi bi-geo-alt"></i> Saved Addresses
            </a>

            <a href="change-password.php" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition <?php echo $current_page === 'change-password.php' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-100'; ?>">
                <i class="bi bi-shield-lock"></i> Change Password
            </a>

            <a href="<?php echo SITE_URL; ?>/logout.php" class="mt-3 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </div>
</aside>

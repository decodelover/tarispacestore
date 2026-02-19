<?php
/**
 * Syre Bijouteries - User Notifications Page
 * View order updates and promotional notifications
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$userId = (int)$_SESSION['user_id'];
$user = getUserById($userId);
$user = is_array($user) ? $user : [];
$pageTitle = 'Notifications';

function normalizeNotificationLink($link) {
    $link = trim((string)$link);
    if ($link === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $link)) {
        return $link;
    }

    if (strpos($link, SITE_URL) === 0) {
        return $link;
    }

    return rtrim(SITE_URL, '/') . '/' . ltrim($link, '/');
}

function formatNotificationTime($datetime) {
    $time = strtotime((string)$datetime);
    if (!$time) {
        return 'Unknown time';
    }

    $diff = time() - $time;
    if ($diff < 60) {
        return 'Just now';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . ' minute(s) ago';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . ' hour(s) ago';
    }
    if ($diff < 604800) {
        return floor($diff / 86400) . ' day(s) ago';
    }

    return date('M d, Y', $time);
}

// Mark notification as read
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $notif_id = (int)$_GET['mark_read'];
    $conn->query("UPDATE user_notifications SET is_read = 1 WHERE id = $notif_id AND user_id = $userId");

    $redirectTarget = trim((string)($_GET['redirect'] ?? ''));
    if ($redirectTarget !== '') {
        $isAbsolute = (bool)preg_match('#^https?://#i', $redirectTarget);
        $hasAnyScheme = (bool)preg_match('#^[a-z][a-z0-9+.-]*:#i', $redirectTarget);
        $isProtocolRelative = strpos($redirectTarget, '//') === 0;

        if (($isAbsolute && strpos($redirectTarget, SITE_URL) === 0) || (!$hasAnyScheme && !$isProtocolRelative)) {
            redirect($redirectTarget);
        }
    }

    redirect('notifications.php');
}

// Mark all as read
if (isset($_GET['mark_all_read'])) {
    $conn->query("UPDATE user_notifications SET is_read = 1 WHERE user_id = $userId");
    setMessage('success', 'All notifications marked as read');
    redirect('notifications.php');
}

$notifications_sql = "SELECT * FROM user_notifications WHERE user_id = $userId ORDER BY created_at DESC LIMIT 80";
$notifications_result = $conn->query($notifications_sql);
$notifications = $notifications_result ? $notifications_result->fetch_all(MYSQLI_ASSOC) : [];

$unread_count = 0;
foreach ($notifications as $n) {
    if (!(int)$n['is_read']) {
        $unread_count++;
    }
}
$totalNotifications = count($notifications);
$readCount = max(0, $totalNotifications - $unread_count);

$type_icons = [
    'order' => ['icon' => 'bi-bag', 'pill' => 'bg-blue-100 text-blue-700', 'dot' => 'bg-blue-500'],
    'shipping' => ['icon' => 'bi-truck', 'pill' => 'bg-violet-100 text-violet-700', 'dot' => 'bg-violet-500'],
    'delivery' => ['icon' => 'bi-check2-circle', 'pill' => 'bg-emerald-100 text-emerald-700', 'dot' => 'bg-emerald-500'],
    'promo' => ['icon' => 'bi-gift', 'pill' => 'bg-pink-100 text-pink-700', 'dot' => 'bg-pink-500'],
    'system' => ['icon' => 'bi-bell', 'pill' => 'bg-gold-100 text-gold-700', 'dot' => 'bg-gold-500']
];
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="relative overflow-hidden bg-slate-950 pt-6 pb-8 md:pt-10 md:pb-12">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-10 top-0 h-56 w-56 rounded-full bg-gold-500/20 blur-3xl"></div>
        <div class="absolute -bottom-10 right-0 h-72 w-72 rounded-full bg-blue-500/15 blur-3xl"></div>
    </div>

    <div class="container relative z-10 mx-auto px-4">
        <div class="rounded-[28px] border border-white/10 bg-white/5 p-4 shadow-2xl shadow-black/20 backdrop-blur-sm sm:p-6 md:p-8" data-aos="fade-up">
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Notification Center</p>
                    <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">
                        Stay on top of <span class="text-gold-300">every update</span>
                    </h1>
                    <p class="mt-3 max-w-xl text-sm text-slate-300 sm:text-base">
                        Review order changes, shipping updates, and account alerts in one timeline.
                    </p>

                    <div class="mt-4 hidden flex-wrap gap-2 sm:flex">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-bell text-gold-300"></i> <?php echo $totalNotifications; ?> notifications
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-circle-fill text-[8px] text-gold-300"></i> <?php echo $unread_count; ?> unread
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2 sm:hidden">
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Unread</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $unread_count; ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Total</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $totalNotifications; ?></p>
                        </div>
                    </div>
                </div>

                <div class="hidden grid-cols-3 gap-3 rounded-2xl border border-white/15 bg-slate-900/65 p-4 sm:grid sm:p-5">
                    <div class="rounded-xl border border-white/10 bg-white/5 p-3 text-center">
                        <p class="text-[11px] text-slate-300">Unread</p>
                        <p class="mt-1 text-xl font-bold text-white"><?php echo $unread_count; ?></p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-3 text-center">
                        <p class="text-[11px] text-slate-300">Read</p>
                        <p class="mt-1 text-xl font-bold text-white"><?php echo $readCount; ?></p>
                    </div>
                    <div class="rounded-xl border border-white/10 bg-white/5 p-3 text-center">
                        <p class="text-[11px] text-slate-300">Total</p>
                        <p class="mt-1 text-xl font-bold text-white"><?php echo $totalNotifications; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-slate-50 py-8 md:py-10">
    <div class="container mx-auto px-4">
        <div class="space-y-5 md:space-y-6">
                <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between" data-aos="fade-up">
                    <p class="text-sm text-slate-600"><?php echo $unread_count; ?> unread notification(s)</p>
                    <?php if ($unread_count > 0): ?>
                        <a href="?mark_all_read=1" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-gold-500 hover:text-gold-700">
                            <i class="bi bi-check2-all"></i> Mark all as read
                        </a>
                    <?php endif; ?>
                </div>

                <?php if (!empty($notifications)): ?>
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm" data-aos="fade-up">
                        <div class="divide-y divide-slate-100">
                            <?php foreach ($notifications as $notif): ?>
                                <?php
                                    $type = $type_icons[$notif['type']] ?? $type_icons['system'];
                                    $isRead = (int)$notif['is_read'] === 1;
                                    $targetLink = normalizeNotificationLink($notif['link'] ?? '');
                                    $markReadLink = 'notifications.php?mark_read=' . (int)$notif['id'];
                                    if ($targetLink !== '') {
                                        $markReadLink .= '&redirect=' . urlencode($targetLink);
                                    }
                                    $href = $isRead ? ($targetLink !== '' ? $targetLink : 'javascript:void(0);') : $markReadLink;
                                ?>
                                <a href="<?php echo htmlspecialchars($href); ?>" class="block p-4 transition hover:bg-slate-50 sm:p-5 <?php echo $isRead ? '' : 'bg-gold-50/40'; ?>">
                                    <div class="flex gap-3 sm:gap-4">
                                        <span class="inline-flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl <?php echo $type['pill']; ?>">
                                            <i class="bi <?php echo $type['icon']; ?>"></i>
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-start justify-between gap-3">
                                                <h3 class="text-sm text-slate-900 sm:text-base <?php echo $isRead ? 'font-medium' : 'font-semibold'; ?>">
                                                    <?php echo htmlspecialchars($notif['title']); ?>
                                                </h3>
                                                <?php if (!$isRead): ?>
                                                    <span class="mt-1 inline-flex h-2.5 w-2.5 rounded-full <?php echo $type['dot']; ?>"></span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="mt-1 text-sm text-slate-600"><?php echo htmlspecialchars($notif['message']); ?></p>
                                            <p class="mt-2 text-xs text-slate-500">
                                                <i class="bi bi-clock mr-1"></i>
                                                <?php echo htmlspecialchars(formatNotificationTime($notif['created_at'])); ?>
                                            </p>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm md:p-12" data-aos="fade-up">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                            <i class="bi bi-bell-slash text-2xl text-slate-400"></i>
                        </div>
                        <h3 class="mb-2 text-lg font-semibold text-slate-900">No notifications yet</h3>
                        <p class="mb-6 text-slate-600">Order updates and account alerts will appear here.</p>
                        <a href="<?php echo SITE_URL; ?>/products.php" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3 font-semibold text-slate-900 shadow-lg shadow-gold-500/20 transition hover:-translate-y-0.5">
                            <i class="bi bi-shop"></i> Start Shopping
                        </a>
                    </div>
                <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>

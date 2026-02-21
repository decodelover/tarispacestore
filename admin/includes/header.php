<?php
/**
 * Admin Header - Syre Bijouteries Admin Panel
 * Professional admin interface with modern styling
 */
require_once __DIR__ . '/../../includes/config.php';
requireAdmin();

// Get current page for active state
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// Get stats for header notifications
$pendingOrders = $conn->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'pending'")->fetch_assoc()['count'];
$pendingPayments = $conn->query("SELECT COUNT(*) as count FROM orders WHERE payment_status = 'pending'")->fetch_assoc()['count'];
$unreadMessages = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'")->fetch_assoc()['count'];
$pendingTestimonials = $conn->query("SELECT COUNT(*) as count FROM testimonials WHERE status = 'pending'")->fetch_assoc()['count'];

// Flash messages (displayed as toast popups)
$flashSuccess = getMessage('success');
$flashError = getMessage('error');
$flashWarning = getMessage('warning');
$flashInfo = getMessage('info');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - Admin | ' . SITE_NAME : 'Admin | ' . SITE_NAME; ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Tailwind CSS -->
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
    
    <!-- Chart.js for Dashboard -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #D4AF37; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #B4941F; }
        
        /* Sidebar Animation */
        .sidebar-link {
            transition: all 0.3s ease;
            position: relative;
        }
        .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, #D4AF37, #FFD700);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }
        .sidebar-link:hover::before,
        .sidebar-link.active::before {
            transform: scaleY(1);
        }
        
        /* Card Hover */
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        /* Mobile sidebar */
        #sidebar {
            transition: transform 0.3s ease;
        }
        
        @media (max-width: 1024px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.active {
                transform: translateX(0);
            }
        }
        
        /* Dropdown animation */
        .dropdown-menu {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }
        .dropdown:hover .dropdown-menu,
        .dropdown.active .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        /* Badge pulse */
        .badge-pulse {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

<?php if ($flashSuccess || $flashError || $flashWarning || $flashInfo): ?>
    <div id="admin-toast-container" class="fixed top-4 right-4 z-[120] space-y-3 w-[min(92vw,380px)]">
        <?php if ($flashSuccess): ?>
            <div class="admin-toast flex items-start gap-3 rounded-2xl border border-green-200 bg-white p-4 shadow-lg" data-toast>
                <div class="mt-0.5 w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-check-circle"></i>
                </div>
                <p class="text-sm text-gray-700 flex-1"><?php echo htmlspecialchars($flashSuccess); ?></p>
                <button type="button" onclick="closeAdminToast(this)" class="text-gray-400 hover:text-gray-700">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        <?php endif; ?>

        <?php if ($flashError): ?>
            <div class="admin-toast flex items-start gap-3 rounded-2xl border border-red-200 bg-white p-4 shadow-lg" data-toast>
                <div class="mt-0.5 w-8 h-8 bg-red-100 text-red-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <p class="text-sm text-gray-700 flex-1"><?php echo htmlspecialchars($flashError); ?></p>
                <button type="button" onclick="closeAdminToast(this)" class="text-gray-400 hover:text-gray-700">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        <?php endif; ?>

        <?php if ($flashWarning): ?>
            <div class="admin-toast flex items-start gap-3 rounded-2xl border border-amber-200 bg-white p-4 shadow-lg" data-toast>
                <div class="mt-0.5 w-8 h-8 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <p class="text-sm text-gray-700 flex-1"><?php echo htmlspecialchars($flashWarning); ?></p>
                <button type="button" onclick="closeAdminToast(this)" class="text-gray-400 hover:text-gray-700">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        <?php endif; ?>

        <?php if ($flashInfo): ?>
            <div class="admin-toast flex items-start gap-3 rounded-2xl border border-blue-200 bg-white p-4 shadow-lg" data-toast>
                <div class="mt-0.5 w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="bi bi-info-circle"></i>
                </div>
                <p class="text-sm text-gray-700 flex-1"><?php echo htmlspecialchars($flashInfo); ?></p>
                <button type="button" onclick="closeAdminToast(this)" class="text-gray-400 hover:text-gray-700">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Sidebar Overlay (Mobile) -->
<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<aside id="sidebar" class="fixed left-0 top-0 h-full w-64 bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 z-50 overflow-y-auto">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-700">
        <a href="index.php" class="flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-gold-500 to-gold-400 rounded-lg flex items-center justify-center shadow-lg">
                <span class="text-white font-playfair font-bold text-lg">S</span>
            </div>
            <div>
                <span class="text-white font-playfair font-bold text-lg">Syre</span>
                <span class="text-gold-400 font-playfair font-bold text-lg">Bijouteries</span>
                <p class="text-gray-500 text-xs">Admin Panel</p>
            </div>
        </a>
    </div>
    
    <!-- Navigation -->
    <nav class="p-4 space-y-1">
        <p class="text-gray-500 uppercase text-xs font-semibold mb-3 px-3">Main Menu</p>
        
        <a href="index.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'index' ? 'active bg-gray-800 text-white' : ''; ?>">
            <i class="bi bi-speedometer2 text-gold-400"></i>
            <span>Dashboard</span>
        </a>
        
        <p class="text-gray-500 uppercase text-xs font-semibold mt-6 mb-3 px-3">Catalog</p>
        
        <a href="products.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'products' || $currentPage === 'add-product' || $currentPage === 'edit-product' ? 'active bg-gray-800 text-white' : ''; ?>">
            <i class="bi bi-gem text-gold-400"></i>
            <span>Products</span>
        </a>
        
        <p class="text-gray-500 uppercase text-xs font-semibold mt-6 mb-3 px-3">Sales</p>
        
        <a href="orders.php" class="sidebar-link flex items-center justify-between px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'orders' || $currentPage === 'order-detail' ? 'active bg-gray-800 text-white' : ''; ?>">
            <span class="flex items-center gap-3">
                <i class="bi bi-bag-check text-gold-400"></i>
                <span>Orders</span>
            </span>
            <?php if($pendingOrders > 0): ?>
                <span class="px-2 py-0.5 text-xs bg-red-500 text-white rounded-full badge-pulse"><?php echo $pendingOrders; ?></span>
            <?php endif; ?>
        </a>
        
        <?php if (canManageUsers()): ?>
            <p class="text-gray-500 uppercase text-xs font-semibold mt-6 mb-3 px-3">Users</p>
            
            <a href="users.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo in_array($currentPage, ['users', 'edit-user'], true) ? 'active bg-gray-800 text-white' : ''; ?>">
                <i class="bi bi-people text-gold-400"></i>
                <span>Customers</span>
            </a>
        <?php endif; ?>
        
        <p class="text-gray-500 uppercase text-xs font-semibold mt-6 mb-3 px-3">Engagement</p>
        
        <a href="testimonials.php" class="sidebar-link flex items-center justify-between px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'testimonials' ? 'active bg-gray-800 text-white' : ''; ?>">
            <span class="flex items-center gap-3">
                <i class="bi bi-star text-gold-400"></i>
                <span>Testimonials</span>
            </span>
            <?php if($pendingTestimonials > 0): ?>
                <span class="px-2 py-0.5 text-xs bg-yellow-500 text-white rounded-full"><?php echo $pendingTestimonials; ?></span>
            <?php endif; ?>
        </a>
        
        <a href="messages.php" class="sidebar-link flex items-center justify-between px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'messages' ? 'active bg-gray-800 text-white' : ''; ?>">
            <span class="flex items-center gap-3">
                <i class="bi bi-envelope text-gold-400"></i>
                <span>Messages</span>
            </span>
            <?php if($unreadMessages > 0): ?>
                <span class="px-2 py-0.5 text-xs bg-blue-500 text-white rounded-full badge-pulse"><?php echo $unreadMessages; ?></span>
            <?php endif; ?>
        </a>
        
        <a href="newsletter.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'newsletter' ? 'active bg-gray-800 text-white' : ''; ?>">
            <i class="bi bi-envelope-at text-gold-400"></i>
            <span>Newsletter</span>
        </a>
        
        <a href="email-templates.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'email-templates' ? 'active bg-gray-800 text-white' : ''; ?>">
            <i class="bi bi-send text-gold-400"></i>
            <span>Email Templates</span>
        </a>
        
        <p class="text-gray-500 uppercase text-xs font-semibold mt-6 mb-3 px-3">Analytics</p>
        
        <a href="reports.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'reports' ? 'active bg-gray-800 text-white' : ''; ?>">
            <i class="bi bi-graph-up text-gold-400"></i>
            <span>Reports</span>
        </a>
        
        <a href="activity-logs.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'activity-logs' ? 'active bg-gray-800 text-white' : ''; ?>">
            <i class="bi bi-clock-history text-gold-400"></i>
            <span>Activity Logs</span>
        </a>
        
        <p class="text-gray-500 uppercase text-xs font-semibold mt-6 mb-3 px-3">Settings</p>
        
        <a href="settings.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white <?php echo $currentPage === 'settings' ? 'active bg-gray-800 text-white' : ''; ?>">
            <i class="bi bi-gear text-gold-400"></i>
            <span>Site Settings</span>
        </a>
        
        <div class="border-t border-gray-700 mt-6 pt-4">
            <a href="<?php echo SITE_URL; ?>" target="_blank" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800 hover:text-white">
                <i class="bi bi-globe text-gold-400"></i>
                <span>View Website</span>
                <i class="bi bi-box-arrow-up-right text-xs text-gray-500"></i>
            </a>
            
            <a href="logout.php" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-lg text-red-400 hover:bg-red-500/10">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div>
    </nav>
</aside>

<!-- Main Content Wrapper -->
<div class="lg:ml-64">
    <!-- Top Navbar -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-30">
        <div class="flex items-center justify-between px-4 lg:px-8 py-4">
            <!-- Mobile Menu Button -->
            <button onclick="toggleSidebar()" class="lg:hidden p-2 text-gray-600 hover:text-gold-500 hover:bg-gray-100 rounded-lg">
                <i class="bi bi-list text-2xl"></i>
            </button>
            
            <!-- Page Title -->
            <div class="hidden lg:block">
                <h1 class="text-xl font-semibold text-gray-800"><?php echo $pageTitle ?? 'Dashboard'; ?></h1>
            </div>
            
            <!-- Right Actions -->
            <div class="flex items-center gap-4">
                <!-- Quick Search -->
                <div class="hidden md:block relative">
                    <input type="text" id="quick-search" placeholder="Search..." class="pl-10 pr-4 py-2 w-64 border border-gray-200 rounded-lg focus:outline-none focus:border-gold-500 text-sm">
                    <i class="bi bi-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
                
                <!-- Notifications -->
                <div class="dropdown relative">
                    <button class="relative p-2 text-gray-600 hover:text-gold-500 hover:bg-gray-100 rounded-lg">
                        <i class="bi bi-bell text-xl"></i>
                        <?php if(($pendingOrders + $unreadMessages) > 0): ?>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        <?php endif; ?>
                    </button>
                    <div class="dropdown-menu absolute right-0 top-full mt-2 w-80 bg-white rounded-xl shadow-2xl border border-gray-100 py-2">
                        <div class="px-4 py-2 border-b border-gray-100">
                            <h4 class="font-semibold text-gray-800">Notifications</h4>
                        </div>
                        <div class="max-h-64 overflow-y-auto">
                            <?php if($pendingOrders > 0): ?>
                                <a href="orders.php?status=pending" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50">
                                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                        <i class="bi bi-bag text-red-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800"><?php echo $pendingOrders; ?> Pending Orders</p>
                                        <p class="text-xs text-gray-500">Needs attention</p>
                                    </div>
                                </a>
                            <?php endif; ?>
                            <?php if($pendingPayments > 0): ?>
                                <a href="orders.php?payment=pending" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50">
                                    <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                                        <i class="bi bi-credit-card text-yellow-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800"><?php echo $pendingPayments; ?> Payments to Verify</p>
                                        <p class="text-xs text-gray-500">Awaiting confirmation</p>
                                    </div>
                                </a>
                            <?php endif; ?>
                            <?php if($unreadMessages > 0): ?>
                                <a href="messages.php" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="bi bi-envelope text-blue-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800"><?php echo $unreadMessages; ?> New Messages</p>
                                        <p class="text-xs text-gray-500">Unread contact messages</p>
                                    </div>
                                </a>
                            <?php endif; ?>
                            <?php if($pendingTestimonials > 0): ?>
                                <a href="testimonials.php?status=pending" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50">
                                    <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                        <i class="bi bi-star text-purple-500"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800"><?php echo $pendingTestimonials; ?> Pending Reviews</p>
                                        <p class="text-xs text-gray-500">Awaiting approval</p>
                                    </div>
                                </a>
                            <?php endif; ?>
                            <?php if($pendingOrders + $unreadMessages + $pendingTestimonials == 0): ?>
                                <div class="px-4 py-6 text-center text-gray-500">
                                    <i class="bi bi-check-circle text-3xl text-green-500"></i>
                                    <p class="mt-2 text-sm">All caught up!</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Admin Profile -->
                <div class="dropdown relative">
                    <button class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100">
                        <div class="w-9 h-9 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                            <?php echo strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1)); ?>
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-medium text-gray-800"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></p>
                            <p class="text-xs text-gray-500"><?php echo ucfirst(str_replace('_', ' ', $_SESSION['admin_role'] ?? 'Administrator')); ?></p>
                        </div>
                        <i class="bi bi-chevron-down text-gray-400 hidden md:block"></i>
                    </button>
                    <div class="dropdown-menu absolute right-0 top-full mt-2 w-48 bg-white rounded-xl shadow-2xl border border-gray-100 py-2">
                        <a href="profile.php" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:bg-gray-50 hover:text-gold-500">
                            <i class="bi bi-person"></i> My Profile
                        </a>
                        <a href="settings.php" class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:bg-gray-50 hover:text-gold-500">
                            <i class="bi bi-gear"></i> Settings
                        </a>
                        <hr class="my-2 border-gray-100">
                        <a href="logout.php" class="flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="p-4 lg:p-8">

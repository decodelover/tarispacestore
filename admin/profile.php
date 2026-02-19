<?php
/**
 * Admin Profile - Syre Bijouteries
 * Uses separate admins table
 */
$pageTitle = 'My Profile';
require_once 'includes/header.php';

$adminId = getAdminId();
$admin = $conn->query("SELECT * FROM admins WHERE id = $adminId")->fetch_assoc();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'update_profile') {
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $phone = sanitize($_POST['phone'] ?? '');
        
        // Check if email exists in admins table
        $checkEmail = $conn->prepare("SELECT id FROM admins WHERE email = ? AND id != ?");
        $checkEmail->bind_param("si", $email, $adminId);
        $checkEmail->execute();
        
        if ($checkEmail->get_result()->num_rows > 0) {
            setMessage('error', 'Email already in use by another admin account');
        } else {
            $stmt = $conn->prepare("UPDATE admins SET name = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->bind_param("sssi", $name, $email, $phone, $adminId);
            
            if ($stmt->execute()) {
                $_SESSION['admin_name'] = $name;
                $_SESSION['admin_email'] = $email;
                setMessage('success', 'Profile updated successfully!');
                
                // Log activity
                logAdminActivity($conn, $adminId, 'profile_updated', 'Updated profile information');
            } else {
                setMessage('error', 'Failed to update profile');
            }
        }
        redirect("profile.php");
    }
    
    if ($action === 'change_password') {
        $currentPassword = $_POST['current_password'];
        $newPassword = $_POST['new_password'];
        $confirmPassword = $_POST['confirm_password'];
        
        // Verify current password
        if (!password_verify($currentPassword, $admin['password'])) {
            setMessage('error', 'Current password is incorrect');
        } elseif (strlen($newPassword) < 8) {
            setMessage('error', 'New password must be at least 8 characters');
        } elseif ($newPassword !== $confirmPassword) {
            setMessage('error', 'New passwords do not match');
        } else {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $hashedPassword, $adminId);
            
            if ($stmt->execute()) {
                setMessage('success', 'Password changed successfully!');
                
                // Log activity
                logAdminActivity($conn, $adminId, 'password_changed', 'Changed account password');
            } else {
                setMessage('error', 'Failed to change password');
            }
        }
        redirect("profile.php");
    }
    
    if ($action === 'update_avatar') {
        if (!empty($_FILES['avatar']['name'])) {
            $uploadResult = uploadImage($_FILES['avatar'], 'avatars');
            
            if ($uploadResult['success']) {
                // Delete old avatar
                if ($admin['avatar'] && file_exists(UPLOAD_DIR . 'avatars/' . $admin['avatar'])) {
                    unlink(UPLOAD_DIR . 'avatars/' . $admin['avatar']);
                }
                
                $avatar = $uploadResult['filename'];
                $stmt = $conn->prepare("UPDATE admins SET avatar = ? WHERE id = ?");
                $stmt->bind_param("si", $avatar, $adminId);
                
                if ($stmt->execute()) {
                    setMessage('success', 'Avatar updated successfully!');
                }
            } else {
                setMessage('error', $uploadResult['message']);
            }
        }
        redirect("profile.php");
    }
}

// Refresh admin data
$admin = $conn->query("SELECT * FROM admins WHERE id = $adminId")->fetch_assoc();

// Get recent activity
$recentActivity = $conn->query("
    SELECT * FROM activity_logs 
    WHERE admin_id = $adminId 
    ORDER BY created_at DESC 
    LIMIT 10
");
?>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
    <p class="text-gray-500">Manage your admin account settings</p>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm p-6 text-center">
            <div class="relative inline-block">
                <?php if ($admin['avatar']): ?>
                    <img src="<?php echo SITE_URL; ?>/uploads/avatars/<?php echo $admin['avatar']; ?>" 
                         alt="" class="w-32 h-32 object-cover rounded-full mx-auto border-4 border-gold-100">
                <?php else: ?>
                    <div class="w-32 h-32 bg-gradient-to-br from-gold-500 to-gold-400 rounded-full mx-auto flex items-center justify-center border-4 border-gold-100">
                        <span class="text-white text-4xl font-playfair font-bold"><?php echo strtoupper(substr($admin['name'], 0, 1)); ?></span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data" class="absolute -bottom-2 -right-2">
                    <input type="hidden" name="action" value="update_avatar">
                    <label class="w-10 h-10 bg-gold-500 text-white rounded-full flex items-center justify-center cursor-pointer hover:bg-gold-600 transition shadow-lg">
                        <i class="bi bi-camera"></i>
                        <input type="file" name="avatar" accept="image/*" class="hidden" onchange="this.form.submit()">
                    </label>
                </form>
            </div>
            
            <h2 class="text-xl font-bold text-gray-800 mt-4"><?php echo htmlspecialchars($admin['name']); ?></h2>
            <p class="text-gray-500"><?php echo $admin['email']; ?></p>
            <span class="inline-block mt-2 px-3 py-1 bg-gold-100 text-gold-700 text-sm rounded-full font-medium">
                <i class="bi bi-shield-check mr-1"></i><?php echo ucfirst(str_replace('_', ' ', $admin['role'])); ?>
            </span>
            
            <div class="mt-6 pt-6 border-t border-gray-100">
                <div class="flex items-center justify-center gap-4 text-sm text-gray-500">
                    <div>
                        <i class="bi bi-calendar3 mr-1"></i>
                        Joined <?php echo date('M Y', strtotime($admin['created_at'])); ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-sm mt-6 p-6">
            <h3 class="font-bold text-gray-800 mb-4">Recent Activity</h3>
            <div class="space-y-4">
                <?php if ($recentActivity && $recentActivity->num_rows > 0): ?>
                    <?php while ($activity = $recentActivity->fetch_assoc()): ?>
                        <div class="flex items-start gap-3 text-sm">
                            <div class="w-8 h-8 flex-shrink-0 flex items-center justify-center rounded-full bg-gray-100 text-gray-500">
                                <i class="bi bi-activity"></i>
                            </div>
                            <div>
                                <p class="text-gray-700"><?php echo htmlspecialchars($activity['description']); ?></p>
                                <p class="text-xs text-gray-400"><?php echo date('M j, g:i A', strtotime($activity['created_at'])); ?></p>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-gray-500 text-sm">No recent activity</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Profile Forms -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Update Profile -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-person text-gold-500"></i> Profile Information
            </h3>
            <form method="POST">
                <input type="hidden" name="action" value="update_profile">
                <div class="grid gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($admin['name']); ?>" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($admin['phone'] ?? ''); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="Optional">
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="px-6 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                        <i class="bi bi-check-lg mr-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Change Password -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="bi bi-shield-lock text-gold-500"></i> Change Password
            </h3>
            <form method="POST">
                <input type="hidden" name="action" value="change_password">
                <div class="grid gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                        <div class="relative">
                            <input type="password" name="current_password" required id="currentPassword"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                            <button type="button" onclick="togglePassword('currentPassword')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                            <div class="relative">
                                <input type="password" name="new_password" required id="newPassword" minlength="8"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                                <button type="button" onclick="togglePassword('newPassword')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                            <div class="relative">
                                <input type="password" name="confirm_password" required id="confirmPassword"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                                <button type="button" onclick="togglePassword('confirmPassword')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6">
                    <button type="submit" class="px-6 py-3 bg-gray-800 text-white rounded-xl hover:bg-gray-900 transition">
                        <i class="bi bi-key mr-1"></i> Change Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.nextElementSibling.querySelector('i');
    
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

<?php require_once 'includes/footer.php'; ?>


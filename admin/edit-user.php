<?php
/**
 * Admin Edit User - Syre Bijouteries
 */
require_once __DIR__ . '/../includes/config.php';
requireUserManagementAccess();

$userId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($userId <= 0) {
    setMessage('error', 'Invalid user selected.');
    redirect('users.php');
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    setMessage('error', 'User not found.');
    redirect('users.php');
}

$allowedStatuses = ['active', 'inactive', 'suspended'];
$allowedRoles = ['customer', 'admin'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token. Please refresh and try again.';
    }

    $firstName = sanitize($_POST['first_name'] ?? '');
    $lastName = sanitize($_POST['last_name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $role = sanitize($_POST['role'] ?? 'customer');
    $status = sanitize($_POST['status'] ?? 'active');
    $emailVerified = isset($_POST['email_verified']) ? 1 : 0;
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $country = sanitize($_POST['country'] ?? 'Nigeria');
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($firstName === '' || $lastName === '' || $email === '') {
        $errors[] = 'First name, last name, and email are required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please provide a valid email address.';
    }

    if (!in_array($status, $allowedStatuses, true)) {
        $errors[] = 'Invalid status selected.';
    }

    if (!in_array($role, $allowedRoles, true)) {
        $errors[] = 'Invalid role selected.';
    }

    if ($newPassword !== '' && strlen($newPassword) < 8) {
        $errors[] = 'New password must be at least 8 characters.';
    }

    if ($newPassword !== '' && $newPassword !== $confirmPassword) {
        $errors[] = 'New password and confirmation do not match.';
    }

    $emailCheckStmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1");
    $emailCheckStmt->bind_param("si", $email, $userId);
    $emailCheckStmt->execute();
    if ($emailCheckStmt->get_result()->num_rows > 0) {
        $errors[] = 'That email is already in use by another user.';
    }

    if (empty($errors)) {
        if ($newPassword !== '') {
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $updateStmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, role = ?, status = ?, email_verified = ?, address = ?, city = ?, state = ?, country = ?, password = ? WHERE id = ? LIMIT 1");
            $updateStmt->bind_param(
                "ssssssisssssi",
                $firstName,
                $lastName,
                $email,
                $phone,
                $role,
                $status,
                $emailVerified,
                $address,
                $city,
                $state,
                $country,
                $hashedPassword,
                $userId
            );
        } else {
            $updateStmt = $conn->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ?, role = ?, status = ?, email_verified = ?, address = ?, city = ?, state = ?, country = ? WHERE id = ? LIMIT 1");
            $updateStmt->bind_param(
                "ssssssissssi",
                $firstName,
                $lastName,
                $email,
                $phone,
                $role,
                $status,
                $emailVerified,
                $address,
                $city,
                $state,
                $country,
                $userId
            );
        }

        if ($updateStmt->execute()) {
            logAdminActivity(
                $conn,
                getAdminId(),
                'user_updated',
                'Updated user #' . $userId . ' (' . $email . ')'
            );

            setMessage('success', 'User updated successfully.');
            redirect('users.php');
        }

        $errors[] = 'Failed to update user. Please try again.';
    }

    // Keep submitted values after failed validation
    $user['first_name'] = $firstName;
    $user['last_name'] = $lastName;
    $user['email'] = $email;
    $user['phone'] = $phone;
    $user['role'] = $role;
    $user['status'] = $status;
    $user['email_verified'] = $emailVerified;
    $user['address'] = $address;
    $user['city'] = $city;
    $user['state'] = $state;
    $user['country'] = $country;
}

$pageTitle = 'Edit User';
require_once 'includes/header.php';
?>

<div class="flex items-center justify-between mb-6">
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="users.php" class="hover:text-gold-500">Customers</a>
            <i class="bi bi-chevron-right text-xs"></i>
            <span>Edit User</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Edit User</h1>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
        <div class="flex items-center gap-2 text-red-600 mb-2">
            <i class="bi bi-exclamation-circle"></i>
            <strong>Please fix the following errors:</strong>
        </div>
        <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
            <?php foreach ($errors as $error): ?>
                <li><?php echo htmlspecialchars($error); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" class="space-y-6">
    <?php echo csrfField(); ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                        <input type="text" name="first_name" required
                               value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                        <input type="text" name="last_name" required
                               value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" required
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                        <input type="text" name="phone"
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Address</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Address</label>
                        <textarea name="address" rows="3"
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">City</label>
                            <input type="text" name="city"
                                   value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">State</label>
                            <input type="text" name="state"
                                   value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Country</label>
                            <input type="text" name="country"
                                   value="<?php echo htmlspecialchars($user['country'] ?? 'Nigeria'); ?>"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Reset Password (Optional)</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                        <input type="password" name="new_password"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="Leave blank to keep current password">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                        <input type="password" name="confirm_password"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="Re-enter new password">
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Account Settings</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <select name="role" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                            <?php foreach ($allowedRoles as $roleOption): ?>
                                <option value="<?php echo htmlspecialchars($roleOption); ?>" <?php echo ($user['role'] ?? 'customer') === $roleOption ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars(ucfirst($roleOption)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                            <?php foreach ($allowedStatuses as $statusOption): ?>
                                <option value="<?php echo htmlspecialchars($statusOption); ?>" <?php echo ($user['status'] ?? 'active') === $statusOption ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars(ucfirst($statusOption)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <label class="flex items-center gap-3 text-sm text-gray-700">
                        <input type="checkbox" name="email_verified" value="1" <?php echo !empty($user['email_verified']) ? 'checked' : ''; ?> class="rounded border-gray-300 text-gold-500 focus:ring-gold-500">
                        Email verified
                    </label>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h3 class="text-sm font-semibold text-gray-800 mb-3">Actions</h3>
                <div class="space-y-3">
                    <button type="submit" class="w-full px-4 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                        <i class="bi bi-check2-circle mr-2"></i>Save Changes
                    </button>
                    <a href="users.php" class="block w-full text-center px-4 py-3 border border-gray-200 text-gray-700 rounded-xl hover:bg-gray-50 transition">
                        Cancel
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

<?php require_once 'includes/footer.php'; ?>

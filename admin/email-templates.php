<?php
/**
 * Admin Email Templates Management - Syre Bijouteries
 * Create, edit, and send emails to customers
 */
$pageTitle = 'Email Templates';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();
require_once __DIR__ . '/../includes/mailer.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'create_template':
            $name = sanitize($_POST['template_name'] ?? '');
            $subject = sanitize($_POST['subject'] ?? '');
            $body = $conn->real_escape_string($_POST['body'] ?? '');
            $type = sanitize($_POST['template_type'] ?? 'promotional');
            
            if ($name && $subject && $body) {
                $stmt = $conn->prepare("INSERT INTO email_templates (name, subject, body, template_type) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $name, $subject, $body, $type);
                if ($stmt->execute()) {
                    logAdminActivity($conn, getAdminId(), 'email_template', 'Created email template: ' . $name);
                    setMessage('success', 'Email template created successfully!');
                } else {
                    setMessage('error', 'Failed to create template.');
                }
            } else {
                setMessage('error', 'Please fill in all required fields.');
            }
            break;
            
        case 'update_template':
            $id = (int)($_POST['template_id'] ?? 0);
            $name = sanitize($_POST['template_name'] ?? '');
            $subject = sanitize($_POST['subject'] ?? '');
            $body = $conn->real_escape_string($_POST['body'] ?? '');
            $type = sanitize($_POST['template_type'] ?? 'promotional');
            $status = sanitize($_POST['status'] ?? 'active');
            
            if ($id && $name && $subject && $body) {
                $stmt = $conn->prepare("UPDATE email_templates SET name = ?, subject = ?, body = ?, template_type = ?, status = ? WHERE id = ?");
                $stmt->bind_param("sssssi", $name, $subject, $body, $type, $status, $id);
                if ($stmt->execute()) {
                    logAdminActivity($conn, getAdminId(), 'email_template', 'Updated email template: ' . $name);
                    setMessage('success', 'Email template updated successfully!');
                } else {
                    setMessage('error', 'Failed to update template.');
                }
            }
            break;
            
        case 'delete_template':
            $id = (int)($_POST['template_id'] ?? 0);
            if ($id) {
                $stmt = $conn->prepare("DELETE FROM email_templates WHERE id = ?");
                $stmt->bind_param("i", $id);
                if ($stmt->execute()) {
                    logAdminActivity($conn, getAdminId(), 'email_template', 'Deleted email template ID: ' . $id);
                    setMessage('success', 'Template deleted successfully!');
                }
            }
            break;
            
        case 'send_email':
            $templateId = (int)($_POST['template_id'] ?? 0);
            $recipientType = sanitize($_POST['recipient_type'] ?? 'single');
            $recipientEmail = sanitize($_POST['recipient_email'] ?? '');
            $customSubject = sanitize($_POST['custom_subject'] ?? '');
            $customMessage = $_POST['custom_message'] ?? '';
            
            // Get template if selected
            $template = null;
            if ($templateId) {
                $stmt = $conn->prepare("SELECT * FROM email_templates WHERE id = ?");
                $stmt->bind_param("i", $templateId);
                $stmt->execute();
                $template = $stmt->get_result()->fetch_assoc();
            }
            
            $subject = $customSubject ?: ($template['subject'] ?? 'Message from Syre Bijouteries');
            $message = $customMessage ?: ($template['body'] ?? '');
            
            if (empty($message)) {
                setMessage('error', 'Please provide a message or select a template.');
                break;
            }
            
            $successCount = 0;
            $failCount = 0;
            
            if ($recipientType === 'single' && $recipientEmail) {
                // Send to single recipient
                $stmt = $conn->prepare("SELECT first_name, last_name, email FROM users WHERE email = ?");
                $stmt->bind_param("s", $recipientEmail);
                $stmt->execute();
                $user = $stmt->get_result()->fetch_assoc();
                
                if ($user) {
                    $name = $user['first_name'] . ' ' . $user['last_name'];
                    if (sendCustomEmail($user['email'], $name, $subject, $message)) {
                        $successCount++;
                        // Log email
                        $stmt = $conn->prepare("INSERT INTO email_logs (admin_id, recipient_email, recipient_name, subject, template_id, status) VALUES (?, ?, ?, ?, ?, 'sent')");
                        $adminId = getAdminId();
                        $stmt->bind_param("isssi", $adminId, $user['email'], $name, $subject, $templateId);
                        $stmt->execute();
                    } else {
                        $failCount++;
                    }
                } else {
                    setMessage('error', 'User not found.');
                    break;
                }
            } elseif ($recipientType === 'all') {
                // Send to all active users
                $result = $conn->query("SELECT first_name, last_name, email FROM users WHERE status = 'active'");
                while ($user = $result->fetch_assoc()) {
                    $name = $user['first_name'] . ' ' . $user['last_name'];
                    if (sendCustomEmail($user['email'], $name, $subject, $message)) {
                        $successCount++;
                        $stmt = $conn->prepare("INSERT INTO email_logs (admin_id, recipient_email, recipient_name, subject, template_id, status) VALUES (?, ?, ?, ?, ?, 'sent')");
                        $adminId = getAdminId();
                        $stmt->bind_param("isssi", $adminId, $user['email'], $name, $subject, $templateId);
                        $stmt->execute();
                    } else {
                        $failCount++;
                    }
                }
            } elseif ($recipientType === 'newsletter') {
                // Send to newsletter subscribers
                $result = $conn->query("SELECT email FROM newsletter_subscribers WHERE status = 'active'");
                while ($sub = $result->fetch_assoc()) {
                    if (sendCustomEmail($sub['email'], 'Valued Customer', $subject, $message)) {
                        $successCount++;
                    } else {
                        $failCount++;
                    }
                }
            }
            
            if ($successCount > 0) {
                logAdminActivity($conn, getAdminId(), 'send_email', "Sent email to $successCount recipient(s)");
                setMessage('success', "Email sent successfully to $successCount recipient(s)" . ($failCount > 0 ? ". $failCount failed." : "."));
            } else {
                $mailError = function_exists('getMailerLastError') ? getMailerLastError() : '';
                setMessage('error', 'Failed to send emails.' . ($mailError ? ' ' . $mailError : ''));
            }
            break;
    }
    
    redirect(SITE_URL . '/admin/email-templates.php');
}

// Get all templates
$templates = $conn->query("SELECT * FROM email_templates ORDER BY created_at DESC");

// Get recent email logs
$recentLogs = $conn->query("
    SELECT el.*, a.name as admin_name 
    FROM email_logs el 
    LEFT JOIN admins a ON el.admin_id = a.id 
    ORDER BY el.created_at DESC 
    LIMIT 20
");

// Get users for autocomplete
$users = $conn->query("SELECT email, first_name, last_name FROM users WHERE status = 'active' ORDER BY first_name");

require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Email Templates</h1>
        <p class="text-gray-600 text-sm mt-1">Create and manage email templates, send emails to customers</p>
    </div>
    <div class="flex gap-3">
        <button onclick="openModal('sendEmailModal')" class="flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
            <i class="bi bi-send"></i>
            <span>Send Email</span>
        </button>
        <button onclick="openModal('createTemplateModal')" class="flex items-center gap-2 px-4 py-2 bg-gold-500 text-white rounded-lg hover:bg-gold-600 transition">
            <i class="bi bi-plus-lg"></i>
            <span>New Template</span>
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <?php
    $totalTemplates = $conn->query("SELECT COUNT(*) as count FROM email_templates")->fetch_assoc()['count'];
    $totalSent = $conn->query("SELECT COUNT(*) as count FROM email_logs WHERE status = 'sent'")->fetch_assoc()['count'];
    $totalSubscribers = $conn->query("SELECT COUNT(*) as count FROM newsletter_subscribers WHERE status = 'active'")->fetch_assoc()['count'];
    $totalCustomers = $conn->query("SELECT COUNT(*) as count FROM users WHERE status = 'active'")->fetch_assoc()['count'];
    ?>
    <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-file-earmark-text text-blue-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Templates</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo $totalTemplates; ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-envelope-check text-green-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Emails Sent</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo $totalSent; ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-people text-purple-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Customers</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo $totalCustomers; ?></p>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-gold-100 rounded-xl flex items-center justify-center">
                <i class="bi bi-newspaper text-gold-600 text-xl"></i>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Subscribers</p>
                <p class="text-2xl font-bold text-gray-900"><?php echo $totalSubscribers; ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Templates Grid -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-8">
    <div class="p-6 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-900">Email Templates</h2>
    </div>
    
    <?php if ($templates->num_rows > 0): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
        <?php while ($template = $templates->fetch_assoc()): ?>
        <div class="border border-gray-200 rounded-xl p-5 hover:border-gold-300 hover:shadow-md transition group">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <span class="inline-block px-2 py-1 text-xs font-medium rounded-full mb-2 
                        <?php 
                        echo match($template['template_type']) {
                            'promotional' => 'bg-green-100 text-green-700',
                            'announcement' => 'bg-blue-100 text-blue-700',
                            'newsletter' => 'bg-purple-100 text-purple-700',
                            default => 'bg-gray-100 text-gray-700'
                        };
                        ?>">
                        <?php echo ucfirst($template['template_type']); ?>
                    </span>
                    <h3 class="font-semibold text-gray-900"><?php echo htmlspecialchars($template['name']); ?></h3>
                </div>
                <span class="px-2 py-1 text-xs rounded-full <?php echo $template['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'; ?>">
                    <?php echo ucfirst($template['status']); ?>
                </span>
            </div>
            
            <p class="text-sm text-gray-600 mb-3">
                <strong>Subject:</strong> <?php echo htmlspecialchars(substr($template['subject'], 0, 50)); ?>...
            </p>
            
            <p class="text-xs text-gray-500 mb-4 line-clamp-2">
                <?php echo htmlspecialchars(substr($template['body'], 0, 100)); ?>...
            </p>
            
            <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                <button onclick="editTemplate(<?php echo htmlspecialchars(json_encode($template)); ?>)" 
                    class="flex-1 px-3 py-2 text-sm text-gray-600 hover:text-gold-600 hover:bg-gold-50 rounded-lg transition">
                    <i class="bi bi-pencil mr-1"></i> Edit
                </button>
                <button onclick="useTemplate(<?php echo $template['id']; ?>, '<?php echo addslashes($template['subject']); ?>', `<?php echo addslashes($template['body']); ?>`)" 
                    class="flex-1 px-3 py-2 text-sm text-white bg-gold-500 hover:bg-gold-600 rounded-lg transition">
                    <i class="bi bi-send mr-1"></i> Use
                </button>
                <form method="POST" class="inline" onsubmit="return confirm('Delete this template?')">
                    <input type="hidden" name="action" value="delete_template">
                    <input type="hidden" name="template_id" value="<?php echo $template['id']; ?>">
                    <button type="submit" class="px-3 py-2 text-sm text-red-500 hover:bg-red-50 rounded-lg transition">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div class="p-12 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="bi bi-envelope text-2xl text-gray-400"></i>
        </div>
        <h3 class="text-gray-500 font-medium mb-2">No templates yet</h3>
        <p class="text-gray-400 text-sm mb-4">Create your first email template to get started</p>
        <button onclick="openModal('createTemplateModal')" class="px-4 py-2 bg-gold-500 text-white rounded-lg hover:bg-gold-600 transition">
            Create Template
        </button>
    </div>
    <?php endif; ?>
</div>

<!-- Recent Email Logs -->
<div class="bg-white rounded-xl shadow-sm border border-gray-100">
    <div class="p-6 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-900">Recent Sent Emails</h2>
    </div>
    
    <?php if ($recentLogs->num_rows > 0): ?>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Recipient</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sent By</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php while ($log = $recentLogs->fetch_assoc()): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div>
                            <p class="font-medium text-gray-900"><?php echo htmlspecialchars($log['recipient_name'] ?? 'N/A'); ?></p>
                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($log['recipient_email']); ?></p>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars(substr($log['subject'], 0, 40)); ?>...</td>
                    <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($log['admin_name'] ?? 'System'); ?></td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full <?php echo $log['status'] === 'sent' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                            <?php echo ucfirst($log['status']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500 text-sm"><?php echo date('M j, Y g:i A', strtotime($log['created_at'])); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="p-8 text-center text-gray-500">
        <i class="bi bi-envelope text-4xl text-gray-300 mb-3 block"></i>
        No emails sent yet
    </div>
    <?php endif; ?>
</div>

<!-- Create Template Modal -->
<div id="createTemplateModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-900">Create Email Template</h3>
            <button onclick="closeModal('createTemplateModal')" class="text-gray-400 hover:text-gray-600">
                <i class="bi bi-x-lg text-xl"></i>
            </button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="action" value="create_template">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Template Name *</label>
                    <input type="text" name="template_name" required 
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition"
                        placeholder="e.g., Welcome Promo">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Template Type</label>
                    <select name="template_type" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition">
                        <option value="promotional">Promotional</option>
                        <option value="announcement">Announcement</option>
                        <option value="newsletter">Newsletter</option>
                    </select>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Subject *</label>
                <input type="text" name="subject" required 
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition"
                    placeholder="Enter email subject">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Body *</label>
                <textarea name="body" rows="8" required 
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition resize-none"
                    placeholder="Enter your email content here..."></textarea>
                <p class="text-xs text-gray-500 mt-1">Use plain text. Line breaks will be converted to HTML.</p>
            </div>
            
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeModal('createTemplateModal')" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2 bg-gold-500 text-white rounded-lg hover:bg-gold-600 transition">
                    Create Template
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Template Modal -->
<div id="editTemplateModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-900">Edit Email Template</h3>
            <button onclick="closeModal('editTemplateModal')" class="text-gray-400 hover:text-gray-600">
                <i class="bi bi-x-lg text-xl"></i>
            </button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="action" value="update_template">
            <input type="hidden" name="template_id" id="edit_template_id">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Template Name *</label>
                    <input type="text" name="template_name" id="edit_template_name" required 
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Template Type</label>
                    <select name="template_type" id="edit_template_type" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition">
                        <option value="promotional">Promotional</option>
                        <option value="announcement">Announcement</option>
                        <option value="newsletter">Newsletter</option>
                    </select>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Subject *</label>
                    <input type="text" name="subject" id="edit_subject" required 
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="edit_status" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Body *</label>
                <textarea name="body" id="edit_body" rows="8" required 
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition resize-none"></textarea>
            </div>
            
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeModal('editTemplateModal')" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2 bg-gold-500 text-white rounded-lg hover:bg-gold-600 transition">
                    Update Template
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Send Email Modal -->
<div id="sendEmailModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-xl font-bold text-gray-900">Send Email</h3>
            <button onclick="closeModal('sendEmailModal')" class="text-gray-400 hover:text-gray-600">
                <i class="bi bi-x-lg text-xl"></i>
            </button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="action" value="send_email">
            <input type="hidden" name="template_id" id="send_template_id" value="0">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Send To</label>
                <div class="flex flex-wrap gap-3">
                    <label class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-lg cursor-pointer hover:border-gold-400 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50 transition">
                        <input type="radio" name="recipient_type" value="single" checked class="text-gold-500 focus:ring-gold-500" onchange="toggleRecipientInput()">
                        <span>Single Customer</span>
                    </label>
                    <label class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-lg cursor-pointer hover:border-gold-400 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50 transition">
                        <input type="radio" name="recipient_type" value="all" class="text-gold-500 focus:ring-gold-500" onchange="toggleRecipientInput()">
                        <span>All Customers</span>
                    </label>
                    <label class="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-lg cursor-pointer hover:border-gold-400 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50 transition">
                        <input type="radio" name="recipient_type" value="newsletter" class="text-gold-500 focus:ring-gold-500" onchange="toggleRecipientInput()">
                        <span>Newsletter Subscribers</span>
                    </label>
                </div>
            </div>
            
            <div id="singleRecipientField">
                <label class="block text-sm font-medium text-gray-700 mb-1">Recipient Email *</label>
                <select name="recipient_email" id="recipient_email" class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition">
                    <option value="">Select a customer...</option>
                    <?php 
                    $users->data_seek(0);
                    while ($user = $users->fetch_assoc()): 
                    ?>
                    <option value="<?php echo htmlspecialchars($user['email']); ?>">
                        <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name'] . ' (' . $user['email'] . ')'); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subject *</label>
                <input type="text" name="custom_subject" id="custom_subject" required 
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition"
                    placeholder="Email subject">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Message *</label>
                <textarea name="custom_message" id="custom_message" rows="8" required 
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:ring-2 focus:ring-gold-500/20 focus:border-gold-500 transition resize-none"
                    placeholder="Enter your message..."></textarea>
            </div>
            
            <div class="flex justify-end gap-3 pt-4">
                <button type="button" onclick="closeModal('sendEmailModal')" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center gap-2">
                    <i class="bi bi-send"></i>
                    Send Email
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).classList.remove('hidden');
    document.getElementById(id).classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.add('hidden');
    document.getElementById(id).classList.remove('flex');
    document.body.style.overflow = '';
}

function editTemplate(template) {
    document.getElementById('edit_template_id').value = template.id;
    document.getElementById('edit_template_name').value = template.name;
    document.getElementById('edit_template_type').value = template.template_type;
    document.getElementById('edit_subject').value = template.subject;
    document.getElementById('edit_body').value = template.body;
    document.getElementById('edit_status').value = template.status;
    openModal('editTemplateModal');
}

function useTemplate(id, subject, body) {
    document.getElementById('send_template_id').value = id;
    document.getElementById('custom_subject').value = subject;
    document.getElementById('custom_message').value = body;
    openModal('sendEmailModal');
}

function toggleRecipientInput() {
    const recipientType = document.querySelector('input[name="recipient_type"]:checked').value;
    const singleField = document.getElementById('singleRecipientField');
    const emailInput = document.getElementById('recipient_email');
    
    if (recipientType === 'single') {
        singleField.style.display = 'block';
        emailInput.required = true;
    } else {
        singleField.style.display = 'none';
        emailInput.required = false;
    }
}

// Close modal on outside click
document.querySelectorAll('[id$="Modal"]').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal(this.id);
        }
    });
});

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('[id$="Modal"]').forEach(modal => {
            if (!modal.classList.contains('hidden')) {
                closeModal(modal.id);
            }
        });
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>


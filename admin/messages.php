<?php
/**
 * Admin Contact Messages - Syre Bijouteries
 */
$pageTitle = 'Messages';
require_once __DIR__ . '/../includes/config.php';
requireAdmin();
require_once __DIR__ . '/../includes/mailer.php';

// Filters
$status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

$where = "1=1";
if ($status) {
    $where .= " AND status = '" . $conn->real_escape_string($status) . "'";
}
if ($search) {
    $where .= " AND (name LIKE '%" . $conn->real_escape_string($search) . "%' 
                OR email LIKE '%" . $conn->real_escape_string($search) . "%'
                OR subject LIKE '%" . $conn->real_escape_string($search) . "%')";
}

// Pagination
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

$total = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE $where")->fetch_assoc()['count'];
$totalPages = ceil($total / $perPage);

$messages = $conn->query("SELECT * FROM contact_messages WHERE $where ORDER BY created_at DESC LIMIT $offset, $perPage");

// Stats
$statsNew = $conn->query("SELECT COUNT(*) as c FROM contact_messages WHERE status = 'new'")->fetch_assoc()['c'];
$statsRead = $conn->query("SELECT COUNT(*) as c FROM contact_messages WHERE status = 'read'")->fetch_assoc()['c'];
$statsReplied = $conn->query("SELECT COUNT(*) as c FROM contact_messages WHERE status = 'replied'")->fetch_assoc()['c'];
$statsArchived = $conn->query("SELECT COUNT(*) as c FROM contact_messages WHERE status = 'archived'")->fetch_assoc()['c'];

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    
    if ($action === 'mark_read' && $id) {
        $conn->query("UPDATE contact_messages SET status = 'read' WHERE id = $id");
        setMessage('success', 'Message marked as read');
        redirect("messages.php");
    }
    
    if ($action === 'archive' && $id) {
        $conn->query("UPDATE contact_messages SET status = 'archived' WHERE id = $id");
        setMessage('success', 'Message archived');
        redirect("messages.php");
    }
    
    if ($action === 'delete' && $id) {
        $conn->query("DELETE FROM contact_messages WHERE id = $id");
        setMessage('success', 'Message deleted');
        redirect("messages.php");
    }
    
    if ($action === 'reply' && $id) {
        $reply = trim($_POST['reply'] ?? '');
        
        // Get message details
        $msg = $conn->query("SELECT * FROM contact_messages WHERE id = $id")->fetch_assoc();
        
        if ($msg && $reply) {
            $subject = "Re: " . ($msg['subject'] ?: 'Your message');
            $customerName = trim((string)($msg['name'] ?: 'Customer'));
            $emailBody = $reply . "\n\n--------------------\nOriginal Message:\n" . $msg['message'];
            $emailSent = sendCustomEmail($msg['email'], $customerName, $subject, $emailBody);

            if ($emailSent) {
                $stmt = $conn->prepare("UPDATE contact_messages SET status = 'replied', admin_reply = ?, replied_at = NOW() WHERE id = ?");
                $stmt->bind_param("si", $reply, $id);
                $stmt->execute();

                setMessage('success', 'Reply sent successfully');
            } else {
                $stmt = $conn->prepare("UPDATE contact_messages SET status = 'read', admin_reply = ?, replied_at = NOW() WHERE id = ?");
                $stmt->bind_param("si", $reply, $id);
                $stmt->execute();

                $error = getMailerLastError();
                $errorText = $error ? (' Mail error: ' . $error) : '';
                setMessage('error', 'Reply was saved but email could not be sent.' . $errorText);
            }
        }
        redirect("messages.php");
    }
    
    if ($action === 'bulk_action') {
        $ids = isset($_POST['ids']) ? $_POST['ids'] : [];
        $bulkAction = isset($_POST['bulk_action_type']) ? $_POST['bulk_action_type'] : '';
        
        if (!empty($ids) && $bulkAction) {
            $idList = implode(',', array_map('intval', $ids));
            
            if ($bulkAction === 'mark_read') {
                $conn->query("UPDATE contact_messages SET status = 'read' WHERE id IN ($idList)");
                setMessage('success', 'Messages marked as read');
            } elseif ($bulkAction === 'archive') {
                $conn->query("UPDATE contact_messages SET status = 'archived' WHERE id IN ($idList)");
                setMessage('success', 'Messages archived');
            } elseif ($bulkAction === 'delete') {
                $conn->query("DELETE FROM contact_messages WHERE id IN ($idList)");
                setMessage('success', 'Messages deleted');
            }
        }
        redirect("messages.php");
    }
}

require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Contact Messages</h1>
        <p class="text-gray-500">Manage customer inquiries</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <a href="messages.php?status=new" class="block p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition <?php echo $status === 'new' ? 'ring-2 ring-gold-500' : ''; ?>">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-red-100 text-red-600">
                <i class="bi bi-envelope-fill"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo $statsNew; ?></p>
                <p class="text-sm text-gray-500">New</p>
            </div>
        </div>
    </a>
    <a href="messages.php?status=read" class="block p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition <?php echo $status === 'read' ? 'ring-2 ring-gold-500' : ''; ?>">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                <i class="bi bi-envelope-open"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo $statsRead; ?></p>
                <p class="text-sm text-gray-500">Read</p>
            </div>
        </div>
    </a>
    <a href="messages.php?status=replied" class="block p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition <?php echo $status === 'replied' ? 'ring-2 ring-gold-500' : ''; ?>">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-100 text-green-600">
                <i class="bi bi-reply-fill"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo $statsReplied; ?></p>
                <p class="text-sm text-gray-500">Replied</p>
            </div>
        </div>
    </a>
    <a href="messages.php?status=archived" class="block p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition <?php echo $status === 'archived' ? 'ring-2 ring-gold-500' : ''; ?>">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-gray-100 text-gray-600">
                <i class="bi bi-archive-fill"></i>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-800"><?php echo $statsArchived; ?></p>
                <p class="text-sm text-gray-500">Archived</p>
            </div>
        </div>
    </a>
</div>

<!-- Search & Filters -->
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form action="" method="GET" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                   placeholder="Search by name, email, subject..." 
                   class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-gold-500">
        </div>
        <select name="status" class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:border-gold-500">
            <option value="">All Status</option>
            <option value="new" <?php echo $status === 'new' ? 'selected' : ''; ?>>New</option>
            <option value="read" <?php echo $status === 'read' ? 'selected' : ''; ?>>Read</option>
            <option value="replied" <?php echo $status === 'replied' ? 'selected' : ''; ?>>Replied</option>
            <option value="archived" <?php echo $status === 'archived' ? 'selected' : ''; ?>>Archived</option>
        </select>
        <button type="submit" class="px-6 py-2 bg-gold-500 text-white rounded-lg hover:bg-gold-600 transition">
            <i class="bi bi-search"></i> Filter
        </button>
        <?php if ($search || $status): ?>
            <a href="messages.php" class="px-6 py-2 border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-50 transition">
                Clear
            </a>
        <?php endif; ?>
    </form>
</div>

<!-- Messages List -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <form id="bulkForm" method="POST">
        <input type="hidden" name="action" value="bulk_action">
        
        <!-- Bulk Actions -->
        <div class="p-4 border-b border-gray-100 flex flex-col md:flex-row md:items-center gap-4">
            <label class="flex items-center gap-2">
                <input type="checkbox" id="selectAll" class="w-4 h-4 rounded border-gray-300 text-gold-500">
                <span class="text-sm text-gray-600">Select All</span>
            </label>
            <select name="bulk_action_type" class="px-3 py-2 text-sm border border-gray-200 rounded-lg">
                <option value="">Bulk Actions</option>
                <option value="mark_read">Mark as Read</option>
                <option value="archive">Archive</option>
                <option value="delete">Delete</option>
            </select>
            <button type="submit" class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">Apply</button>
        </div>
        
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left w-10"></th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">From</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Subject</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500 hidden md:table-cell">Date</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-500">Status</th>
                        <th class="px-4 py-3 text-right text-sm font-medium text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if ($messages->num_rows > 0): ?>
                        <?php while ($msg = $messages->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-50 <?php echo $msg['status'] === 'new' ? 'bg-blue-50/50' : ''; ?>">
                                <td class="px-4 py-3">
                                    <input type="checkbox" name="ids[]" value="<?php echo $msg['id']; ?>" 
                                           class="message-checkbox w-4 h-4 rounded border-gray-300 text-gold-500">
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <?php if ($msg['status'] === 'new'): ?>
                                            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                        <?php endif; ?>
                                        <div>
                                            <p class="font-medium text-gray-800 <?php echo $msg['status'] === 'new' ? 'font-bold' : ''; ?>">
                                                <?php echo htmlspecialchars($msg['name']); ?>
                                            </p>
                                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($msg['email']); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="text-gray-800 <?php echo $msg['status'] === 'new' ? 'font-semibold' : ''; ?> line-clamp-1">
                                        <?php echo htmlspecialchars($msg['subject']); ?>
                                    </p>
                                    <p class="text-sm text-gray-500 line-clamp-1">
                                        <?php echo htmlspecialchars(substr($msg['message'], 0, 80)) . '...'; ?>
                                    </p>
                                </td>
                                <td class="px-4 py-3 hidden md:table-cell">
                                    <span class="text-sm text-gray-500">
                                        <?php echo date('M j, Y', strtotime($msg['created_at'])); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <?php
                                    $statusClasses = [
                                        'new' => 'bg-blue-100 text-blue-700',
                                        'read' => 'bg-gray-100 text-gray-700',
                                        'replied' => 'bg-green-100 text-green-700',
                                        'archived' => 'bg-gray-100 text-gray-500'
                                    ];
                                    ?>
                                    <span class="px-2 py-1 text-xs rounded-full <?php echo $statusClasses[$msg['status']] ?? 'bg-gray-100'; ?>">
                                        <?php echo ucfirst($msg['status']); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" onclick='viewMessage(<?php echo json_encode($msg); ?>)' 
                                                class="p-2 text-gray-400 hover:text-gold-600 hover:bg-gold-50 rounded-lg transition"
                                                title="View">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        <?php if ($msg['status'] !== 'archived'): ?>
                                            <button type="button" onclick="archiveMessage(<?php echo $msg['id']; ?>)" 
                                                    class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition"
                                                    title="Archive">
                                                <i class="bi bi-archive"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button type="button" onclick="deleteMessage(<?php echo $msg['id']; ?>)" 
                                                class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500">
                                <i class="bi bi-envelope text-4xl text-gray-300"></i>
                                <p class="mt-2">No messages found</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </form>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                Showing <?php echo $offset + 1; ?> - <?php echo min($offset + $perPage, $total); ?> of <?php echo $total; ?>
            </p>
            <div class="flex items-center gap-2">
                <?php if ($page > 1): ?>
                    <a href="?page=<?php echo $page - 1; ?>&status=<?php echo $status; ?>&search=<?php echo urlencode($search); ?>" 
                       class="px-3 py-1 border border-gray-200 rounded-lg text-sm hover:bg-gray-50">Prev</a>
                <?php endif; ?>
                
                <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                    <a href="?page=<?php echo $i; ?>&status=<?php echo $status; ?>&search=<?php echo urlencode($search); ?>" 
                       class="px-3 py-1 rounded-lg text-sm <?php echo $i === $page ? 'bg-gold-500 text-white' : 'border border-gray-200 hover:bg-gray-50'; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <a href="?page=<?php echo $page + 1; ?>&status=<?php echo $status; ?>&search=<?php echo urlencode($search); ?>" 
                       class="px-3 py-1 border border-gray-200 rounded-lg text-sm hover:bg-gray-50">Next</a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- View Message Modal -->
<div id="messageModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50" onclick="closeMessageModal()"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white rounded-2xl p-6 w-full max-w-2xl shadow-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 id="modalSubject" class="text-xl font-bold text-gray-800"></h3>
            <button onclick="closeMessageModal()" class="p-2 hover:bg-gray-100 rounded-lg transition">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        
        <div class="space-y-4">
            <div class="flex flex-wrap gap-4 text-sm">
                <div>
                    <span class="text-gray-500">From:</span>
                    <span id="modalName" class="font-medium text-gray-800 ml-1"></span>
                </div>
                <div>
                    <span class="text-gray-500">Email:</span>
                    <a id="modalEmail" href="#" class="text-gold-600 ml-1"></a>
                </div>
                <div>
                    <span class="text-gray-500">Phone:</span>
                    <span id="modalPhone" class="text-gray-800 ml-1"></span>
                </div>
                <div>
                    <span class="text-gray-500">Date:</span>
                    <span id="modalDate" class="text-gray-800 ml-1"></span>
                </div>
            </div>
            
            <div class="p-4 bg-gray-50 rounded-xl">
                <p id="modalMessage" class="text-gray-700 whitespace-pre-line"></p>
            </div>
            
            <!-- Admin Reply Section -->
            <div id="adminReplySection" class="hidden border-t pt-4">
                <h4 class="font-medium text-gray-800 mb-2">
                    <i class="bi bi-reply-fill text-green-600 mr-1"></i> Your Reply
                </h4>
                <p id="modalReply" class="text-gray-600 text-sm p-3 bg-green-50 rounded-lg"></p>
                <p id="modalReplyDate" class="text-xs text-gray-400 mt-2"></p>
            </div>
            
            <!-- Reply Form -->
            <div id="replyFormSection" class="border-t pt-4">
                <h4 class="font-medium text-gray-800 mb-2">Reply to this message</h4>
                <form id="replyForm" method="POST">
                    <input type="hidden" name="action" value="reply">
                    <input type="hidden" name="id" id="replyMessageId">
                    <textarea name="reply" rows="4" required
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                              placeholder="Type your reply..."></textarea>
                    <div class="flex gap-4 mt-4">
                        <button type="submit" class="px-6 py-3 bg-gold-500 text-white rounded-xl hover:bg-gold-600 transition">
                            <i class="bi bi-send"></i> Send Reply
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Forms -->
<form id="archiveForm" method="POST" class="hidden">
    <input type="hidden" name="action" value="archive">
    <input type="hidden" name="id" id="archiveId">
</form>

<form id="deleteForm" method="POST" class="hidden">
    <input type="hidden" name="action" value="delete">
    <input type="hidden" name="id" id="deleteId">
</form>

<form id="markReadForm" method="POST" class="hidden">
    <input type="hidden" name="action" value="mark_read">
    <input type="hidden" name="id" id="markReadId">
</form>

<script>
// Select all checkbox
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.message-checkbox').forEach(cb => {
        cb.checked = this.checked;
    });
});

function viewMessage(msg) {
    document.getElementById('modalSubject').textContent = msg.subject;
    document.getElementById('modalName').textContent = msg.name;
    document.getElementById('modalEmail').textContent = msg.email;
    document.getElementById('modalEmail').href = 'mailto:' + msg.email;
    document.getElementById('modalPhone').textContent = msg.phone || 'N/A';
    document.getElementById('modalDate').textContent = new Date(msg.created_at).toLocaleDateString('en-US', {
        year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit'
    });
    document.getElementById('modalMessage').textContent = msg.message;
    document.getElementById('replyMessageId').value = msg.id;
    
    // Show/hide reply section
    if (msg.admin_reply) {
        document.getElementById('adminReplySection').classList.remove('hidden');
        document.getElementById('modalReply').textContent = msg.admin_reply;
        document.getElementById('modalReplyDate').textContent = 'Replied on: ' + new Date(msg.replied_at).toLocaleDateString('en-US', {
            year: 'numeric', month: 'long', day: 'numeric'
        });
        document.getElementById('replyFormSection').classList.add('hidden');
    } else {
        document.getElementById('adminReplySection').classList.add('hidden');
        document.getElementById('replyFormSection').classList.remove('hidden');
    }
    
    document.getElementById('messageModal').classList.remove('hidden');
    
    // Mark as read if new
    if (msg.status === 'new') {
        document.getElementById('markReadId').value = msg.id;
        document.getElementById('markReadForm').submit();
    }
}

function closeMessageModal() {
    document.getElementById('messageModal').classList.add('hidden');
}

function archiveMessage(id) {
    if (confirm('Archive this message?')) {
        document.getElementById('archiveId').value = id;
        document.getElementById('archiveForm').submit();
    }
}

function deleteMessage(id) {
    if (confirm('Delete this message? This cannot be undone.')) {
        document.getElementById('deleteId').value = id;
        document.getElementById('deleteForm').submit();
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeMessageModal();
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>


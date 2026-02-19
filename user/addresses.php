<?php
/**
 * Syre Bijouteries - Saved Addresses Page
 * Manage multiple shipping addresses
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();

$userId = (int)$_SESSION['user_id'];
$user = getUserById($userId);
$user = is_array($user) ? $user : [];
$pageTitle = 'Saved Addresses';

// Handle address deletion
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $address_id = (int)$_GET['delete'];
    $delete_sql = "DELETE FROM user_addresses WHERE id = $address_id AND user_id = $userId";
    if ($conn->query($delete_sql)) {
        setMessage('success', 'Address deleted successfully');
    } else {
        setMessage('error', 'Failed to delete address');
    }
    redirect('addresses.php');
}

// Handle address submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $label = sanitize($_POST['label'] ?? 'Home');
    $recipient_name = sanitize($_POST['recipient_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city = sanitize($_POST['city'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $is_default = isset($_POST['is_default']) ? 1 : 0;
    $address_id = (int)($_POST['address_id'] ?? 0);

    if (empty($recipient_name) || empty($phone) || empty($address) || empty($city) || empty($state)) {
        setMessage('error', 'Please fill in all required fields');
    } else {
        if ($is_default) {
            $conn->query("UPDATE user_addresses SET is_default = 0 WHERE user_id = $userId");
        }

        if ($address_id > 0) {
            $update_sql = "UPDATE user_addresses SET 
                label = '$label',
                recipient_name = '$recipient_name',
                phone = '$phone',
                address = '$address',
                city = '$city',
                state = '$state',
                is_default = $is_default,
                updated_at = NOW()
                WHERE id = $address_id AND user_id = $userId";

            if ($conn->query($update_sql)) {
                setMessage('success', 'Address updated successfully');
            } else {
                setMessage('error', 'Failed to update address');
            }
        } else {
            $insert_sql = "INSERT INTO user_addresses (user_id, label, recipient_name, phone, address, city, state, is_default) 
                VALUES ($userId, '$label', '$recipient_name', '$phone', '$address', '$city', '$state', $is_default)";

            if ($conn->query($insert_sql)) {
                setMessage('success', 'Address added successfully');
            } else {
                setMessage('error', 'Failed to add address');
            }
        }
        redirect('addresses.php');
    }
}

$addresses_sql = "SELECT * FROM user_addresses WHERE user_id = $userId ORDER BY is_default DESC, created_at DESC";
$addresses_result = $conn->query($addresses_sql);
$addresses = $addresses_result ? $addresses_result->fetch_all(MYSQLI_ASSOC) : [];

$states = ['Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa', 'Benue', 'Borno', 'Cross River', 'Delta', 'Ebonyi', 'Edo', 'Ekiti', 'Enugu', 'FCT', 'Gombe', 'Imo', 'Jigawa', 'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara', 'Lagos', 'Nasarawa', 'Niger', 'Ogun', 'Ondo', 'Osun', 'Oyo', 'Plateau', 'Rivers', 'Sokoto', 'Taraba', 'Yobe', 'Zamfara'];

$addressCount = count($addresses);
$defaultAddressCount = 0;
foreach ($addresses as $savedAddress) {
    if ((int)$savedAddress['is_default'] === 1) {
        $defaultAddressCount++;
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="relative overflow-hidden bg-slate-950 pt-6 pb-8 md:pt-10 md:pb-12">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute -left-10 top-0 h-56 w-56 rounded-full bg-gold-500/20 blur-3xl"></div>
        <div class="absolute -bottom-10 right-0 h-72 w-72 rounded-full bg-sky-500/15 blur-3xl"></div>
    </div>

    <div class="container relative z-10 mx-auto px-4">
        <div class="rounded-[28px] border border-white/10 bg-white/5 p-4 shadow-2xl shadow-black/20 backdrop-blur-sm sm:p-6 md:p-8" data-aos="fade-up">
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-[1.2fr_0.8fr]">
                <div>
                    <p class="text-xs uppercase tracking-[0.18em] text-gold-300">Address Book</p>
                    <h1 class="mt-2 text-2xl font-bold text-white sm:text-3xl">
                        Delivery <span class="text-gold-300">addresses</span>
                    </h1>
                    <p class="mt-3 max-w-xl text-sm text-slate-300 sm:text-base">
                        Save multiple delivery locations to speed up checkout and keep your orders accurate.
                    </p>

                    <div class="mt-4 hidden flex-wrap gap-2 sm:flex">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-geo-alt text-gold-300"></i> <?php echo $addressCount; ?> saved addresses
                        </span>
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs text-slate-200">
                            <i class="bi bi-star text-gold-300"></i> <?php echo $defaultAddressCount; ?> default
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-2 sm:hidden">
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Saved</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $addressCount; ?></p>
                        </div>
                        <div class="rounded-xl border border-white/10 bg-white/10 p-2.5 text-center">
                            <p class="text-[11px] text-slate-300">Default</p>
                            <p class="mt-1 text-base font-semibold text-white"><?php echo $defaultAddressCount; ?></p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-start xl:justify-end">
                    <button onclick="openAddressModal()" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3 font-semibold text-slate-900 shadow-lg shadow-gold-500/20 transition hover:-translate-y-0.5 sm:w-auto">
                        <i class="bi bi-plus-lg"></i> Add New Address
                    </button>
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
                <?php if (!empty($addresses)): ?>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <?php foreach ($addresses as $addr): ?>
                            <?php
                                $label = (string)($addr['label'] ?? 'Address');
                                $icon = $label === 'Home' ? 'house' : ($label === 'Office' ? 'building' : 'geo-alt');
                            ?>
                            <article class="relative rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5 <?php echo (int)$addr['is_default'] === 1 ? 'ring-2 ring-gold-400' : ''; ?>" data-aos="fade-up">
                                <?php if ((int)$addr['is_default'] === 1): ?>
                                    <span class="absolute right-4 top-4 rounded-full bg-gold-100 px-2.5 py-1 text-xs font-semibold text-gold-700">Default</span>
                                <?php endif; ?>

                                <div class="mb-4 flex items-center gap-3">
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gold-100 text-gold-700">
                                        <i class="bi bi-<?php echo $icon; ?>"></i>
                                    </span>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900"><?php echo htmlspecialchars($label); ?></p>
                                        <p class="text-xs text-slate-500">Saved delivery destination</p>
                                    </div>
                                </div>

                                <div class="space-y-1 text-sm text-slate-600">
                                    <p class="font-medium text-slate-900"><?php echo htmlspecialchars($addr['recipient_name']); ?></p>
                                    <p><?php echo htmlspecialchars($addr['address']); ?></p>
                                    <p><?php echo htmlspecialchars($addr['city'] . ', ' . $addr['state']); ?></p>
                                    <p><?php echo htmlspecialchars($addr['phone']); ?></p>
                                </div>

                                <div class="mt-4 flex flex-wrap gap-2">
                                    <button onclick="editAddress(<?php echo htmlspecialchars(json_encode($addr)); ?>)" class="inline-flex items-center gap-1 rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-gold-500 hover:text-gold-700">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>

                                    <?php if ((int)$addr['is_default'] !== 1): ?>
                                        <a href="?delete=<?php echo (int)$addr['id']; ?>" onclick="return confirm('Are you sure you want to delete this address?')" class="inline-flex items-center gap-1 rounded-lg border border-red-300 px-3 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm md:p-12" data-aos="fade-up">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                            <i class="bi bi-geo-alt text-2xl text-slate-400"></i>
                        </div>
                        <h3 class="mb-2 text-lg font-semibold text-slate-900">No saved addresses</h3>
                        <p class="mb-6 text-slate-600">Add an address to speed up checkout and delivery updates.</p>
                        <button onclick="openAddressModal()" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-gold-500 to-gold-400 px-5 py-3 font-semibold text-slate-900 shadow-lg shadow-gold-500/20 transition hover:-translate-y-0.5">
                            <i class="bi bi-plus-lg"></i> Add Address
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div id="addressModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 p-5">
            <h2 class="text-lg font-semibold text-slate-900" id="modalTitle">Add New Address</h2>
            <button onclick="closeAddressModal()" class="inline-flex h-8 w-8 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form method="POST" class="space-y-4 p-5">
            <input type="hidden" name="address_id" id="address_id" value="">

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Address Label</label>
                <select name="label" id="label" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15">
                    <option value="Home">Home</option>
                    <option value="Office">Office</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Recipient Name <span class="text-red-500">*</span></label>
                <input type="text" name="recipient_name" id="recipient_name" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="Full name">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Phone Number <span class="text-red-500">*</span></label>
                <input type="tel" name="phone" id="phone" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="08012345678">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Street Address <span class="text-red-500">*</span></label>
                <textarea name="address" id="address" rows="2" required class="w-full resize-none rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="House number, street name, area"></textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">City <span class="text-red-500">*</span></label>
                    <input type="text" name="city" id="city" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15" placeholder="City">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-slate-700">State <span class="text-red-500">*</span></label>
                    <select name="state" id="state" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 outline-none transition focus:border-gold-500 focus:bg-white focus:ring-4 focus:ring-gold-500/15">
                        <option value="">Select</option>
                        <?php foreach ($states as $state): ?>
                            <option value="<?php echo $state; ?>"><?php echo $state; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label for="is_default" class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-700">
                <input type="checkbox" name="is_default" id="is_default" class="h-5 w-5 rounded border-slate-300 text-gold-500 focus:ring-gold-500">
                Set as default address
            </label>

            <div class="flex flex-col gap-2 pt-2 sm:flex-row">
                <button type="button" onclick="closeAddressModal()" class="flex-1 rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Cancel
                </button>
                <button type="submit" class="flex-1 rounded-xl bg-gradient-to-r from-gold-500 to-gold-400 px-4 py-3 text-sm font-semibold text-slate-900 shadow-lg shadow-gold-500/20 transition hover:-translate-y-0.5">
                    Save Address
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById('addressModal');

function openAddressModal() {
    document.getElementById('modalTitle').textContent = 'Add New Address';
    document.getElementById('address_id').value = '';
    document.getElementById('label').value = 'Home';
    document.getElementById('recipient_name').value = '';
    document.getElementById('phone').value = '';
    document.getElementById('address').value = '';
    document.getElementById('city').value = '';
    document.getElementById('state').value = '';
    document.getElementById('is_default').checked = false;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function editAddress(addr) {
    document.getElementById('modalTitle').textContent = 'Edit Address';
    document.getElementById('address_id').value = addr.id;
    document.getElementById('label').value = addr.label;
    document.getElementById('recipient_name').value = addr.recipient_name;
    document.getElementById('phone').value = addr.phone;
    document.getElementById('address').value = addr.address;
    document.getElementById('city').value = addr.city;
    document.getElementById('state').value = addr.state;
    document.getElementById('is_default').checked = addr.is_default == 1;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeAddressModal() {
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

modal.addEventListener('click', function(e) {
    if (e.target === modal) {
        closeAddressModal();
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

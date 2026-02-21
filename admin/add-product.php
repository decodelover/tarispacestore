<?php
/**
 * Admin Add Product - Syre Bijouteries
 * Add new product with image upload
 */
require_once __DIR__ . '/../includes/config.php';
requireProductManagementAccess();

$categoryOptions = getStoreCategoryOptions();
$audienceOptions = getStoreAudienceOptions();
$styleOptions = getStoreStyleOptions();

$errors = [];
$formData = [
    'name' => '',
    'description' => '',
    'short_description' => '',
    'price' => '',
    'sale_price' => '',
    'stock_quantity' => '',
    'category' => '',
    'brand' => '',
    'movement_type' => '',
    'case_material' => '',
    'featured' => 0,
    'status' => 'active'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $formData['name'] = sanitize($_POST['name'] ?? '');
    $formData['description'] = $_POST['description'] ?? '';
    $formData['short_description'] = sanitize($_POST['short_description'] ?? '');
    $formData['price'] = (float)($_POST['price'] ?? 0);
    $formData['sale_price'] = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $formData['stock_quantity'] = (int)($_POST['stock_quantity'] ?? 0);
    $formData['category'] = sanitize($_POST['category'] ?? '');
    $formData['brand'] = sanitize($_POST['brand'] ?? '');
    $formData['movement_type'] = sanitize($_POST['movement_type'] ?? '');
    $formData['case_material'] = sanitize($_POST['case_material'] ?? '');
    $formData['featured'] = isset($_POST['featured']) ? 1 : 0;
    $formData['status'] = sanitize($_POST['status'] ?? 'active');
    
    // Validation
    if (empty($formData['name'])) {
        $errors[] = 'Product name is required';
    }
    
    if ($formData['price'] <= 0) {
        $errors[] = 'Price must be greater than 0';
    }

    if (empty($formData['category']) || !in_array($formData['category'], $categoryOptions, true)) {
        $errors[] = 'Please select a valid category';
    }

    $requiresAudienceAndStyle = in_array($formData['category'], ['Watches', 'Rings', 'Glasses', 'Chains'], true);

    if ($requiresAudienceAndStyle) {
        if (empty($formData['brand']) || !in_array($formData['brand'], $audienceOptions, true)) {
            $errors[] = 'Please select a valid audience';
        }

        if (empty($formData['movement_type']) || !in_array($formData['movement_type'], $styleOptions, true)) {
            $errors[] = 'Please select a valid style';
        }
    }
    
    if ($formData['sale_price'] && $formData['sale_price'] >= $formData['price']) {
        $errors[] = 'Sale price must be less than regular price';
    }
    
    // Generate slug
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $formData['name'])));
    $originalSlug = $slug;
    $counter = 1;
    
    // Check if slug exists
    while (true) {
        $checkSlug = $conn->prepare("SELECT id FROM products WHERE slug = ?");
        $checkSlug->bind_param("s", $slug);
        $checkSlug->execute();
        if ($checkSlug->get_result()->num_rows === 0) break;
        $slug = $originalSlug . '-' . $counter++;
    }
    
    // Handle image upload
    $mainImage = null;
    
    // Check if URL was provided
    if (!empty($_POST['main_image_url'])) {
        $imageUrl = filter_var($_POST['main_image_url'], FILTER_VALIDATE_URL);
        if ($imageUrl) {
            $mainImage = $imageUrl; // Store the URL directly
        } else {
            $errors[] = 'Invalid image URL provided';
        }
    }
    // Otherwise check for file upload
    elseif (!empty($_FILES['main_image']['name'])) {
        $uploadResult = uploadImage($_FILES['main_image'], 'products');
        if ($uploadResult['success']) {
            $mainImage = $uploadResult['filename'];
        } else {
            $errors[] = $uploadResult['message'];
        }
    }
    
    // Handle additional images
    $additionalImages = [];
    
    // Check for URL inputs first
    if (!empty($_POST['additional_image_urls'])) {
        foreach ($_POST['additional_image_urls'] as $url) {
            if (!empty($url)) {
                $validUrl = filter_var($url, FILTER_VALIDATE_URL);
                if ($validUrl) {
                    $additionalImages[] = $validUrl;
                }
            }
        }
    }
    
    // Then check for file uploads
    if (!empty($_FILES['additional_images']['name'][0])) {
        foreach ($_FILES['additional_images']['name'] as $key => $name) {
            if (!empty($name)) {
                $file = [
                    'name' => $name,
                    'type' => $_FILES['additional_images']['type'][$key],
                    'tmp_name' => $_FILES['additional_images']['tmp_name'][$key],
                    'error' => $_FILES['additional_images']['error'][$key],
                    'size' => $_FILES['additional_images']['size'][$key]
                ];
                $uploadResult = uploadImage($file, 'products');
                if ($uploadResult['success']) {
                    $additionalImages[] = $uploadResult['filename'];
                }
            }
        }
    }
    
    if (empty($errors)) {
        $additionalImagesJson = !empty($additionalImages) ? json_encode($additionalImages) : null;
        
        $stmt = $conn->prepare("
            INSERT INTO products (name, slug, description, short_description, price, sale_price, stock_quantity, 
                                 category, brand, movement_type, case_material, main_image, additional_images, featured, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->bind_param("ssssddissssssss", 
            $formData['name'],
            $slug,
            $formData['description'],
            $formData['short_description'],
            $formData['price'],
            $formData['sale_price'],
            $formData['stock_quantity'],
            $formData['category'],
            $formData['brand'],
            $formData['movement_type'],
            $formData['case_material'],
            $mainImage,
            $additionalImagesJson,
            $formData['featured'],
            $formData['status']
        );
        
        if ($stmt->execute()) {
            setMessage('success', 'Product added successfully!');
            redirect('products.php');
        } else {
            $errors[] = 'Failed to add product. Please try again.';
        }
    }
}

// Include header AFTER form processing
$pageTitle = 'Add Product';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="products.php" class="hover:text-gold-500">Products</a>
            <i class="bi bi-chevron-right text-xs"></i>
            <span>Add New</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Add New Product</h1>
    </div>
</div>

<?php if(!empty($errors)): ?>
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
        <div class="flex items-center gap-2 text-red-600 mb-2">
            <i class="bi bi-exclamation-circle"></i>
            <strong>Please fix the following errors:</strong>
        </div>
        <ul class="list-disc list-inside text-red-600 text-sm space-y-1">
            <?php foreach($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Info -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Basic Information</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Product Name *</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($formData['name']); ?>" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="e.g., Syre Signature Ring Set">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                        <input type="text" name="short_description" value="<?php echo htmlspecialchars($formData['short_description']); ?>" maxlength="500"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="Brief description for product cards">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Description</label>
                        <textarea name="description" rows="5"
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                  placeholder="Detailed product description..."><?php echo htmlspecialchars($formData['description']); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Pricing -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Pricing & Inventory</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Regular Price (NGN) *</label>
                        <input type="number" name="price" value="<?php echo $formData['price']; ?>" required min="0" step="0.01"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="0.00">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sale Price (NGN)</label>
                        <input type="number" name="sale_price" value="<?php echo $formData['sale_price']; ?>" min="0" step="0.01"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="Leave empty if no sale">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stock Quantity</label>
                        <input type="number" name="stock_quantity" value="<?php echo $formData['stock_quantity']; ?>" min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="0">
                    </div>
                </div>
            </div>
            
            <!-- Product Attributes -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Product Attributes</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category *</label>
                        <select name="category" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                            <option value="">Select category</option>
                            <?php foreach($categoryOptions as $categoryOption): ?>
                                <option value="<?php echo htmlspecialchars($categoryOption); ?>" <?php echo $formData['category'] === $categoryOption ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($categoryOption); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Store categories: Watches, Rings, Earrings, Glasses, Chains.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Audience</label>
                        <select name="brand" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                            <option value="">Select audience</option>
                            <?php foreach($audienceOptions as $audienceOption): ?>
                                <option value="<?php echo htmlspecialchars($audienceOption); ?>" <?php echo $formData['brand'] === $audienceOption ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($audienceOption); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Required for Watches, Rings, Glasses, and Chains.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Style</label>
                        <select name="movement_type" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                            <option value="">Select style</option>
                            <?php foreach($styleOptions as $styleOption): ?>
                                <option value="<?php echo htmlspecialchars($styleOption); ?>" <?php echo $formData['movement_type'] === $styleOption ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($styleOption); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Available styles: Classic, Luxury, Smart.</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Material</label>
                        <input type="text" name="case_material" value="<?php echo htmlspecialchars($formData['case_material']); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="e.g., Stainless Steel, Gold Plated, Leather">
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Publish -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Publish</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                            <option value="active" <?php echo $formData['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $formData['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive (Draft)</option>
                            <option value="out_of_stock" <?php echo $formData['status'] === 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer p-3 bg-gold-50 rounded-xl">
                            <input type="checkbox" name="featured" value="1" <?php echo $formData['featured'] ? 'checked' : ''; ?>
                                   class="w-5 h-5 rounded border-gray-300 text-gold-500 focus:ring-gold-500">
                            <div>
                                <span class="font-medium text-gray-800">Featured Product</span>
                                <p class="text-xs text-gray-500">Show on homepage</p>
                            </div>
                        </label>
                    </div>
                </div>
                
                <div class="mt-6 flex gap-3">
                    <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl hover:shadow-lg transition">
                        <i class="bi bi-check-lg mr-2"></i> Save Product
                    </button>
                </div>
            </div>
            
            <!-- Main Image -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Product Image</h2>
                
                <!-- Image Source Toggle -->
                <div class="flex gap-2 mb-4">
                    <button type="button" onclick="toggleImageSource('upload')" id="uploadBtn"
                            class="flex-1 px-4 py-2 rounded-lg font-medium transition bg-gold-500 text-white">
                        <i class="bi bi-cloud-upload mr-2"></i>Upload File
                    </button>
                    <button type="button" onclick="toggleImageSource('url')" id="urlBtn"
                            class="flex-1 px-4 py-2 rounded-lg font-medium transition bg-gray-100 text-gray-600 hover:bg-gray-200">
                        <i class="bi bi-link-45deg mr-2"></i>Image URL
                    </button>
                </div>
                
                <!-- File Upload -->
                <div id="uploadSection">
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-gold-400 transition cursor-pointer"
                         onclick="document.getElementById('main_image').click()">
                        <img id="mainImagePreview" src="" class="max-h-40 mx-auto mb-4 rounded-lg hidden">
                        <div id="mainImagePlaceholder">
                            <i class="bi bi-cloud-upload text-4xl text-gray-400"></i>
                            <p class="text-gray-500 mt-2">Click to upload main image</p>
                            <p class="text-xs text-gray-400">JPG, PNG, GIF up to 5MB</p>
                        </div>
                        <input type="file" name="main_image" id="main_image" accept="image/*" class="hidden" onchange="previewMainImage(this)">
                    </div>
                </div>
                
                <!-- URL Input -->
                <div id="urlSection" class="hidden">
                    <div class="space-y-3">
                        <input type="url" name="main_image_url" id="main_image_url" 
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                               placeholder="https://example.com/image.jpg"
                               onchange="previewImageUrl(this)">
                        <img id="urlImagePreview" src="" class="max-h-40 mx-auto rounded-lg hidden">
                        <p class="text-xs text-gray-500 text-center">Enter a direct URL to an image (must end with .jpg, .png, .gif, .webp)</p>
                    </div>
                </div>
            </div>
            
            <!-- Additional Images -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Gallery Images</h2>
                
                <!-- Gallery Source Toggle -->
                <div class="flex gap-2 mb-4">
                    <button type="button" onclick="toggleGallerySource('upload')" id="galleryUploadBtn"
                            class="flex-1 px-4 py-2 rounded-lg font-medium transition bg-gold-500 text-white">
                        <i class="bi bi-cloud-upload mr-2"></i>Upload
                    </button>
                    <button type="button" onclick="toggleGallerySource('url')" id="galleryUrlBtn"
                            class="flex-1 px-4 py-2 rounded-lg font-medium transition bg-gray-100 text-gray-600 hover:bg-gray-200">
                        <i class="bi bi-link-45deg mr-2"></i>URLs
                    </button>
                </div>
                
                <!-- Gallery File Upload -->
                <div id="galleryUploadSection">
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-gold-400 transition cursor-pointer"
                         onclick="document.getElementById('additional_images').click()">
                        <div id="additionalImagesPreview" class="grid grid-cols-3 gap-2 mb-4"></div>
                        <div id="additionalImagesPlaceholder">
                            <i class="bi bi-images text-3xl text-gray-400"></i>
                            <p class="text-gray-500 mt-2">Click to upload more images</p>
                            <p class="text-xs text-gray-400">Select multiple images</p>
                        </div>
                        <input type="file" name="additional_images[]" id="additional_images" accept="image/*" multiple class="hidden" onchange="previewAdditionalImages(this)">
                    </div>
                </div>
                
                <!-- Gallery URL Input -->
                <div id="galleryUrlSection" class="hidden space-y-3">
                    <div id="galleryUrlInputs">
                        <div class="flex gap-2 mb-2">
                            <input type="url" name="additional_image_urls[]" 
                                   class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
                                   placeholder="https://example.com/image1.jpg">
                        </div>
                    </div>
                    <button type="button" onclick="addGalleryUrlInput()" 
                            class="w-full px-4 py-2 border-2 border-dashed border-gray-300 rounded-xl text-gray-500 hover:border-gold-400 hover:text-gold-500 transition">
                        <i class="bi bi-plus-lg mr-2"></i>Add Another URL
                    </button>
                    <div id="galleryUrlPreviews" class="grid grid-cols-3 gap-2 mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function toggleImageSource(type) {
    const uploadSection = document.getElementById('uploadSection');
    const urlSection = document.getElementById('urlSection');
    const uploadBtn = document.getElementById('uploadBtn');
    const urlBtn = document.getElementById('urlBtn');
    
    if (type === 'upload') {
        uploadSection.classList.remove('hidden');
        urlSection.classList.add('hidden');
        uploadBtn.classList.remove('bg-gray-100', 'text-gray-600');
        uploadBtn.classList.add('bg-gold-500', 'text-white');
        urlBtn.classList.remove('bg-gold-500', 'text-white');
        urlBtn.classList.add('bg-gray-100', 'text-gray-600');
        document.getElementById('main_image_url').value = '';
    } else {
        uploadSection.classList.add('hidden');
        urlSection.classList.remove('hidden');
        urlBtn.classList.remove('bg-gray-100', 'text-gray-600');
        urlBtn.classList.add('bg-gold-500', 'text-white');
        uploadBtn.classList.remove('bg-gold-500', 'text-white');
        uploadBtn.classList.add('bg-gray-100', 'text-gray-600');
        document.getElementById('main_image').value = '';
    }
}

function toggleGallerySource(type) {
    const uploadSection = document.getElementById('galleryUploadSection');
    const urlSection = document.getElementById('galleryUrlSection');
    const uploadBtn = document.getElementById('galleryUploadBtn');
    const urlBtn = document.getElementById('galleryUrlBtn');
    
    if (type === 'upload') {
        uploadSection.classList.remove('hidden');
        urlSection.classList.add('hidden');
        uploadBtn.classList.remove('bg-gray-100', 'text-gray-600');
        uploadBtn.classList.add('bg-gold-500', 'text-white');
        urlBtn.classList.remove('bg-gold-500', 'text-white');
        urlBtn.classList.add('bg-gray-100', 'text-gray-600');
    } else {
        uploadSection.classList.add('hidden');
        urlSection.classList.remove('hidden');
        urlBtn.classList.remove('bg-gray-100', 'text-gray-600');
        urlBtn.classList.add('bg-gold-500', 'text-white');
        uploadBtn.classList.remove('bg-gold-500', 'text-white');
        uploadBtn.classList.add('bg-gray-100', 'text-gray-600');
    }
}

function addGalleryUrlInput() {
    const container = document.getElementById('galleryUrlInputs');
    const div = document.createElement('div');
    div.className = 'flex gap-2 mb-2';
    div.innerHTML = `
        <input type="url" name="additional_image_urls[]" 
               class="flex-1 px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"
               placeholder="https://example.com/image.jpg">
        <button type="button" onclick="this.parentElement.remove()" 
                class="px-3 py-2 bg-red-100 text-red-500 rounded-xl hover:bg-red-200 transition">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(div);
}

function previewImageUrl(input) {
    const preview = document.getElementById('urlImagePreview');
    if (input.value) {
        preview.src = input.value;
        preview.classList.remove('hidden');
        preview.onerror = function() {
            this.classList.add('hidden');
        };
    } else {
        preview.classList.add('hidden');
    }
}

function previewMainImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('mainImagePreview').src = e.target.result;
            document.getElementById('mainImagePreview').classList.remove('hidden');
            document.getElementById('mainImagePlaceholder').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewAdditionalImages(input) {
    const preview = document.getElementById('additionalImagesPreview');
    preview.innerHTML = '';
    
    if (input.files) {
        Array.from(input.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'w-full h-16 object-cover rounded-lg';
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
        
        if (input.files.length > 0) {
            document.getElementById('additionalImagesPlaceholder').classList.add('hidden');
        }
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>

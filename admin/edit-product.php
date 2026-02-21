<?php
/**
 * Admin Edit Product - Syre Bijouteries
 */
require_once __DIR__ . '/../includes/config.php';
requireProductManagementAccess();

$categoryOptions = getStoreCategoryOptions();
$audienceOptions = getStoreAudienceOptions();
$styleOptions = getStoreStyleOptions();

// Get product ID
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$productId) {
    setMessage('error', 'Invalid product ID');
    redirect('products.php');
}

// Get product data
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    setMessage('error', 'Product not found');
    redirect('products.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $name = sanitize($_POST['name'] ?? '');
    $description = $_POST['description'] ?? '';
    $shortDescription = sanitize($_POST['short_description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $salePrice = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $stockQuantity = (int)($_POST['stock_quantity'] ?? 0);
    $category = sanitize($_POST['category'] ?? '');
    $brand = sanitize($_POST['brand'] ?? '');
    $movementType = sanitize($_POST['movement_type'] ?? '');
    $caseMaterial = sanitize($_POST['case_material'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $status = sanitize($_POST['status'] ?? 'active');
    
    // Validation
    if (empty($name)) {
        $errors[] = 'Product name is required';
    }
    
    if ($price <= 0) {
        $errors[] = 'Price must be greater than 0';
    }

    if (empty($category) || !in_array($category, $categoryOptions, true)) {
        $errors[] = 'Please select a valid category';
    }

    $requiresAudienceAndStyle = in_array($category, ['Watches', 'Rings', 'Glasses', 'Chains'], true);

    if ($requiresAudienceAndStyle) {
        if (empty($brand) || !in_array($brand, $audienceOptions, true)) {
            $errors[] = 'Please select a valid audience';
        }

        if (empty($movementType) || !in_array($movementType, $styleOptions, true)) {
            $errors[] = 'Please select a valid style';
        }
    }
    
    if ($salePrice && $salePrice >= $price) {
        $errors[] = 'Sale price must be less than regular price';
    }
    
    // Handle main image upload
    $mainImage = $product['main_image'];
    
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
            // Delete old image if it's a local file (not a URL)
            if ($product['main_image'] && !filter_var($product['main_image'], FILTER_VALIDATE_URL)) {
                if (file_exists(UPLOAD_DIR . 'products/' . $product['main_image'])) {
                    unlink(UPLOAD_DIR . 'products/' . $product['main_image']);
                }
            }
            $mainImage = $uploadResult['filename'];
        } else {
            $errors[] = $uploadResult['message'];
        }
    }
    
    // Handle additional images
    $additionalImages = $product['additional_images'] ? json_decode($product['additional_images'], true) : [];
    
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
        foreach ($_FILES['additional_images']['name'] as $key => $imageName) {
            if (!empty($imageName)) {
                $file = [
                    'name' => $imageName,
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
    
    // Handle image deletion
    if (!empty($_POST['delete_images'])) {
        foreach ($_POST['delete_images'] as $imgToDelete) {
            $imgToDelete = basename($imgToDelete);
            if (($key = array_search($imgToDelete, $additionalImages)) !== false) {
                unset($additionalImages[$key]);
                if (file_exists(UPLOAD_DIR . 'products/' . $imgToDelete)) {
                    unlink(UPLOAD_DIR . 'products/' . $imgToDelete);
                }
            }
        }
        $additionalImages = array_values($additionalImages);
    }
    
    if (empty($errors)) {
        $additionalImagesJson = !empty($additionalImages) ? json_encode($additionalImages) : null;
        
        $stmt = $conn->prepare("
            UPDATE products SET 
                name = ?, description = ?, short_description = ?, price = ?, sale_price = ?,
                stock_quantity = ?, category = ?, brand = ?, movement_type = ?, case_material = ?,
                main_image = ?, additional_images = ?, featured = ?, status = ?
            WHERE id = ?
        ");
        
        $stmt->bind_param("sssddissssssssi",
            $name, $description, $shortDescription, $price, $salePrice,
            $stockQuantity, $category, $brand, $movementType, $caseMaterial,
            $mainImage, $additionalImagesJson, $featured, $status, $productId
        );
        
        if ($stmt->execute()) {
            setMessage('success', 'Product updated successfully!');
            redirect('products.php');
        } else {
            $errors[] = 'Failed to update product';
        }
    }
    
    // Update product array with form data for display
    $product = array_merge($product, [
        'name' => $name,
        'description' => $description,
        'short_description' => $shortDescription,
        'price' => $price,
        'sale_price' => $salePrice,
        'stock_quantity' => $stockQuantity,
        'category' => $category,
        'brand' => $brand,
        'movement_type' => $movementType,
        'case_material' => $caseMaterial,
        'featured' => $featured,
        'status' => $status,
        'main_image' => $mainImage,
        'additional_images' => json_encode($additionalImages)
    ]);
}

// Include header AFTER form processing
$pageTitle = 'Edit Product';
require_once 'includes/header.php';

$additionalImages = $product['additional_images'] ? json_decode($product['additional_images'], true) : [];

$existingCaseMaterials = $conn->query("SELECT DISTINCT case_material FROM products WHERE case_material IS NOT NULL ORDER BY case_material");
?>

<!-- Page Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="products.php" class="hover:text-gold-500">Products</a>
            <i class="bi bi-chevron-right text-xs"></i>
            <span>Edit</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Edit Product</h1>
    </div>
    <div class="flex gap-3">
        <a href="<?php echo SITE_URL; ?>/product-detail.php?slug=<?php echo $product['slug']; ?>" target="_blank"
           class="px-4 py-2 border border-gray-200 text-gray-600 rounded-xl hover:bg-gray-50 transition">
            <i class="bi bi-eye mr-2"></i> View on Site
        </a>
    </div>
</div>

<?php if(!empty($errors)): ?>
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
        <div class="flex items-center gap-2 text-red-600 mb-2">
            <i class="bi bi-exclamation-circle"></i>
            <strong>Please fix the following errors:</strong>
        </div>
        <ul class="list-disc list-inside text-red-600 text-sm">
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
                        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                        <input type="text" value="<?php echo $product['slug']; ?>" disabled
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                        <input type="text" name="short_description" value="<?php echo htmlspecialchars($product['short_description']); ?>" maxlength="500"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Full Description</label>
                        <textarea name="description" rows="5"
                                  class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>
                </div>
            </div>
            
            <!-- Pricing -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Pricing & Inventory</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Regular Price (NGN) *</label>
                        <input type="number" name="price" value="<?php echo $product['price']; ?>" required min="0" step="0.01"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sale Price (NGN)</label>
                        <input type="number" name="sale_price" value="<?php echo $product['sale_price']; ?>" min="0" step="0.01"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Stock Quantity</label>
                        <input type="number" name="stock_quantity" value="<?php echo $product['stock_quantity']; ?>" min="0"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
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
                                <option value="<?php echo htmlspecialchars($categoryOption); ?>" <?php echo ($product['category'] ?? '') === $categoryOption ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($categoryOption); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Audience</label>
                        <select name="brand" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                            <option value="">Select audience</option>
                            <?php foreach($audienceOptions as $audienceOption): ?>
                                <option value="<?php echo htmlspecialchars($audienceOption); ?>" <?php echo ($product['brand'] ?? '') === $audienceOption ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($audienceOption); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Style</label>
                        <select name="movement_type" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                            <option value="">Select style</option>
                            <?php foreach($styleOptions as $styleOption): ?>
                                <option value="<?php echo htmlspecialchars($styleOption); ?>" <?php echo ($product['movement_type'] ?? '') === $styleOption ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($styleOption); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Material</label>
                        <input type="text" name="case_material" list="case_materials" value="<?php echo htmlspecialchars($product['case_material'] ?? ''); ?>"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:border-gold-500">
                        <datalist id="case_materials">
                            <?php while($cm = $existingCaseMaterials->fetch_assoc()): ?>
                                <option value="<?php echo $cm['case_material']; ?>">
                            <?php endwhile; ?>
                        </datalist>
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
                            <option value="active" <?php echo $product['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $product['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive (Draft)</option>
                            <option value="out_of_stock" <?php echo $product['status'] === 'out_of_stock' ? 'selected' : ''; ?>>Out of Stock</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer p-3 bg-gold-50 rounded-xl">
                            <input type="checkbox" name="featured" value="1" <?php echo $product['featured'] ? 'checked' : ''; ?>
                                   class="w-5 h-5 rounded border-gray-300 text-gold-500 focus:ring-gold-500">
                            <div>
                                <span class="font-medium text-gray-800">Featured Product</span>
                                <p class="text-xs text-gray-500">Show on homepage</p>
                            </div>
                        </label>
                    </div>
                    
                    <div class="text-sm text-gray-500 pt-2 border-t border-gray-100">
                        <p>Created: <?php echo date('M d, Y', strtotime($product['created_at'])); ?></p>
                        <p>Views: <?php echo number_format($product['views']); ?></p>
                    </div>
                </div>
                
                <div class="mt-6 flex gap-3">
                    <button type="submit" class="flex-1 px-4 py-3 bg-gradient-to-r from-gold-500 to-gold-400 text-white font-semibold rounded-xl hover:shadow-lg transition">
                        <i class="bi bi-check-lg mr-2"></i> Update Product
                    </button>
                </div>
            </div>
            
            <!-- Main Image -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Product Image</h2>
                
                <?php 
                $isUrl = filter_var($product['main_image'], FILTER_VALIDATE_URL);
                $imageSrc = $isUrl ? $product['main_image'] : SITE_URL . '/uploads/products/' . $product['main_image'];
                ?>
                
                <?php if($product['main_image']): ?>
                    <div class="mb-4 relative group">
                        <img src="<?php echo $imageSrc; ?>" 
                             class="w-full h-40 object-cover rounded-xl" id="currentMainImage">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-xl">
                            <span class="text-white text-sm">Upload new to replace</span>
                        </div>
                    </div>
                <?php endif; ?>
                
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
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-gold-400 transition cursor-pointer"
                         onclick="document.getElementById('main_image').click()">
                        <img id="mainImagePreview" src="" class="max-h-32 mx-auto mb-2 rounded-lg hidden">
                        <div id="mainImagePlaceholder">
                            <i class="bi bi-cloud-upload text-2xl text-gray-400"></i>
                            <p class="text-sm text-gray-500 mt-1">Click to upload new image</p>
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
                        <img id="urlImagePreview" src="" class="max-h-32 mx-auto rounded-lg hidden">
                        <p class="text-xs text-gray-500 text-center">Enter a direct URL to an image</p>
                    </div>
                </div>
            </div>
            
            <!-- Additional Images -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Gallery Images</h2>
                
                <?php if(!empty($additionalImages)): ?>
                    <div class="grid grid-cols-3 gap-2 mb-4">
                        <?php foreach($additionalImages as $img): 
                            $imgIsUrl = filter_var($img, FILTER_VALIDATE_URL);
                            $imgSrc = $imgIsUrl ? $img : SITE_URL . '/uploads/products/' . $img;
                        ?>
                            <div class="relative group">
                                <img src="<?php echo $imgSrc; ?>" 
                                     class="w-full h-16 object-cover rounded-lg">
                                <label class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center rounded-lg cursor-pointer">
                                    <input type="checkbox" name="delete_images[]" value="<?php echo $img; ?>" class="hidden" onchange="this.parentElement.classList.toggle('bg-red-500')">
                                    <i class="bi bi-trash text-white"></i>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-xs text-gray-500 mb-3">Click images to mark for deletion</p>
                <?php endif; ?>
                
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
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-gold-400 transition cursor-pointer"
                         onclick="document.getElementById('additional_images').click()">
                        <i class="bi bi-images text-2xl text-gray-400"></i>
                        <p class="text-sm text-gray-500 mt-1">Add more images</p>
                        <input type="file" name="additional_images[]" id="additional_images" accept="image/*" multiple class="hidden">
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
            const current = document.getElementById('currentMainImage');
            if (current) current.style.opacity = '0.5';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>

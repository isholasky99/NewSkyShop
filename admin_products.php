<?php
require_once 'db.php';

if (!isAdminLoggedIn()) {
    redirect('Admin/login.php');
}

// Create uploads directory if it doesn't exist
$uploadsDir = __DIR__ . '/uploads/products';
if (!is_dir($uploadsDir)) {
    @mkdir($uploadsDir, 0755, true);
}

$action = $_GET['action'] ?? 'list';
$message = '';
$error = '';
$message = '';
$error = '';

$userCount = 0;
$adminCount = 0;
try {
    $userCountStmt = $pdo->query("SELECT COUNT(*) AS total FROM users");
    $userCount = intval($userCountStmt->fetchColumn());
    $adminCountStmt = $pdo->query("SELECT COUNT(*) AS total FROM admins");
    $adminCount = intval($adminCountStmt->fetchColumn());
} catch (PDOException $e) {
    // ignore count errors if tables are not present yet
}

// Helper function to handle image upload
function uploadProductImage($file) {
    global $uploadsDir;
    
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload error: ' . $file['error']);
    }
    
    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    $mimeType = $file['type'];
    if (function_exists('finfo_open')) {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo !== false) {
            $mimeType = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);
        }
    }

    if (!isset($allowedTypes[$mimeType])) {
        throw new Exception('Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.');
    }

    // Validate file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('File size exceeds 5MB limit.');
    }

    $extension = $allowedTypes[$mimeType];
    $filename = 'product_' . time() . '_' . uniqid() . '.' . $extension;
    $filepath = $uploadsDir . '/' . $filename;
    
    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        throw new Exception('Failed to save the image.');
    }
    
    // Return relative path for database storage
    return 'uploads/products/' . $filename;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $original_price = $_POST['original_price'] ? floatval($_POST['original_price']) : null;
        $category = trim($_POST['category'] ?? '');
        $stock = intval($_POST['stock'] ?? 0);
        $rating = intval($_POST['rating'] ?? 0);
        $rating = intval($_POST['rating'] ?? 0);
        $image_url = '';

        if (empty($name) || empty($price) || empty($category)) {
            $error = 'Please fill in all required fields.';
        } else {
            try {
                // Handle image upload
                if (isset($_FILES['product_image']) && $_FILES['product_image']['size'] > 0) {
                    $image_url = uploadProductImage($_FILES['product_image']);
                } else {
                    $error = 'Please upload a product image.';
                }
                
                if (empty($error)) {
                  if ($rating < 1 || $rating > 5) {
                    $rating = 0;
                  }
                  $stmt = $pdo->prepare("INSERT INTO products (name, description, price, original_price, category, image_url, stock, rating) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                  $stmt->execute([$name, $description, $price, $original_price, $category, $image_url, $stock, $rating]);
                    $message = 'Product added successfully!';
                    $action = 'list';
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    } elseif (isset($_POST['update_product'])) {
        $id = intval($_POST['product_id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $original_price = $_POST['original_price'] ? floatval($_POST['original_price']) : null;
        $category = trim($_POST['category'] ?? '');
        $stock = intval($_POST['stock'] ?? 0);

        if (empty($name) || empty($price) || empty($category)) {
            $error = 'Please fill in all required fields.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT image_url, rating FROM products WHERE id = ?");
                $stmt->execute([$id]);
                $product = $stmt->fetch();
                $image_url = $product['image_url'];
                $rating = isset($product['rating']) ? intval($product['rating']) : 0;
                
                // Handle image upload if a new image is provided
                if (isset($_FILES['product_image']) && $_FILES['product_image']['size'] > 0) {
                    $newImageUrl = uploadProductImage($_FILES['product_image']);
                    if ($newImageUrl && strpos($image_url, 'uploads/products/') === 0) {
                        $oldImagePath = __DIR__ . '/' . $image_url;
                        if (file_exists($oldImagePath)) {
                            @unlink($oldImagePath);
                        }
                    }
                    $image_url = $newImageUrl ?: $image_url;
                }
                  // accept rating from form if provided
                  $postedRating = intval($_POST['rating'] ?? $rating);
                  if ($postedRating < 1 || $postedRating > 5) {
                    $postedRating = $rating;
                  }

                  $stmt = $pdo->prepare("UPDATE products SET name = ?, description = ?, price = ?, original_price = ?, category = ?, image_url = ?, stock = ?, rating = ? WHERE id = ?");
                  $stmt->execute([$name, $description, $price, $original_price, $category, $image_url, $stock, $postedRating, $id]);
                $message = 'Product updated successfully!';
                $action = 'list';
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
    } elseif (isset($_POST['delete_product'])) {
        $id = intval($_POST['product_id'] ?? 0);
        try {
            // Get image URL and delete file if it exists
            $stmt = $pdo->prepare("SELECT image_url FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            
            if ($product && strpos($product['image_url'], 'uploads/products/') === 0) {
                $imagePath = __DIR__ . '/' . $product['image_url'];
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
            
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $message = 'Product deleted successfully!';
            $action = 'list';
        } catch (PDOException $e) {
            $error = 'Error deleting product.';
        }
    }
}

// Fetch product for editing
$product = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if (!$product) {
        $error = 'Product not found.';
        $action = 'list';
    }
}

// Fetch all products for listing
$products = [];
if ($action === 'list') {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    $products = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Products - SkyShop Admin</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="responsive.css">
  <style>
    .admin-page {
      padding: 40px 20px;
      background: var(--gray-50);
      min-height: 100vh;
    }
    .admin-container {
      max-width: 1200px;
      margin: 0 auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .admin-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding-bottom: 20px;
      border-bottom: 2px solid var(--gray-100);
    }
    .admin-header h1 {
      font-size: 28px;
      color: var(--primary);
    }
    .btn-add-product {
      background: var(--primary);
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
    }
    .alert {
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-weight: 500;
    }
    .alert-success {
      background: #d1fae5;
      color: #059669;
      border-left: 4px solid #059669;
    }
    .alert-error {
      background: #fee2e2;
      color: #dc2626;
      border-left: 4px solid #dc2626;
    }
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      margin-bottom: 20px;
    }
    .form-grid.full {
      grid-template-columns: 1fr;
    }
    .form-group {
      display: flex;
      flex-direction: column;
    }
    .form-group label {
      font-weight: 600;
      margin-bottom: 8px;
      color: var(--gray-700);
    }
    .form-group input,
    .form-group textarea,
    .form-group select {
      padding: 10px;
      border: 1px solid var(--gray-300);
      border-radius: 6px;
      font-size: 14px;
      font-family: inherit;
    }
    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }
    .form-actions {
      display: flex;
      gap: 10px;
      margin-top: 30px;
    }
    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      font-size: 14px;
    }
    .btn-primary {
      background: var(--primary);
      color: white;
    }
    .btn-secondary {
      background: var(--gray-300);
      color: var(--gray-700);
    }
    .products-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    .products-table th {
      background: var(--gray-100);
      padding: 15px;
      text-align: left;
      font-weight: 600;
      color: var(--gray-700);
      border-bottom: 2px solid var(--gray-200);
    }
    .products-table td {
      padding: 15px;
      border-bottom: 1px solid var(--gray-200);
    }
    .products-table tr:hover {
      background: var(--gray-50);
    }
    .product-image-thumb {
      width: 60px;
      height: 60px;
      border-radius: 6px;
      object-fit: cover;
    }
    .table-actions {
      display: flex;
      gap: 8px;
    }
    .table-actions button,
    .table-actions a {
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 12px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
    }
    .btn-edit {
      background: #3b82f6;
      color: white;
    }
    .btn-delete {
      background: #ef4444;
      color: white;
    }
    .back-link {
      display: inline-block;
      margin-bottom: 20px;
      color: var(--primary);
      text-decoration: none;
      font-weight: 600;
    }
    .back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="admin-page">
    <div class="admin-container">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid var(--gray-100);">
        <div>
          <h1 style="font-size: 24px; color: var(--primary); margin: 0;">🛍 SkyShop Admin Dashboard</h1>
          <p style="color: var(--gray-500); font-size: 0.9rem; margin: 8px 0 0 0;">Manage your product inventory securely</p>
        </div>
        <a href="Admin/login.php?action=logout" class="btn-add-product" style="background: #ef4444; cursor: pointer;">🚪 Logout</a>
      </div>

      <?php if ($action === 'list'): ?>
        <div class="admin-header">
          <h1>Manage Products</h1>
          <a href="?action=add" class="btn-add-product">+ Add New Product</a>
        </div>
        <div style="display: flex; gap: 18px; margin-bottom: 20px; flex-wrap: wrap;">
          <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 16px; border-radius: 12px; min-width: 180px;">
            <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 6px;">Admin Accounts</div>
            <div style="font-size: 1.7rem; font-weight: 700; color: #0f172a;"><?php echo $adminCount; ?></div>
          </div>
          <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 16px; border-radius: 12px; min-width: 180px;">
            <div style="font-size: 0.85rem; color: #64748b; margin-bottom: 6px;">Customer Users</div>
            <div style="font-size: 1.7rem; font-weight: 700; color: #0f172a;"><?php echo $userCount; ?></div>
          </div>
        </div>

        <?php if ($message): ?>
          <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (empty($products)): ?>
          <p style="text-align: center; color: var(--gray-500); padding: 40px;">No products found. <a href="?action=add">Add your first product</a></p>
        <?php else: ?>
          <table class="products-table">
            <thead>
              <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $prod): ?>
                <tr>
                  <td><img src="<?php echo htmlspecialchars($prod['image_url']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>" class="product-image-thumb"></td>
                  <td><strong><?php echo htmlspecialchars($prod['name']); ?></strong></td>
                  <td><?php echo htmlspecialchars($prod['category']); ?></td>
                  <td>₦<?php echo number_format($prod['price'], 2); ?></td>
                  <td><?php echo intval($prod['stock']); ?></td>
                  <td>
                    <div class="table-actions">
                      <a href="?action=edit&id=<?php echo $prod['id']; ?>" class="btn-edit">Edit</a>
                      <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this product?');">
                        <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                        <button type="submit" name="delete_product" class="btn-delete">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>

      <?php elseif ($action === 'add' || $action === 'edit'): ?>
        <a href="?action=list" class="back-link">← Back to Products</a>
        
        <h1><?php echo $action === 'add' ? 'Add New Product' : 'Edit Product'; ?></h1>

        <?php if ($error): ?>
          <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" style="margin-top: 30px;">
          <?php if ($action === 'edit' && $product): ?>
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
          <?php endif; ?>

          <div class="form-grid">
            <div class="form-group">
              <label for="name">Product Name *</label>
              <input type="text" id="name" name="name" value="<?php echo $product ? htmlspecialchars($product['name']) : ''; ?>" required>
            </div>
          </div>

          <div class="form-grid full">
            <div class="form-group">
              <label for="description">Description</label>
              <textarea id="description" name="description"><?php echo $product ? htmlspecialchars($product['description']) : ''; ?></textarea>
            </div>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label for="category">Category *</label>
              <select id="category" name="category" required>
                <option value="">Select a category</option>
                <option value="Men's Fashion" <?php echo $product && $product['category'] === "Men's Fashion" ? 'selected' : ''; ?>>Men's Fashion</option>
                <option value="Women's Fashion" <?php echo $product && $product['category'] === "Women's Fashion" ? 'selected' : ''; ?>>Women's Fashion</option>
                <option value="Footwear" <?php echo $product && $product['category'] === "Footwear" ? 'selected' : ''; ?>>Footwear</option>
                <option value="Accessories" <?php echo $product && $product['category'] === "Accessories" ? 'selected' : ''; ?>>Accessories</option>
                <option value="Bags" <?php echo $product && $product['category'] === "Bags" ? 'selected' : ''; ?>>Bags</option>
                <option value="Watches" <?php echo $product && $product['category'] === "Watches" ? 'selected' : ''; ?>>Watches</option>
                <option value="Jewelry" <?php echo $product && $product['category'] === "Jewelry" ? 'selected' : ''; ?>>Jewelry</option>
              </select>
            </div>
            <div class="form-group">
              <label for="price">Price (₦) *</label>
              <input type="number" id="price" name="price" step="0.01" value="<?php echo $product ? number_format($product['price'], 2, '.', '') : ''; ?>" required>
            </div>
          </div>

          <div class="form-grid">
            <div class="form-group">
              <label for="original_price">Original Price (₦)</label>
              <input type="number" id="original_price" name="original_price" step="0.01" value="<?php echo $product && $product['original_price'] ? number_format($product['original_price'], 2, '.', '') : ''; ?>">
            </div>
            <div class="form-group">
              <label for="stock">Stock Quantity</label>
              <input type="number" id="stock" name="stock" value="<?php echo $product ? intval($product['stock']) : 0; ?>">
            </div>
            <div class="form-group">
              <label for="rating">Rating (1-5)</label>
              <select id="rating" name="rating">
                <option value="0">Select rating</option>
                <?php for ($r = 1; $r <=5; $r++): ?>
                  <option value="<?php echo $r; ?>" <?php echo $product && isset($product['rating']) && intval($product['rating']) === $r ? 'selected' : ''; ?>><?php echo $r; ?> star<?php echo $r > 1 ? 's' : ''; ?></option>
                <?php endfor; ?>
              </select>
            </div>
          </div>

          <div class="form-grid full">
            <div class="form-group">
              <label for="product_image">Product Image <?php echo $action === 'add' ? '*' : '(Leave empty to keep current)'; ?></label>
              <div style="display: flex; gap: 20px; align-items: flex-start;">
                <div style="flex: 1;">
                  <input type="file" id="product_image" name="product_image" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImage(event)">
                  <small style="color: var(--gray-500); display: block; margin-top: 8px;">Supported formats: JPG, PNG, GIF, WebP (Max 5MB)</small>
                </div>
                <div id="image-preview" style="text-align: center;">
                  <?php if ($product && $product['image_url']): ?>
                    <img id="preview" src="<?php echo htmlspecialchars($product['image_url']); ?>" style="max-width: 150px; max-height: 150px; border-radius: 8px; border: 2px solid var(--gray-200);">
                    <p style="margin: 8px 0 0 0; font-size: 12px; color: var(--gray-500);">Current image</p>
                  <?php else: ?>
                    <img id="preview" style="max-width: 150px; max-height: 150px; border-radius: 8px; border: 2px solid var(--gray-200); display: none;">
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>

          <div class="form-actions">
            <button type="submit" name="<?php echo $action === 'add' ? 'add_product' : 'update_product'; ?>" class="btn btn-primary">
              <?php echo $action === 'add' ? 'Add Product' : 'Update Product'; ?>
            </button>
            <a href="?action=list" class="btn btn-secondary" style="text-decoration: none; text-align: center;">Cancel</a>
          </div>
        </form>

        <script>
          function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('preview');
            const imagePreview = document.getElementById('image-preview');
            
            if (file) {
              const reader = new FileReader();
              reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                const caption = imagePreview.querySelector('p');
                if (caption) caption.textContent = 'Preview';
              };
              reader.readAsDataURL(file);
            }
          }
        </script>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>

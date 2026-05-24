<?php
require_once 'db.php';
$userFirstName = '';
if (isLoggedIn()) {
  $currentUser = getCurrentUser();
  if ($currentUser) {
    $userFirstName = htmlspecialchars($currentUser['first_name']);
  }
}

// Load product by id
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();
if (!$product) {
  header('Location: shop.php');
  exit;
}

// Previous (newer) product
$prevStmt = $pdo->prepare("SELECT id FROM products WHERE (created_at > :created_at OR (created_at = :created_at AND id > :id)) ORDER BY created_at ASC, id ASC LIMIT 1");
$prevStmt->execute([':created_at' => $product['created_at'], ':id' => $product['id']]);
$prevId = $prevStmt->fetchColumn();

// Next (older) product
$nextStmt = $pdo->prepare("SELECT id FROM products WHERE (created_at < :created_at OR (created_at = :created_at AND id < :id)) ORDER BY created_at DESC, id DESC LIMIT 1");
$nextStmt->execute([':created_at' => $product['created_at'], ':id' => $product['id']]);
$nextId = $nextStmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Detail - SkyShop</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="responsive.css">
<script src="https://sites.super.myninja.ai/_assets/ninja-daytona-script.js"></script>
</head>
<body>

  <!-- Top Bar -->
  <!-- <div class="top-bar">
    <div class="container">
      <div class="top-bar-left">
        <span>📞 +234 800 123 4567</span>
        <span>✉️ support@shopcart.com</span>
        <span>🚚 Free shipping on orders over ₦50,000</span>
      </div>
      <div class="top-bar-right">
        <a href="about.html">About</a>
        <a href="contact.html">Contact</a>
        <a href="account.html">Track Order</a>
      </div>
    </div>
  </div> -->

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
      <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="shop.php" class="active">Shop</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
      </div>
      <div class="nav-actions">
        <button class="nav-search-btn" onclick="toggleSearch()">🔍</button>
        <a href="account.php" class="nav-wishlist">♡</a>
        <a href="cart.php" class="nav-cart">🛒<span class="cart-count">0</span></a>
        <?php if ($userFirstName): ?>
          <span style="font-size: 0.9rem; color: var(--gray-600); margin-right: 0.75rem;">Hello, <strong style="color: var(--primary);"><?php echo $userFirstName; ?></strong></span>
          <a href="login.php?action=logout" class="btn btn-outline btn-sm">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-primary btn-sm">Sign In</a>
        <?php endif; ?>
      </div>
      <button class="hamburger" onclick="toggleMobileNav()"><span></span><span></span><span></span></button>
    </div>
  </nav>

  <!-- Mobile Nav -->
  <div class="mobile-nav-overlay"></div>
  <div class="mobile-nav">
    <div class="mobile-nav-header">
      <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
      <button class="mobile-nav-close" onclick="toggleMobileNav()">✕</button>
    </div>
    <?php if ($userFirstName): ?>
      <div class="mobile-nav-user" style="padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); color: var(--gray-500);">
        Hello, <strong style="color: var(--primary);"><?php echo $userFirstName; ?></strong>
      </div>
    <?php endif; ?>
    <div class="mobile-nav-links">
      <a href="index.php">Home</a>
      <a href="shop.php" class="active">Shop</a>
      <a href="about.php">About</a>
      <a href="contact.php">Contact</a>
      <a href="cart.php">Cart</a>
      <a href="account.php">My Account</a>
      <?php if ($userFirstName): ?>
        <a href="login.php?action=logout">Logout</a>
      <?php else: ?>
        <a href="login.php">Sign In</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Search Overlay -->
  <div class="search-overlay">
    <div class="search-box">
      <button class="search-close" onclick="toggleSearch()">✕</button>
      <input type="text" placeholder="Search products (name or description)...">
      <button>🔍</button>
    </div>
  </div>

  <!-- Page Header -->
  <div class="page-header">
    <div class="container">
      <h1>Product Detail</h1>
      <div class="breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <a href="shop.php">Shop</a>
        <span>/</span>
        <span><?php echo htmlspecialchars($product['name']); ?></span>
      </div>
      <div style="margin-top:8px; display:flex; gap:8px;">
        <?php if ($prevId): ?>
          <a href="product.php?id=<?php echo (int)$prevId; ?>" class="btn btn-outline">← Previous</a>
        <?php else: ?>
          <button class="btn btn-outline disabled">← Previous</button>
        <?php endif; ?>

        <?php if ($nextId): ?>
          <a href="product.php?id=<?php echo (int)$nextId; ?>" class="btn btn-outline">Next →</a>
        <?php else: ?>
          <button class="btn btn-outline disabled">Next →</button>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Product Detail -->
  <section class="product-detail">
    <div class="container">
      <div class="product-detail-grid">
        <!-- Gallery -->
        <div class="product-gallery">
            <div class="product-gallery-main">
            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" id="main-product-image">
          </div>
          <div class="product-gallery-thumbs">
            <div class="thumb active" onclick="document.getElementById('main-product-image').src='<?php echo htmlspecialchars($product['image_url']); ?>'; document.querySelectorAll('.thumb').forEach(t=>t.classList.remove('active')); this.classList.add('active');">
              <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="View 1">
            </div>
            <div class="thumb" onclick="document.getElementById('main-product-image').src='<?php echo htmlspecialchars($product['image_url']); ?>'; document.querySelectorAll('.thumb').forEach(t=>t.classList.remove('active')); this.classList.add('active');">
              <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="View 2">
            </div>
            <div class="thumb" onclick="document.getElementById('main-product-image').src='<?php echo htmlspecialchars($product['image_url']); ?>'; document.querySelectorAll('.thumb').forEach(t=>t.classList.remove('active')); this.classList.add('active');">
              <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="View 3">
            </div>
          </div>
        </div>

        <!-- Product Info -->
        <div class="product-info">
          <h1><?php echo htmlspecialchars($product['name']); ?></h1>
          <div class="product-meta">
            <div class="rating">
              <?php
                $r = isset($product['rating']) ? intval($product['rating']) : 0;
                $filled = str_repeat('★', max(0, min(5, $r)));
                $empty = str_repeat('☆', 5 - max(0, min(5, $r)));
                echo $filled . $empty;
              ?>
            </div>
            <span>(<?php echo isset($product['rating']) ? (int)$product['rating'] : 0; ?> Reviews)</span>
          </div>

          <div class="price-box">
            <span class="current">₦<?php echo number_format($product['price'], 2); ?></span>
            <?php if (!empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
              <span class="original">₦<?php echo number_format($product['original_price'], 2); ?></span>
              <span class="discount">-<?php echo round(100 - ($product['price'] / $product['original_price'] * 100)); ?>% Off</span>
            <?php endif; ?>
          </div>

          <p class="product-description">
            <?php echo nl2br(htmlspecialchars($product['description'] ?? '')); ?>
          </p>

          <div class="product-options">
            <div class="option-group">
              <label>Size</label>
              <div class="size-options">
                <button class="size-btn">38</button>
                <button class="size-btn">39</button>
                <button class="size-btn active">40</button>
                <button class="size-btn">41</button>
                <button class="size-btn">42</button>
                <button class="size-btn">43</button>
                <button class="size-btn">44</button>
              </div>
            </div>
            <div class="option-group">
              <label>Color</label>
              <div class="color-options">
                <button class="color-btn active" style="background: #3b82f6;" title="Blue"></button>
                <button class="color-btn" style="background: #ef4444;" title="Red"></button>
                <button class="color-btn" style="background: #10b981;" title="Green"></button>
                <button class="color-btn" style="background: #111827;" title="Black"></button>
                <button class="color-btn" style="background: #f9fafb; border: 1px solid #e5e7eb;" title="White"></button>
              </div>
            </div>
          </div>

          <div class="product-add-section">
            <div class="qty-control">
              <button onclick="changeQty('detail-qty', -1)">−</button>
              <input type="number" value="1" min="1" id="detail-qty">
              <button onclick="changeQty('detail-qty', 1)">+</button>
            </div>
            <button class="btn-add-cart" onclick="addToCart(<?php echo (int)$product['id']; ?>, '<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>', <?php echo $product['price']; ?>, '<?php echo htmlspecialchars($product['image_url'], ENT_QUOTES); ?>', 'detail-qty')">🛒 Add to Cart</button>
            <button class="btn-wishlist" onclick="toggleWishlist(this, <?php echo (int)$product['id']; ?>, '<?php echo htmlspecialchars($product['name'], ENT_QUOTES); ?>', <?php echo $product['price']; ?>, '<?php echo htmlspecialchars($product['image_url'], ENT_QUOTES); ?>')">♡</button>
          </div>

          <ul class="product-extra-info">
            <li><span class="icon">✓</span> Free shipping on orders over ₦50,000</li>
            <li><span class="icon">✓</span> 30-day hassle-free returns</li>
            <li><span class="icon">✓</span> 100% authentic products guaranteed</li>
            <li><span class="icon">✓</span> Cash on delivery available</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Related Products -->
  <section class="best-deals">
    <div class="container">
      <div class="deals-header">
        <div class="deals-header-left">
          <div class="icon">🔥</div>
          <div>
            <h2>You May Also Like</h2>
            <p>Related products based on your interests</p>
          </div>
        </div>
        <a href="shop.php" class="btn btn-outline">View All →</a>
      </div>

      <div class="products-grid">
        <div class="product-card">
          <div class="product-card-image">
            <img src="https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=600&h=600&fit=crop" alt="Running Sport Shoes">
            <div class="product-badges"><span class="badge badge-hot">Hot</span></div>
            <button class="product-wishlist" data-id="7" onclick="toggleWishlist(this, 7, 'Running Sport Shoes', 22000, 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=600&h=600&fit=crop')">♡</button>
          </div>
          <div class="product-card-body">
            <div class="product-category">Footwear</div>
            <h3><a href="product.php?id=7">Running Sport Shoes</a></h3>
            <div class="product-rating"><span class="stars">★★★★★</span><span>(310)</span></div>
            <div class="product-price">
              <span class="current-price">₦22,000.00</span>
              <span class="original-price">₦30,000.00</span>
            </div>
            <div class="product-card-actions">
              <button class="btn-add-cart" onclick="addToCart(7, 'Running Sport Shoes', 22000, 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=600&h=600&fit=crop')">🛒 Add to Cart</button>
              <a href="product.php?id=7" class="btn-details">View Details</a>
            </div>
          </div>
        </div>

        <div class="product-card">
          <div class="product-card-image">
            <img src="https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&h=600&fit=crop" alt="Classic Denim Jacket">
            <div class="product-badges"><span class="badge badge-sale">Sale</span></div>
            <button class="product-wishlist" data-id="5" onclick="toggleWishlist(this, 5, 'Classic Denim Jacket', 28000, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&h=600&fit=crop')">♡</button>
          </div>
          <div class="product-card-body">
            <div class="product-category">Men's Fashion</div>
            <h3><a href="product.php?id=5">Classic Denim Jacket</a></h3>
            <div class="product-rating"><span class="stars">★★★★★</span><span>(192)</span></div>
            <div class="product-price">
              <span class="current-price">₦28,000.00</span>
              <span class="original-price">₦38,000.00</span>
            </div>
            <div class="product-card-actions">
              <button class="btn-add-cart" onclick="addToCart(5, 'Classic Denim Jacket', 28000, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&h=600&fit=crop')">🛒 Add to Cart</button>
              <a href="product.php?id=5" class="btn-details">View Details</a>
            </div>
          </div>
        </div>

        <div class="product-card">
          <div class="product-card-image">
            <img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&h=600&fit=crop" alt="Elegant Handbag">
            <div class="product-badges"><span class="badge badge-new">New</span></div>
            <button class="product-wishlist" data-id="6" onclick="toggleWishlist(this, 6, 'Elegant Handbag', 15000, 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&h=600&fit=crop')">♡</button>
          </div>
          <div class="product-card-body">
            <div class="product-category">Accessories</div>
            <h3><a href="product.php?id=6">Elegant Handbag</a></h3>
            <div class="product-rating"><span class="stars">★★★★☆</span><span>(74)</span></div>
            <div class="product-price"><span class="current-price">₦15,000.00</span></div>
            <div class="product-card-actions">
              <button class="btn-add-cart" onclick="addToCart(6, 'Elegant Handbag', 15000, 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&h=600&fit=crop')">🛒 Add to Cart</button>
              <a href="product.php?id=6" class="btn-details">View Details</a>
            </div>
          </div>
        </div>

        <div class="product-card">
          <div class="product-card-image">
            <img src="https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&h=600&fit=crop" alt="Summer Floral Dress">
            <div class="product-badges"></div>
            <button class="product-wishlist" data-id="8" onclick="toggleWishlist(this, 8, 'Summer Floral Dress', 18000, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&h=600&fit=crop')">♡</button>
          </div>
          <div class="product-card-body">
            <div class="product-category">Women's Fashion</div>
            <h3><a href="product.php?id=8">Summer Floral Dress</a></h3>
            <div class="product-rating"><span class="stars">★★★★☆</span><span>(98)</span></div>
            <div class="product-price"><span class="current-price">₦18,000.00</span></div>
            <div class="product-card-actions">
              <button class="btn-add-cart" onclick="addToCart(8, 'Summer Floral Dress', 18000, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&h=600&fit=crop')">🛒 Add to Cart</button>
              <a href="product.php?id=8" class="btn-details">View Details</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="navbar-brand"><span class="brand-icon">🛍</span>SkyShop</a>
          <p>Your one-stop online store for premium fashion, footwear, and accessories. Quality meets affordability in every piece we offer.</p>
          <div class="footer-social"><a href="#">📘</a><a href="#">🐦</a><a href="#">📷</a><a href="#">💼</a></div>
        </div>
        <div class="footer-col">
          <h4>Quick Links</h4>
          <ul><li><a href="index.php">Home</a></li><li><a href="shop.php">Shop</a></li><li><a href="about.php">About Us</a></li><li><a href="contact.php">Contact</a></li><li><a href="account.php">My Account</a></li></ul>
        </div>
        <div class="footer-col">
          <h4>Customer Service</h4>
          <ul><li><a href="#">FAQ</a></li><li><a href="#">Shipping & Delivery</a></li><li><a href="#">Returns & Exchanges</a></li><li><a href="#">Size Guide</a></li><li><a href="#">Privacy Policy</a></li></ul>
        </div>
        <div class="footer-col">
          <h4>Contact Us</h4>
          <ul class="footer-contact">
            <li><span class="icon">📍</span><span>42,Alafia Street, Sawmill Area, Ilorin, Kwara State Nigeria</span></li>
            <li><span class="icon">📞</span><span>+234 816 734 4975</span></li>
            <li><span class="icon">✉️</span><span>isholasky99@gmail.com</span></li>
            <li><span class="icon">🕐</span><span>Mon - Sat: 8AM - 8PM</span></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Isholasky. All rights reserved.</p>
        <!-- <div class="footer-payments"><span>💳</span>
          <span>VISA</span>
          span>MC</span>
          <span>VERVE</span>
        </div> -->
      </div>
    </div>
  </footer>

  <button class="scroll-top">↑</button>
  <script src="app.js"></script>
</body>
</html>

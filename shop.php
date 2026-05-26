<?php
require_once 'db.php';
$userFirstName = '';
if (isLoggedIn()) {
    $currentUser = getCurrentUser();
    if ($currentUser) {
        $userFirstName = htmlspecialchars($currentUser['first_name']);
    }
}


// Category filter
$selectedCategory = isset($_GET['category']) ? trim($_GET['category']) : '';

// Pagination setup
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 8;
$offset = ($page - 1) * $perPage;

// Build query for count and products
if ($selectedCategory && strtolower($selectedCategory) !== 'all') {
  $countStmt = $pdo->prepare("SELECT COUNT(*) as c FROM products WHERE category = :category");
  $countStmt->bindValue(':category', $selectedCategory);
  $countStmt->execute();
  $total = (int)$countStmt->fetchColumn();

  $stmt = $pdo->prepare("SELECT * FROM products WHERE category = :category ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
  $stmt->bindValue(':category', $selectedCategory);
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $allProducts = $stmt->fetchAll();
} else {
  $countStmt = $pdo->query("SELECT COUNT(*) as c FROM products");
  $total = (int)$countStmt->fetchColumn();

  $stmt = $pdo->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
  $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
  $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
  $stmt->execute();
  $allProducts = $stmt->fetchAll();
}

$totalPages = ($total > 0) ? (int)ceil($total / $perPage) : 1;

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shop - SkyShop</title>
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="responsive.css">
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
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <a href="account.php">Track Order</a>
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
      <a href="shop.php">Shop</a>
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
      <h1>Shop</h1>
      <div class="breadcrumb">
        <a href="index.php">Home</a>
        <span>/</span>
        <span>Shop</span>
      </div>
    </div>
  </div>

  <!-- Shop Content -->
  <section class="shop-section">
    <div class="container">
      <div class="shop-layout">
        <!-- Sidebar Filters -->
        <aside class="shop-sidebar">
          <div class="filter-group">
            <h3>Categories</h3>
            <ul class="filter-list">
              <?php
                $categories = [
                  'All Products',
                  "Men's Fashion",
                  "Women's Fashion",
                  'Footwear',
                  'Bags',
                  'Watches',
                  'Jewelry',
                  'Accessories'
                ];
                foreach ($categories as $cat) {
                  $catParam = ($cat === 'All Products') ? '' : $cat;
                  $active = ($selectedCategory === $cat || ($cat === 'All Products' && !$selectedCategory)) ? 'style="font-weight:bold;color:var(--primary);"' : '';
                  echo '<li><a href="shop.php'.($catParam ? '?category='.urlencode($catParam) : '').'" '.$active.'>' . htmlspecialchars($cat) . '</a></li>';
                }
              ?>
            </ul>
          </div>

          <div class="filter-group">
            <!-- <h3>Price Range</h3>
            <ul class="filter-list">
              <li><label><input type="checkbox"> Under ₦10,000</label></li>
              <li><label><input type="checkbox"> ₦10,000 - ₦20,000</label></li>
              <li><label><input type="checkbox"> ₦20,000 - ₦30,000</label></li>
              <li><label><input type="checkbox"> ₦30,000 - ₦50,000</label></li>
              <li><label><input type="checkbox"> Over ₦50,000</label></li>
            </ul>
          </div> -->

          <div class="filter-group">
            <!-- <h3>Rating</h3>
            <ul class="filter-list">
              <li><label><input type="checkbox"> ★★★★★ (5)</label></li>
              <li><label><input type="checkbox"> ★★★★☆ (4)</label></li>
              <li><label><input type="checkbox"> ★★★☆☆ (3)</label></li>
              <li><label><input type="checkbox"> ★★☆☆☆ (2)</label></li>
              <li><label><input type="checkbox"> ★☆☆☆☆ (1)</label></li>
            </ul>
          </div> -->

          <!-- <div class="filter-group">
            <h3>Size</h3>
            <div class="size-filter">
              <button>XS</button>
              <button>S</button>
              <button>M</button>
              <button>L</button>
              <button>XL</button>
              <button>XXL</button>
            </div>
          </div> -->
        </aside>

        <!-- Products Grid -->
        <div class="shop-main">
          <div class="shop-toolbar">
            <div class="shop-toolbar-left">
              <div class="shop-results">
                <?php
                  $start = $total > 0 ? $offset + 1 : 0;
                  $end = $total > 0 ? min($offset + $perPage, $total) : 0;
                ?>
                <span>
                  <?php if ($selectedCategory): ?>
                    Category: <strong><?php echo htmlspecialchars($selectedCategory); ?></strong> —
                  <?php endif; ?>
                  Showing <?php echo $start; ?>-<?php echo $end; ?> of <?php echo $total; ?> results
                </span>
              </div>
            </div>
            <div class="shop-toolbar-right">
              <div class="shop-sort">
                <select>
                  <option>Sort by: Featured</option>
                  <option>Price: Low to High</option>
                  <option>Price: High to Low</option>
                  <option>Newest First</option>
                  <option>Best Selling</option>
                </select>
              </div>
              <div class="shop-view">
                <button class="active">Grid</button>
                <button>List</button>
              </div>
            </div>
          </div>

          <div class="products-grid">
            <?php if (empty($allProducts)): ?>
              <div style="grid-column: 1/-1; text-align: center; padding: 40px 20px;">
                <p style="font-size: 1.1rem; color: var(--gray-600);">No products available at the moment.</p>
              </div>
            <?php else: ?>
              <?php foreach ($allProducts as $index => $product): ?>
                <div class="product-card">
                  <div class="product-card-image">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="product-badges">
                      <?php if (!empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
                        <span class="badge badge-sale">Sale</span>
                      <?php endif; ?>
                    </div>
                    <button class="product-wishlist" data-id="<?php echo $product['id']; ?>" onclick="toggleWishlist(this, <?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo htmlspecialchars($product['image_url']); ?>')">♡</button>
                  </div>
                  <div class="product-card-body">
                    <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                    <h3><a href="product.php?id=<?php echo $product['id']; ?>"><?php echo htmlspecialchars($product['name']); ?></a></h3>
                    <div class="product-rating">
                      <?php
                        $r = isset($product['rating']) ? intval($product['rating']) : 0;
                        $filled = str_repeat('★', max(0, min(5, $r)));
                        $empty = str_repeat('☆', 5 - max(0, min(5, $r)));
                      ?>
                      <span class="stars"><?php echo $filled . $empty; ?></span>
                      <span>(<?php echo $r; ?>)</span>
                    </div>
                    <div class="product-price">
                      <span class="current-price">₦<?php echo number_format($product['price'], 2); ?></span>
                      <?php if (!empty($product['original_price'])): ?>
                        <span class="original-price">₦<?php echo number_format($product['original_price'], 2); ?></span>
                      <?php endif; ?>
                    </div>
                    <div class="product-card-actions">
                      <div class="action-add-section">
                        <div class="product-quantity">
                          <label>Qty:</label>
                          <div class="qty-control">
                            <button onclick="changeQty('shop-qty-<?php echo $product['id']; ?>', -1)">−</button>
                            <input type="number" value="1" min="1" id="shop-qty-<?php echo $product['id']; ?>">
                            <button onclick="changeQty('shop-qty-<?php echo $product['id']; ?>', 1)">+</button>
                          </div>
                        </div>
                        <button class="btn-add-cart" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo htmlspecialchars($product['image_url']); ?>', 'shop-qty-<?php echo $product['id']; ?>')">🛒 Add to Cart</button>
                        <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-details">View Details</a>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <!-- Pagination -->
          <?php
            $paginationParams = $selectedCategory ? '&category=' . urlencode($selectedCategory) : '';
          ?>
          <div class="pagination">
            <?php if ($page <= 1): ?>
              <button class="pagination-btn disabled">← Previous</button>
            <?php else: ?>
              <a href="shop.php?page=<?php echo $page - 1; ?><?php echo $paginationParams; ?>" class="pagination-btn">← Previous</a>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
              <?php if ($p == $page): ?>
                <button class="pagination-btn active"><?php echo $p; ?></button>
              <?php else: ?>
                <a href="shop.php?page=<?php echo $p; ?><?php echo $paginationParams; ?>" class="pagination-btn"><?php echo $p; ?></a>
              <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page >= $totalPages): ?>
              <button class="pagination-btn disabled">Next →</button>
            <?php else: ?>
              <a href="shop.php?page=<?php echo $page + 1; ?><?php echo $paginationParams; ?>" class="pagination-btn">Next →</a>
            <?php endif; ?>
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
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="account.php">My Account</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Customer Service</h4>
          <ul>
            <li><a href="#">FAQ</a></li>
            <li><a href="#">Shipping & Delivery</a></li>
            <li><a href="#">Returns & Exchanges</a></li>
            <li><a href="#">Size Guide</a></li>
            <li><a href="#">Privacy Policy</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4>Contact Us</h4>
          <ul class="footer-contact">
            <li><span class="icon">📍</span><span>42,Alafia Street, Sawmill Area, Ilorin, Kwara State</span></li>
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
          <span>MC</span>
          <span>VERVE</span>
        </div> -->
      </div>
    </div>
  </footer>

  <button class="scroll-top">↑</button>
  <script src="app.js"></script>
</body>
</html>

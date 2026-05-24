<?php
require_once 'db.php';
$userFirstName = '';
if (isLoggedIn()) {
    $currentUser = getCurrentUser();
    if ($currentUser) {
        $userFirstName = htmlspecialchars($currentUser['first_name']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ShopCart - Your One-Stop Online Store</title>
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
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
        <a href="account.php">Track Order</a>
      </div>
    </div>
  </div> -->

  <!-- Navbar -->
  <nav class="navbar">
    <div class="container">
      <a href="index.php" class="navbar-brand">
        <span class="brand-icon">🛍</span>
        SkyShop
      </a>

      <div class="nav-links">
        <a href="index.php" class="active">Home</a>
        <a href="shop.php">Shop</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
      </div>

      <div class="nav-actions">
        <button class="nav-search-btn" onclick="toggleSearch()">🔍</button>
        <a href="account.php" class="nav-wishlist">♡</a>
        <a href="cart.php" class="nav-cart">
          🛒
          <span class="cart-count">0</span>
        </a>
        <?php if ($userFirstName): ?>
          <span style="font-size: 0.9rem; color: var(--gray-600); margin-right: 0.75rem;">Hello, <strong style="color: var(--primary);"><?php echo $userFirstName; ?></strong></span>
          <a href="login.php?action=logout" class="btn btn-outline btn-sm">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-primary btn-sm">Sign In</a>
        <?php endif; ?>
      </div>

      <button class="hamburger" onclick="toggleMobileNav()">
        <span></span><span></span><span></span>
      </button>
    </div>
  </nav>

  <!-- Mobile Nav -->
  <div class="mobile-nav-overlay"></div>
  <div class="mobile-nav">
    <div class="mobile-nav-header">
      <a href="index.php" class="navbar-brand">
        <span class="brand-icon">🛍</span>
        ShopCart
      </a>
      <button class="mobile-nav-close" onclick="toggleMobileNav()">✕</button>
    </div>
    <div class="mobile-nav-links">
      <a href="index.php" class="active">Home</a>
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

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <h1>Discover Your <span>Perfect Style</span> With Us</h1>
        <p>Explore our curated collection of premium fashion, footwear, and accessories. Quality meets affordability in every piece we offer.</p>
        <div class="hero-buttons">
          <a href="shop.php" class="btn btn-white btn-lg">Shop Now →</a>
          <a href="about.php" class="btn btn-outline btn-lg" style="border-color: rgba(255,255,255,0.4); color: #fff;">Learn More</a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat">
            <h3>10K+</h3>
            <p>Happy Customers</p>
          </div>
          <div class="hero-stat">
            <h3>500+</h3>
            <p>Quality Products</p>
          </div>
          <div class="hero-stat">
            <h3>99%</h3>
            <p>Satisfaction Rate</p>
          </div>
        </div>
      </div>
      <div class="hero-image">
        <div class="hero-image-wrapper">
          <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=600&fit=crop" alt="Fashion Collection" class="hero-img-main">
          <div class="hero-floating-card card-1">
            <div class="icon-circle">✓</div>
            <div>
              <p>Free Shipping</p>
              <span>On orders over ₦50K</span>
            </div>
          </div>
          <div class="hero-floating-card card-2">
            <div class="stars">★★★★★</div>
            <p>4.9/5 Rating</p>
            <span>Based on 2,500+ reviews</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Categories Section -->
  <section class="categories">
    <div class="container">
      <div class="section-header">
        <h2>Shop by Category</h2>
        <p>Browse our wide range of categories to find exactly what you're looking for</p>
      </div>
      <div class="categories-grid">
        <a href="shop.php?category=Men's Fashion" class="category-card">
          <div class="category-icon">👔</div>
          <h3>Men's Fashion</h3>
          <p>120+ items</p>
        </a>
        <a href="shop.php?category=Women's Fashion" class="category-card">
          <div class="category-icon">👗</div>
          <h3>Women's Fashion</h3>
          <p>200+ items</p>
        </a>
        <a href="shop.php?category=Footwear" class="category-card">
          <div class="category-icon">👟</div>
          <h3>Footwear</h3>
          <p>85+ items</p>
        </a>
        <a href="shop.php?category=Bags" class="category-card">
          <div class="category-icon">👜</div>
          <h3>Bags</h3>
          <p>60+ items</p>
        </a>
        <a href="shop.php?category=Watches" class="category-card">
          <div class="category-icon">⌚</div>
          <h3>Watches</h3>
          <p>45+ items</p>
        </a>
        <a href="shop.php?category=Jewelry" class="category-card">
          <div class="category-icon">💍</div>
          <h3>Jewelry</h3>
          <p>90+ items</p>
        </a>
      </div>
    </div>
  </section>

  <!-- Best Deals Section (Matching Reference Image) -->
  <section class="best-deals">
    <div class="container">
      <div class="deals-header">
        <div class="deals-header-left">
          <div class="icon">🛍</div>
          <div>
            <h2>Explore Our Best Deals</h2>
            <p>Handpicked products at amazing prices</p>
          </div>
        </div>
        <a href="shop.php" class="btn btn-outline">View All →</a>
      </div>

      <div class="products-grid">
        <?php
        // Fetch first 4 products from the database
        $stmt = $pdo->prepare("SELECT * FROM products ORDER BY created_at DESC LIMIT 4");
        $stmt->execute();
        $bestDeals = $stmt->fetchAll();
        foreach ($bestDeals as $product):
        ?>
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
            <div class="product-quantity">
              <label>Qty:</label>
              <div class="qty-control">
                <button onclick="changeQty('index-qty-<?php echo $product['id']; ?>', -1)">−</button>
                <input type="number" value="1" min="1" id="index-qty-<?php echo $product['id']; ?>">
                <button onclick="changeQty('index-qty-<?php echo $product['id']; ?>', 1)">+</button>
              </div>
            </div>
            <div class="product-card-actions">
              <button class="btn-add-cart" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo htmlspecialchars($product['image_url']); ?>', 'index-qty-<?php echo $product['id']; ?>')">🛒 Add to Cart</button>
              <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-details">View Details</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Promo Banner -->
  <section class="promo-banner">
    <div class="container">
      <div class="promo-grid">
        <div class="promo-card bg-blue">
          <div class="promo-card-content">
            <p class="label">Limited Offer</p>
            <h3>Up to 40% Off on Men's Collection</h3>
            <a href="shop.php?category=Men's Fashion" class="btn btn-white btn-sm">Shop Now →</a>
          </div>
        </div>
        <div class="promo-card bg-dark">
          <div class="promo-card-content">
            <p class="label">New Arrivals</p>
            <h3>Premium Women's Fashion Just Landed</h3>
            <a href="shop.php?category=Women's Fashion" class="btn btn-primary btn-sm">Explore →</a>
          </div>
        </div>
      </div>  
    </div>
  </section>

  <!-- Trending Products -->
  <section class="trending">
    <div class="container">
      <div class="section-header">
        <h2>Trending Now</h2>
        <p>The most popular items our customers can't stop buying</p>
      </div>
      <!-- Trending tabs removed as requested -->
      <div class="products-grid">
        <?php
        $sql = "SELECT * FROM products ORDER BY RAND() LIMIT 4";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $trendingProducts = $stmt->fetchAll();
        foreach ($trendingProducts as $product):
        ?>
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
            <div class="product-quantity">
              <label>Qty:</label>
              <div class="qty-control">
                <button onclick="changeQty('trending-qty-<?php echo $product['id']; ?>', -1)">−</button>
                <input type="number" value="1" min="1" id="trending-qty-<?php echo $product['id']; ?>">
                <button onclick="changeQty('trending-qty-<?php echo $product['id']; ?>', 1)">+</button>
              </div>
            </div>
            <div class="product-card-actions">
              <button class="btn-add-cart" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo htmlspecialchars($product['image_url']); ?>', 'trending-qty-<?php echo $product['id']; ?>')">🛒 Add to Cart</button>
              <a href="product.php?id=<?php echo $product['id']; ?>" class="btn-details">View Details</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="testimonials">
    <div class="container">
      <div class="section-header">
        <h2>What Our Customers Say</h2>
        <p>Real reviews from real people who love shopping with us</p>
      </div>
      <div class="testimonials-grid">
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"Absolutely love the quality of their products! The sneakers I bought are so comfortable and stylish. Delivery was fast too. Will definitely be a returning customer."</p>
          <div class="testimonial-author">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face" alt="Customer" class="testimonial-avatar">
            <div class="testimonial-author-info">
              <h4>Chinedu Okafor</h4>
              <p>Verified Buyer</p>
            </div>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"Best online shopping experience I've had in Nigeria. The customer service is top-notch and the clothes are exactly as shown on the website. Highly recommended!"</p>
          <div class="testimonial-author">
            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face" alt="Customer" class="testimonial-avatar">
            <div class="testimonial-author-info">
              <h4>Amina Ibrahim</h4>
              <p>Verified Buyer</p>
            </div>
          </div>
        </div>
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★☆</div>
          <p class="testimonial-text">"Great value for money! I ordered the denim jacket and it exceeded my expectations. The only reason for 4 stars is the delivery took a day longer than expected."</p>
          <div class="testimonial-author">
            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face" alt="Customer" class="testimonial-avatar">
            <div class="testimonial-author-info">
              <h4>Emeka Nwosu</h4>
              <p>Verified Buyer</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Bar -->
  <section class="features-bar">
    <div class="container">
      <div class="features-grid">
        <div class="feature-item">
          <div class="feature-icon">🚚</div>
          <h4>Free Shipping</h4>
          <p>On orders over ₦50,000</p>
        </div>
        <div class="feature-item">
          <div class="feature-icon">🔄</div>
          <h4>Easy Returns</h4>
          <p>30-day return policy</p>
        </div>
        <div class="feature-item">
          <div class="feature-icon">🔒</div>
          <h4>Secure Payment</h4>
          <p>100% secure checkout</p>
        </div>
        <div class="feature-item">
          <div class="feature-icon">💬</div>
          <h4>24/7 Support</h4>
          <p>Dedicated customer care</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Newsletter -->
  <section class="newsletter">
    <div class="container">
      <h2>Stay in the Loop</h2>
      <p>Subscribe to our newsletter and get 10% off your first order plus exclusive deals delivered to your inbox.</p>
      <form class="newsletter-form" onsubmit="event.preventDefault(); showToast('Thanks for subscribing!', 'success');">
        <input type="email" placeholder="Enter your email address" required>
        <button type="submit">Subscribe</button>
      </form>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="navbar-brand">
            <span class="brand-icon">🛍</span>
            SkyShop
          </a>
          <p>Your one-stop online store for premium fashion, footwear, and accessories. Quality meets affordability in every piece we offer.</p>
          <div class="footer-social">
            <a href="#">📘</a>
            <a href="#">🐦</a>
            <a href="#">📷</a>
            <a href="#">💼</a>
          </div>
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
            <li>
              <span class="icon">📍</span>
              <span>42,Alafia Street, Sawmill Area, Ilorin, Kwara State</span>
            </li>
            <li>
              <span class="icon">📞</span>
              <span>+234 816 734 4975</span>
            </li>
            <li>
              <span class="icon">✉️</span>
              <span>isholasky99@gmail.com</span>
            </li>
            <li>
              <span class="icon">🕐</span>
              <span>Mon - Sat: 8AM - 8PM</span>
            </li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Isholasky. All rights reserved.</p>
        <!-- <div class="footer-payments">
          <span>💳</span>
          <span>VISA</span>
          <span>MC</span>
          <span>VERVE</span>
        </div> -->
      </div>
    </div>
  </footer>

  <!-- Scroll to Top -->
  <button class="scroll-top">↑</button>

  <script src="app.js"></script>
</body>
</html>
